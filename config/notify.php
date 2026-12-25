<?php

return [

    

    'theme' => env('NOTIFY_THEME', 'light'),

    

    'timeout' => 5000,

    

    'preset-messages' => [
        
        'user-updated' => [
            'message' => 'The user has been updated successfully.',
            'type' => 'success',
            'model' => 'connect',
            'title' => 'User Updated',
        ],
    ],

];
