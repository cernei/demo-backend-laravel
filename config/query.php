<?php

return [
    'access_log' => [
        'paginate' => 10,
        'table' => 'access_log',
        'where' => ['id', 'ip'],
        'select' => ['id', 'url', 'ip', 'referer', 'user_agent', 'created_at'],
    ],
    'users' => [
        'paginate' => 10,
        'table' => 'users',
        'where' => ['id'],
        'select' => ['id', 'name', 'email', 'created_at'],
    ],
    'admins' => [
        'paginate' => 10,
        'table' => 'admins',
        'where' => ['id'],
        'select' => ['id', 'roles.name as role', 'name', 'email', 'created_at'],
        'join' => [
            'roles' => ['admins.role_id', 'roles.id']
        ],
    ],
    'products' => [
        'paginate' => 10, // limit
        'join' => [
            'categories' => ['products.category_id', 'categories.id'],
        ],
        'table' => 'products',
        'where' => [],
        'whereFullText' => ['description'],
        'whereAISearch' => ['description'],
        'select' => ['id', 'name', 'description', 'price', 'categories.name as category', 'created_at'],
    ],
    'stock_locations' => [
        'paginate' => 10, // limit
        'table' => 'stock_locations',
        'where' => [],
        'select' => ['id', 'code'],
    ],
    'stock_items' => [
        'paginate' => 10, // limit
        'table' => 'stock_items',
        'join' => [
            'products' => ['stock_items.product_id', 'products.id'],
            'stock_locations' => ['stock_items.location_id', 'stock_locations.id']
        ],
        'where' => ['products.name'],
        'select' => ['id', 'products.name as product', 'stock_locations.code as location', 'quantity'],
    ],
    'orders' => [
        'paginate' => 10, // limit
        'table' => 'orders',
        'where' => ['email'],
        'select' => ['id', 'email', 'total_amount', 'status '],
    ],
    'categories' => [
        'paginate' => 10, // limit
        'table' => 'categories',
        'where' => ['name'],
        'select' => ['id', 'name'],
    ],
    'attributes' => [
        'paginate' => 10, // limit
        'table' => 'attributes',
        'where' => ['name'],
        'select' => ['id', 'name', 'created_at'],
    ],
    'roles' => [
        'paginate' => 10, // limit
        'table' => 'roles',
        'where' => [],
        'join' => [
            'admins' => ['roles.user_id', 'admins.id']
        ],
        'select' => ['id', 'name', 'permissions', 'admins.name as user', 'created_at'],
    ]
];
