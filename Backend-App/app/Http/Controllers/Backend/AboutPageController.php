<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\AboutPage;
use App\Models\ContactPage;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class AboutPageController extends Controller
{


    //Star aboutpage api
    public function ApiAboutPage()
    {
        $about = AboutPage::find(1);
        return $about ;
    }

    //end aboutpage api

    public function AboutPage()
    {
        $about = AboutPage::find(1);
        return view('backend.about.about_us', compact('about'));
    }
    public function AboutPageUpdate(Request $request)
    {

        $about_id = $request->id;
        $about = AboutPage::findOrFail($about_id);
        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->decode($image);;
            $img->resize(960, 679)->save(public_path('upload/aboutpage/' . $name_gen));
            $save_url = 'upload/aboutpage/' . $name_gen;

            if (file_exists(public_path($about->image))) {

                @unlink(public_path($about->image));
            }

            $about->update([
                'title' => $request->title,
                'phone' => $request->phone,
                'description' => $request->description,
                'setup_growth' => $request->setup_growth,
                'problem_solving' => $request->problem_solving,
                'passive_income' => $request->passive_income,
                'goal_achiver' => $request->goal_achiver,
                'image' => $save_url,
            ]);
            $notification = array(
                'message' => 'About Page  Updated with image Successsfully',
                'alert-type' => 'success'
            );
            return redirect()->route('about.page')->with($notification);
        } else {
            $about->update([
                'title' => $request->title,
                'phone' => $request->phone,
                'description' => $request->description,
                'setup_growth' => $request->setup_growth,
                'problem_solving' => $request->problem_solving,
                'passive_income' => $request->passive_income,
                'goal_achiver' => $request->goal_achiver,


            ]);
            $notification = array(
                'message' => 'About Page Updated with out image Successsfully',
                'alert-type' => 'success'
            );
            return redirect()->route('about.page.')->with($notification);
        }
    } //End Method

    ////////// Contact us page Method /////////

    public function ContactMessage()
    {
        $contact = ContactPage::latest()->get();
        return view('backend.contact.all_contact', compact('contact'));
    }
}
