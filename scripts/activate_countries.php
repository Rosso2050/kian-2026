<?php

require_once __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Entities\Currency;
use App\Entities\CountryGroup;
use App\Entities\Country;
use Illuminate\Support\Facades\Cache;

echo "Seeding and activating countries...\n";

$currenciesData = [
    ['code' => 'SAR', 'name_ar' => 'ريال سعودي', 'name_en' => 'Saudi Riyal', 'symbol' => 'ر.س', 'exchange_rate_to_egp' => 13.05],
    ['code' => 'AED', 'name_ar' => 'درهم إماراتي', 'name_en' => 'UAE Dirham', 'symbol' => 'د.إ', 'exchange_rate_to_egp' => 13.34],
    ['code' => 'KWD', 'name_ar' => 'دينار كويتي', 'name_en' => 'Kuwaiti Dinar', 'symbol' => 'د.ك', 'exchange_rate_to_egp' => 159.50],
    ['code' => 'QAR', 'name_ar' => 'ريال قطري', 'name_en' => 'Qatari Riyal', 'symbol' => 'ر.ق', 'exchange_rate_to_egp' => 13.45],
    ['code' => 'OMR', 'name_ar' => 'ريال عماني', 'name_en' => 'Omani Rial', 'symbol' => 'ر.ع', 'exchange_rate_to_egp' => 127.20],
    ['code' => 'BHD', 'name_ar' => 'دينار بحريني', 'name_en' => 'Bahraini Dinar', 'symbol' => 'د.ب', 'exchange_rate_to_egp' => 130.00],
    ['code' => 'JOD', 'name_ar' => 'دينار أردني', 'name_en' => 'Jordanian Dinar', 'symbol' => 'د.أ', 'exchange_rate_to_egp' => 69.10],
];

foreach ($currenciesData as $c) {
    Currency::updateOrCreate(
        ['code' => $c['code']],
        [
            'name_ar' => $c['name_ar'],
            'name_en' => $c['name_en'],
            'symbol' => $c['symbol'],
            'symbol_position' => 'after',
            'decimal_places' => 2,
            'exchange_rate_to_egp' => $c['exchange_rate_to_egp'],
            'is_active' => true,
            'rounding_policy' => 'standard',
        ]
    );
    echo "Currency {$c['code']} saved.\n";
}

$groupsData = [
    [
        'code' => 'saudi',
        'name_ar' => 'المملكة العربية السعودية',
        'name_en' => 'Saudi Arabia',
        'currency_code' => 'SAR',
        'country_id' => 178,
        'sort_order' => 2,
    ],
    [
        'code' => 'uae',
        'name_ar' => 'الإمارات العربية المتحدة',
        'name_en' => 'United Arab Emirates',
        'currency_code' => 'AED',
        'country_id' => 2,
        'sort_order' => 3,
    ],
    [
        'code' => 'kuwait',
        'name_ar' => 'الكويت',
        'name_en' => 'Kuwait',
        'currency_code' => 'KWD',
        'country_id' => 112,
        'sort_order' => 4,
    ],
    [
        'code' => 'qatar',
        'name_ar' => 'دولة قطر',
        'name_en' => 'Qatar',
        'currency_code' => 'QAR',
        'country_id' => 173,
        'sort_order' => 5,
    ],
    [
        'code' => 'oman',
        'name_ar' => 'سلطنة عمان',
        'name_en' => 'Oman',
        'currency_code' => 'OMR',
        'country_id' => 159,
        'sort_order' => 6,
    ],
    [
        'code' => 'bahrain',
        'name_ar' => 'مملكة البحرين',
        'name_en' => 'Bahrain',
        'currency_code' => 'BHD',
        'country_id' => 21,
        'sort_order' => 7,
    ],
    [
        'code' => 'jordan',
        'name_ar' => 'المملكة الأردنية الهاشمية',
        'name_en' => 'Jordan',
        'currency_code' => 'JOD',
        'country_id' => 102,
        'sort_order' => 8,
    ],
];

foreach ($groupsData as $g) {
    $currency = Currency::where('code', $g['currency_code'])->first();
    $group = CountryGroup::updateOrCreate(
        ['code' => $g['code']],
        [
            'name_ar' => $g['name_ar'],
            'name_en' => $g['name_en'],
            'description' => 'سوق ' . $g['name_ar'] . ' - العملة ' . $currency->name_ar,
            'currency_id' => $currency->id,
            'currency_code' => $currency->code,
            'wallet_currency_id' => $currency->id,
            'wallet_currency_code' => $currency->code,
            'is_active' => true,
            'registration_open' => true,
            'amount_decimal_places' => 2,
            'sort_order' => $g['sort_order'],
        ]
    );

    $country = Country::find($g['country_id']);
    if ($country) {
        $country->update([
            'country_group_id' => $group->id,
            'is_market_active' => true,
            'registration_open' => true,
            'local_currency_id' => $currency->id,
            'sort_order' => $g['sort_order'],
        ]);
        echo "Country {$country->name_ar} (ID: {$country->id}) mapped to Group {$group->name_ar} (ID: {$group->id}).\n";
    }
}

Cache::forget('kian_country_groups_all');
Cache::forget('kian_country_groups_active');

$activeCount = app(\App\Services\CountryGroupService::class)->getActiveGroups()->count();
echo "SUCCESS: Active Country Groups Count = {$activeCount}\n";

