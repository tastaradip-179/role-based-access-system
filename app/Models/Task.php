<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'assigned_to',
        'status',
        'priority',
        'due_at'
    ];

    protected $casts = [
        'due_at' => 'datetime',
    ];


    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
