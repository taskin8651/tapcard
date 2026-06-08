<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CardClick extends Model
{
    use HasFactory;

    public $table = 'card_clicks';

    protected $fillable = [
        'digital_card_id',
        'type',
        'ip_address',
    ];

    public function digitalCard()
    {
        return $this->belongsTo(DigitalCard::class, 'digital_card_id');
    }
}