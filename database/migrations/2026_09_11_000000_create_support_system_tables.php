<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateSupportSystemTables extends Migration
{
    public function up()
    {
        if (Schema::hasTable('support_tickets')) {
            return;
        }

        Schema::create('support_departments', function (Blueprint $table) {
            $table->increments('id');
            $table->string('slug', 100)->unique();
            $table->string('name_ar', 191);
            $table->string('name_en', 191)->nullable();
            $table->text('description')->nullable();
            $table->tinyInteger('is_active')->default(1)->index();
            $table->tinyInteger('requires_week')->default(0)->index();
            $table->tinyInteger('automatic_response_enabled')->default(1)->index();
            $table->integer('sort_order')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('support_subdepartments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('support_department_id')->index();
            $table->string('slug', 100)->unique();
            $table->string('name_ar', 191);
            $table->string('name_en', 191)->nullable();
            $table->text('description')->nullable();
            $table->tinyInteger('is_active')->default(1)->index();
            $table->tinyInteger('requires_week')->default(0)->index();
            $table->tinyInteger('automatic_response_enabled')->default(1)->index();
            $table->integer('sort_order')->default(0)->index();
            $table->timestamps();

            $table->index(['support_department_id', 'is_active']);
        });

        Schema::create('support_settings', function (Blueprint $table) {
            $table->unsignedInteger('id')->primary();
            $table->tinyInteger('auto_response_enabled')->default(1);
            $table->tinyInteger('legacy_archive_enabled')->default(1);
            $table->integer('first_response_sla_minutes')->default(240);
            $table->integer('resolution_sla_minutes')->default(1440);
            $table->string('default_priority', 20)->default('normal');
            $table->timestamps();
        });

        Schema::create('support_tickets', function (Blueprint $table) {
            $table->increments('id');
            $table->string('ticket_no', 30)->unique();
            $table->unsignedInteger('user_id')->index();
            $table->unsignedInteger('legacy_question_id')->nullable()->index();
            $table->unsignedInteger('support_department_id')->index();
            $table->unsignedInteger('support_subdepartment_id')->nullable()->index();
            $table->unsignedInteger('week_id')->nullable()->index();
            $table->string('subject', 255);
            $table->string('status', 30)->default('new')->index();
            $table->string('priority', 20)->default('normal')->index();
            $table->unsignedInteger('assigned_admin_id')->nullable()->index();
            $table->tinyInteger('is_legacy')->default(0)->index();
            $table->tinyInteger('auto_response_enabled')->default(1);
            $table->tinyInteger('requires_manual_review')->default(0)->index();
            $table->tinyInteger('auto_resolution')->default(1);
            $table->timestamp('last_message_at')->nullable()->index();
            $table->timestamp('resolved_at')->nullable()->index();
            $table->timestamp('closed_at')->nullable()->index();
            $table->timestamp('rated_at')->nullable()->index();
            $table->text('resolution_note')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['support_department_id', 'support_subdepartment_id']);
        });

        Schema::create('support_messages', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('support_ticket_id')->index();
            $table->unsignedInteger('sender_user_id')->nullable()->index();
            $table->unsignedInteger('sender_admin_id')->nullable()->index();
            $table->string('type', 20)->default('customer')->index(); // customer, admin, system, automated, internal
            $table->tinyInteger('is_internal')->default(0)->index();
            $table->text('message');
            $table->unsignedInteger('legacy_question_id')->nullable()->index();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['support_ticket_id', 'created_at']);
        });

        Schema::create('support_message_attachments', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('support_message_id')->index();
            $table->string('storage_disk', 30)->default('local');
            $table->string('path', 500);
            $table->string('original_name', 255)->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->string('extension', 20)->nullable();
            $table->unsignedBigInteger('size')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('sha1', 64)->nullable()->index();
            $table->timestamps();
        });

        Schema::create('support_ticket_ratings', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('support_ticket_id')->unique();
            $table->unsignedInteger('user_id')->index();
            $table->tinyInteger('rating');
            $table->text('comment')->nullable();
            $table->timestamp('rated_at')->nullable();
            $table->timestamps();
        });

        Schema::create('support_ticket_logs', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('support_ticket_id')->index();
            $table->unsignedInteger('actor_user_id')->nullable()->index();
            $table->string('action', 50)->index();
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        DB::table('support_settings')->insertOrIgnore([
            'id' => 1,
            'auto_response_enabled' => 1,
            'legacy_archive_enabled' => 1,
            'first_response_sla_minutes' => 240,
            'resolution_sla_minutes' => 1440,
            'default_priority' => 'normal',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $departments = [
            ['slug' => 'account-balance', 'name_ar' => 'رصيد وحساب', 'name_en' => 'Account & Balance', 'requires_week' => 0, 'automatic_response_enabled' => 1, 'sort_order' => 10],
            ['slug' => 'commissions', 'name_ar' => 'العمولات', 'name_en' => 'Commissions', 'requires_week' => 1, 'automatic_response_enabled' => 1, 'sort_order' => 20],
            ['slug' => 'packages', 'name_ar' => 'الباقات', 'name_en' => 'Packages', 'requires_week' => 0, 'automatic_response_enabled' => 1, 'sort_order' => 30],
            ['slug' => 'promotions', 'name_ar' => 'البروموهات', 'name_en' => 'Promotions', 'requires_week' => 0, 'automatic_response_enabled' => 1, 'sort_order' => 40],
            ['slug' => 'payments', 'name_ar' => 'المدفوعات', 'name_en' => 'Payments', 'requires_week' => 0, 'automatic_response_enabled' => 1, 'sort_order' => 50],
            ['slug' => 'technical-support', 'name_ar' => 'الدعم الفني', 'name_en' => 'Technical Support', 'requires_week' => 0, 'automatic_response_enabled' => 0, 'sort_order' => 60],
            ['slug' => 'other', 'name_ar' => 'أخرى', 'name_en' => 'Other', 'requires_week' => 0, 'automatic_response_enabled' => 0, 'sort_order' => 70],
        ];

        foreach ($departments as $department) {
            DB::table('support_departments')->updateOrInsert(
                ['slug' => $department['slug']],
                array_merge($department, ['updated_at' => now(), 'created_at' => now()])
            );
        }

        $departmentIds = DB::table('support_departments')->pluck('id', 'slug');
        $subs = [
            ['dept' => 'account-balance', 'slug' => 'money-balance', 'name_ar' => 'رصيد الأموال', 'name_en' => 'Money Balance', 'requires_week' => 0],
            ['dept' => 'account-balance', 'slug' => 'purchase-balance', 'name_ar' => 'رصيد المشتريات', 'name_en' => 'Purchase Balance', 'requires_week' => 0],
            ['dept' => 'account-balance', 'slug' => 'available-balance', 'name_ar' => 'الرصيد المتاح', 'name_en' => 'Available Balance', 'requires_week' => 0],
            ['dept' => 'account-balance', 'slug' => 'withdrawal', 'name_ar' => 'السحب', 'name_en' => 'Withdrawal', 'requires_week' => 0],
            ['dept' => 'account-balance', 'slug' => 'deposit', 'name_ar' => 'الإيداع', 'name_en' => 'Deposit', 'requires_week' => 0],
            ['dept' => 'commissions', 'slug' => 'balance-commission', 'name_ar' => 'توازن', 'name_en' => 'Balance Commission', 'requires_week' => 1],
            ['dept' => 'commissions', 'slug' => 'direct-commission', 'name_ar' => 'عمولة مباشرة', 'name_en' => 'Direct Commission', 'requires_week' => 1],
            ['dept' => 'commissions', 'slug' => 'promo', 'name_ar' => 'برومو', 'name_en' => 'Promo', 'requires_week' => 1],
            ['dept' => 'commissions', 'slug' => 'bonus', 'name_ar' => 'بونص', 'name_en' => 'Bonus', 'requires_week' => 1],
            ['dept' => 'commissions', 'slug' => 'other-commission', 'name_ar' => 'أخرى', 'name_en' => 'Other', 'requires_week' => 1],
            ['dept' => 'packages', 'slug' => 'buy-package', 'name_ar' => 'شراء باقة', 'name_en' => 'Buy Package', 'requires_week' => 0],
            ['dept' => 'packages', 'slug' => 'activate-package', 'name_ar' => 'تفعيل باقة', 'name_en' => 'Activate Package', 'requires_week' => 0],
            ['dept' => 'packages', 'slug' => 'renew-package', 'name_ar' => 'تجديد باقة', 'name_en' => 'Renew Package', 'requires_week' => 0],
            ['dept' => 'packages', 'slug' => 'package-issue', 'name_ar' => 'مشكلة في الباقة', 'name_en' => 'Package Issue', 'requires_week' => 0],
            ['dept' => 'packages', 'slug' => 'available-packages', 'name_ar' => 'الباقات المتاحة', 'name_en' => 'Available Packages', 'requires_week' => 0],
            ['dept' => 'promotions', 'slug' => 'promo', 'name_ar' => 'برومو', 'name_en' => 'Promo', 'requires_week' => 0],
            ['dept' => 'promotions', 'slug' => 'discount-code', 'name_ar' => 'كود خصم', 'name_en' => 'Discount Code', 'requires_week' => 0],
            ['dept' => 'promotions', 'slug' => 'reward', 'name_ar' => 'مكافأة', 'name_en' => 'Reward', 'requires_week' => 0],
            ['dept' => 'promotions', 'slug' => 'offer', 'name_ar' => 'عرض', 'name_en' => 'Offer', 'requires_week' => 0],
            ['dept' => 'payments', 'slug' => 'payment', 'name_ar' => 'الدفع', 'name_en' => 'Payment', 'requires_week' => 0],
            ['dept' => 'payments', 'slug' => 'payment-issue', 'name_ar' => 'عملية دفع', 'name_en' => 'Payment Operation', 'requires_week' => 0],
            ['dept' => 'payments', 'slug' => 'deduct-from-balance', 'name_ar' => 'خصم من الرصيد', 'name_en' => 'Deduction from Balance', 'requires_week' => 0],
            ['dept' => 'payments', 'slug' => 'online-payment', 'name_ar' => 'الدفع أونلاين', 'name_en' => 'Online Payment', 'requires_week' => 0],
            ['dept' => 'technical-support', 'slug' => 'website', 'name_ar' => 'مشكلة في الموقع', 'name_en' => 'Website Issue', 'requires_week' => 0],
            ['dept' => 'technical-support', 'slug' => 'account', 'name_ar' => 'مشكلة في الحساب', 'name_en' => 'Account Issue', 'requires_week' => 0],
            ['dept' => 'technical-support', 'slug' => 'login', 'name_ar' => 'مشكلة في تسجيل الدخول', 'name_en' => 'Login Issue', 'requires_week' => 0],
            ['dept' => 'technical-support', 'slug' => 'page', 'name_ar' => 'مشكلة في صفحة معينة', 'name_en' => 'Specific Page Issue', 'requires_week' => 0],
            ['dept' => 'technical-support', 'slug' => 'system-error', 'name_ar' => 'خطأ بالنظام', 'name_en' => 'System Error', 'requires_week' => 0],
            ['dept' => 'other', 'slug' => 'other', 'name_ar' => 'استفسار آخر', 'name_en' => 'Other Inquiry', 'requires_week' => 0],
        ];

        foreach ($subs as $index => $sub) {
            if (!isset($departmentIds[$sub['dept']])) {
                continue;
            }

            DB::table('support_subdepartments')->updateOrInsert(
                ['slug' => $sub['slug']],
                [
                    'support_department_id' => $departmentIds[$sub['dept']],
                    'slug' => $sub['slug'],
                    'name_ar' => $sub['name_ar'],
                    'name_en' => $sub['name_en'],
                    'description' => null,
                    'is_active' => 1,
                    'requires_week' => (int) $sub['requires_week'],
                    'automatic_response_enabled' => 1,
                    'sort_order' => $index + 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    public function down()
    {
        Schema::dropIfExists('support_ticket_logs');
        Schema::dropIfExists('support_ticket_ratings');
        Schema::dropIfExists('support_message_attachments');
        Schema::dropIfExists('support_messages');
        Schema::dropIfExists('support_tickets');
        Schema::dropIfExists('support_settings');
        Schema::dropIfExists('support_subdepartments');
        Schema::dropIfExists('support_departments');
    }
}
