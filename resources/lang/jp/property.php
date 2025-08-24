<?php

return [
    'create'                 => [
        'status'             => [
            'pending'        => '承認待ち',
            'published'      => '掲載',
            'limited'        => '掲載(限定)',
            'unpublished'    => '非掲載',
            'notpublish'     => '掲載終了',
            'partlyPublished' => '掲載(一部終了)',
        ],
        'button'             => [
            'customer'       => [
                'remove'     => '削除',
                'append'     => '条件を追加する'
            ],
            'upload'         => [
                'select'     => 'アップロード',
                'remove'     => '削除'
            ],
            'create'         => '作成する',
        ],
        'label'              => [
            'status'         => '状態',
            'disclosure'     => '公開範囲',
            'customer'       => [
                'homeMaker'  => 'ハウスメーカの顧客',
                'realEstate' => '不動産の顧客'
            ],
            'select'         => [
                'company'    => '法人',
                'user'       => '担当',
                'customer'   => '顧客'
            ],
            'condition'      => '建築条件',
            'location'       => '所在地',
            'price'          => '価格',
            'area'           => '土地面積',
            'contact'        => 'お問い合わせ先',
            'photo'          => '写真',
            'flyer'          => 'チラシ',
            'houseSurface'   => '建物面積',
            'houseLayout'    => '間取り',
            'dateBuilt'      => '完成時期(築年月)',
            'publicVisibility' => '公開範囲',
            'allRegisterCustomers' => '会員登録した「全」顧客',
            'partRegisteredCustomers' => '会員登録した「一部」顧客',
        ],
        'type'               => [
            'justLand'       => '土地',
            'newHouse'       => '新築建売',
            'secondHand'     => '中古住宅',
        ],
    ],

    'is_update_by_scraping'     => [
        'unknown'               => '更新方法不明',
        'updated_by_user'       => '手動更新',
        'updated_by_scraping'   => 'スクレーピングによる更新',
        'updated_by'            => '更新',
        'list'                  => [
            'create'            => '新規登録',
            'update'            => '更新',
            'delete'            => '掲載終了',
        ],
    ],

    'selling_price' => '土地価格 (万円)',
    'price_of_building' => '建物価格（万円)',
    'surface_area' => '建築面積',
];
