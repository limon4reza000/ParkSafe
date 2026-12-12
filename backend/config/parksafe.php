<?php

return [
    // PARKLY_* names are still read as a fallback so existing deployments keep their settings.
    'operator_commission_rate' => (float) env('PARKSAFE_OPERATOR_COMMISSION_RATE', env('PARKLY_OPERATOR_COMMISSION_RATE', 0.10)),
    'display_timezone' => env('PARKSAFE_DISPLAY_TIMEZONE', env('PARKLY_DISPLAY_TIMEZONE', 'Asia/Dhaka')),
];
