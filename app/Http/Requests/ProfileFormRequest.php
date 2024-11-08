<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }


    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation()
    {
        // Remove any leading '@' symbol from the bds_username
        if ($this->has('bds_username')) {
            $this->merge([
                'bds_username' => ltrim($this->input('bds_username'), '@'),
            ]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        return [
            'name' => 'required|string|max:50',
            'email' => 'sometimes|email|unique:users,email,' . auth()->id(),
            'pfp' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'bds_username' => [
                'nullable',
                'string',
                'max:50',
                'min:3',

                'regex:/^@?[a-zA-Z0-9_]+$/',
                Rule::unique('users', 'bds_username')->ignore(auth()->id()),
                Rule::notIn([
                    'jovialcore',
                    'jovial',
                    'builderstreak',
                    'bds',
               
                ]),
            ],

            'bio' => 'nullable|string|max:500'
            //
        ];
    }

    public  function messages(): array
    {
        return  [
            'bds_username.not_in' => 'The username has been taken'
        ];
    }
}
