<?php

namespace App\Http\Requests;

use App\Models\RegistrationToken;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class RegisterUserRequest extends FormRequest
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
            'registration_token' => [
                'required',
                'string',
                'size:8',
                'exists:registration_tokens,token',
            ],
            'company_name' => [
                'required',
                'string',
                'max:255',
            ],
            'surname' => [
                'required',
                'string',
                'max:255',
            ],
            'othernames' => [
                'required',
                'string',
                'max:255',
            ],
            'phone' => [
                'required',
                'string',
                'max:20',
                'unique:users,phone',
                'regex:/^[0-9+\-\(\)\s]+$/',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ];
    }



    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'registration_token.required' => 'Registration token is required.',
            'registration_token.size' => 'Registration token must be exactly 8 characters.',
            'registration_token.exists' => 'Invalid registration token.',
            'company_name.required' => 'Company name is required.',
            'surname.required' => 'Surname is required.',
            'othernames.required' => 'Other names are required.',
            'phone.required' => 'Phone number is required.',
            'phone.unique' => 'This phone number is already registered.',
            'phone.regex' => 'Please enter a valid phone number.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
    }


    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            if ($this->has('registration_token')) {
                $token = RegistrationToken::where('token', $this->registration_token)->first();

                if ($token && !$token->isUnused()) {
                    $validator->errors()->add(
                        'registration_token',
                        'This registration token has already been used.'
                    );
                }
            }
        });
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'registration_token' => 'registration token',
            'company_name' => 'company name',
            'othernames' => 'other names',
        ];
    }
}
