<?php

$html = file_get_contents('http://127.0.0.1:8000/ar');
echo "HTML Length: " . strlen($html) . PHP_EOL;

$checks = [
    'gl-top-bar' => strpos($html, 'gl-top-bar') !== false,
    'gl-navbar' => strpos($html, 'gl-navbar') !== false,
    'gl-brand-tile' => strpos($html, 'gl-brand-tile') !== false,
    'gl-capsule-nav' => strpos($html, 'gl-capsule-nav') !== false,
    'gl-capsule-btn' => strpos($html, 'gl-capsule-btn') !== false,
    'gl-mesh' => strpos($html, 'gl-mesh') !== false,
    'gl-hero-badge' => strpos($html, 'gl-hero-badge') !== false,
    'gl-word' => strpos($html, 'gl-word') !== false,
    'gl-cta-primary' => strpos($html, 'gl-cta-primary') !== false,
    'gl-cta-secondary' => strpos($html, 'gl-cta-secondary') !== false,
    'gl-showcase-card' => strpos($html, 'gl-showcase-card') !== false,
    'mobile-menu-toggler' => strpos($html, 'mobile-menu-toggler') !== false,
    'mobile-menu-container' => strpos($html, 'mobile-menu-container') !== false,
    'kianCountryDropdown' => strpos($html, 'kianCountryDropdown') !== false,
    'cart-dropdown' => strpos($html, 'cart-dropdown') !== false,
    'Alexandria font loaded' => strpos($html, 'Alexandria') !== false,
];

$allPassed = true;
foreach ($checks as $name => $ok) {
    echo ($ok ? "✅ " : "❌ ") . $name . PHP_EOL;
    if (!$ok) $allPassed = false;
}

if ($allPassed) {
    echo "\n🎉 ALL GOLEARN ARCHITECTURE & RESPONSIVE COMPONENTS VERIFIED SUCCESSFULLY!\n";
} else {
    echo "\n⚠️ SOME COMPONENTS FAILED VERIFICATION!\n";
}
