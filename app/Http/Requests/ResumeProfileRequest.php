<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ResumeProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name'      => 'required|string|max:255',
            'last_name'       => 'required|string|max:255',
            'job_title'       => 'required|string|max:255',
            'email'           => 'required|email|max:255',
            'phone'           => 'nullable|string|max:20',
            'address'         => 'nullable|string',
            'zip_code'        => 'nullable|string|max:20',
            'city'            => 'nullable|string|max:255',
            'dob_day'         => 'nullable|integer',
            'dob_month'       => 'nullable|integer',
            'dob_year'        => 'nullable|integer',
            'place_of_birth'  => 'nullable|string|max:255',
            'driving_license' => 'nullable|string|max:255',
            'gender'          => 'nullable|string|max:50',
            'nationality'     => 'nullable|string|max:255',
            'marital_status'  => 'nullable|string|max:50',
            'linkedin'        => 'nullable|url|max:255',
            'website'         => 'nullable|url|max:255',
            'summary'         => 'nullable|string',
            'profile_image'   => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }
}
