<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class SettingController extends Controller
{


    //Site Setting api start
    public function ApiSiteSetting()
    {
        $siteSetting = SiteSetting::find(1);
        return $siteSetting;
    }

    //Site setting api end
    public function SiteSetting()
    {
        $site = SiteSetting::find(1);
        return view('backend.setting.site_setting', compact('site'));
    }

    //End Method
    public function UpdateSiteSetting(Request $request)
    {

        $setting_id = $request->id;
        $setting = SiteSetting::findOrFail($setting_id);
        $setting->update([
            'email' => $request->email,
            'phone' => $request->phone,
            'facebook' => $request->facebook,
            'youtube' => $request->youtube,
            'footer_message' => $request->footer_message,
            'address' => $request->address,


        ]);
        $notification = array(
            'message' => 'Setting  Updated  Successsfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }
}
