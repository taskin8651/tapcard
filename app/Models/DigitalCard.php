<?php

namespace App\Models;

use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DigitalCard extends Model
{
    use SoftDeletes, HasFactory;

    public $table = 'digital_cards';

    protected $fillable = [
        'user_id',
        'slug',
        'name',
        'title',
        'department',
        'company_name',
        'accreditations',
        'headline',
        'email',
        'phone',
        'company_url',
        'custom_link',
        'address',
        'x_link',
        'instagram',
        'threads',
        'linkedin',
        'facebook',
        'youtube',
        'company_logo',
        'profile_picture',
        'cover_photo',
        'brand_color',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function leads()
    {
        return $this->hasMany(CardLead::class, 'digital_card_id');
    }

    public function views()
    {
        return $this->hasMany(CardView::class, 'digital_card_id');
    }

    public function clicks()
    {
        return $this->hasMany(CardClick::class, 'digital_card_id');
    }

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
}