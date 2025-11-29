<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'card_number' => 'sometimes|integer',
            'issue_date' => 'sometimes|date',
            'student_id' => 'sometimes|exists:students,id',
        ];
    }
}
