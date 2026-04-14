<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $table = 'members';

    protected $fillable = [
        'user_id',
        'nama',
        'nis',
        'kelas',
        'no_hp'
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
