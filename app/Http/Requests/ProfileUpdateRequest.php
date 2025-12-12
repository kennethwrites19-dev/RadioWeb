<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    // 1. ADD THIS METHOD
    public function authorize(): bool
    {
        // Must return true to allow the request to proceed.
        return true; 
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            
            // These fields are correctly defined in the rules
            'course_year' => ['nullable', 'string', 'max:255'],
            'favorites' => ['nullable', 'string'],
        ];
    }
}