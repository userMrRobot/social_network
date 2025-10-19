<?php

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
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
            'title' => 'required|string|',
            'content' => 'required|string',
            'image_id' => 'nullable|int|exists:post_images,id',

        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Поле обязательно к заполнению',
            'title.string' => 'Формат поля -> строка',
            'content.required' => 'Поле обязательно к заполнению',
            'content.string' => 'Формат поля -> строка',

        ];
    }


}
