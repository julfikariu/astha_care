<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class ContactController extends Controller
{
    public function index()
    {
        $data['contacts'] = Contact::query()->orderBy('created_at', 'DESC')->get();
        return view('admin.pages.contact.index',$data);
    }


    public function create()
    {

    }

    public function store(Request $request)
    {

    }

    public function edit(Slider $slider){
        return view('admin.pages.slider.edit',compact('slider'));
    }

    public function update(Request $request,$id)
    {

    }


    public function destroy($id)
    {
        $child = Contact::find($id);
        $child->delete();

        Session::flash('success', 'Contact deleted successfully!');
        return redirect()->route('admin.contact.index');
    }
}
