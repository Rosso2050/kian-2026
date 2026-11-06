<?php

$urls = [
    'http://127.0.0.1:8000/en',
    'http://127.0.0.1:8000/ar/products',
    'http://127.0.0.1:8000/ar/products/category/8'
];
foreach ($urls as $u) {
    $h = @get_headers($u);
    echo $u . ' -> ' . ($h ? $h[0] : 'FAILED') . PHP_EOL;
}
