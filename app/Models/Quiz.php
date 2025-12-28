<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'duration',     
        'teacher_id',   
        'module_id',   
        'group_id',     
    ];

   
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

  
    public function module()
    {
        return $this->belongsTo(Module::class);
    }

    
    public function group()
    {
        return $this->belongsTo(Group::class);
    }


    public function questions()
    {
        return $this->hasMany(Question::class);
    }

   
    public function results()
    {
        return $this->hasMany(Result::class);
    }
}