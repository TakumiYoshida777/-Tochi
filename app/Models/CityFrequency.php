<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CityFrequency extends Model
{
    protected $table = 'city_frequencies';
    public $timestamps = true;

    protected $casts = [
        'id' => 'int',
        'scraping_frequency_id' => 'int',
    ];

    protected $fillable = [
        'city_search_text',
        'display_name',
        'scraping_frequency_id',
    ];

    public function scraping_frequency()
    {
        return $this->belongsTo(ScrapingFrequency::class, 'scraping_frequency_id');
    }
}
