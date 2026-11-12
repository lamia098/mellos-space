<?php

return [
    'driver' => env('SESSION_DRIVER', 'file') === 'database' ? 'file' : env('SESSION_DRIVER', 'file'),
];
