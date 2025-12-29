<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inventory extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'copy_label',
        'availability_status',
        'boardgame_id'
    ];

    public function boardgame()
    {
        return $this->belongsTo(Boardgame::class);
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}
