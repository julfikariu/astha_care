<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class PhotoController extends Controller
{
    public function index()
    {
        $data['photos'] = Photo::query()->get();
        return view('admin.pages.photo.index',$data);
    }


    public function create()
    {

    }

    public function store(Request $request)
    {
        $img = $request->file('image');
        $allowedExts = array('jpg', 'png', 'jpeg','JPG');

        $rules = [
            'name' => ['nullable', 'string', 'max:255'],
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
            'image.required' => 'The Photo field is required.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);
        if ($validator->fails()) {
            $errmsgs = $validator->getMessageBag()->add('error', 'true');
            return response()->json($validator->errors());
        }

        $input['name'] = $request->name;

        if ($request->hasFile('image')) {

            $path = public_path() . '/uploads/photos/';
            $filename = uniqid() .'.'. $img->getClientOriginalExtension();
            $img->move($path, $filename);
            $input['image']  = $filename;
        }
        $new_user = new Photo();
        $new_user->create($input);

        Session::flash('success', 'Photo created Successfully!');
        return "success";
    }

    public function edit(Photo $photo){
        return view('admin.pages.photo.edit',compact('photo'));
    }

    public function update(Request $request,$id)
    {

        $img = $request->file('image');
        $allowedExts = array('jpg', 'png', 'jpeg','JPG');

        $rules = [
            'name' => ['nullable', 'string', 'max:255'],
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

        $photo = Photo::find($id);
        if ($request->hasFile('image')) {
            $path = public_path() . '/uploads/photos/';

            // For remove old file
            if ($photo->image != '' && $photo->image != null) {
                $file_old = $path . $photo->image;
                @unlink($file_old);
            }

            $filename = uniqid() .'.'. $img->getClientOriginalExtension();
            $img->move($path, $filename);
            $input['image'] = $filename;
        }
        //dd($input);
        $photo->update($input);

        Session::flash('success', 'Photo updated Successfully!');
        return 'success';
    }


    public function destroy($id)
    {
        $photo = Photo::find($id);
        $path = public_path() . '/uploads/photos/';

        // For remove old file
        if ($photo->image != '' && $photo->image != null) {
            $file_old = $path . $photo->image;
            @unlink($file_old);
        }

        $photo->delete();

        Session::flash('success', 'Photo deleted successfully!');
        return redirect()->route('admin.photo.index');
    }
}
