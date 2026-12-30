<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ServiceController extends Controller
{

//Api Method Star//
 public function AllServices()
    {
        $service = Service::latest()->get();
        return $service;
    } //End Method

    public function ShowService($slug){
        $service=Service::where('slug',$slug)->first();
        if(!$service){
            return response()->json(['error'=>'Service not found'],404);

        }
        return response()->json($service);
    }


//Api Method End//
    public function AllService()
    {
        $service = Service::latest()->get();
        return view('backend.service.all_service', compact('service'));
    } //End Method

    public function AddService()
    {
        return view('backend.service.add_service');
    }
    public function StoreService(Request $request)
    {
        $request->validate([
            'service_name'  => 'required|string|max:100',
            'service_short' => 'nullable|string',
            'service_desc'  => 'nullable|string',
            'icon'          => 'nullable|string|max:100',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'service_name.required' => 'Service name is required.',
            'service_name.max'      => 'Service name cannot exceed 100 characters.',
            'image.image'   => 'Please upload a valid image.',
            'image.mimes'   => 'Only JPG, JPEG, PNG and WEBP images are allowed.',
            'image.max'    => 'Image size cannot exceed 2MB.',
        ]);

        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->decode($image);;
            $img->resize(688, 436)->save(public_path('upload/service/' . $name_gen));
            $save_url = 'upload/service/' . $name_gen;

            Service::create([
                'service_name' => $request->service_name,
                'slug' => strtolower(str_replace(' ', '-', $request->service_name)),
                'service_short' => $request->service_short,
                'service_desc' => $request->service_desc,
                'icon' => $request->icon,
                'image' => $save_url,
            ]);
            $notification = array(
                'message' => 'Service inserted Successsfully',
                'alert-type' => 'success'
            );
            return redirect()->route('all.service')->with($notification);
        }
    }
    public function EditService(string $id)
    {
        $service = Service::findOrfail($id);
        return view('backend.service.edit_service', compact('service'));
    }

    public function UpdateService(Request $request, string $id)
    {
        $request->validate([
            'service_name'  => 'required|string|max:100',
            'service_short' => 'nullable|string',
            'service_desc'  => 'nullable|string',
            'icon'          => 'nullable|string|max:100',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'service_name.required' => 'Service name is required.',
            'service_name.max'      => 'Service name cannot exceed 100 characters.',
            'image.image'   => 'Please upload a valid image.',
            'image.mimes'   => 'Only JPG, JPEG, PNG and WEBP images are allowed.',
            'image.max'    => 'Image size cannot exceed 2MB.',
        ]);
        $service = Service::findOrfail($id);

        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->decode($image);;
            $img->resize(688, 436)->save(public_path('upload/service/' . $name_gen));
            $save_url = 'upload/service/' . $name_gen;

            if (file_exists(public_path($service->image))) {

                @unlink(public_path($service->image));
            }

            $service->update([
                'service_name' => $request->service_name,
                'slug' => strtolower(str_replace(' ', '-', $request->service_name)),
                'service_short' => $request->service_short,
                'service_desc' => $request->service_desc,
                'icon' => $request->icon,
                'image' => $save_url,
            ]);
            $notification = array(
                'message' => 'Service Update with image Successsfully',
                'alert-type' => 'success'
            );
            return redirect()->route('all.service')->with($notification);
        } else {
            $service->update([
                'service_name' => $request->service_name,
                'slug' => strtolower(str_replace(' ', '-', $request->service_name)),
                'service_short' => $request->service_short,
                'service_desc' => $request->service_desc,
                'icon' => $request->icon,

            ]);
            $notification = array(
                'message' => 'Service Update without image Successsfully',
                'alert-type' => 'success'
            );
            return redirect()->route('all.service')->with($notification);
        }
    }

    public function DeleteService(string $id)
    {
        $item = Service::findOrFail($id);
        $img = $item->image;
        unlink($img);

        Service::findOrFail($id)->delete();
        $notification = array(
            'message' => 'Service Deleted Successsfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    } //end method
}
