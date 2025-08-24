<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ZoningType extends Model
{
    protected $fillable = [
        'label',
    ];

    const RESIDENTIAL__LOW_ONE = 1;
    const RESIDENTIAL__LOW_TWO = 2;
    const RESIDENTIAL__MID_ONE = 3;
    const RESIDENTIAL__MID_ONE_2 = 4;
    const RESIDENTIAL__ONE = 5;
    const RESIDENTIAL__TWO = 6;
    const SEMI_RESIDENTIAL = 7;
    const RURAL_RESIDENTIAL = 8;
    const NEIGHBOURHOOD_COMMERCIAL = 9;
    const COMMERCIAL = 10;
    const SEMI_INDUSTRIAL = 11;
    const INDUSTRIAL = 12;
    const EXCLUSIVE_INDUSTRIAL = 13;
    const UNDESIGNATED = 14;

    const ALIAS_ZONING_TYPE = [
        ['id' => 1, 'label' => ['第一種低層住居専用地域', '一種低', '一低', '１種低', '１低','１種低層']],
        ['id' => 2, 'label' => ['第二種低層住居専用地域', 'ニ種低', 'ニ低', '２種低', '２低']],
        ['id' => 3, 'label' => ['第一種中高層住居専用地域', '一種中高', '一中高', '１種中高', '１中高']],
        ['id' => 4, 'label' => ['第二種中高層住居専用地域', 'ニ種中高', 'ニ中高', '２種中高', '２中高']],
        ['id' => 5, 'label' => ['第一種住居地域', '一種住', '一住', '１種住', '１住','１種住居']],
        ['id' => 6, 'label' => ['第二種住居地域', 'ニ種住', 'ニ住', '２種住', '２住','２種住居']],
        ['id' => 7, 'label' => ['準住居地域', '準住']],
        ['id' => 8, 'label' => ['田園住居地域', '田園', '田住']],
        ['id' => 9, 'label' => ['近隣商業地域', '近隣', '近商','近隣商業']],
        ['id' => 10, 'label' => ['商業地域', '商業']],
        ['id' => 11, 'label' => ['準工業地域','準工','準工業']],
        ['id' => 12, 'label' => ['工業専用地域','工専']],
        ['id' => 13, 'label' => ['工業地域', '工業']],
        ['id' => 14, 'label' => ['無指定']],
    ];

}
