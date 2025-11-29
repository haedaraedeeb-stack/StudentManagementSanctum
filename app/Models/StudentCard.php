<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentCard extends Model
{
    protected $table = 'student_cards';

    protected $fillable = ['card_number', 'issue_date', 'student_id'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
