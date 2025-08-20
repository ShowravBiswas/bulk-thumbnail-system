<?php

return [
    /*
    |--------------------------------------------------------------------------
    | User Tier Quotas
    |--------------------------------------------------------------------------
    |
    | Defines the maximum number of image URLs each user tier can submit
    | in a single bulk request.
    |
    */
    'quotas' => [
        'free' => 50,
        'pro' => 100,
        'enterprise' => 200,
    ],

    /*
    |--------------------------------------------------------------------------
    | Queue Prioritization Mapping
    |--------------------------------------------------------------------------
    |
    | Maps each user tier to a specific queue name. The queue worker will
    | process these in the order you specify in the `queue:work` command.
    |
    */
    'queues' => [
        'free' => 'low',
        'pro' => 'medium',
        'enterprise' => 'high',
    ],
];
