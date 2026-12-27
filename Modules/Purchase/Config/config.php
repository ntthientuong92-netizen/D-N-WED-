<?php
// return ['label' => 'Mua hàng', 'icon' => '🛒', 'color' => '#6366f1', 'enabled' => true, 'sort_order' => 190, 'group' => 'Chuỗi cung ứng', 'route' => '/modules/purchase'];

return [
    'label' => 'Mua hàng',
    'icon' => '🛒',
    'color' => '#6366f1',
    'enabled' => true,
    'sort_order' => 50,

    'permission' => 'access Purchase',
    'route_prefix' => 'modules/purchase',
    'api_prefix' => 'api/modules/purchase',

    'matching' => [
        'quantity_tolerance' => 0.0,
        'price_tolerance_percent' => 1.0,
        'auto_approve_within_tolerance' => false,
    ],

    'idempotency' => [
        'header' => 'Idempotency-Key',
        'ttl_hours' => 24,
    ],

    'ai' => [
        'enabled' => true,
        'queue' => 'default',
        'models' => [
            'delivery_delay' => 'pur_ai_01_delivery_delay',
            'invoice_matching' => 'pur_ai_02_invoice_matching',
        ],
    ],
];
