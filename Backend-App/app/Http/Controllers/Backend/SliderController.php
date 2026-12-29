<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use Illuminate\Validation\Rules\Unique;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class SliderController extends Controller
{
    //Start Slider Api
    public function ApiAllSlider()
    {
        $slider = Slider::latest()->get();
        return $slider;
    } //End Method

    ///End Slider API
    public function AllSlider()
    {
        $slider = Slider::latest()->get();
        return view('backend.slider.all_slider', compact('slider'));
    } //End Method

    public function AddSlider()
    {
        return view('backend.slider.add_slider');
    }

    public function StoreSlider(Request $request)
    {

        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->decode($image);;
            $img->resize(1124, 759)->save(public_path('upload/slider/' . $name_gen));
            $save_url = 'upload/slider/' . $name_gen;

            Slider::create([
                'heading' => $request->heading,
                'description' => $request->description,
                'link' => $request->link,
                'image' => $save_url,
            ]);
            $notification = array(
                'message' => 'Slider inserted Successsfully',
                'alert-type' => 'success'
            );
            return redirect()->route('all.slider')->with($notification);
        }
    }

    //End Method

    public function EditSlider($id)
    {
        $slider = Slider::findOrFail($id);
        return view('backend.slider.edit_slider', compact('slider'));
    } //End Method

    public function UpdateSlider(Request $request)
    {

        $slider_id = $request->id;
        $slider = Slider::findOrFail($slider_id);
        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->decode($image);;
            $img->resize(1124, 759)->save(public_path('upload/slider/' . $name_gen));
            $save_url = 'upload/slider/' . $name_gen;

            if (file_exists(public_path($slider->image))) {

                @unlink(public_path($slider->image));
            }

            $slider->update([
                'heading' => $request->heading,
                'description' => $request->description,
                'link' => $request->link,
                'image' => $save_url,
            ]);
            $notification = array(
                'message' => 'Slider Updated with image Successsfully',
                'alert-type' => 'success'
            );
            return redirect()->route('all.slider')->with($notification);
        } else {
            $slider->update([
                'heading' => $request->heading,
                'description' => $request->description,
                'link' => $request->link,

            ]);
            $notification = array(
                'message' => 'Slider Updated with out image Successsfully',
                'alert-type' => 'success'
            );
            return redirect()->route('all.slider')->with($notification);
        }
    } //End Method

    public function DeleteSlider($id)
    {
        $item = Slider::findOrFail($id);
        $img = $item->image;
        unlink($img);

        Slider::findOrFail($id)->delete();
        $notification = array(
            'message' => 'Slider Deleted Successsfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    } //end method
}
