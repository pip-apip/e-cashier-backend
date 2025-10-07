<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;
use App\Helpers\Response;

class LayoutsTablesAdd extends FormRequest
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
            'user_id' => 'required|integer',
            'total_floor' => 'required|integer|min:1',
            'total_table' => 'required|integer|min:1',
            'grid_x' => 'required|integer|min:1',
            'grid_y' => 'required|integer|min:1',
            'grid_index' => 'required|array',
            'additional_layouts' => 'required|array',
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
            'user_id.required' => 'The user_id field is required.',
            'user_id.integer' => 'The user_id must be an integer.',
            'total_floor.required' => 'The total_floor field is required.',
            'total_floor.integer' => 'The total_floor must be an integer.',
            'total_floor.min' => 'The total_floor must be at least 1.',
            'total_table.required' => 'The total_table field is required.',
            'total_table.integer' => 'The total_table must be an integer.',
            'total_table.min' => 'The total_table must be at least 1.',
            'grid_x.required' => 'The grid_x field is required.',
            'grid_x.integer' => 'The grid_x must be an integer.',
            'grid_x.min' => 'The grid_x must be at least 1.',
            'grid_y.required' => 'The grid_y field is required.',
            'grid_y.integer' => 'The grid_y must be an integer.',
            'grid_y.min' => 'The grid_y must be at least 1.',
            'grid_index.required' => 'The grid_index field is required.',
            'grid_index.array' => 'The grid_index must be an array.',
            'additional_layouts.required' => 'The additional_layouts field is required.',
            'additional_layouts.array' => 'The additional_layouts must be an array.'
        ];
    }

    public function prepareForValidation()
    {
        $this->merge([
            'user_id' => $this->input('user_id'),
            'total_floor' => $this->input('total_floor'),
            'total_table' => $this->input('total_table'),
            'grid_x' => $this->input('grid_x'),
            'grid_y' => $this->input('grid_y'),
            'grid_index' => $this->input('grid_index'),
            'additional_layouts' => $this->input('additional_layouts')
        ]);
    }

    public function failedValidation(Validator $validator)
    {
        throw new ValidationException($validator, Response::handler(
            422,
            'Failed to Create Layout Table',
            [],
            $validator->errors()
        ));
    }
}
