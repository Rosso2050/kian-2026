<?php
$css = file_get_contents('public/site-new/assets/css/demo4.min.css');
if (preg_match_all('/([^{}]+cart-toggle[^{}]*)\{([^}]+)\}/i', $css, $matches)) {
    print_r($matches[0]);
}
