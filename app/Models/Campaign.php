<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Campaign extends Model
{
    use HasFactory;

    protected $table = 'campaigns';

    protected $fillable = [
        'id',
        'title',
        'description',
        'image',
        'target_amount',
        'collected_amount',
        'end_date',
    ];

    public $incrementing = false; 
    protected $keyType = 'string'; 

    // Auto generate UUID
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($campaign) {
            if (empty($campaign->id)) {
                $campaign->id = (string) Str::uuid();
            }
        });
    }
}
