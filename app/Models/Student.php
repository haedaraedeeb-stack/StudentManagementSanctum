<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name' , 'email'  , 'phonenumber' , 'age'];

    protected $hidden = ['created_at', 'updated_at'];
    public function studentcard()
    {
        return $this->hasOne(StudentCard::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
