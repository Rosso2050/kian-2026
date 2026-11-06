<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * Migration: Seed Egypt group, EGP currency, and Egypt commission plan.
 *
 * This migration is IDEMPOTENT - safe to run multiple times.
 * It will NOT:
 *   - Change existing user balances
 *   - Re-calculate existing commissions
 *   - Modify existing order prices
 *   - Change anyone's position in the binary tree
 *
 * It WILL:
 *   - Create the EGP currency record
 *   - Create the Egypt country group
 *   - Create the Egypt commission plan matching current constants:
 *       DirectCommissionPercent = 0.5 (50%)
 *       BinaryPromo settings from binary_promos table
 *       AnnualRenewFees = 500
 *   - Link Egyptian country record (iso2='EG') to Egypt group
 *   - Set Egypt as default registration country
 *   - Assign all existing users to Egypt group (country_group_id NULL → Egypt)
 *   - Record the assignment in user_country_group_history (source: system_migration)
 *
 * Users with country_group_id already set are SKIPPED.
 */
class SeedEgyptGroupAndMigrateExistingUsers extends Migration
{
    public function up()
    {
        $now = Carbon::now();

        // ──────────────────────────────────────────────────────────────
        // 1. EGP Currency
        // ──────────────────────────────────────────────────────────────
        $egpId = DB::table('currencies')->where('code', 'EGP')->value('id');

        if (!$egpId) {
            $egpId = DB::table('currencies')->insertGetId([
                'code'                         => 'EGP',
                'name_ar'                      => 'جنيه مصري',
                'name_en'                      => 'Egyptian Pound',
                'symbol'                       => 'ج.م',
                'symbol_position'              => 'after',
                'decimal_places'               => 2,
                'thousands_separator'          => ',',
                'decimal_separator'            => '.',
                'exchange_rate_to_egp'         => 1.000000,
                'rate_updated_at'              => $now,
                'rate_staleness_warning_hours' => 8760, // EGP never stale (it IS the reference)
                'is_active'                    => 1,
                'rounding_policy'              => 'standard',
                'created_at'                   => $now,
                'updated_at'                   => $now,
            ]);
        }

        // ──────────────────────────────────────────────────────────────
        // 2. Egypt Country Group
        // ──────────────────────────────────────────────────────────────
        $egyptGroupId = DB::table('country_groups')->where('code', 'egypt')->value('id');

        if (!$egyptGroupId) {
            $egyptGroupId = DB::table('country_groups')->insertGetId([
                'name_ar'              => 'مجموعة مصر',
                'name_en'              => 'Egypt Group',
                'description'         => 'السوق المصري - العملة جنيه مصري',
                'code'                => 'egypt',
                'currency_id'         => $egpId,
                'currency_code'       => 'EGP',
                'wallet_currency_id'  => $egpId,
                'wallet_currency_code'=> 'EGP',
                'is_active'           => 1,
                'registration_open'   => 1,
                'amount_decimal_places' => 2,
                'sort_order'          => 1,
                'admin_notes'         => 'تم إنشاؤه تلقائيا بواسطة migration الترحيل',
                'created_at'          => $now,
                'updated_at'          => $now,
            ]);
        }

        // ──────────────────────────────────────────────────────────────
        // 3. Egypt Commission Plan (mirrors current hardcoded constants)
        // ──────────────────────────────────────────────────────────────
        $planExists = DB::table('commission_plans')
            ->where('country_group_id', $egyptGroupId)
            ->where('status', 'active')
            ->exists();

        if (!$planExists) {
            // Read current BinaryPromo settings (row id=1)
            $binaryPromo = DB::table('binary_promos')->find(1);

            $planId = DB::table('commission_plans')->insertGetId([
                'country_group_id'                  => $egyptGroupId,
                'name'                              => 'الخطة المصرية الأساسية v1',
                'description'                       => 'خطة العمولات المصرية المستنسخة من الإعدادات الحالية للنظام',
                'version_tag'                       => 'v1-egypt-2026',
                'status'                            => 'active',
                'effective_from'                    => $now,
                'effective_to'                      => null,

                // Direct commission: percentage mode (50%) - current system behaviour
                'direct_commission_type'            => 'percentage',
                'direct_commission_fixed_amount'    => 0,
                'direct_commission_percent'         => 0.5, // = DirectCommissionPercent constant
                'honour_product_cashback_override'  => 1,

                // Binary commission - from BinaryPromo row 1
                'bv_per_check'                      => 10, // current bv_balance default
                'binary_default_check_amount'       => $binaryPromo ? $binaryPromo->default_check_amount : 0,
                'binary_new_member_check_amount'    => 300, // hardcoded in get_user_binary_check_context
                'binary_new_member_months'          => 2,
                'binary_station_2_condition'        => $binaryPromo ? $binaryPromo->station_2_condition : 0,
                'binary_station_2_check_amount'     => $binaryPromo ? $binaryPromo->station_2_check_amount : 0,
                'binary_station_3_condition'        => $binaryPromo ? $binaryPromo->station_3_condition : 0,
                'binary_station_3_check_amount'     => $binaryPromo ? $binaryPromo->station_3_check_amount : 0,
                'binary_station_4_condition'        => $binaryPromo ? $binaryPromo->station_4_condition : 0,
                'binary_station_4_check_amount'     => $binaryPromo ? $binaryPromo->station_4_check_amount : 0,
                'binary_station_5_condition'        => $binaryPromo ? $binaryPromo->station_5_condition : 0,
                'binary_station_5_check_amount'     => $binaryPromo ? $binaryPromo->station_5_check_amount : 0,

                // Annual renewal fee (AnnualRenewFees constant = 500)
                'annual_renewal_fee_per_node'       => 500,

                'created_by'  => null,
                'approved_by' => null,
                'approved_at' => $now,
                'change_notes'=> 'خطة مصر الأساسية - مُنشأة تلقائياً من الثوابت الحالية للنظام',
                'created_at'  => $now,
                'updated_at'  => $now,
            ]);
        }

        // ──────────────────────────────────────────────────────────────
        // 4. Clean duplicates & Link Egypt country record to Egypt group
        // ──────────────────────────────────────────────────────────────
        // In legacy database, countries had duplicate rows. Deduplicate safely:
        $distinctCountries = DB::table('countries')
            ->select('id', 'name_ar', 'name_fr', 'name_en', 'code')
            ->groupBy('id', 'name_ar', 'name_fr', 'name_en', 'code')
            ->get();

        if ($distinctCountries->count() < DB::table('countries')->count()) {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
            DB::table('countries')->truncate();
            foreach ($distinctCountries as $c) {
                DB::table('countries')->insert((array)$c);
            }
            try {
                DB::statement('ALTER TABLE countries ADD PRIMARY KEY (id)');
            } catch (\Exception $e) {
                // Primary key already exists or cannot be added
            }
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }

        // Populate iso2 for known existing countries from their code
        $countryCodes = [
            'eg' => ['iso2' => 'EG', 'iso3' => 'EGY', 'phone' => '+20', 'tz' => 'Africa/Cairo'],
            'ae' => ['iso2' => 'AE', 'iso3' => 'ARE', 'phone' => '+971', 'tz' => 'Asia/Dubai'],
            'sa' => ['iso2' => 'SA', 'iso3' => 'SAU', 'phone' => '+966', 'tz' => 'Asia/Riyadh'],
            'kw' => ['iso2' => 'KW', 'iso3' => 'KWT', 'phone' => '+965', 'tz' => 'Asia/Kuwait'],
            'bh' => ['iso2' => 'BH', 'iso3' => 'BHR', 'phone' => '+973', 'tz' => 'Asia/Bahrain'],
            'qa' => ['iso2' => 'QA', 'iso3' => 'QAT', 'phone' => '+974', 'tz' => 'Asia/Qatar'],
            'om' => ['iso2' => 'OM', 'iso3' => 'OMN', 'phone' => '+968', 'tz' => 'Asia/Muscat'],
            'jo' => ['iso2' => 'JO', 'iso3' => 'JOR', 'phone' => '+962', 'tz' => 'Asia/Amman'],
            'lb' => ['iso2' => 'LB', 'iso3' => 'LBN', 'phone' => '+961', 'tz' => 'Asia/Beirut'],
            'iq' => ['iso2' => 'IQ', 'iso3' => 'IRQ', 'phone' => '+964', 'tz' => 'Asia/Baghdad'],
            'ly' => ['iso2' => 'LY', 'iso3' => 'LBY', 'phone' => '+218', 'tz' => 'Africa/Tripoli'],
            'sd' => ['iso2' => 'SD', 'iso3' => 'SDN', 'phone' => '+249', 'tz' => 'Africa/Khartoum'],
            'ye' => ['iso2' => 'YE', 'iso3' => 'YEM', 'phone' => '+967', 'tz' => 'Asia/Aden'],
        ];

        foreach ($countryCodes as $cCode => $meta) {
            DB::table('countries')
                ->where('code', $cCode)
                ->update([
                    'iso2'         => $meta['iso2'],
                    'iso3'         => $meta['iso3'],
                    'phone_prefix' => $meta['phone'],
                    'timezone'     => $meta['tz'],
                ]);
        }

        // Link Egypt specifically to Egypt country group
        DB::table('countries')
            ->where(function ($q) {
                $q->where('code', 'eg')
                  ->orWhere('iso2', 'EG')
                  ->orWhere('name_en', 'Egypt')
                  ->orWhere('name_ar', 'like', '%مصر%');
            })
            ->update([
                'country_group_id'  => $egyptGroupId,
                'iso2'              => 'EG',
                'iso3'              => 'EGY',
                'is_market_active'  => 1,
                'registration_open' => 1,
                'is_system_default' => 1,
                'local_currency_id' => $egpId,
                'timezone'          => 'Africa/Cairo',
                'phone_prefix'      => '+20',
            ]);

        // ──────────────────────────────────────────────────────────────
        // 5. Assign all existing users with NULL country_group_id to Egypt
        //    Process in batches to avoid memory issues on large tables.
        // ──────────────────────────────────────────────────────────────
        $batchSize = 500;
        $processedCount = 0;

        DB::table('users')
            ->whereNull('country_group_id')
            ->orderBy('id')
            ->chunk($batchSize, function ($users) use ($egyptGroupId, $now, &$processedCount) {
                $userIds = $users->pluck('id')->toArray();

                // Update users
                DB::table('users')
                    ->whereIn('id', $userIds)
                    ->update([
                        'country_group_id'     => $egyptGroupId,
                        'wallet_currency_code'  => 'EGP',
                    ]);

                // Insert history records
                $historyRows = [];
                foreach ($users as $user) {
                    $historyRows[] = [
                        'user_id'               => $user->id,
                        'old_country_group_id'  => null,
                        'old_country_group_code'=> null,
                        'old_wallet_currency_code' => null,
                        'new_country_group_id'  => $egyptGroupId,
                        'new_country_group_code'=> 'egypt',
                        'new_wallet_currency_code' => 'EGP',
                        'effective_from'        => $now,
                        'changed_by'            => null,
                        'reason'                => 'إعداد النظام متعدد الدول - ترحيل الأعضاء الحاليين إلى مجموعة مصر',
                        'change_source'         => 'system_migration',
                        'created_at'            => $now,
                        'updated_at'            => $now,
                    ];
                }

                DB::table('user_country_group_history')->insert($historyRows);
                $processedCount += count($userIds);
            });

        // ──────────────────────────────────────────────────────────────
        // 6. Seed product_group_pricing for existing products → Egypt group
        //    Only inserts rows that don't already exist.
        //    Uses current product prices so Egyptian market is unchanged.
        // ──────────────────────────────────────────────────────────────
        DB::table('products')
            ->select('id', 'product_price', 'basic_price', 'product_price_discounted', 'product_bv', 'product_cashback')
            ->orderBy('id')
            ->chunk(200, function ($products) use ($egyptGroupId, $now) {
                foreach ($products as $product) {
                    $exists = DB::table('product_group_pricing')
                        ->where('product_id', $product->id)
                        ->where('country_group_id', $egyptGroupId)
                        ->exists();

                    if (!$exists) {
                        DB::table('product_group_pricing')->insert([
                            'product_id'               => $product->id,
                            'country_group_id'         => $egyptGroupId,
                            'price'                    => $product->product_price ?? 0,
                            'basic_price'              => $product->basic_price,
                            'price_discounted'         => $product->product_price_discounted,
                            'currency_code'            => 'EGP',
                            'product_bv'               => $product->product_bv ?? 0,
                            'direct_commission_amount' => $product->product_cashback,
                            'is_visible'               => 1,
                            'is_purchasable'           => 1,
                            'updated_by'               => null,
                            'created_at'               => $now,
                            'updated_at'               => $now,
                        ]);
                    }
                }
            });
    }

    public function down()
    {
        // Remove seeded data - only if it came from this migration
        // We do NOT remove user_country_group_history rows (audit trail must be preserved)

        DB::table('product_group_pricing')
            ->whereExists(function ($q) {
                $q->select(DB::raw(1))
                  ->from('country_groups')
                  ->whereRaw('country_groups.id = product_group_pricing.country_group_id')
                  ->where('code', 'egypt');
            })
            ->delete();

        DB::table('commission_plans')
            ->whereExists(function ($q) {
                $q->select(DB::raw(1))
                  ->from('country_groups')
                  ->whereRaw('country_groups.id = commission_plans.country_group_id')
                  ->where('code', 'egypt');
            })
            ->delete();

        // Reset users (NOT deleting history - it stays for audit)
        DB::table('users')
            ->whereExists(function ($q) {
                $q->select(DB::raw(1))
                  ->from('country_groups')
                  ->whereRaw('country_groups.id = users.country_group_id')
                  ->where('code', 'egypt');
            })
            ->update(['country_group_id' => null, 'wallet_currency_code' => null]);

        DB::table('country_groups')->where('code', 'egypt')->delete();
        DB::table('currencies')->where('code', 'EGP')->delete();
    }
}
