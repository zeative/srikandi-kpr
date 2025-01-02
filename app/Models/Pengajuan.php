<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    use HasFactory;

    protected $table = 'pengajuan';

    protected $fillable = [
        'user_id',
        'type',
        'status',
        'note'
    ];

    public function inputs()
    {
        return $this->hasMany(Input::class, foreignKey: 'pengajuan_id');
    }

    public function users()
    {
        return $this->hasMany(Input::class, foreignKey: 'user_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
