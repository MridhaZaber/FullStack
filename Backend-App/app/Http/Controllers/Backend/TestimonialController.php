<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{

    /// Start Api Testimonial//

    public function ApiTestimonial()
    {

        $testi = Testimonial::latest()->get();
        return  $testi;
    }


    //End Api Testimonial//
    public function AllTestimonial()
    {

        $testi = Testimonial::latest()->get();
        return view('backend.testimonial.all_testimonial', compact('testi'));
    }

    public function AddTestimonial()
    {
        return view('backend.testimonial.add_testimonial');
    }

    public function StoreTestimonial(Request $request)
    {


        Testimonial::create([
            'name' => $request->name,
            'position' => $request->position,
            'message' => $request->message,

        ]);
        $notification = array(
            'message' => 'Testimonial inserted Successsfully',
            'alert-type' => 'success'
        );
        return redirect()->route('all.testimonial')->with($notification);
    }

    public function EditTestimonial(string $id)
    {
        $testi = Testimonial::findOrfail($id);
        return view('backend.testimonial.edit_testimonial', compact('testi'));
    }

    public function UpdateTestimonial(Request $request, string $id)
    {
        $testi = Testimonial::findOrFail($id);
        $testi->update([
            'name' => $request->name,
            'position' => $request->position,
            'message' => $request->message,

        ]);
        $notification = array(
            'message' => 'Testimonial Updated Successsfully',
            'alert-type' => 'success'
        );
        return redirect()->route('all.testimonial')->with($notification);
    }

    public function DeleteTestimonial(string $id)
    {
        $testi = Testimonial::findOrFail($id);
        Testimonial::findOrFail($id)->delete();
        $notification = array(
            'message' => 'Testimonial Deleted Successsfully',
            'alert-type' => 'success'
        );
        return redirect()->route('all.testimonial')->with($notification);
    }
}
