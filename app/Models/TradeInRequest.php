<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TradeInRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_title',
        'book_author',
        'description_condition',
        'proposed_price',
        'admin_verified_price',
        'status',
        'images'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
