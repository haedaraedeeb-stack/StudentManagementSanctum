<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentCard extends Model
{
    protected $fillable = ['card_number' , 'issue_date' , 'student_id'];
    protected $table = 'student_cards';
    public function student(){
        return $this->belongsTo(Student::class);
    }
}
