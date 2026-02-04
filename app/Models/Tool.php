<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tool extends Model
{
    protected $fillable = [
        'name',
        'description',
        'category',
        'code',
        'quantity',
        'available_quantity',
        'condition',
        'image',
        'location',
    ];

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    public function activeBorrowings()
    {
        return $this->borrowings()->whereIn('status', ['borrowed', 'pending']);
    }
}
