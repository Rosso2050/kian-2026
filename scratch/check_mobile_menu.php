<?php
$css = file_get_contents('public/site-new/assets/css/demo4.min.css');
if (preg_match_all('/([^{}]+mobile-menu[^{}]*)\{([^}]+)\}/i', $css, $matches)) {
    foreach ($matches[0] as $m) {
        if (strlen($m) < 400) {
            echo $m . PHP_EOL;
        }
    }
}
