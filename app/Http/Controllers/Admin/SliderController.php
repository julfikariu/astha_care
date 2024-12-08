<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class SliderController extends Controller
{
    public function index()
    {
        $data['sliders'] = Slider::query()->get();
        return view('admin.pages.slider.index',$data);
    }


    public function create()
    {

    }

    public function store(Request $request)
    {

        $img = $request->file('image');
        $allowedExts = array('jpg', 'png', 'jpeg','JPG');

        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'btn_text' => ['required'],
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
            'btn_text.required' => 'This field is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            $errmsgs = $validator->getMessageBag()->add('error', 'true');
            return response()->json($validator->errors());
        }


        $input['title'] = $request->title;
        $input['btn_text'] = $request->btn_text;

        if ($request->hasFile('image')) {

            $path = public_path() . '/uploads/sliders/';
            $filename = uniqid() .'.'. $img->getClientOriginalExtension();
            $img->move($path, $filename);
            $input['image']  = $filename;
        }
        $new_user = new Slider();
        $new_user->create($input);

        Session::flash('success', 'Slider created Successfully!');
        return "success";
    }

    public function edit(Slider $slider){
        return view('admin.pages.slider.edit',compact('slider'));
    }

    public function update(Request $request,$id)
    {

        $img = $request->file('image');
        $allowedExts = array('jpg', 'png', 'jpeg','JPG');

        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'btn_text' => ['required'],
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

        $input['title'] = $request->title;
        $input['btn_text'] = $request->btn_text;

        $slider = Slider::find($id);
        if ($request->hasFile('image')) {
            $path = public_path() . '/uploads/sliders/';

            // For remove old file
            if ($slider->image != '' && $slider->image != null) {
                $file_old = $path . $slider->image;
                @unlink($file_old);
            }

            $filename = uniqid() .'.'. $img->getClientOriginalExtension();
            $img->move($path, $filename);
            $input['image'] = $filename;
        }
        //dd($input);
        $slider->update($input);

        Session::flash('success', 'Slider updated Successfully!');
        return 'success';
    }


    public function destroy($id)
    {
        $slider = Slider::find($id);
        $path = public_path() . '/uploads/sliders/';

        // For remove old file
        if ($slider->image != '' && $slider->image != null) {
            $file_old = $path . $slider->image;
            @unlink($file_old);
        }

        $slider->delete();

        Session::flash('success', 'Slider deleted successfully!');
        return redirect()->route('admin.slider.index');
    }
}
