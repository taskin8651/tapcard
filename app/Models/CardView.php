<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CardView extends Model
{
    use HasFactory;

    public $table = 'card_views';

    protected $fillable = [
        'digital_card_id',
        'ip_address',
        'user_agent',
        'referer',
    ];

    public function digitalCard()
    {
        return $this->belongsTo(DigitalCard::class, 'digital_card_id');
    }
}