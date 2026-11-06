<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsGrantedToFollowerDistsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('follower_dists', 'is_granted')) {
            Schema::table('follower_dists', function (Blueprint $table) {
                $table->boolean('is_granted')->default(0)->after('new_user_id');
                $table->unsignedInteger('granted_by')->nullable()->after('is_granted');
                $table->index('is_granted');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('follower_dists', 'is_granted')) {
            Schema::table('follower_dists', function (Blueprint $table) {
                $table->dropIndex(['is_granted']);
                $table->dropColumn(['is_granted', 'granted_by']);
            });
        }
    }
}
