<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\ContactStoreRequest;
use App\Models\Contact;
use App\Models\Photo;
use App\Models\Slider;
use Illuminate\Support\Arr;

class FrontendController extends Controller
{

    public function index(){
        $photos = Photo::orderBy("created_at","desc")->get();
        return view('frontend.home',compact('photos'));
    }

    public function contact(){
        return view('frontend.pages.contact');
    }

    public function contactStore(ContactStoreRequest $contactStoreRequest){

        $values = Arr::only($contactStoreRequest->toArray(), [
            'name',
//            'phone',
            'email',
//            'subject',
            'message',
        ]);

        $contact = new Contact();

        foreach ($values as $column => $value) {
            $contact->$column = $value;
        }

        $contact->save();

        return redirect()->route('home')->with('success','You message has been sent successfully.');
    }

    public function service(){
        return view('frontend.pages.service');
    }
    public function solutions(){
        return view('frontend.pages.solution');
    }

    public function about(){
        return view('frontend.pages.about');
    }

    public function store(){
        return view('frontend.pages.store');
    }

    public function cart(){
        return view('frontend.pages.cart');
    }
    public function checkout(){
        return view('frontend.pages.checkout');
    }
    public function detailsEcommerce(){
        return view('frontend.pages.ecommerce_details');
    }

    public function detailsClinicManagement(){
        return view('frontend.pages.clinic_management_details');
    }

    public function detailsInventoryManagement(){
        return view('frontend.pages.inventory_management_details');
    }

    public function detailsRestaurantManagement(){
        return view('frontend.pages.restaurant_management_details');
    }

    public function detailsCourierManagement(){
        return view('frontend.pages.courier_management_details');
    }
}
