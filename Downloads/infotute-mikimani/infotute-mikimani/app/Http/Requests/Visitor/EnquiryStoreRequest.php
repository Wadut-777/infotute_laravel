<?php

namespace App\Http\Requests\Visitor;
use Illuminate\Foundation\Http\FormRequest;

class EnquiryStoreRequest extends FormRequest{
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
        return [
            'name'          =>  'required',
            'contact_no'    =>  'required',
            'email'         =>  'required',
            'address'       =>  'required',
            'description'   =>  'required',
            'date'          =>  'required',
            'source'        =>  'required',
        ];
    }
    /**
     * Custom message for validation
     *
     * @return array
     */
    public function messages()
    {
        return [
            'name.required'         => 'Name is required !!',
            'contact_no.required'   => 'Contact Number is required!',
            'email.required'        => 'Email is required!',
            'address.required'      => 'Address is required!',
            'description.required'  => 'Description is required!',
            'date.required'         => 'Date is required!',
            'source.required'       => 'Source is required!',
        ];
    }
}
