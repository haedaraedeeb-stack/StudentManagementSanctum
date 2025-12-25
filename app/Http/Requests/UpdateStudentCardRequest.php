<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStudentCardRequest extends FormRequest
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
        $studentcard = $this->route('studentcard');
        return [
            'student_id' => 'required|exists:students,id|unique:student_cards,student_id,' . $studentcard->id,
        'card_number' => 'required|string|unique:student_cards,card_number,' . $studentcard->id,
        'issue_date' => 'required|date',
        ];
    }
}
