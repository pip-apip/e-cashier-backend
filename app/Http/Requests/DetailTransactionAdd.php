<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Helpers\Response;

class DetailTransactionAdd extends FormRequest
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
            'transaction_id' => 'required|string',
            'menu_id' => 'required|integer|exists:menus,id',
            'quantity' => 'required|numeric|min:1',
            'total_price' => 'required|numeric|min:1',
            'notes' => 'sometimes|nullable|string|max:500',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'transaction_id.required' => 'The transaction_id field is required.',
            'transaction_id.string' => 'The transaction_id must be a string.',
            // 'transaction_id.exists' => 'The selected transaction_id is invalid.',
            'menu_id.required' => 'The menus_id field is required.',
            'menu_id.integer' => 'The menus_id must be an integer.',
            'menu_id.exists' => 'The selected menus_id is invalid.',
            'quantity.required' => 'The quantity field is required.',
            'quantity.numeric' => 'The quantity must be a number.',
            'quantity.min' => 'The quantity must be at least 1.',
            'total_price.required' => 'The total_price field is required.',
            'total_price.numeric' => 'The total_price must be a number.',
            'total_price.min' => 'The total_price must be at least 1.',
            'notes.max' => 'The notes may not be greater than 500 characters.',
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    public function prepareForValidation(): void
    {
        $this->merge([
            'transaction_id' => trim($this->transaction_id),
            'menuz_id' => $this->menus_id,
            'quantity' => $this->quantity,
            'total_price' => $this->total_price,
            'notes' => trim($this->notes),
        ]);
    }


    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new ValidationException($validator, Response::handler(
            422,
            'Failed to Create Detail Transaction',
            [],
            $validator->errors()
        ));
    }
}
