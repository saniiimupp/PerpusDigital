<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrow extends Model
{
    protected $fillable = [
    'name',
    'book_id',
    'borrow_date',
    'return_date'
];

public function book()
{
    return $this->belongsTo(Book::class);
}
}
