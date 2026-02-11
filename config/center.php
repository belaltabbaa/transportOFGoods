<?php

return [
    // super_admin behavior when user.center_id is null AND no X-Center-Id header
    // options: 'global' | 'header_required'
    'super_admin_mode' => env('SUPER_ADMIN_CENTER_MODE', 'global'),

    // header name used by super_admin to pin a center context
    'header_name' => env('CENTER_HEADER_NAME', 'X-Center-Id'),
];
