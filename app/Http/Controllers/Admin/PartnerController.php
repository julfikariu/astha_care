<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class PartnerController extends Controller
{
    public function index()
    {
        $data['partners'] = Partner::query()->get();
        return view('admin.pages.partner.index',$data);
    }


    public function create()
    {

    }

    public function store(Request $request)
    {
        $img = $request->file('image');
        $allowedExts = array('jpg', 'png', 'jpeg','JPG');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'image' => [
                function ($attribute, $value, $fail) use ($img, $allowedExts) {
                    if (!empty($img)) {
                        $ext = $img->getClientOriginalExtension();
                        if (!in_array($ext, $allowedExts)) {
                            return $fail("Only png, jpg, jpeg file is allowed");
                        }
                    }
                },
                'required'
            ],

        ];

        $messages = [
            'name.required' => 'This field is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            $errmsgs = $validator->getMessageBag()->add('error', 'true');
            return response()->json($validator->errors());
        }


        $input['name'] = $request->name;

        if ($request->hasFile('image')) {
            $path = public_path() . '/uploads/partners/';
            $filename = uniqid() .'.'. $img->getClientOriginalExtension();
            $img->move($path, $filename);
            $input['image']  = $filename;
        }
        $new_user = new Partner();
        $new_user->create($input);

        Session::flash('success', 'Partner created Successfully!');
        return "success";
    }

    public function edit(Partner $partner){
        return view('admin.pages.partner.edit',compact('partner'));
    }

    public function update(Request $request,$id)
    {
        $img = $request->file('image');
        $allowedExts = array('jpg', 'png', 'jpeg','JPG');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'image' => [
                function ($attribute, $value, $fail) use ($img, $allowedExts) {
                    if (!empty($img)) {
                        $ext = $img->getClientOriginalExtension();
                        if (!in_array($ext, $allowedExts)) {
                            return $fail("Only png, jpg, jpeg file is allowed");
                        }
                    }
                },
            ],
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errmsgs = $validator->getMessageBag()->add('error', 'true');
            return response()->json($validator->errors());
        }

        $input['name'] = $request->name;

        $partner = Partner::find($id);
        if ($request->hasFile('image')) {
            $path = public_path() . '/uploads/partners/';

            // For remove old file
            if ($partner->image != '' && $partner->image != null) {
                $file_old = $path . $partner->image;
                @unlink($file_old);
            }

            $filename = uniqid() .'.'. $img->getClientOriginalExtension();
            $img->move($path, $filename);
            $input['image'] = $filename;
        }

        $partner->update($input);

        Session::flash('success', 'Partner updated Successfully!');
        return 'success';
    }


    public function destroy($id)
    {
        $partner = Partner::find($id);
        $path = public_path() . '/uploads/partners/';

        // For remove old file
        if ($partner->image != '' && $partner->image != null) {
            $file_old = $path . $partner->image;
            @unlink($file_old);
        }

        $partner->delete();

        Session::flash('success', 'Partner deleted successfully!');
        return redirect()->route('admin.partner.index');
    }
}
