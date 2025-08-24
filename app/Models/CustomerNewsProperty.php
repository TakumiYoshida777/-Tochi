<?php

namespace App\Models;

use App\Models\CustomerNew as News;
use Illuminate\Database\Eloquent\Model;

class CustomerNewsProperty extends Model
{
    protected $table = 'customer_news_property';
	public $timestamps = false;

    protected $fillable = [
		'customer_news_id',
		'property_id',
		'created_at'
    ];

    public function property()
	{
		return $this->belongsTo(Property::class, 'property_id');
	}

    public function CustomerNew()
	{
		return $this->belongsTo(News::class, 'CustomerNew_id');
	}

    public function news(){
        return $this->belongsTo(News::class, 'customer_news_id');
    }
}
