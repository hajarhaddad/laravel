<?php

namespace App\Models;



use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;




class User extends Authenticatable
{
    

   
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',      
        'group_id',  
    ];

    
 
    public function group()
    {
        return $this->belongsTo(Group::class);
    }

   
    public function results()
    {
        return $this->hasMany(Result::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class, 'teacher_id');
    }

    public function isTeacher()
    {
        return $this->role === 'teacher';
    }

    public function isStudent()
    {
        return $this->role === 'student';
    }

    
}