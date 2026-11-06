<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class EnhanceFinanceWorkflowTables extends Migration
{
    public function up()
    {
        if (Schema::hasTable('banks')) {
            Schema::table('banks', function (Blueprint $table) {
                if (!Schema::hasColumn('banks', 'wallet_number')) {
                    $table->string('wallet_number')->nullable()->after('name');
                }
                if (!Schema::hasColumn('banks', 'wallet_owner_name')) {
                    $table->string('wallet_owner_name')->nullable()->after('wallet_number');
                }
                if (!Schema::hasColumn('banks', 'daily_limit')) {
                    $table->decimal('daily_limit', 12, 2)->default(0)->after('wallet_owner_name');
                }
                if (!Schema::hasColumn('banks', 'monthly_limit')) {
                    $table->decimal('monthly_limit', 12, 2)->default(0)->after('daily_limit');
                }
                if (!Schema::hasColumn('banks', 'is_active')) {
                    $table->boolean('is_active')->default(1)->after('monthly_limit');
                }
                if (!Schema::hasColumn('banks', 'sort_order')) {
                    $table->integer('sort_order')->default(0)->after('is_active');
                }
            });
        }

        if (Schema::hasTable('deposits')) {
            Schema::table('deposits', function (Blueprint $table) {
                if (!Schema::hasColumn('deposits', 'transaction_number')) {
                    $table->string('transaction_number')->nullable()->after('trans_person');
                }
                if (!Schema::hasColumn('deposits', 'approved_by')) {
                    $table->unsignedBigInteger('approved_by')->nullable()->after('status');
                }
                if (!Schema::hasColumn('deposits', 'approved_at')) {
                    $table->timestamp('approved_at')->nullable()->after('approved_by');
                }
                if (!Schema::hasColumn('deposits', 'transaction_id')) {
                    $table->unsignedBigInteger('transaction_id')->nullable()->after('approved_at');
                }
            });
        }

        if (Schema::hasTable('withdrawals')) {
            Schema::table('withdrawals', function (Blueprint $table) {
                if (!Schema::hasColumn('withdrawals', 'wallet_owner_name')) {
                    $table->string('wallet_owner_name')->nullable()->after('payment_number');
                }
                if (!Schema::hasColumn('withdrawals', 'otp_code')) {
                    $table->string('otp_code')->nullable()->after('wallet_owner_name');
                }
                if (!Schema::hasColumn('withdrawals', 'otp_sent_at')) {
                    $table->timestamp('otp_sent_at')->nullable()->after('otp_code');
                }
                if (!Schema::hasColumn('withdrawals', 'otp_expires_at')) {
                    $table->timestamp('otp_expires_at')->nullable()->after('otp_sent_at');
                }
                if (!Schema::hasColumn('withdrawals', 'otp_verified_at')) {
                    $table->timestamp('otp_verified_at')->nullable()->after('otp_expires_at');
                }
                if (!Schema::hasColumn('withdrawals', 'frozen_at')) {
                    $table->timestamp('frozen_at')->nullable()->after('otp_verified_at');
                }
                if (!Schema::hasColumn('withdrawals', 'released_at')) {
                    $table->timestamp('released_at')->nullable()->after('frozen_at');
                }
                if (!Schema::hasColumn('withdrawals', 'transaction_id')) {
                    $table->unsignedBigInteger('transaction_id')->nullable()->after('released_at');
                }
            });
        }
    }

    public function down()
    {
        if (Schema::hasTable('withdrawals')) {
            Schema::table('withdrawals', function (Blueprint $table) {
                foreach ([
                    'wallet_owner_name',
                    'otp_code',
                    'otp_sent_at',
                    'otp_expires_at',
                    'otp_verified_at',
                    'frozen_at',
                    'released_at',
                    'transaction_id',
                ] as $column) {
                    if (Schema::hasColumn('withdrawals', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('deposits')) {
            Schema::table('deposits', function (Blueprint $table) {
                foreach ([
                    'transaction_number',
                    'approved_by',
                    'approved_at',
                    'transaction_id',
                ] as $column) {
                    if (Schema::hasColumn('deposits', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('banks')) {
            Schema::table('banks', function (Blueprint $table) {
                foreach ([
                    'wallet_number',
                    'wallet_owner_name',
                    'daily_limit',
                    'monthly_limit',
                    'is_active',
                    'sort_order',
                ] as $column) {
                    if (Schema::hasColumn('banks', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
}
