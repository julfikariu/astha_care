<?php

namespace App\Http\Requests\Frontend;

use Illuminate\Foundation\Http\FormRequest;

class ContactStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = [
            'name' => [
                'required',
            ],
            'email' => [
                'required',
            ],
//            'phone' => [
//                'required',
//            ],
//            'subject' => [
//                'required',
//            ],
            'message' => [
                'required',
            ],
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'name' => 'This field is required.',
            'email' => 'This field is required.',
            'phone' => 'This field is required.',
            'subject' => 'This field is required.',
            'message' => 'This field is required.',
        ];
    }
}
