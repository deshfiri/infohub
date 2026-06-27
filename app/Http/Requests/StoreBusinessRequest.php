<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBusinessRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'client_name'      => 'required|string|max:255',
            'country'          => 'nullable|string|max:100',
            'whatsapp_number'  => 'nullable|string|max:30',
            'dfid_number'      => 'nullable|string|max:50|unique:businesses,dfid_number',
            'serial'           => 'nullable|string|max:50',
            'business_name'    => 'nullable|string|max:255',
            'business_website' => 'nullable|string|max:255',
            'payment'          => 'nullable|string|max:50',
            'category'         => 'nullable|string|max:100',
            'note'             => 'nullable|string',
            'joining_date'     => 'nullable|date',
        ];
    }
}
