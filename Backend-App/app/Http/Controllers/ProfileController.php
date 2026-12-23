<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{


    public function AdminProfile()
    {
        $id = Auth::user()->id;
        $profileData = User::findOrFail($id);
        return view('admin.profile', compact('profileData'));
    }
    //End Method

    public function ProfileStore(Request $request){
        $id=Auth::user()->id;
        $data=User::findOrFail($id);
        $data->name=$request->name;
        $data->email=$request->email;

        $oldPhotoPath=$data->image;

        if($request->hasFile('image')){
            $file=$request->file('image');
            $filename=time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('upload/user_images'),$filename);
            $data->image=$filename;

            if($oldPhotoPath && $oldPhotoPath !== $filename){
                $this->deleteOldImage($oldPhotoPath);
            }
        }

        $data->save();
        $notofication=array(
            'message'=>'Profile Updated Successfully',
            'alert-type'=>'success'

        );
        return redirect()->back()->with($notofication);
    }//End Function

    private function deleteOldImage(string $oldPhotoPath):void{
        $fullPath=public_path('upload/user_images/'.$oldPhotoPath);
        if(file_exists($fullPath)){
            unlink($fullPath);
        }
    } //End Method

    public function PasswordUpdate(Request $request){
        $user=Auth::user();

        $request->validate([
            'old_password'=>'required',
            'new_password'=>'required|confirmed'
        ]);

        if(!Hash::check($request->old_password,$user->password)){
            $notofication=array(
                'message'=>'Old Password does not Match!',
                'alert-type'=>'error'
            );
            return back()->with($notofication);
            
        }

        User::whereId($user->id)->update([
            'password'=>Hash::make($request->new_password)
        ]);
        Auth::logout();
        $notofication=array(
            'message'=>'Password Changed Successfully!!',
            'aler-type'=>'success'
        );
        return redirect()->route('login')->with($notofication);
    }
    //End Method



}
