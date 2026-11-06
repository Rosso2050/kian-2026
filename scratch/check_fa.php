<?php
$css = file_get_contents('public/site-new/assets/vendor/fontawesome-free/css/all.min.css');
echo "all.min.css fa-shopping-bag: " . (strpos($css, 'fa-shopping-bag') !== false ? 'YES' : 'NO') . PHP_EOL;
echo "all.min.css fa-shopping-cart: " . (strpos($css, 'fa-shopping-cart') !== false ? 'YES' : 'NO') . PHP_EOL;
$css2 = file_get_contents('public/site/css/font-awesome.min.css');
echo "font-awesome.min.css fa-shopping-bag: " . (strpos($css2, 'fa-shopping-bag') !== false ? 'YES' : 'NO') . PHP_EOL;
echo "font-awesome.min.css fa-shopping-cart: " . (strpos($css2, 'fa-shopping-cart') !== false ? 'YES' : 'NO') . PHP_EOL;
