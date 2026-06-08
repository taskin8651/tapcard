<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CardLead extends Model
{
    use HasFactory;

    public $table = 'card_leads';

    protected $fillable = [
        'digital_card_id',
        'name',
        'email',
        'phone',
        'message',
        'ip_address',
    ];

    public function digitalCard()
    {
        return $this->belongsTo(DigitalCard::class, 'digital_card_id');
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
}