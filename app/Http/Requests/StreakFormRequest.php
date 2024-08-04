<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StreakFormRequest extends FormRequest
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

            'streak_name' => 'required|string|max:24',
            'sm' => 'string|required',
            'duration' => 'date|required',
            'desc' => 'sometimes|string|max:400'
            //
        ];
    }
}
