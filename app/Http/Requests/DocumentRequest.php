<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class DocumentRequest extends FormRequest
{
  
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'sometimes|required|file|mimetypes:application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,image/jpeg,image/png|max:10240',
            'category_id' => 'required|integer|exists:categories,id',
            'department_id' => 'required|integer|exists:departments,id',
            'access_level' => 'required|string|in:public,department,private',
        ];

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['title'] = 'sometimes|required|string|max:255';
            $rules['description'] = 'nullable|string';
            $rules['category_id'] = 'sometimes|required|integer|exists:categories,id';
            $rules['department_id'] = 'sometimes|required|integer|exists:departments,id';
            $rules['access_level'] = 'sometimes|required|string|in:public,department,private';

        }

        return $rules;
    }

    public function messages()
    {
        return [
            'title.required' => 'The document title is required',
            'title.string' => 'The document title must be string',
            'title.max' => 'Document title is too long. Please shorten it',
            'file.required' => 'Please upload the file for the document',
            'file.type' => 'File should be in PDF, DOCX, XLSX, JPG or PNG',
            'file.max' => 'File should have below 10MB',
            'category_id.required' => 'Please select a category for this document',
            'category_id.exists' => 'The selected category does not exist',
            'department_id.required' => 'Please select a department for this document',
            'department_id.exists' => 'The selected department does not exist',
            'access.required' => 'Please select access level for this document',
            'access.exists' => 'The selected access level does not exist'

        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422)
        );
    }
}