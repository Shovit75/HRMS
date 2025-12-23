<?php

return [

    'email_rate_limit' => env('EMAIL_RATE_LIMIT', 3),  // 3 tries
    'email_rate_limit_timeout' => env('EMAIL_RATE_LIMIT_TIMEOUT', 21600),  // 6 hours

    'ip_rate_limit' => env('IP_RATE_LIMIT', 3), // 3 tries
    'ip_rate_limit_timeout' => env('IP_RATE_LIMIT_TIMEOUT', 1800),  // 30 mins

];
