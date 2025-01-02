<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'inputs_id',
        'url'
    ];

    public function input()
    {
        return $this->belongsTo(Input::class, 'inputs_id');
    }

}

