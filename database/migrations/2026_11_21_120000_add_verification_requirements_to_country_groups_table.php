<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddVerificationRequirementsToCountryGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('country_groups', function (Blueprint $table) {
            if (!Schema::hasColumn('country_groups', 'require_voice_recording')) {
                $table->boolean('require_voice_recording')
                    ->default(false)
                    ->after('registration_open')
                    ->comment('Whether user activation and fund transfer require voice recording');
            }

            if (!Schema::hasColumn('country_groups', 'require_contract_upload')) {
                $table->boolean('require_contract_upload')
                    ->default(false)
                    ->after('require_voice_recording')
                    ->comment('Whether user activation and fund transfer require signed contract upload');
            }
        });

        // Set default to ON for Egypt group as requested
        DB::table('country_groups')
            ->where('code', 'egypt')
            ->update([
                'require_voice_recording' => true,
                'require_contract_upload' => true,
            ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('country_groups', function (Blueprint $table) {
            if (Schema::hasColumn('country_groups', 'require_contract_upload')) {
                $table->dropColumn('require_contract_upload');
            }
            if (Schema::hasColumn('country_groups', 'require_voice_recording')) {
                $table->dropColumn('require_voice_recording');
            }
        });
    }
}
