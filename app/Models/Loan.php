<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'issue_date',
        'due_date',
        'return_date',
    ];

    // Relationship: This loan belongs to a specific user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: This loan is for a specific book
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
