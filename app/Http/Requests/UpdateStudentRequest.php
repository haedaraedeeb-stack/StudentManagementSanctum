<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentRequest extends FormRequest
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
        $student = $this->route('student');
        return [
            'name' => 'required|string|min:3|max:20',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phonenumber' => 'nullable|string|min:5',
            'age' => 'required|integer|min:1',
            //card data validation
            'card_number' => 'nullable|string|unique:student_cards,card_number,'
                        . optional($student->studentcard)->id,
            'issue_date' => 'nullable|date',
        ];
    }
}
