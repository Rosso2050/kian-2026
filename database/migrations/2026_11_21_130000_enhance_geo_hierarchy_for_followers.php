<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class EnhanceGeoHierarchyForFollowers extends Migration
{
    public function up()
    {
        // 1. Add columns to states table
        Schema::table('states', function (Blueprint $table) {
            if (!Schema::hasColumn('states', 'country_id')) {
                $table->unsignedInteger('country_id')->nullable()->default(59)->index();
            }
            if (!Schema::hasColumn('states', 'name_en')) {
                $table->string('name_en', 190)->nullable();
            }
        });

        // 2. Add state_id to cities table
        Schema::table('cities', function (Blueprint $table) {
            if (!Schema::hasColumn('cities', 'state_id')) {
                $table->unsignedInteger('state_id')->nullable()->index();
            }
        });

        // 3. Add governorate_id to followers table
        Schema::table('followers', function (Blueprint $table) {
            if (!Schema::hasColumn('followers', 'governorate_id')) {
                $table->unsignedInteger('governorate_id')->nullable()->index()->after('country_id');
            }
        });

        // 4. Data Migration: Populate Egypt's 27 states
        DB::table('states')->where('id', '<=', 27)->update(['country_id' => 59]);

        $cityToStateMap = [
            3929 => ['name_en' => 'Alexandria', 'state_id' => 4],
            3930 => ['name_en' => 'Aswan', 'state_id' => 22],
            3931 => ['name_en' => 'Asyut', 'state_id' => 20],
            3932 => ['name_en' => 'Beheira', 'state_id' => 13],
            3933 => ['name_en' => 'Beni Suef', 'state_id' => 16],
            3934 => ['name_en' => 'Cairo', 'state_id' => 1],
            3935 => ['name_en' => 'Dakahlia', 'state_id' => 8],
            3936 => ['name_en' => 'Damietta', 'state_id' => 14],
            3937 => ['name_en' => 'Faiyum', 'state_id' => 15],
            3938 => ['name_en' => 'Gharbia', 'state_id' => 12],
            3939 => ['name_en' => 'Giza', 'state_id' => 2],
            3940 => ['name_en' => 'Ismailia', 'state_id' => 6],
            3941 => ['name_en' => 'Kafr El Sheikh', 'state_id' => 11],
            3942 => ['name_en' => 'Luxor', 'state_id' => 21],
            3943 => ['name_en' => 'Matruh', 'state_id' => 23],
            3944 => ['name_en' => 'Minya', 'state_id' => 17],
            3945 => ['name_en' => 'Monufia', 'state_id' => 10],
            3946 => ['name_en' => 'New Valley', 'state_id' => 27],
            3947 => ['name_en' => 'North Sinai', 'state_id' => 24],
            3948 => ['name_en' => 'Port Said', 'state_id' => 7],
            3949 => ['name_en' => 'Qalyubia', 'state_id' => 3],
            3950 => ['name_en' => 'Qena', 'state_id' => 19],
            3951 => ['name_en' => 'Red Sea', 'state_id' => 26],
            3952 => ['name_en' => 'Sharqia', 'state_id' => 9],
            3953 => ['name_en' => 'Sohag', 'state_id' => 18],
            3954 => ['name_en' => 'South Sinai', 'state_id' => 25],
            3955 => ['name_en' => 'Suez', 'state_id' => 5],
        ];

        foreach ($cityToStateMap as $cityId => $info) {
            DB::table('states')->where('id', $info['state_id'])->update(['name_en' => $info['name_en']]);
            DB::table('cities')->where('id', $cityId)->update(['state_id' => $info['state_id']]);
            DB::table('followers')->where('country_id', 59)->where('city_id', $cityId)->update(['governorate_id' => $info['state_id']]);
        }

        // Set fallback governorate_id for any other Egyptian followers
        DB::table('followers')->where('country_id', 59)->whereNull('governorate_id')->update(['governorate_id' => 1]);

        // 5. For each non-Egypt country: Ensure exactly 1 governorate and 1 city
        $otherCountries = DB::table('countries')->where('id', '!=', 59)->get();
        foreach ($otherCountries as $c) {
            $nameAr = $c->name_ar ?: ($c->name_en ?: 'دولة');
            $nameEn = $c->name_en ?: ($c->name_ar ?: 'Country');

            // Find or create single state
            $state = DB::table('states')->where('country_id', $c->id)->first();
            if (!$state) {
                $stateId = DB::table('states')->insertGetId([
                    'name' => $nameAr,
                    'name_en' => $nameEn,
                    'country_id' => $c->id,
                ]);
            } else {
                $stateId = $state->id;
                DB::table('states')->where('id', $stateId)->update([
                    'name' => $nameAr,
                    'name_en' => $nameEn,
                ]);
            }

            // Find or create single city
            $city = DB::table('cities')->where('country_id', $c->id)->where('name_ar', $nameAr)->first();
            if (!$city) {
                $city = DB::table('cities')->where('country_id', $c->id)->first();
            }

            if (!$city) {
                $cityId = DB::table('cities')->insertGetId([
                    'country_id' => $c->id,
                    'state_id' => $stateId,
                    'name_ar' => $nameAr,
                    'name_en' => $nameEn,
                ]);
            } else {
                $cityId = $city->id;
                DB::table('cities')->where('id', $cityId)->update([
                    'state_id' => $stateId,
                    'name_ar' => $nameAr,
                    'name_en' => $nameEn,
                ]);
            }

            // Update followers of this country
            DB::table('followers')->where('country_id', $c->id)->update([
                'governorate_id' => $stateId,
                'city_id' => $cityId,
            ]);
        }
    }

    public function down()
    {
        Schema::table('followers', function (Blueprint $table) {
            if (Schema::hasColumn('followers', 'governorate_id')) {
                $table->dropColumn('governorate_id');
            }
        });
        Schema::table('cities', function (Blueprint $table) {
            if (Schema::hasColumn('cities', 'state_id')) {
                $table->dropColumn('state_id');
            }
        });
        Schema::table('states', function (Blueprint $table) {
            if (Schema::hasColumn('states', 'country_id')) {
                $table->dropColumn(['country_id', 'name_en']);
            }
        });
    }
}
