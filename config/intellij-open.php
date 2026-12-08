<?php

return [
    'product' => env('INTELLIJ_OPEN_PRODUCT', 'idea'),

    'code_ttl' => (int) env('INTELLIJ_OPEN_CODE_TTL', 120),

    'key_memo' => env('INTELLIJ_OPEN_KEY_MEMO', 'intellij-open {device}'),
];
