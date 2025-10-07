<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Helpers\Response;

class MenusUpdate extends FormRequest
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
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|nullable|string|max:500',
            'price' => 'sometimes|nullable|numeric|min:0',
            'category_id' => 'sometimes|nullable|integer|exists:category_menus,id',
            'image' => 'sometimes|nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'is_available' => 'sometimes|nullable|boolean',
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.string' => 'The name must be a string.',
            'name.max' => 'The name may not be greater than 255 characters.',
            'name.unique' => 'The name has already been taken.',
            'description.string' => 'The description must be a string.',
            'description.max' => 'The description may not be greater than 500 characters.',
            'price.numeric' => 'The price must be a number.',
            'price.min' => 'The price must be at least 0.',
            'category_id.integer' => 'The category ID must be an integer.',
            'category_id.exists' => 'The selected category does not exist.',
            'image.image' => 'The image must be an image file.',
            'image.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif, svg.',
            'image.max' => 'The image may not be greater than 2048 kilobytes.',
            'is_available.boolean' => 'The availability status must be true or false.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $data = [];

        if ($this->has('name')) {
            $data['name'] = trim($this->input('name'));
        }

        if ($this->has('description')) {
            $data['description'] = trim($this->input('description'));
        }

        if ($this->has('price')) {
            $data['price'] = trim($this->input('price'));
        }

        if ($this->has('category_id')) {
            $data['category_id'] = trim($this->input('category_id'));
        }

        if ($this->hasFile('image')) {
            $data['image'] = $this->file('image');
        }

        if ($this->has('is_available')) {
            $data['is_available'] = filter_var($this->input('is_available'), FILTER_VALIDATE_BOOLEAN);
        }

        $this->merge($data);
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new ValidationException($validator, Response::handler(
            422,
            'Failed to Update Menu',
            [],
            $validator->errors()
        ));
    }
}
