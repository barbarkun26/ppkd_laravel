<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    protected $fillable = [
        'major_id',
        'name',
        'phone',
        'user_id'

    ];

    public function major()
    {
        //                                 foreign key primary key
        return $this->belongsTo(Majors::class, 'major_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
