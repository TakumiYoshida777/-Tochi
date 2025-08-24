<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScrapingFrequency extends Model
{
    protected $table = 'scraping_frequencies';
    public $timestamps = true;

    const LOW_FREQUENCY = 1;
    const MID_FREQUENCY = 2;
    const HIGH_FREQUENCY = 3;

    protected $casts = [
        'id' => 'int',
    ];

    protected $fillable = [
        'label',
    ];

    public function city_frequencies()
    {
        return $this->hasMany(CityFrequency::class, 'scraping_frequency_id');
    }
}
