<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'inventory_id',
        'approval_status',
        'approved_by',
        'borrow_date',
        'return_date',
    ];

    protected $dates = [
        'borrow_date',
        'return_date',
    ];

    // Member who borrowed
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Admin who approved/rejected
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // The boardgame inventory copy
    public function inventory()
    {
        return $this->belongsTo(Inventory::class, 'inventory_id');
    }

    public function approvedByUser()
    {
    return $this->belongsTo(User::class, 'approved_by');
    }

}