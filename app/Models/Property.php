<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;

use App\Traits\ModelScopes\CommonModelScopes;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\ModelScopes\PropertyModelScopes;
use App\Traits\ModelScopes\FrequencyModelScopes;

/**
 * Class Property
 *
 * @property int $id
 * @property int $property_statuses_id
 * @property int|null $property_publishing_settings_id
 * @property int|null $companies_id
 * @property string|null $location
 * @property bool|null $building_conditions
 * @property string|null $building_conditions_desc
 * @property int|null $minimum_land_area
 * @property int|null $maximum_land_area
 * @property int|null $minimum_price
 * @property int|null $maximum_price
 * @property string|null $contact_us
 * @property string|null $publication_destination
 * @property string|null $publication_destination_link
 * @property Carbon|null $publish_date
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property PropertyPublishingSetting|null $property_publishing_setting
 * @property PropertyStatus $property_status
 * @property Collection|CustomerContactU[] $customer_contact_us
 * @property Collection|CustomerFavoriteProperty[] $customer_favorite_properties
 * @property Collection|CustomerLogActivity[] $customer_log_activities
 * @property Collection|PropertyDelivery[] $property_deliveries
 * @property Collection|PropertyFlyer[] $property_flyers
 * @property Collection|PropertyLogActivity[] $property_log_activities
 * @property Collection|PropertyPhoto[] $property_photos
 *
 * @package App\Models
 */
class Property extends Model {

    // Property table uses soft-deletes
    use SoftDeletes;

    use CommonModelScopes;
    use PropertyModelScopes;
    use FrequencyModelScopes;

    const SCRAPING_ID = 'scraping_id';
    const STATUS_ID = 'property_statuses_id';
    const TYPE_ID = 'property_types_id';
    const SCRAPING_TYPE_ID = 'property_scraping_type_id';
    const CONVERT_STATUS_ID = 'property_convert_status_id';

    protected $table = 'properties';
    public $timestamps = true;

    protected $casts = [
        'id' => 'int',
        'property_statuses_id' => 'int',
        'property_publishing_settings_id' => 'int',
        'companies_id' => 'int',
        'building_conditions' => 'bool',
        'minimum_land_area' => 'float',
        'maximum_land_area' => 'float',
        'minimum_price' => 'int',
        'maximum_price' => 'int',
    ];

    protected $dates = [
        'publish_date',
        'date_built',
    ];

    protected $fillable = [
        'property_statuses_id',
        'scraping_id',
        'companies_id',
        'location',
        'property_scraping_type_id',
        'building_conditions',
        'minimum_land_area',
        'maximum_land_area',
        'minimum_price',
        'maximum_price',
        'contact_us',
        'publish_date',
        'is_conversion',
        'town_id',
        'property_convert_status_id',
        'land_status',
        'is_reserve',
        'property_no',  // "property_no" is abolished!! please refer "property_publish.property_number"
        'is_bug_report',
        'is_all_customers_about_limited_publish',
        'property_types_id',
        'house_layouts_id',
        'house_surface_area_minimum',
        'house_surface_area_maximum',
        'date_built',
        'reins_task_id',
        'finished_on_reins',
        'zoning_types_id',
        'property_classifications_id',
        'building_land_ratio',
        'floor_land_ratio',
    ];

    protected $appends = ['url', 'ja', 'label', 'favorited', 'finished', 'last_photo_sort_number', 'last_flyer_sort_number', 'browsed'];
    protected $with = ['photos', 'property_type'];

    public function property_publishing_setting()
    {
        return $this->hasMany(PropertyPublishingSetting::class, 'properties_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class, 'companies_id');
    }

    public function property_status()
    {
        return $this->belongsTo( PropertyStatus::class, self::STATUS_ID );
    }

    public function status(){
        return $this->belongsTo( PropertyStatus::class, self::STATUS_ID );
    }

    public function customer_contact_us()
    {
        return $this->hasMany(CustomerContactU::class, 'properties_id');
    }

    public function customer_favorite_properties()
    {
        return $this->hasMany(CustomerFavoriteProperty::class, 'properties_id');
    }

    public function favorites()
    {
        return $this->hasMany(CustomerFavoriteProperty::class, 'properties_id');
    }

    public function customer_log_activities()
    {
        return $this->hasMany(CustomerLogActivity::class, 'properties_id');
    }

    public function property_deliveries()
    {
        return $this->hasMany(PropertyDelivery::class, 'properties_id');
    }

    public function property_flyers()
    {
        return $this->hasMany(PropertyFlyer::class, 'properties_id');
    }

    public function property_log_activities()
    {
        return $this->hasMany(PropertyLogActivity::class, 'properties_id');
    }

    public function property_photos()
    {
        return $this->hasMany(PropertyPhoto::class, 'properties_id');
    }

    public function photos()
    {
        return $this->hasMany(PropertyPhoto::class, 'properties_id');
    }

    public function property_scraping()
    {
        return $this->belongsTo( Scraping::class, self::SCRAPING_ID );
    }

    public function property_publish()
    {
        return $this->hasMany(PropertyPublish::class, 'properties_id');
    }

    public function publishes(){
        return $this->hasMany( PropertyPublish::class, 'properties_id' );
    }

    public function town()
    {
        return $this->belongsTo(Town::class, 'town_id');
    }

    public function property_convert_status()
    {
        return $this->belongsTo(PropertyStatus::class, self::CONVERT_STATUS_ID);
    }

    public function customer_news_property()
    {
        return $this->hasMany(CustomerNewsProperty::class, 'property_id');
    }

    public function before_login_customer_log_activities()
    {
        return $this->hasMany(BeforeLoginCustomerLoginLogActivities::class, 'properties_id');
    }

    public function guestActivities(){
        return $this->hasMany( BeforeLoginCustomerLoginLogActivities::class, 'properties_id' );
    }

    public function property_type()
    {
        return $this->belongsTo( PropertyType::class, self::TYPE_ID );
    }

    public function type(){
        return $this->belongsTo( PropertyType::class, self::TYPE_ID );
    }

    public function house_layout()
    {
        return $this->belongsTo(HouseLayout::class, 'house_layouts_id');
    }

    public function scraping_publish()
    {
        return $this->hasManyThrough(Scraping::class, ScrapingPublish::class, 'scraping_id', 'id', 'scraping_id','scraping_id');
    }

    public function scraping(){
        return $this->belongsTo( Scraping::class );
    }

    public function zone_type()
    {
        return $this->belongsTo( ZoningType::class, 'zoning_types_id');
    }

    public function property_classification()
    {
        return $this->belongsTo( PropertyClassification::class, 'property_classifications_id');
    }
    // ----------------------------------------------------------------------

    // ----------------------------------------------------------------------
    // Get property labels
    // ----------------------------------------------------------------------
    public function getLabelAttribute()
    {
        // ------------------------------------------------------------------
        $threshold = 30; // 30 days
        $label = new \stdClass;
        // ------------------------------------------------------------------
        $today = Carbon::now();
        $createdAt = Carbon::parse($this->created_at);
        $updatedAt = Carbon::parse($this->updated_at);
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // New property
        // ------------------------------------------------------------------
        $recentlyAdded = $today->diffInDays($createdAt) <= $threshold;
        if ($recentlyAdded) $label->new = true;
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Recently updated property
        // ------------------------------------------------------------------
        $updated = $createdAt->notEqualTo($updatedAt);
        $recentlyUpdated = $today->diffInDays($updatedAt) <= $threshold;
        if ($updated && $recentlyUpdated) $label->updated = true;
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Property without building-conditions
        // ------------------------------------------------------------------
        $condition = $this->building_conditions;
        if (!$condition && $this->property_types_id == PropertyType::JUST_LAND) $label->noCondition = true;
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Property is_reserve
        // ------------------------------------------------------------------
        $is_reserve = $this->is_reserve;
        if ($is_reserve) $label->isReserve = true;
        // ------------------------------------------------------------------

        // ------------------------------------------------------------------
        // Property is Reins
        // ------------------------------------------------------------------
        //property_publish
        $publication_destination_list = $this->property_publish()->pluck('publication_destination')->toArray(); //if from property_publish table
        $arrayOfThisProperyPublishers = array_map('strtolower', $publication_destination_list); //get array of all publishers
        $label->isReins = in_array(strtolower('reins'), $arrayOfThisProperyPublishers) && !in_array(strtolower('athome'), $arrayOfThisProperyPublishers) && !in_array(strtolower('suumo'), $arrayOfThisProperyPublishers); // check if reins is present and other publishers are NOT
        // ------------------------------------------------------------------
        // ------------------------------------------------------------------
        // Property Type
        // ------------------------------------------------------------------
        $justLand = $this->property_types_id == PropertyType::JUST_LAND;
        if ($justLand) $label->justLand = true;
        $newHouse = $this->property_types_id == PropertyType::NEW_HOUSE;
        if ($newHouse) $label->newHouse = true;
        $secondHouse = $this->property_types_id == PropertyType::SECOND_HAND_HOUSE;
        if ($secondHouse) $label->secondHouse = true;
        // ------------------------------------------------------------------
        return $label;
        // ------------------------------------------------------------------
    }
    // ----------------------------------------------------------------------

    // ----------------------------------------------------------------------
    // Flag if this property is favorited by the Customer
    // ----------------------------------------------------------------------
    public function getFavoritedAttribute()
    {
        if (!empty(Auth::guard('user')->user())) {
            $propertyID = $this->id;
            $customerID = Auth::guard('user')->user()->id;
            $favorited = $this->favorites->first(function ($entry) use ($propertyID, $customerID) {
                $qualifiedProperty = $entry->properties_id === $propertyID;
                $qualifiedCustomer = $entry->customers_id === $customerID;
                return $qualifiedProperty && $qualifiedCustomer;
            });
            return !empty($favorited);
        }
    }
    // ----------------------------------------------------------------------

    // ----------------------------------------------------------------------
    // Flag if this property is finished
    // ----------------------------------------------------------------------
    public function getFinishedAttribute(){
        return (int) $this->status->id === PropertyStatus::FINISH_PUBLISH;
    }
    // ----------------------------------------------------------------------

    // ----------------------------------------------------------------------
    // Last Sort Number
    // ----------------------------------------------------------------------
    public function getLastPhotoSortNumberAttribute()
    {
        return $this->property_photos()->max('sort_number');
    }
    public function getLastFlyerSortNumberAttribute()
    {
        return $this->property_flyers()->max('sort_number');
    }
    // ----------------------------------------------------------------------

    // ----------------------------------------------------------------------
    // Build URL based on route
    // ----------------------------------------------------------------------
    public function getUrlAttribute()
    {
        if (empty($this->id)) return null;
        $url = new \stdClass;
        $url->edit = route('admin.property.edit',  $this->id);
        $url->view = route('admin.property.detail', $this->id);
        $url->manage_view = route('manage.property.show', $this->id);
        $url->manage_edit = route('manage.property.edit',  $this->id);
        $url->frontend_view = route('frontend.property.detail',  $this->id);
        $url->manage_search = route('manage.property.show',  $this->id);
        $url->approval = route('admin.approval.property',  $this->id);
        $url->upload_property_photo = route('admin.property.upload_photo',  $this->id);
        $url->delete_property_photo = route('admin.property.delete_photo',  $this->id);
        $url->order_property_photo = route('admin.property.order_photo',  $this->id);
        $url->upload_property_flyer = route('admin.property.upload_flyer',  $this->id);
        $url->delete_property_flyer = route('admin.property.delete_flyer',  $this->id);
        $url->order_property_flyer = route('admin.property.order_flyer',  $this->id);

        $url->order_images = route('admin.property.order_images', $this->id);

        return $url;
    }
    // ----------------------------------------------------------------------

    // ----------------------------------------------------------------------
    // Get Japanese formatted timestamps
    // ----------------------------------------------------------------------
    public function getJaAttribute()
    {
        $result = new \stdClass;
        $format = "Y年m月d日 H:i";
        $date_format = "Y年m月d日";
        $builtformat = "%y年%m月";
        $date_built_format = "Y年m月";
        if (!empty($this->created_at)) $result->created_at = Carbon::parse($this->created_at)->format($date_format);
        if (!empty($this->updated_at)) $result->updated_at = Carbon::parse($this->updated_at)->format($format);
        if (!empty($this->updated_at)) $result->updated_date = Carbon::parse($this->updated_at)->format($date_format);
        if (!empty($this->publish_date)) $result->publish_date = Carbon::parse($this->publish_date)->format($date_format);
        if (!empty($this->publish_date)) $result->publish_time = Carbon::parse($this->publish_date)->format($format);
        if (!empty($this->created_at)) {
            $result->lessMonth = Carbon::now() < date('Y-m-d H:m:i', strtotime('+30 days', strtotime($this->created_at)));
        }
        if (!empty($this->updated_at)) {
            $result->updatedAtLessMonth = $this->updated_at < date('Y-m-d H:m:i', strtotime('+30 days', strtotime($this->created_at)));
        }
        if (!empty($this->created_at) && !empty($this->updated_at)) {
            $lessMonth = Carbon::now() < date('Y-m-d H:m:i', strtotime('+30 days', strtotime($this->updated_at)));
            if ($this->created_at != $this->updated_at && $lessMonth == true) {
                $result->withUpdate = true;
            } else {
                $result->withUpdate =  false;
            }
        }
        if (!empty($this->date_built)) {
            $data = Carbon::parse($this->date_built)->diff(Carbon::now())->format($builtformat);
            $result->dateBuilt = $data;
        }
        //add date_built column
        if (!empty($this->date_built)){
            $date = Carbon::parse($this->date_built)->format($date_built_format);
            $difference_year = Carbon::parse($this->date_built)->diffInYears(Carbon::now());
            $difference_month = Carbon::parse($this->date_built)->diffInMonths(Carbon::now()->subYears($difference_year));
            if($difference_year > 0){
                $result->date_built = $date . ' (築' . $difference_year .'年' . $difference_month . 'ヶ月)';
            } else {
                $result->date_built = $date . ' (築' . $difference_month . 'ヶ月)';
            }
            //remove different year and month for property type is new house
            if($this->property_types_id == PropertyType::NEW_HOUSE){
                $result->date_built = $date;
            }

        }
        return $result;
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
                $query->where('minimum_price', '>=', $priceMin)->orwhere('maximum_price', '>=', $priceMin);
            });
        }

        // ------------------------------------------------------------------
        // Maximum property price
        // ------------------------------------------------------------------
        if (!empty($max)) {
            $priceMax = fromMan($max);
            $query->where(function ($query) use ($priceMax) {
                $query->where('maximum_price', '<=', $priceMax)->orwhere('minimum_price', '<=', $priceMax);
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
                    $query->Where('minimum_price', '>=', $min)
                        ->orWhere('maximum_price', '>=', $min);
                })->where(function ($query) use ($max) {
                    $query->Where('minimum_price', '<=', $max)
                        ->orWhere('maximum_price', '<=', $max);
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
                $query->where('minimum_land_area', '>=', $landAreaMin)->orWhere('maximum_land_area', '>=', $landAreaMin);
            });
        }

        // ------------------------------------------------------------------
        // Maximum property land_area
        // ------------------------------------------------------------------
        if (!empty($max)) {
            $landAreaMax = fromTsubo($max);
            $query->where(function ($query) use ($landAreaMax) {
                $query->where('maximum_land_area', '<=', $landAreaMax)->orWhere('minimum_land_area', '<=', $landAreaMax);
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
                    $query->Where('minimum_land_area', '>=', $min)
                        ->orWhere('maximum_land_area', '>=', $min);
                })->where(function ($query) use ($max) {
                    $query->Where('minimum_land_area', '<=', $max)
                        ->orWhere('maximum_land_area', '<=', $max);
                });
            });
        }
        return $query;
    }

    //ADT-B21
    public function scopeSurfaceAreaRange($query, $min, $max)
    {
        // ------------------------------------------------------------------
        // Minimum property house_surface_area
        // ------------------------------------------------------------------
        if (!empty($min)) {
            $surfaceAreaMin = fromTsubo($min);
            $query->where(function ($query) use ($surfaceAreaMin) {
                $query->where('house_surface_area_minimum', '>=', $surfaceAreaMin)
                    ->orWhere('house_surface_area_maximum', '>=', $surfaceAreaMin);
            });
        }
        // ------------------------------------------------------------------
        // Maximum property house_surface_area
        // ------------------------------------------------------------------
        if (!empty($max)) {
            $surfaceAreaMax = fromTsubo($max);
            $query->where(function ($query) use ($surfaceAreaMax) {
                $query->where('house_surface_area_maximum', '<=', $surfaceAreaMax)
                    ->orWhere('house_surface_area_minimum', '<=', $surfaceAreaMax);
            });
        }
        // ------------------------------------------------------------------
        // Between property house_surface_area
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
                    $query->Where('house_surface_area_minimum', '>=', $min)
                        ->orWhere('house_surface_area_maximum', '>=', $min);
                })->where(function ($query) use ($max) {
                    $query->Where('house_surface_area_minimum', '<=', $max)
                        ->orWhere('house_surface_area_maximum', '<=', $max);
                });
            });
        }
        return $query;
    }

    public function scopeOtherThanBackUp($query)
    {
        return $query->where( self::CONVERT_STATUS_ID, '<>', PropertyConvertStatus::BACKUP_INVALID_DATA);
    }

    public function getConvertStatusIdAttribute()
    {
        return $this->property_convert_status_id;
    }

    public function getPropertyStatusIdAttribute()
    {
        return $this->property_statuses_id;
    }

    public function setScrapingIdAttribute($value)
    {
        $this->attributes[self::SCRAPING_ID] = $value;
    }

    public function setScrapingTypeIdAttribute($value)
    {
        $this->attributes[self::SCRAPING_TYPE_ID] = $value;
    }

    public function setPropertyStatusIdAttribute($value)
    {
        $this->attributes[self::STATUS_ID] = $value;
    }

    public function setConvertStatusIdAttribute($value)
    {
        $this->attributes[self::CONVERT_STATUS_ID] = $value;
    }

    // When assigning property_type_id
    public function setPropertyTypeIdAttribute( $value ){
        $this->attributes[self::TYPE_ID] = $value;
    }

    public function fillDataFromScrapingLog($scrapingLog)
    {
        $is_reserve = false;
        if (ScrapingLog::NEW_REGISTER != $scrapingLog->status) {
            $is_reserve = $scrapingLog->scraping->property->is_reserve;
        }

        $this->attributes['is_reserve']  = $is_reserve;
        $this->attributes['companies_id']  = 1;
    }

    // -------------------------------------------------
    // if property change from not published to publish , create customer news.
    // PropertyStatus::APPROVAL_PENDING / PropertyStatus::NOT_POSTED / PropertyStatus::FINISH_PUBLISH ( not published ) to
    // PropertyStatus::PUBLISHED / PropertyStatus::PUBLICATION_LIMITED ( published )
    // --------------------------------------------------------------
    public static function reserveNewsWhenEditProperty( $new_property_as_array , $current_property ){
        $new_property = (object) $new_property_as_array;
        // 限定掲載の対象を取得
        $publishTargetCustomer_ids = PropertyPublishingSetting::
            where('properties_id', $current_property->id )
            ->pluck('customers_id')
            ->toArray();

        // $customer_ids: 限定掲載の対象になっているユーザーのIDリスト
        $publishTargetCustomerFavoritedProperty_ids = CustomerFavoriteProperty::
            whereIn('customers_id', $publishTargetCustomer_ids)
            ->where('properties_id', $current_property->id )
            ->pluck('customers_id')
            ->toArray();

        // $notPublishcustomer_ids: 限定掲載の対象になっていないユーザーのIDリスト
        $notPublishCustomerFavoritedProperty_ids = CustomerFavoriteProperty::
            whereNotIn('customers_id', $publishTargetCustomer_ids )
            ->where('properties_id', $current_property->id )
            ->pluck('customers_id')
            ->toArray();

        // ### [CONDITION] CHANGE TO PUBLISHING!
        if (
            (
                $new_property->property_statuses_id  == PropertyStatus::PUBLISHED ||
                $new_property->property_statuses_id  == PropertyStatus::PUBLICATION_LIMITED
            ) && (
                $current_property->property_statuses_id == PropertyStatus::APPROVAL_PENDING ||
                $current_property->property_statuses_id == PropertyStatus::NOT_POSTED ||
                $current_property->property_statuses_id == PropertyStatus::FINISH_PUBLISH
            )
        ) {
            if ( $new_property->property_statuses_id == PropertyStatus::PUBLISHED ) {
                CustomerNew::storeNews($current_property, CustomerNew::ADD_PROPERTY);
            } elseif ( $new_property->property_statuses_id  == PropertyStatus::PUBLICATION_LIMITED ){
                CustomerNew::storeNews($current_property, CustomerNew::ADD_PROPERTY, $publishTargetCustomer_ids);
            }
            // [ASSIGN VALUE] Set publish date.
            $current_property->publish_date = Carbon::now(); // TODO!!!
        }
        // ### [CONDITION] CHANGE TO NON-PUBLISHING
        // if status change to 4(not publish), 5(publish finish) and 1(pending)
        else if (
            $new_property->property_statuses_id == PropertyStatus::NOT_POSTED ||
            $new_property->property_statuses_id == PropertyStatus::FINISH_PUBLISH ||
            $new_property->property_statuses_id == PropertyStatus::APPROVAL_PENDING
        ) {
            if( $current_property->property_statuses_id == PropertyStatus::PUBLICATION_LIMITED ){
                // If CHANGE TO LIMITED it , send email to only publish customers.
                CustomerNew::storeNews($current_property, CustomerNew::PROPERTY_END, $publishTargetCustomerFavoritedProperty_ids);
            }else{
                CustomerNew::storeNews($current_property, CustomerNew::PROPERTY_END);
            }
        }
        // ### [CONDITION] STILL PUBLISHING... but CHANGE TO LIMITED.
        else if (
            $current_property->property_statuses_id == PropertyStatus::PUBLISHED &&
            $new_property->property_statuses_id == PropertyStatus::PUBLICATION_LIMITED
        ) {
            CustomerNew::storeNews($current_property, CustomerNew::PROPERTY_END, $notPublishCustomerFavoritedProperty_ids);
            CustomerNew::storeNews($current_property, CustomerNew::PROPERTY_UPDATE, $publishTargetCustomer_ids);
        }
        // ### [CONDITION] STILL PUBLISHING... but CHANGE TO NOT-LIMITED.
        else if (
            $current_property->property_statuses_id == PropertyStatus::PUBLICATION_LIMITED &&
            $new_property->property_statuses_id == PropertyStatus::PUBLISHED
        ) {
            CustomerNew::storeNews($current_property, CustomerNew::ADD_PROPERTY, $notPublishCustomerFavoritedProperty_ids);
        }
        // ### [CONDITION] CHANGED a which one parameter of property. If anything data is changed.
        else if (
            (
                property_exists($new_property,"minimum_land_area") && $new_property->minimum_land_area != $current_property->minimum_land_area ||
                property_exists($new_property,"maximum_land_area") && $new_property->maximum_land_area != $current_property->maximum_land_area ||
                property_exists($new_property,"minimum_price") && $new_property->minimum_price != $current_property->minimum_price ||
                property_exists($new_property,"maximum_price") && $new_property->maximum_price != $current_property->maximum_price ||
                property_exists($new_property,"contact_us") && $new_property->contact_us != $current_property->contact_us ||
                property_exists($new_property,"publish_date") && $new_property->publish_date != $current_property->publish_date ||
                property_exists($new_property,"building_conditions") && $new_property->building_conditions == $current_property->building_conditions
            )
            && (
                $new_property->property_statuses_id == PropertyStatus::PUBLISHED ||
                $new_property->property_statuses_id == PropertyStatus::PUBLICATION_LIMITED
            )
        ) {
            CustomerNew::storeNews($current_property, CustomerNew::PROPERTY_UPDATE);
        }
    }

    public function getBuildingDescAttribute(){
        if($this->attributes['property_types_id'] == 1){
            return $this->attributes['building_conditions_desc'];
        } else {
            return 'なし';
        }
    }

    public function getLayoutAttribute(){
        $property_types_id = $this->attributes['property_types_id'];
        if($property_types_id == 2 || $property_types_id == 3){
            return $this->house_layout['label'];
        }
        else {
            return 'なし';
        }
    }

    //ADT-B21
    public function scopeFilterSurfaceAreaRange($query, $min, $max)
    {
        // ------------------------------------------------------------------
        // Minimum property house_surface_area
        // ------------------------------------------------------------------
        if (!empty($min)) {
            $surfaceAreaMin = fromTsubo($min);
            $query->where(function ($query) use ($surfaceAreaMin) {
                $query->where('house_surface_area_minimum', '>=', $surfaceAreaMin)
                    // ->orWhere('house_surface_area_maximum', '>=', $surfaceAreaMin);
                    ->orWhere('house_surface_area_maximum', '>=', $surfaceAreaMin)
                    ->orWhereNull('minimum_price')
                    ->orWhereNull('maximum_price');
            });
        }
        // ------------------------------------------------------------------
        // Maximum property house_surface_area
        // ------------------------------------------------------------------
        if (!empty($max)) {
            $surfaceAreaMax = fromTsubo($max);
            $query->where(function ($query) use ($surfaceAreaMax) {
                $query->where('house_surface_area_maximum', '<=', $surfaceAreaMax)
                    // ->orWhere('house_surface_area_minimum', '<=', $surfaceAreaMax);
                    ->orWhere('house_surface_area_minimum', '<=', $surfaceAreaMax)
                    ->orWhereNull('minimum_price')
                    ->orWhereNull('maximum_price');
            });
        }
        // ------------------------------------------------------------------
        // Between property house_surface_area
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
                    $query->Where('house_surface_area_minimum', '>=', $min)
                        ->orWhere('house_surface_area_maximum', '>=', $min);
                })->where(function ($query) use ($max) {
                    $query->Where('house_surface_area_minimum', '<=', $max)
                        ->orWhere('house_surface_area_maximum', '<=', $max);
                })->orWhereNull('house_surface_area_minimum')->orWhereNull('house_surface_area_maximum');
            });
        }
        return $query;
    }

    public function getBrowsedAttribute(){
        $uuid = $_COOKIE['uuid'] ?? null;
        $browsed = false;
        $isLoggedIn = Auth::guard('user')->user();
        if( !empty($isLoggedIn) ){
            // Check if the Customer activity of the given user ID
            // and action-type of PROPERTY_BROWSING exists
            $browsed = $this->customer_log_activities()->where('properties_id', $this->id)
                ->whereActionType( CustomerLogActivity::PROPERTY_BROWSING )
                ->where('customers_id', (int) $isLoggedIn->id)
                ->exists();
        }
        // When user hasn't logged in
        else {
            // // Check if the Guest activity of the given UUID and property ID exists
            $browsed = BeforeLoginCustomerLoginLogActivities::whereProperty( $this->id )
                ->whereUUID( $uuid )
                ->exists();
        }
        // Return the status
        return $browsed;
    }

    public function scopeNonFinishProperty($query)
    {
        return $query->where( self::STATUS_ID, '<>', PropertyStatus::FINISH_PUBLISH);
    }
}
