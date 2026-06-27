<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCredentialRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'hosting_email'    => 'nullable|email|max:255',
            'hosting_password' => 'nullable|string|max:255',
            'db_name'          => 'nullable|string|max:255',
            'db_username'      => 'nullable|string|max:255',
            'db_password'      => 'nullable|string|max:255',
            'website_url'      => 'nullable|string|max:255',
            'login_url'        => 'nullable|string|max:255',
            'website_email'    => 'nullable|email|max:255',
            'website_password' => 'nullable|string|max:255',
        ];
    }
}
