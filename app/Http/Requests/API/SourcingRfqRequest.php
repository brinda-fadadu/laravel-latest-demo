<?php

namespace App\Http\Requests\API;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class SourcingRfqRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'product_name'          => ['required', 'string'],
            'date_required'         => ['required', 'date'],
            'qty'                   => ['required', 'numeric', 'min:0'],
            'qty_type'              => ['required', 'string', ''],
            'frequency'             => ['required', 'string', 'in:daily,weekly,monthly,quarterly,annually,one_time'],
            'detailed_requirements' => ['required', 'string'],
            'multiple_files'       => ['array'],
            'multiple_files.*'     => ['file', 'mimes:jpg,jpeg,png,pdf,doc,docx,xls,xlsx', 'max:8192'], // 2MB max size
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'product_name.required'          => 'Product name is required.',
            'product_name.string'            => 'Product name must be a valid string.',

            //'date_required.required'         => 'The date needed field is mandatory.',
            'date_required.date'             => 'Please provide a valid date.',

            'qty.required'                   => 'Quantity is required.',
            'qty.numeric'                    => 'Quantity must be a numeric value.',
            'qty.min'                        => 'Quantity must be at least 0.',

            'qty_type.required'              => 'Quantity type is required.',
            'qty_type.string'                => 'Quantity type must be a valid string.',
            'qty_type.in'                    => 'Quantity type must be one of: pieces, bulk, box, set, or pack.',

            'frequency.required'             => 'Frequency is required.',
            'frequency.string'               => 'Frequency must be a valid string.',
            'frequency.in'                   => 'Frequency must be one of: daily, weekly, monthly, quarterly, annually, or one time.',

            'detailed_requirements.required' => 'Please provide detailed requirements.',
            'detailed_requirements.string'   => 'Detailed requirements must be a valid text.',

            'id.required'                    => 'The sourcing Request ID is required for updates.',
            'id.exists'                      => 'The provided sourcing Request ID is invalid.',
            'multiple_files.files'           => 'the uploaded image is too big. it needs to be less than 8mb' ,
            'multiple_files'           => 'the uploaded image is too big. it needs to be less than 8mb'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validation errors',
            'errors' => $validator->errors()
        ], 422));
    }
}
