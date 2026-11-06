<?php
$css = file_get_contents('public/site-new/assets/css/demo4.min.css');
echo 'Contains btn-close: ' . (strpos($css, 'btn-close') !== false ? 'YES' : 'NO') . PHP_EOL;
echo 'Contains mobile-cart: ' . (strpos($css, 'mobile-cart') !== false ? 'YES' : 'NO') . PHP_EOL;
echo 'Contains cart-opened: ' . (strpos($css, 'cart-opened') !== false ? 'YES' : 'NO') . PHP_EOL;
echo 'Contains mobile-menu-close: ' . (strpos($css, 'mobile-menu-close') !== false ? 'YES' : 'NO') . PHP_EOL;
echo 'Contains mobile-menu-container: ' . (strpos($css, 'mobile-menu-container') !== false ? 'YES' : 'NO') . PHP_EOL;

if (preg_match_all('/([^{}]+btn-close[^{}]*)\{([^}]+)\}/i', $css, $matches)) {
    print_r($matches[0]);
}
if (preg_match_all('/([^{}]+mobile-cart[^{}]*)\{([^}]+)\}/i', $css, $matches2)) {
    print_r($matches2[0]);
}
