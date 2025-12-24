<?php

return [

    'email_rate_limit' => (int) env('EMAIL_RATE_LIMIT', 3),  // 3 tries
    'email_rate_limit_timeout' => (int) env('EMAIL_RATE_LIMIT_TIMEOUT', 21600),  // 6 hours

    'ip_rate_limit' => (int) env('IP_RATE_LIMIT', 3), // 3 tries
    'ip_rate_limit_timeout' => (int) env('IP_RATE_LIMIT_TIMEOUT', 1800),  // 30 mins

];
