<?php

namespace App\Models;

use App\Model\LpProperty;
use Illuminate\Database\Eloquent\Model;

class LpPropertyStatus extends Model
{
    const APPROVAL_PENDING = 1;
    const PUBLISHED = 2;
    const PUBLICATION_LIMITED = 3;
    const NOT_POSTED = 3;
    const FINISH_PUBLISH = 4;

    const JPN_ID = [
        self::APPROVAL_PENDING => "1",
        self::PUBLISHED => "2",
        self::PUBLICATION_LIMITED => "3",
        self::NOT_POSTED => "3",
        self::FINISH_PUBLISH => "4",
    ];

    protected $table = 'lp_property_statuses';
    public $incrementing = false;
    public $timestamps = false;

    protected $casts = [
        'id' => 'int'
    ];

    protected $fillable = [
        'name',
        'label'
    ];

    public function properties()
    {
        return $this->hasMany(LpProperty::class, 'lp_property_statuses_id');
    }
}
