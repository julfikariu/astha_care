<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class GeneralSettingController extends Controller
{
    public function index()
    {
        $data['setting'] = Setting::query()->first();
        return view('admin.pages.setting.edit',$data);
    }

    public function update(Request $request,$id)
    {
        $img = $request->file('logo');
        $allowedExts = array('jpg', 'png', 'jpeg','JPG');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'logo' => [
                function ($attribute, $value, $fail) use ($img, $allowedExts) {
                    if (!empty($img)) {
                        $ext = $img->getClientOriginalExtension();
                        if (!in_array($ext, $allowedExts)) {
                            return $fail("Only png, jpg, jpeg file is allowed");
                        }
                    }
                },
            ],
            'about_us' => ['required'],
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errmsgs = $validator->getMessageBag()->add('error', 'true');
            return response()->json($validator->errors());
        }

        $input['name'] = $request->name;
        $input['about_us'] = $request->about_us;

        $setting = Setting::find($id);
        if ($request->hasFile('logo')) {
            $path = public_path();

            // For remove old file
            if ($setting->logo != '' && $setting->logo != null) {
                $file_old = $path . $setting->logo;
                @unlink($file_old);
            }

            $filename = 'logo.'. $img->getClientOriginalExtension();
            $img->move($path, $filename);
            $input['logo'] = $filename;
        }

        $setting->update($input);

        Session::flash('success', 'Setting updated Successfully!');
        return 'success';
    }



}
