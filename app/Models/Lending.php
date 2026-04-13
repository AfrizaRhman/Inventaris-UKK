<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lending extends Model
{
    protected $fillable = [
        'name',
        'item_id',
        'total',
        'keterangan',
        'date',
        'returned',
        'edited_by'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    protected $casts = [
    'returned' => 'boolean',
    'returned_at' => 'datetime',
  ];
}
