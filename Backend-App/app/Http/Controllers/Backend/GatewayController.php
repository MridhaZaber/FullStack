<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Gatewayone;
use App\Models\GatewayTwo;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class GatewayController extends Controller
{
    
//Start Gatewauone api///

public function ApiGatewayOne()
    {
        $getone = Gatewayone::find(1);
        return $getone;
    }

//End Gatewayone api///
    
//Start Gatewaytwo api///

public function ApiGatewayTwo()
    {
        $gettwo = GatewayTwo::find(1);
        return $gettwo;
    }

//End Gatewauone api///





public function GatewayOne()
    {
        $getone = Gatewayone::find(1);
        return view('backend.gateway.gateway_one', compact('getone'));
    }

    public function GatewayOneUpdate(Request $request)
    {

        $gateway_id = $request->id;
        $gateway = Gatewayone::findOrFail($gateway_id);
        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->decode($image);;
            $img->resize(960, 679)->save(public_path('upload/gatewayone/' . $name_gen));
            $save_url = 'upload/gatewayone/' . $name_gen;

            if (file_exists(public_path($gateway->image))) {

                @unlink(public_path($gateway->image));
            }

            $gateway->update([
                'title' => $request->title,
                'phone' => $request->phone,
                'description' => $request->description,

                'image' => $save_url,
            ]);
            $notification = array(
                'message' => 'Gateway One Updated with image Successsfully',
                'alert-type' => 'success'
            );
            return redirect()->route('gateway.one')->with($notification);
        } else {
            $gateway->update([
                'title' => $request->title,
                'phone' => $request->phone,
                'description' => $request->description,


            ]);
            $notification = array(
                'message' => 'Gateway One Updated with out image Successsfully',
                'alert-type' => 'success'
            );
            return redirect()->route('gateway.one')->with($notification);
        }
    } //End Method

    public function GatewayTwo()
    {
        $gettwo = GatewayTwo::find(1);
        return view('backend.gateway.gateway_two', compact('gettwo'));
    }
    public function GatewayTwoUpdate(Request $request)
    {

        $gateway_id = $request->id;
        $gateway = GatewayTwo::findOrFail($gateway_id);
        if ($request->file('image')) {
            $image = $request->file('image');
            $manager = new ImageManager(new Driver());
            $name_gen = hexdec(uniqid()) . '.' . $image->getClientOriginalExtension();
            $img = $manager->decode($image);;
            $img->resize(960, 679)->save(public_path('upload/gatewaytwo/' . $name_gen));
            $save_url = 'upload/gatewaytwo/' . $name_gen;

            if (file_exists(public_path($gateway->image))) {

                @unlink(public_path($gateway->image));
            }

            $gateway->update([
                'title' => $request->title,
                'project' => $request->project,
                'description' => $request->description,
                'review' => $request->review,
                'exprience' => $request->exprience,

                'image' => $save_url,
            ]);
            $notification = array(
                'message' => 'Gateway Two Updated with image Successsfully',
                'alert-type' => 'success'
            );
            return redirect()->route('gateway.two')->with($notification);
        } else {
            $gateway->update([
                'title' => $request->title,
                'project' => $request->project,
                'description' => $request->description,
                'review' => $request->review,
                'exprience' => $request->exprience,


            ]);
            $notification = array(
                'message' => 'Gateway Two Updated with out image Successsfully',
                'alert-type' => 'success'
            );
            return redirect()->route('gateway.two')->with($notification);
        }
    } //End Method
}
