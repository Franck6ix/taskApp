<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;             //
    
    protected $fillable = [    // Ont dit que les valeurs modifiables sont description,state
        'description',
        'state',
    ];
}