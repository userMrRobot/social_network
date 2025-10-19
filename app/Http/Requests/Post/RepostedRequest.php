<?php

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;

class RepostedRequest extends FormRequest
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
            'title' => 'required|string',
            'content' => 'required|string',

        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Поле обязательно к заполнению',
            'title.string' => 'Поле должно быть строкой',
            'content.required' => 'Поле обязательно к заполнению',
            'content.string' => 'Поле должно быть строкой',
        ];
    }
}
