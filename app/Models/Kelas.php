<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{

public function users()
{
    return $this->hasMany(User::class, 'kelas_id');
}

public function getKelas()
    {
        return $this->all();
    }



protected $table = 'kelas';
    
    protected $fillable = [
        'nama_kelas',
    ];
}