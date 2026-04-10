<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Siswa extends Authenticatable
{
    protected $primaryKey = 'nis';
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = ['nis', 'kelas', 'password'];
    protected $hidden = ['password'];

    public function aspirasis()
    {
        return $this->hasMany(Aspirasi::class, 'nis', 'nis');
    }

    public function getAuthIdentifierName(): string
    {
        return 'nis';
    }
}
