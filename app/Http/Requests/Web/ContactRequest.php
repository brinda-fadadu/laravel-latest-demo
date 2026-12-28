<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|max:100',
            'email' => 'required|email',
            'message' => 'required|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => translate('name is required'),
            'name.max' => translate('name must be less than 100 characters'),
            'email.required' => translate('email is required'),
            'email.email' => translate('email must be a valid email address'),
            'message.required' => translate('message is required'),
            'message.max' => translate('message must be less than 2000 characters'),
        ];
    }
}
