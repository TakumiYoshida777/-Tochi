<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class CustomerSearchHistoryPropertyType extends Model
{
    protected $table = 'customer_search_histories_property_types';
    public $timestamps = true;
    protected $appends = ['ja', 'url'];
    protected $with = ['property_type'];

    protected $casts = [
        'id' => 'int',
        'customer_histories_id' => 'int',
        'property_types_id' => 'int',
        'is_enabled' => 'int',
    ];

    protected $fillable = [
        'customer_histories_id',
        'property_types_id',
        'is_enabled',
    ];

    public function search_history()
    {
        return $this->belongsTo(CustomerSearchHistory::class, 'customer_histories_id');
    }

    public function property_type()
    {
        return $this->belongsTo(PropertyType::class, 'property_types_id');
    }

    // ----------------------------------------------------------------------
    // Get Japanese formatted timestamps
    // ----------------------------------------------------------------------
    public function getJaAttribute()
    {
        //$locale = App::getLocale();
        $result = new \stdClass;
        $format = "Y年m月d日 H:i";
        //if( 'en' === $locale ) $format = 'Y-m-d h:i';
        if (!empty($this->created_at)) $result->created_at = Carbon::parse($this->created_at)->format($format);
        if (!empty($this->updated_at)) $result->updated_at = Carbon::parse($this->updated_at)->format($format);
        if (!empty($this->search_history()->first())) $result->created_at_search_setting = Carbon::parse($this->search_history()->first()->created_at)->format($format);
        return $result;
    }
    // ----------------------------------------------------------------------
    // ----------------------------------------------------------------------
    // Build URL based on route
    // ----------------------------------------------------------------------
    public function getUrlAttribute()
    {
        if (empty($this->search_history()->first()->customers_id)) return null;
        $url = new \stdClass;

        $url->view = route('admin.customer.detail', $this->search_history()->first()->customers_id);
        $url->flag = route('admin.customer.flag', $this->search_history()->first()->customers_id);
        $url->change_flag = route('admin.changeCustomerFlag', $this->search_history()->first()->customers_id);

        return $url;
    }
    // ----------------------------------------------------------------------
    public function scopePriceRange($query, $min, $max)
    {
        // ------------------------------------------------------------------
        // Minimum property price
        // ------------------------------------------------------------------
        if (!empty($min)) {
            $priceMin = fromMan($min);
            $query->where(function ($query) use ($priceMin) {
                $query->where('customer_search_histories.minimum_price', '>=', $priceMin)->orwhere('customer_search_histories.maximum_price', '>=', $priceMin);
            });
        }
        // ------------------------------------------------------------------
        // Maximum property price
        // ------------------------------------------------------------------
        if (!empty($max)) {
            $priceMax = fromMan($max);
            $query->where(function ($query) use ($priceMax) {
                $query->where('customer_search_histories.maximum_price', '<=', $priceMax)->orwhere('customer_search_histories.minimum_price', '<=', $priceMax);
            });
        }
        // ------------------------------------------------------------------
        // Between property price
        // ------------------------------------------------------------------
        if (!empty($min) && !empty($max)) {
            $min = fromMan($min);
            $max = fromMan($max);
            if ($min > $max) {
                $query->where('id', "-1");
                return $query;
            }
            $query->where(function ($query) use ($min, $max) {
                $query->where(function ($query) use ($min) {
                    $query->Where('customer_search_histories.minimum_price', '>=', $min)
                        ->orWhere('customer_search_histories.maximum_price', '>=', $min);
                })->where(function ($query) use ($max) {
                    $query->Where('customer_search_histories.minimum_price', '<=', $max)
                        ->orWhere('customer_search_histories.maximum_price', '<=', $max);
                });
            });
        }
        return $query;
    }

    public function scopeLandAreaRange($query, $min, $max)
    {
        // ------------------------------------------------------------------
        // Minimum property land_area
        // ------------------------------------------------------------------
        if (!empty($min)) {
            $landAreaMin = fromTsubo($min);
            $query->where(function ($query) use ($landAreaMin) {
                $query->where('customer_search_histories.minimum_land_area', '>=', $landAreaMin)->orwhere('customer_search_histories.maximum_land_area', '>=', $landAreaMin);
            });
        }
        // ------------------------------------------------------------------
        // Maximum property land_area
        // ------------------------------------------------------------------
        if (!empty($max)) {
            $landAreaMax = fromTsubo($max);
            $query->where(function ($query) use ($landAreaMax) {
                $query->where('customer_search_histories.maximum_land_area', '<=', $landAreaMax)->orwhere('customer_search_histories.minimum_land_area', '<=', $landAreaMax);
            });
        }
        // ------------------------------------------------------------------
        // Between property land_area
        // ------------------------------------------------------------------
        if (!empty($min) && !empty($max)) {
            $min = fromTsubo($min);
            $max = fromTsubo($max);
            if ($min > $max) {
                $query->where('id', "-1");
                return $query;
            }
            $query->where(function ($query) use ($min, $max) {
                $query->where(function ($query) use ($min) {
                    $query->Where('customer_search_histories.minimum_land_area', '>=', $min)
                        ->orWhere('customer_search_histories.maximum_land_area', '>=', $min);
                })->where(function ($query) use ($max) {
                    $query->Where('customer_search_histories.minimum_land_area', '<=', $max)
                        ->orWhere('customer_search_histories.maximum_land_area', '<=', $max);
                });
            });
        }
        return $query;
    }

    public function scopePriceRangeBuilding($query, $min, $max)
    {
        // ------------------------------------------------------------------
        // Minimum property price
        // ------------------------------------------------------------------
        if (!empty($min)) {
            $priceMin = fromMan($min);
            $query->where(function ($query) use ($priceMin) {
                $query->where('customer_search_histories.house_price_minimum', '>=', $priceMin)->orwhere('customer_search_histories.house_price_maximum', '>=', $priceMin);
            });
        }
        // ------------------------------------------------------------------
        // Maximum property price
        // ------------------------------------------------------------------
        if (!empty($max)) {
            $priceMax = fromMan($max);
            $query->where(function ($query) use ($priceMax) {
                $query->where('customer_search_histories.house_price_maximum', '<=', $priceMax)->orwhere('customer_search_histories.house_price_minimum', '<=', $priceMax);
            });
        }
        // ------------------------------------------------------------------
        // Between property price
        // ------------------------------------------------------------------
        if (!empty($min) && !empty($max)) {
            $min = fromMan($min);
            $max = fromMan($max);
            if ($min > $max) {
                $query->where('id', "-1");
                return $query;
            }
            $query->where(function ($query) use ($min, $max) {
                $query->where(function ($query) use ($min) {
                    $query->Where('customer_search_histories.house_price_minimum', '>=', $min)
                        ->orWhere('customer_search_histories.house_price_maximum', '>=', $min);
                })->where(function ($query) use ($max) {
                    $query->Where('customer_search_histories.house_price_minimum', '<=', $max)
                        ->orWhere('customer_search_histories.house_price_maximum', '<=', $max);
                });
            });
        }
        return $query;
    }

    public function scopeLandAreaSurfaceRange($query, $min, $max)
    {
        // ------------------------------------------------------------------
        // Minimum property land_area
        // ------------------------------------------------------------------
        if (!empty($min)) {
            $landAreaMin = fromTsubo($min);
            $query->where(function ($query) use ($landAreaMin) {
                $query->where('customer_search_histories.house_surface_area_minimum', '>=', $landAreaMin)->orwhere('customer_search_histories.house_surface_area_maximum', '>=', $landAreaMin);
            });
        }
        // ------------------------------------------------------------------
        // Maximum property land_area
        // ------------------------------------------------------------------
        if (!empty($max)) {
            $landAreaMax = fromTsubo($max);
            $query->where(function ($query) use ($landAreaMax) {
                $query->where('customer_search_histories.house_surface_area_maximum', '<=', $landAreaMax)->orwhere('customer_search_histories.house_surface_area_minimum', '<=', $landAreaMax);
            });
        }
        // ------------------------------------------------------------------
        // Between property land_area
        // ------------------------------------------------------------------
        if (!empty($min) && !empty($max)) {
            $min = fromTsubo($min);
            $max = fromTsubo($max);
            if ($min > $max) {
                $query->where('id', "-1");
                return $query;
            }
            $query->where(function ($query) use ($min, $max) {
                $query->where(function ($query) use ($min) {
                    $query->Where('customer_search_histories.house_surface_area_minimum', '>=', $min)
                        ->orWhere('customer_search_histories.house_surface_area_maximum', '>=', $min);
                })->where(function ($query) use ($max) {
                    $query->Where('customer_search_histories.house_surface_area_minimum', '<=', $max)
                        ->orWhere('customer_search_histories.house_surface_area_maximum', '<=', $max);
                });
            });
        }
        return $query;
    }
}
