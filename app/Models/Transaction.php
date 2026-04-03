<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    //
    protected $fillable = ['account_id', 'category_id', 'tipe', 'jumlah', 'tanggal', 'deskripsi'];
    function category()
    {
        return $this->belongsTo(Category::class);
    }
    function account()
    {
        return $this->belongsTo(Account::class);
    }
}