<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{   
    protected $fillable = ['nama_bank', 'nomor_rekening', 'saldo'];
    function transaction()
    {
        return $this->hasMany(Transaction::class);
    }
}
