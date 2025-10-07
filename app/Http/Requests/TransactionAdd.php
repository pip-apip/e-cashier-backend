<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Helpers\Response;

class TransactionAdd extends FormRequest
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
            'id_transaction' => 'string|required|unique:transactions,id_transaction',
            'no_order' => 'string|required',
            'number_table' => 'numeric|nullable',
            'user_id' => 'numeric|nullable|exists:users,id',
            'name' => 'string|required',
            'total_price' => 'numeric|required|min:1',
            'status' => 'string|required',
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
            'id_transaction.required' => 'The id_transaction field is required.',
            'id_transaction.string' => 'The id_transaction must be a string.',
            'id_transaction.unique' => 'The id_transaction has already been taken.',
            'no_order.required' => 'The no_order field is required.',
            'no_order.string' => 'The no_order must be a string.',
            'number_table.numeric' => 'The number_table must be a number.',
            'user_id.integer' => 'The user_id must be an integer.',
            'user_id.exists' => 'The selected user_id is invalid.',
            'name.required' => 'The name field is required.',
            'name.string' => 'The name must be a string.',
            'total_price.required' => 'The total_price field is required.',
            'total_price.decimal' => 'The total_price must be a decimal.',
            'status.required' => 'The status field is required.',
            'status.string' => 'The status must be a string.',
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
            'id_transaction' => trim($this->id_transaction),
            'no_order' => trim($this->no_order),
            'number_table' => $this->number_table ? intval($this->number_table) : null,
            'user_id' => $this->user_id,
            'name' => trim($this->name),
            'total_price' => $this->total_price,
            'status' => trim($this->status),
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
    public function failedValidation(Validator $validator): void
    {
        throw new ValidationException($validator, Response::handler(
            422,
            'Failed to Create Transaction',
            [],
            $validator->errors()
        ));
    }
}
