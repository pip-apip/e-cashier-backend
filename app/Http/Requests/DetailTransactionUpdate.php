<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Constracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Helpers\Response;

class DetailTransactionUpdate extends FormRequest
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
            'transaction_id' => 'sometimes|string|exists:transactions,id',
            'menu_id' => 'sometimes|integer|exists:menus,id',
            'quantity' => 'sometimes|numeric|min:1',
            'total_price' => 'sometimes|numeric|min:1',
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
            'transaction_id.string' => 'The transaction_id must be a string.',
            'transaction_id.exists' => 'The selected transaction_id is invalid.',
            'menu_id.integer' => 'The menus_id must be an integer.',
            'menu_id.exists' => 'The selected menus_id is invalid.',
            'quantity.numeric' => 'The quantity must be a number.',
            'quantity.min' => 'The quantity must be at least 1.',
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
        $data = [];

        if($this->has('transaction_id')) {
            $data['transaction_id'] = trim($this->input('transaction_id'));
        }

        if($this->has('menu_id')) {
            $data['menu_id'] = $this->input('menu_id');
        }

        if($this->has('quantity')) {
            $data['quantity'] = $this->input('quantity');
        }

        if($this->has('total_price')) {
            $data['total_price'] = $this->input('total_price');
        }

        if($this->has('notes')) {
            $data['notes'] = trim($this->input('notes'));
        }

        $this->merge($data);
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function failedValidation(Validator $validator)
    {
        throw new ValidationException($validator, Response::handler(
            422,
            'Failed to Update Detail Transaction',
            [],
            $validator->errors()
        ));
    }
}
