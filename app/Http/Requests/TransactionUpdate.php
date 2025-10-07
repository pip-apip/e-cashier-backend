<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Helpers\Response;

class TransactionUpdate extends FormRequest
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
            'id_transaction' => 'string|sometimes|unique:transactions,id_transaction',
            'no_order' => 'string|sometimes',
            'number_table' => 'numeric|sometimes',
            'user_id' => 'numeric|sometimes|exists:users,id',
            'name' => 'string|sometimes',
            'total_price' => 'numeric|sometimes|min:1',
            'status' => 'string|sometimes',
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
            'id_transaction.string' => 'The id_transaction must be a string.',
            'id_transaction.unique' => 'The id_transaction has already been taken.',
            'no_order.string' => 'The no_order must be a string.',
            'number_table.numeric' => 'The number_table must be a number.',
            'user_id.integer' => 'The user_id must be an integer.',
            'user_id.exists' => 'The selected user_id is invalid.',
            'name.string' => 'The name must be a string.',
            'total_price.integer' => 'The total_price must be an integer.',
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
        $data = [];

        if($this->has('id_transaction')) {
            $data['id_transaction'] = trim($this->input('id_transaction'));
        }

        if($this->has('no_order')) {
            $data['no_order'] = trim($this->input('no_order'));
        }

        if($this->has('number_table')) {
            $data['number_table'] = $this->input('number_table') ? intval($this->input('number_table')) : null;
        }

        if($this->has('user_id')) {
            $data['user_id'] = $this->input('user_id');
        }

        if($this->has('name')) {
            $data['name'] = trim($this->input('name'));
        }

        if($this->has('total_price')) {
            $data['total_price'] = $this->input('total_price');
        }

        if($this->has('status')) {
            $data['status'] = trim($this->input('status'));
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
    protected function failedValidation(Validator $validator): void
    {
        throw new ValidationException($validator, Response::handler(
            422,
            'Failed to Update Transaction',
            [],
            $validator->errors()
        ));
    }
}
