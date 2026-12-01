<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Same as creating a user, except the username may stay the same, plus an
     * optional profile picture: an image (JPG, PNG or WebP) no larger than 2 MB.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'username' => [
                'required', 'string', 'min:3', 'max:50', 'alpha_dash',
                Rule::unique('users', 'username')->ignore($this->route('user')),
            ],
            'full_name' => ['required', 'string', 'max:100'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'username.unique' => 'That username is already taken. Choose another one.',
            'username.alpha_dash' => 'The username may only contain letters, numbers, dashes and underscores.',
            'avatar.image' => 'The profile picture must be an image.',
            'avatar.mimes' => 'The profile picture must be a JPG, PNG or WebP image.',
            'avatar.max' => 'The profile picture must not be larger than 2 MB.',
            'avatar.uploaded' => 'The profile picture could not be uploaded. Make sure it is no larger than 2 MB.',
        ];
    }
}
