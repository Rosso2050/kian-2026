<?php

use Illuminate\Support\Facades\Route;
use \Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group(['prefix' => LaravelLocalization::setLocale(), 'middleware' => ['localize']], function () {


    Route::get('temp_convert_pc_nutrition_to_general', 'HomeController@temp_convert_pc_nutrition_to_general');
    Route::get('test', 'HomeController@test');
    Route::get('fix/generate_nodes', 'FixController@generateNodes');
    Route::get('create_user_rank', 'HomeController@create_user_rank');
    Route::get('/', 'GuestController@index')->name('home');
    Route::get('privacy_policy', 'GuestController@privacy_policy')->name('privacy_policy');
    Route::get('/medical/card', function () {
        return redirect('https://medical-card.kianorg.com/');
    })->name('medical.card');
    Route::get('/home', 'GuestController@index');
    Route::get('/about', 'GuestController@about')->name('about');
    Route::group(['prefix' => 'NewStart'], function () {
        Route::get('/', 'GuestController@follower_create')->name('followers.create');
        Route::post('store', 'GuestController@follower_store')->name('followers.store');
    });
    Route::get('/register', 'Auth\RegisterController@register')->name('register');
    Route::post('/register', 'Auth\RegisterController@register_store')->name('register_store');
    Route::group(['prefix' => 'contact'], function () {
        Route::get('/', 'SupportController@landing')->name('contact');
        Route::post('/store', 'GuestController@contact_store')->name('contact.store');

    });

    Route::group(['prefix' => 'dashboard'], function () {
        Route::get('/', 'SiteController@user_dashboard')->name('site.user.dashboard');
        Route::get('/account_summary', 'SiteController@user_dashboard_account_summary')->name('site.user.dashboard.account_summary');
        Route::get('/network_summary', 'SiteController@user_dashboard_network_summary')->name('site.user.dashboard.network_summary');
        Route::post('store', 'GuestController@follower_store');
    });
    Route::group(['prefix' => 'coupons'], function () {
        Route::get('/', 'SiteController@coupons')->name('site.coupons');
        Route::get('/activate/{id}', 'SiteController@coupons_activate')->name('site.coupons.activate');
    });
    Route::group(['prefix' => 'messages'], function () {
        Route::get('/', 'SupportController@index')->name('site.messages');
    });
    Route::group(['prefix' => 'support'], function () {
        Route::get('/', 'SupportController@index')->name('site.support.index');
        Route::get('/create', 'SupportController@create')->name('site.support.create');
        Route::post('/store', 'SupportController@store')->name('site.support.store');
        Route::post('/suggest', 'SupportController@suggest')->name('site.support.suggest');
        Route::get('/legacy', 'SupportController@legacy')->name('site.support.legacy');
        Route::get('/subdepartments/{departmentId}', 'SupportController@subdepartments')->name('site.support.subdepartments');
        Route::get('/ticket/{ticketId}', 'SupportController@show')->name('site.support.show');
        Route::post('/ticket/{ticketId}/reply', 'SupportController@reply')->name('site.support.reply');
        Route::post('/ticket/{ticketId}/close', 'SupportController@close')->name('site.support.close');
        Route::post('/ticket/{ticketId}/rate', 'SupportController@rate')->name('site.support.rate');
        Route::get('/attachment/{attachmentId}', 'SupportController@attachment')->name('site.support.attachment');
    });
    Route::get('/checks', 'SiteController@checks')->name('site.checks');
    Route::group(['prefix' => 'ranks'], function () {
        Route::get('/', 'SiteController@ranks')->name('site.ranks');
    });
    Route::group(['prefix' => 'profile'], function () {
        Route::get('/', 'SiteController@profile')->name('site.profile');
        Route::post('/update', 'SiteController@profile_update')->name('site.profile.update');
    });
    Route::group(['prefix' => 'medical/cards'], function () {
        Route::get('/', 'SiteController@medical_cards')->name('site.user.medical_cards');
    });
    Route::group(['prefix' => 'user/courses'], function () {
        Route::get('/', 'SiteController@user_courses')->name('site.user.user_courses');
    });

    Route::group(['prefix' => 'deposit'], function () {
        Route::get('/', 'SiteController@deposits')->name('site.deposits');
        Route::post('/store', 'SiteController@deposits_store')->name('site.deposits.store');
    });
    Route::group(['prefix' => 'withdraw'], function () {
        Route::get('/', 'SiteController@withdraws')->name('site.withdraws');
        Route::post('/store', 'SiteController@withdraws_store')->name('site.withdraws.store');
    });
    Route::get('/set-country-group/{id}', 'GuestController@setCountryGroup')->name('set.country_group');
    Route::group(['prefix' => 'products'], function () {
        Route::get('/', 'GuestController@shop_index')->name('shop.index');
        Route::get('/category/{category_id}', 'GuestController@category_show')->name('category.show');
        Route::get('/{product_id}', 'GuestController@product_show')->name('product.show');
    });

    // Fawaterk payment callbacks / webhook (no auth — gateway redirects & posts here)
    Route::group(['prefix' => 'fawaterk'], function () {
        Route::get('/success', 'Web\FawaterkController@success')->name('fawaterk.success');
        Route::get('/fail', 'Web\FawaterkController@fail')->name('fawaterk.fail');
        Route::get('/pending', 'Web\FawaterkController@pending')->name('fawaterk.pending');
        Route::post('/webhook', 'Web\FawaterkController@webhook')->name('fawaterk.webhook');
        Route::match(['get', 'post'], '/webhook_json', 'Web\FawaterkController@webhook')->name('fawaterk.webhook_json');
    });

    Route::group(['middleware' => ['auth']], function () {
        ################# WEBSITE AREA #############################
        Route::group(['prefix' => 'events'], function () {
            Route::get('/', 'Web\EventController@index')->name('site.events.index');
            Route::get('/my-registrations', 'Web\EventController@myRegistrations')->name('site.events.my_registrations');
            Route::get('/{id}', 'Web\EventController@show')->name('site.events.show');
            Route::post('/{id}/register', 'Web\EventController@register')->name('site.events.register');
            Route::get('/registration/{id}/payment', 'Web\EventController@payment')->name('site.events.payment');
            Route::post('/registration/{id}/payment', 'Web\EventController@storePayment')->name('site.events.payment.store');
            Route::post('/registration/{id}/refund', 'Web\EventController@requestRefund')->name('site.events.refund');
        });
        Route::group(['prefix' => 'network'], function () {
            Route::get('/', 'SiteController@network')->name('auth.network.tree');
            Route::post('/activate', 'Web\NetworkController@activateNode')->name('auth.network.activate_node');
            Route::post('/auto/activate', 'Web\NetworkController@auto_activateNode')->name('auth.network.activate_node.auto');
            Route::post('/add', 'Web\NetworkController@addToNetwork')->name('auth.network.add_users');

        });
        Route::post('/network/tc/add', 'Web\NetworkController@addTrackingCenter')->name('auth.network.tc.add');
        Route::get('/bank', 'SiteController@bank')->name('site.bank');
        Route::get('/bank/holding-balance', 'SiteController@bank_holding_balance')->name('site.bank.holding_balance');
        // User Voice Recording
        Route::get('/voice-recording', 'Web\UserVoiceController@index')->name('site.voice.index');
        Route::post('/voice-recording', 'Web\UserVoiceController@store')->name('site.voice.store');
        Route::delete('/voice-recording', 'Web\UserVoiceController@delete')->name('site.voice.delete');
        Route::get('/waiting', 'SiteController@waiting')->name('site.waiting');
        Route::get('/active_directs', 'SiteController@active_directs')->name('site.active_directs');
        Route::post('/bank/transfer', 'SiteController@bank_transfer')->name('site.bank.transfer');
        Route::post('/bank/transfer/otp', 'SiteController@bank_transfer_otp_send')->name('site.bank.transfer.otp');
        Route::post('/bank/pc/buy', 'SiteController@banK_buy_pc')->name('site.bank.pc.buy');
        Route::post('/bank/annual-renew', 'SiteController@bank_annual_renew')->name('site.bank.annual_renew');
        Route::get('/orders', 'SiteController@orders')->name('site.orders');
        Route::get('/orders/show/{id}', 'SiteController@orders_show')->name('site.orders.show');
        Route::get('/my-commission-plan', 'Web\CommissionPlanFrontendController@show')->name('site.commission_plan');

        // Recorded Course Exams (User Side)
        Route::group(['prefix' => 'my-courses'], function () {
            Route::get('/{id}/show', 'SiteController@my_courses_show')->name('site.my_courses.show');
            Route::get('/{id}/exam', 'UserRecordedCourseExamController@show')->name('site.my_courses.exam.show');
            Route::post('/{id}/exam/start', 'UserRecordedCourseExamController@start')->name('site.my_courses.exam.start');
            Route::get('/{id}/exam/{examId}/runner', 'UserRecordedCourseExamController@runner')->name('site.my_courses.exam.runner');
            Route::post('/{id}/exam/{examId}/submit', 'UserRecordedCourseExamController@submit')->name('site.my_courses.exam.submit');
            Route::get('/{id}/exam/{examId}/result', 'UserRecordedCourseExamController@result')->name('site.my_courses.exam.result');
            Route::post('/{id}/exam/log-violation', 'UserRecordedCourseExamController@logViolation')->name('site.my_courses.exam.log_violation');
        });

        Route::group(['prefix' => 'user/followers'], function () {
            Route::get('list', 'FollowerController@user_list')->name('user.followers.user_list');
            Route::get('create', 'FollowerController@buy_pros_create')->name('user.followers.buy_create');
            Route::get('change_status/{id}/{status}', 'FollowerController@change_status')->name('user.followers.change_status');
            Route::post('store', 'FollowerController@buy_pros_store')->name('user.followers.buy_store');
        });
        Route::group(['prefix' => 'cart'], function () {
            Route::post('/checkout', 'Web\ShopController@placeOrder')->name('checkout');
            Route::get('/', 'CartController@cartList')->name('cart.products.list');
            Route::get('get', 'CartController@get')->name('cart.list');
            Route::get('list', 'CartController@cartList')->name('cart.list');
            Route::post('add', 'CartController@addToCart')->name('cart.store');
            Route::post('update-cart', 'CartController@updateCart')->name('cart.update');
            Route::post('remove', 'CartController@removeCart')->name('cart.remove');
            Route::post('clear', 'CartController@clearAllCart')->name('cart.clear');
            Route::post('apply-promo', 'Web\PromoCodeWebController@apply')->name('cart.promo.apply');
            Route::post('remove-promo', 'Web\PromoCodeWebController@remove')->name('cart.promo.remove');
        });
        Route::get('/promo/{code}', 'Web\PromoCodeWebController@show')->name('site.promo.show');
        Route::get('/promo-details-json/{code}', 'Web\PromoCodeWebController@detailsJson')->name('site.promo.details_json');
        Route::get('logout', 'ToolsController@logout');

        ################# ADMIN AREA #############################
        Route::group(['prefix' => 'admin', 'middleware' => ['IsAdmin']], function () {
            Route::get('/', 'AdminController@index')->name('admin.dashboard');
            Route::get('/test', 'AdminController@test')->name('admin.test');

            // ─── Multi-Country, Groups, Currencies, Plans, Regional Pricing ───
            Route::group(['prefix' => 'country-groups'], function () {
                Route::get('/', 'Admin\CountryGroupManagementController@index')->name('admin.country_groups.index');
                Route::get('/create', 'Admin\CountryGroupManagementController@create')->name('admin.country_groups.create');
                Route::post('/store', 'Admin\CountryGroupManagementController@store')->name('admin.country_groups.store');
                Route::get('/{id}/edit', 'Admin\CountryGroupManagementController@edit')->name('admin.country_groups.edit');
                Route::match(['post', 'put'], '/{id}/update', 'Admin\CountryGroupManagementController@update')->name('admin.country_groups.update');
                Route::get('/countries/manage', 'Admin\CountryGroupManagementController@countries')->name('admin.country_groups.countries');
                Route::match(['post', 'put'], '/countries/{id}/update', 'Admin\CountryGroupManagementController@updateCountry')->name('admin.country_groups.countries.update');
            });

            Route::group(['prefix' => 'currencies'], function () {
                Route::get('/', 'Admin\CurrencyManagementController@index')->name('admin.currencies.index');
                Route::get('/create', 'Admin\CurrencyManagementController@create')->name('admin.currencies.create');
                Route::post('/store', 'Admin\CurrencyManagementController@store')->name('admin.currencies.store');
                Route::get('/{id}/edit', 'Admin\CurrencyManagementController@edit')->name('admin.currencies.edit');
                Route::match(['post', 'put'], '/{id}/update', 'Admin\CurrencyManagementController@update')->name('admin.currencies.update');
                Route::match(['post', 'put'], '/{id}/rate', 'Admin\CurrencyManagementController@updateRate')->name('admin.currencies.update_rate');
                Route::get('/{id}/history', 'Admin\CurrencyManagementController@rateHistory')->name('admin.currencies.history');
            });

            Route::group(['prefix' => 'commission-plans'], function () {
                Route::get('/', 'Admin\CommissionPlanManagementController@index')->name('admin.commission_plans.index');
                Route::get('/create', 'Admin\CommissionPlanManagementController@create')->name('admin.commission_plans.create');
                Route::post('/store', 'Admin\CommissionPlanManagementController@store')->name('admin.commission_plans.store');
                Route::get('/{id}/edit', 'Admin\CommissionPlanManagementController@edit')->name('admin.commission_plans.edit');
                Route::match(['post', 'put'], '/{id}/update', 'Admin\CommissionPlanManagementController@update')->name('admin.commission_plans.update');
                Route::post('/{id}/activate', 'Admin\CommissionPlanManagementController@activate')->name('admin.commission_plans.activate');
            });

            Route::group(['prefix' => 'regional-pricing'], function () {
                Route::get('/', 'Admin\RegionalPricingManagementController@index')->name('admin.regional_pricing.index');
                Route::get('/{productId}/{groupId}/edit', 'Admin\RegionalPricingManagementController@edit')->name('admin.regional_pricing.edit');
                Route::match(['post', 'put'], '/{productId}/{groupId}/update', 'Admin\RegionalPricingManagementController@update')->name('admin.regional_pricing.update');
                Route::post('/batch-sync', 'Admin\RegionalPricingManagementController@batchSync')->name('admin.regional_pricing.batch_sync');
                Route::post('/{productId}/{groupId}/toggle-visibility', 'Admin\RegionalPricingManagementController@toggleVisibility')->name('admin.regional_pricing.toggle_visibility');
            });

            Route::group(['prefix' => 'user-transfers'], function () {
                Route::get('/', 'Admin\UserGroupTransferManagementController@index')->name('admin.user_transfers.index');
                Route::post('/{userId}/transfer', 'Admin\UserGroupTransferManagementController@transfer')->name('admin.user_transfers.transfer');
            });

            Route::group(['prefix' => 'financial-audit'], function () {
                Route::get('/', 'Admin\FinancialAuditManagementController@index')->name('admin.financial_audit.index');
                Route::get('/{id}', 'Admin\FinancialAuditManagementController@show')->name('admin.financial_audit.show');
            });

            Route::group(['prefix' => 'refunds', 'middleware' => ['can:الاسترجاع']], function () {
                Route::get('/', 'RefundController@index')->name('admin.refunds.index');
                Route::get('/details/{order_id}', 'RefundController@details')->name('admin.refunds.details');
                Route::get('/monthly-profit-loss', 'RefundController@monthlyProfitLoss')->name('admin.refunds.monthly_profit_loss');
            });

            Route::group(['prefix' => 'refunds-users', 'middleware' => ['can:الاسترجاع']], function () {
                Route::get('/', 'RefundUsersController@index')->name('admin.refund_users.index');
                Route::get('/{userId}/print', 'RefundUsersController@print')->name('admin.refund_users.print')->where('userId', '[0-9]+');
                Route::post('/{userId}/voice', 'RefundUsersController@uploadVoice')->name('admin.refund_users.upload_voice')->where('userId', '[0-9]+');
                Route::post('/{userId}/transfer-image', 'RefundUsersController@uploadTransferImage')->name('admin.refund_users.upload_image')->where('userId', '[0-9]+');
                Route::post('/{userId}/signed-acknowledgment', 'RefundUsersController@uploadSignedAcknowledgment')->name('admin.refund_users.upload_signed')->where('userId', '[0-9]+');
                Route::get('/{userId}', 'RefundUsersController@show')->name('admin.refund_users.show')->where('userId', '[0-9]+');
            });

            Route::group(['prefix' => 'employee', 'middleware' => ['can:ادارة الموظفين']], function () {
                Route::get('index', 'EmployeeController@index')->name('admin.employee.index');
                Route::get('create', 'EmployeeController@create')->name('admin.employee.create');
                Route::post('store', 'EmployeeController@store')->name('admin.employee.store');
                Route::get('edit/{id}', 'EmployeeController@edit')->name('admin.employee.edit');
                Route::post('update', 'EmployeeController@update')->name('admin.employee.update');
            });
            Route::group(['prefix' => 'clearance'], function () {
                Route::post('clearance/do', 'AdminController@clearance_do')->name('admin.clearance.do')->middleware('can:التصفير');
                Route::post('clearance/refund', 'AdminController@clearance_refund')->name('admin.clearance.refund')->middleware('can:تقرير التصفير');
                Route::get('clearance/report', 'AdminController@clearance_report')->name('admin.clearance.report')->middleware('can:تقرير التصفير');
            });
            Route::group(['prefix' => 'give'], function () {
                Route::get('bounce_draw/{user_id}', 'AdminController@give_bounce_draw')->name('admin.give.bounce.draw');
                Route::post('bounce_store', 'AdminController@give_bounce_store')->name('admin.give.bounce.store');


                Route::get('virtual_check_draw/{user_id}', 'AdminController@give_virtual_check_draw')->name('admin.give.virtual_check.draw');
                Route::post('virtual_check_store', 'AdminController@give_virtual_check_store')->name('admin.give.virtual_check.store');

                Route::get('pc_draw/{user_id}', 'AdminController@give_pc_draw')->name('admin.give.pc.draw');
                Route::post('pc_store', 'AdminController@give_pc_store')->name('admin.give.pc.store');
            });
            Route::group(['prefix' => 'finance', 'namespace' => 'Backend\Finance'], function () {
                Route::group(['prefix' => 'installment', 'middleware' => ['can:الاقساط']], function () {
                    Route::get('index', 'InstallmentController@index')->name('Finance.installment.index');
                    Route::get('{id}/view', 'InstallmentController@view')->name('Finance.installment.view');
                    Route::get('/add', 'InstallmentController@add')->name('Finance.installment.add');
                    Route::post('/add', 'InstallmentController@create')->name('Finance.installment.create');
                    Route::get('{id}/edit', 'InstallmentController@edit')->name('Finance.installment.edit');
                    Route::post('{id}/edit', 'InstallmentController@update')->name('Finance.installment.update');
                });
            });
            # EDIT APPROVE
            Route::group(['prefix' => 'team', 'middleware' => 'can:الفرق'], function () {
                Route::get('/', 'AdminController@teams')->name('admin.teams');
                Route::post('/store', 'AdminController@team_store')->name('admin.team.store');
                Route::get('/status/{id}', 'AdminController@team_status')->name('admin.team.status');
            });
            Route::group(['prefix' => 'mobile-verification'], function () {
                Route::get('/', 'AdminController@mobile_verification')->name('admin.mobile_verification')->middleware('can:اكواد التفعيل');
            });
            Route::group(['prefix' => 'payment-settings'], function () {
                Route::get('/', 'PaymentSettingsController@index')->name('admin.payment_settings.index');
                Route::post('/update', 'PaymentSettingsController@update')->name('admin.payment_settings.update');
            });

            Route::group(['prefix' => 'transfers', 'middleware' => ['can:ادارة التحويلات']], function () {
                Route::get('/', 'TransferController@index')->name('admin.transfers.index');
                Route::get('/create', 'TransferController@create')->name('admin.transfers.create');
                Route::post('/store', 'TransferController@store')->name('admin.transfers.store');
                Route::get('/search-users', 'TransferController@searchUsers')->name('admin.transfers.search_users');
                Route::get('/{id}/edit', 'TransferController@edit')->name('admin.transfers.edit')->where('id', '[0-9]+');
                Route::post('/{id}/update', 'TransferController@update')->name('admin.transfers.update')->where('id', '[0-9]+');
                Route::post('/{id}/delete', 'TransferController@destroy')->name('admin.transfers.destroy')->where('id', '[0-9]+');
            });

            Route::group(['prefix' => 'deposit', 'middleware' => 'can:الايداعات'], function () {
                Route::get('/', 'AdminController@deposits')->name('admin.deposits');
                Route::post('/store', 'AdminController@deposits_store')->name('admin.deposits.store');
                Route::get('/status/change/{id}/{status}', 'AdminController@deposits_change_status')->name('admin.deposits.change.status');
            });

            Route::group(['prefix' => 'fawaterk', 'middleware' => 'can:الايداعات'], function () {
                Route::get('/', 'FawaterkPaymentController@index')->name('admin.fawaterk.index');
                Route::get('/{id}', 'FawaterkPaymentController@show')->name('admin.fawaterk.show')->where('id', '[0-9]+');
            });

            Route::group(['prefix' => 'withdraw', 'middleware' => 'can:سحب العمولات'], function () {
                Route::get('/', 'AdminController@withdraws')->name('admin.withdraws');
                Route::post('/approve/{id}', 'AdminController@withdraws_approve')->name('admin.withdraws.approve');
                Route::post('/refuse/{id}', 'AdminController@withdraws_refuse')->name('admin.withdraws.refuse');
            });

            Route::group(['prefix' => 'events', 'namespace' => 'Backend\Events', 'middleware' => ['can:الفعاليات']], function () {
                Route::get('/', 'EventController@index')->name('admin.events.index');
                Route::get('/create', 'EventController@create')->name('admin.events.create');
                Route::post('/store', 'EventController@store')->name('admin.events.store');
                Route::get('/edit/{id}', 'EventController@edit')->name('admin.events.edit');
                Route::post('/update/{id}', 'EventController@update')->name('admin.events.update');

                Route::get('/registrations', 'EventController@registrations')->name('admin.events.registrations');
                Route::get('/registrations/{id}/payments', 'EventController@registrationPayments')->name('admin.events.registrations.payments');
                Route::post('/registrations/approve/{id}', 'EventController@approveRegistration')->name('admin.events.registrations.approve');
                Route::post('/registrations/reject/{id}', 'EventController@rejectRegistration')->name('admin.events.registrations.reject');

                Route::get('/payments', 'EventController@allPayments')->name('admin.events.payments.index');
                Route::post('/payments/approve/{id}', 'EventController@approvePayment')->name('admin.events.payments.approve');
                Route::post('/payments/reject/{id}', 'EventController@rejectPayment')->name('admin.events.payments.reject');

                Route::get('/reports/tshirt', 'EventController@tshirtReport')->name('admin.events.reports.tshirt');
                Route::get('/reports/late-payments', 'EventController@latePaymentsReport')->name('admin.events.reports.late_payments');

                // Refund Requests
                Route::get('/refunds', 'RefundController@index')->name('admin.events.refunds.index');
                Route::get('/refunds/{id}', 'RefundController@show')->name('admin.events.refunds.show');
                Route::post('/refunds/{id}/complete', 'RefundController@complete')->name('admin.events.refunds.complete');
                Route::post('/refunds/{id}/reject', 'RefundController@reject')->name('admin.events.refunds.reject');
            });
            # PERMISSIONS
            Route::group(['prefix' => 'permissions'], function () {
                # Roles & Permissions
                Route::get('/user/{id}/permissions', ['uses' => 'PermissionController@user_perms', 'as' => 'super_admin.user.permissions']);
                Route::post('/user/{id}/permission/add', ['uses' => 'PermissionController@addPermission', 'as' => 'super_admin.user.permission.add']);
                Route::post('/user/{id}/permission/toggle', ['uses' => 'PermissionController@togglePermission', 'as' => 'super_admin.user.permission.toggle']);
                Route::post('/user/{id}/role/add', ['uses' => 'PermissionController@addRole', 'as' => 'super_admin.user.role.add']);
                Route::post('/user/{id}/role/delete', ['uses' => 'PermissionController@deleteRole', 'as' => 'super_admin.user.role.delete']);

                Route::get('/permissions', ['uses' => 'PermissionController@index', 'as' => 'super_admin.permissions.index']);
                Route::get('/permission/{id}/users', ['uses' => 'PermissionController@perm_users', 'as' => 'super_admin.permission.users']);
                Route::get('/role/{id}/users', ['uses' => 'PermissionController@role_users', 'as' => 'super_admin.role.users']);

            });
            # CLIENTS

            Route::group(['prefix' => 'followers', 'middleware' => ['can:ادارة الفولورز']], function () {
                Route::get('/index', 'Web\FollowersController@index')->name('admin.followers.index');
                Route::post('/store', 'Web\FollowersController@store')->name('admin.followers.store');
                Route::get('/buyed', 'Web\FollowersController@buyed')->name('admin.followers.buyed');
                Route::post('/send', 'Web\FollowersController@send')->name('admin.followers.send');
                Route::get('/numbers/status', 'Web\FollowersController@numbers_status')->name('admin.followers.numbers.status');
                Route::get('/delete/{id}', 'Web\FollowersController@delete')->name('admin.followers.delete');

                Route::get('/grant', 'Web\FollowersController@grantForm')->name('admin.followers.grant')->middleware('can:منح الفولورز');
                Route::post('/grant', 'Web\FollowersController@grantStore')->name('admin.followers.grant.store')->middleware('can:منح الفولورز');
                Route::get('/granted', 'Web\FollowersController@granted')->name('admin.followers.granted')->middleware('can:تقرير الفولورز الممنوحة');
                Route::get('/import', 'Web\FollowersController@importForm')->name('admin.followers.import');
                Route::post('/import', 'Web\FollowersController@importStore')->name('admin.followers.import.store');
                Route::get('/import/sample', 'Web\FollowersController@importSample')->name('admin.followers.import.sample');
            });
            Route::group(['prefix' => 'expenses', 'middleware' => ['can:ادارة المصروفات']], function () {
                Route::get('/index', 'ExpenseController@index')->name('admin.expenses.index');
                Route::get('/create', 'ExpenseController@create')->name('admin.expenses.create');
                Route::post('/store', 'ExpenseController@store')->name('admin.expenses.store');
                Route::get('/edit/{id}', 'ExpenseController@edit')->name('admin.expenses.edit');
                Route::post('/update', 'ExpenseController@update')->name('admin.expenses.update');
                Route::get('/destroy/{id}', 'ExpenseController@destroy')->name('admin.expenses.destroy');

            });
            //TODO We remove this feature [OrderContractController]
//            Route::group(['prefix' => 'contracts'], function () {
//                Route::get('/index', 'OrderContractController@index')->name('admin.contracts.index');
//                Route::post('/print', 'OrderContractController@contract_print')->name('admin.contracts.print');
//                Route::post('/send', 'OrderContractController@contract_send')->name('admin.contracts.send');
//                Route::post('/file', 'OrderContractController@contract_file')->name('admin.contracts.file');
//            });
            Route::group(['prefix' => 'contracts', 'middleware' => ['can:العقود']], function () {
                Route::get('/transferred-users/{user_id}/contract', 'UserContractController@transferredContract')->name('admin.contracts.transferred_contract');
                Route::get('/index/{status}', 'UserContractController@index')->name('admin.contracts.index');
                Route::get('/contract/{user_id}', 'UserContractController@contract')->name('admin.contracts.contract');
                Route::get('/status/{id}/{status}', 'UserContractController@status')->name('admin.contracts.status');
                Route::post('/print', 'UserContractController@contract_print')->name('admin.contracts.print');
                Route::post('/file', 'UserContractController@contract_file')->name('admin.contracts.file');
            });
            Route::group(['prefix' => 'med_card', 'middleware' => ['can:الكارت الطبي']], function () {
                Route::get('/new_users', 'UserMedicalCardController@new_users')->name('admin.med_card.new_users');
                Route::get('/activated_users', 'UserMedicalCardController@activated_users')->name('admin.med_card.activated_users');
                Route::get('/activate/{id}', 'UserMedicalCardController@activate_draw')->name('admin.med_card.activate_draw');
                Route::post('/activate', 'UserMedicalCardController@activate_store')->name('admin.med_card.activate');
                Route::post('/status/change', 'UserMedicalCardController@change_status')->name('admin.med_card.change_status');
            });
            Route::group(['prefix' => 'user_course', 'middleware' => ['can:الكورسات']], function () {
                Route::get('/new_users', 'UserCourseController@new_users')->name('admin.user_course.new_users');
                Route::get('/activated_users', 'UserCourseController@activated_users')->name('admin.user_course.activated_users');
                Route::get('/activate/{id}', 'UserCourseController@activate_draw')->name('admin.user_course.activate_draw');
                Route::post('/activate', 'UserCourseController@activate_store')->name('admin.user_course.activate');
                Route::post('/status/change', 'UserCourseController@change_status')->name('admin.user_course.change_status');
                Route::get('/{id}/contact-proofs', 'UserCourseController@get_contact_proofs')->name('admin.user_course.contact_proofs.get');
                Route::get('/{id}/contact-proofs-draw', 'UserCourseController@contact_proofs_draw')->name('admin.user_course.contact_proofs.draw');
                Route::post('/{id}/contact-proofs', 'UserCourseController@upload_contact_proofs')->name('admin.user_course.contact_proofs.upload');
                Route::delete('/contact-proofs/{proofId}', 'UserCourseController@delete_contact_proof')->name('admin.user_course.contact_proofs.delete');
            });
            Route::group(['prefix' => 'promo', 'middleware' => ['can:البروموهات']], function () {
                Route::get('/index', 'PromoController@index')->name('admin.promo.index');
                Route::post('/toggle', 'PromoController@togglePromo')->name('super_admin.promo.toggle');
                Route::get('/show-history/{id}', 'PromoController@show_history')->name('super_admin.promo.history.show');
                Route::get('/edit/{id}', 'PromoController@edit')->name('super_admin.promo.edit');
                Route::post('/update', 'PromoController@update')->name('super_admin.promo.update');
            });
            Route::group(['prefix' => 'binary-promo', 'middleware' => ['can:البروموهات']], function () {
                Route::get('/edit', 'BinaryPromoController@edit')->name('admin.binary_promo.edit');
                Route::post('/update', 'BinaryPromoController@update')->name('admin.binary_promo.update');
            });
            Route::group(['prefix' => 'three-dim-direct-promo', 'middleware' => ['can:البروموهات']], function () {
                Route::get('/edit', 'ThreeDimDirectPromoController@edit')->name('admin.three_dim_direct_promo.edit');
                Route::post('/update', 'ThreeDimDirectPromoController@update')->name('admin.three_dim_direct_promo.update');
            });
            // Admin Voice Recordings
            Route::group(['prefix' => 'voice-recordings', 'middleware' => ['can:التسجيلات الصوتية']], function () {
                Route::get('/', 'Backend\AdminVoiceController@index')->name('admin.voice.index');
                Route::get('/missing', 'Backend\AdminVoiceController@missing')->name('admin.voice.missing');
                Route::get('/old', 'Backend\AdminVoiceController@old')->name('admin.voice.old');
                Route::get('/archive', 'Backend\AdminVoiceController@archive')->name('admin.voice.archive');
                Route::post('/upload/{userId}', 'Backend\AdminVoiceController@upload')->name('admin.voice.upload');
                Route::post('/toggle-visibility/{id}', 'Backend\AdminVoiceController@toggleVisibility')->name('admin.voice.toggle_visibility');
                Route::delete('/{id}', 'Backend\AdminVoiceController@destroy')->name('admin.voice.destroy');
                Route::post('/add-to-archive/{userId}', 'Backend\AdminVoiceController@addToArchive')->name('admin.voice.add_to_archive');
                Route::post('/remove-from-archive/{userId}', 'Backend\AdminVoiceController@removeFromArchive')->name('admin.voice.remove_from_archive');
            });
            Route::group(['prefix' => 'quality-assurance', 'middleware' => ['can:ضمان الجودة']], function () {
                Route::get('/', 'Backend\QualityAssuranceController@index')->name('admin.qa.index');
                Route::get('/status/{status}', 'Backend\QualityAssuranceController@index')->name('admin.qa.status');
                Route::get('/customer/{userId}', 'Backend\QualityAssuranceController@show')->name('admin.qa.show');
                Route::post('/customer/{userId}/upload/{type}', 'Backend\QualityAssuranceController@uploadRecording')->name('admin.qa.upload');
                Route::post('/customer/{userId}/evaluation', 'Backend\QualityAssuranceController@saveEvaluation')->name('admin.qa.evaluation.save');
                Route::post('/customer/{userId}/note', 'Backend\QualityAssuranceController@saveNote')->name('admin.qa.note.save');

                Route::get('/settings', 'Backend\QualityAssuranceController@settingsIndex')->name('admin.qa.settings.index');
                Route::post('/settings', 'Backend\QualityAssuranceController@settingsStore')->name('admin.qa.settings.store');
                Route::get('/settings/{id}/edit', 'Backend\QualityAssuranceController@settingsEdit')->name('admin.qa.settings.edit');
                Route::post('/settings/{id}/update', 'Backend\QualityAssuranceController@settingsUpdate')->name('admin.qa.settings.update');
                Route::post('/settings/{id}/toggle', 'Backend\QualityAssuranceController@settingsToggle')->name('admin.qa.settings.toggle');
                Route::post('/settings/{id}/delete', 'Backend\QualityAssuranceController@settingsDestroy')->name('admin.qa.settings.destroy');

                Route::get('/reports/sponsors', 'Backend\QualityAssuranceController@reports')->name('admin.qa.reports');
            });
            Route::group(['prefix' => 'course_group'], function () {
                Route::get('/index', 'CourseGroupController@index')->name('admin.course_group.index');
                Route::post('/store', 'CourseGroupController@store')->name('admin.course_group.store');
                Route::get('/edit/{id}', 'CourseGroupController@edit')->name('admin.course_group.edit');
                Route::post('/update', 'CourseGroupController@update')->name('admin.course_group.update');
                Route::get('/lectures/{group_id}', 'CourseGroupController@lectures')->name('admin.course_group.lectures');
                Route::post('/lectures/store', 'CourseGroupController@lectures_store')->name('admin.course_group.lectures.store');
                Route::get('/lectures/delete/{id}', 'CourseGroupController@lectures_delete')->name('admin.course_group.lectures.delete');
            });
            Route::group(['prefix' => 'users', 'middleware' => ['can:المستخدمين']], function () {
                Route::get('', ['uses' => 'UserManagerController@index', 'as' => 'users_admin.index']);
                Route::get('transferred', ['uses' => 'UserManagerController@transferredUsers', 'as' => 'users_admin.transferred']);
                Route::post('transferred/{userId}/voice', ['uses' => 'UserManagerController@uploadTransferredVoice', 'as' => 'users_admin.transferred.voice']);
                Route::get('transferred/{user_id}/contract', ['uses' => 'UserContractController@transferredContract', 'as' => 'users_admin.transferred.contract']);
                Route::post('transferred/{userId}/contract-file', ['uses' => 'UserContractController@transferredContractFile', 'as' => 'users_admin.transferred.contract_file']);
                Route::get('transferred/{id}/contract-status/{status}', ['uses' => 'UserContractController@status', 'as' => 'users_admin.transferred.contract_status']);
                Route::get('blocked', ['uses' => 'UserManagerController@blocked', 'as' => 'users_admin.blocked']);
                Route::get('node/child/{node_id}', ['uses' => 'UserManagerController@node_child', 'as' => 'users_admin.node.child']);
                Route::get('block/{id}/{block}', ['uses' => 'UserManagerController@block', 'as' => 'users_admin.block']);
                Route::get('fix_cv/{id}', ['uses' => 'UserManagerController@fix_cv', 'as' => 'users_admin.fix_cv']);
                Route::get('profile/{id}', ['uses' => 'UserManagerController@profile', 'as' => 'users_admin.profile']);
                Route::post('profile/update', ['uses' => 'UserManagerController@profile_update', 'as' => 'users_admin.profile.update']);
                Route::get('activate/{id}', ['uses' => 'UserManagerController@draw_activate', 'as' => 'users_admin.activate.draw']);
                Route::post('activate', ['uses' => 'UserManagerController@activate', 'as' => 'users_admin.activate.store']);
                Route::get('affected-uplines/{userId}', ['uses' => 'UserManagerController@affectedUplines', 'as' => 'users_admin.affected_uplines']);
                Route::get('custom-binary-promo/create/{userId}', ['uses' => 'CustomBinaryPromoController@create', 'as' => 'users_admin.custom_binary_promo.create']);
                Route::post('custom-binary-promo/store', ['uses' => 'CustomBinaryPromoController@store', 'as' => 'users_admin.custom_binary_promo.store']);
                Route::post('custom-binary-promo/{id}/delete', ['uses' => 'CustomBinaryPromoController@destroy', 'as' => 'users_admin.custom_binary_promo.destroy']);
                Route::get('/{ref_id}', ['uses' => 'UserManagerController@show', 'as' => 'users_admin.show']);
                Route::get('/{userId}/directs', ['uses' => 'UserManagerController@referrals', 'as' => 'users_admin.referrals']);
                Route::get('/{type}/{node_id}/history', ['uses' => 'UserNodeController@history', 'as' => 'users_admin.node.history']);
                Route::get('cv_history/{id}', ['uses' => 'UserNodeController@bvHistory', 'as' => 'users_admin.bv_history.show']);
                # Ranks
                Route::post('/{userId}/rank/clear-cache', ['uses' => 'UserManagerController@rankClearCache', 'as' => 'users_admin.rank.clear_cache']);
                Route::post('/{userId}/rank/refresh-qualified', ['uses' => 'UserManagerController@rankRefreshQualified', 'as' => 'users_admin.rank.refresh_qualified']);
                Route::post('/{userId}/rank/refresh-triple', ['uses' => 'UserManagerController@rankRefreshTriple', 'as' => 'users_admin.rank.refresh_triple']);
                Route::post('/{userId}/rank/qualified-directs-cache', ['uses' => 'UserManagerController@rankRefreshQualifiedDirects', 'as' => 'users_admin.rank.refresh_qualified_directs']);
                Route::post('/{userId}/rank/upgrade', ['uses' => 'UserManagerController@rankUpgrade', 'as' => 'users_admin.rank.upgrade']);
            });
            # COUPONS
            Route::group(['prefix' => 'coupons'], function () {
                Route::get('/{product_id}', 'CouponController@index')->name('admin.coupons.index');
                Route::post('/store', 'CouponController@store')->name('admin.coupons.store');
                Route::get('/status/change/{id}/{status}', 'CouponController@change_status')->name('admin.coupons.status.change');
            });


            #Leader EMoney
            Route::get('coaches/emony/test', 'NewAdminController@allowed_time');
            Route::get('coaches/emony/deposit', 'NewAdminController@admin_deposit_index');
            Route::post('coaches/emony/md/payback', 'NewAdminController@admin_md_payback');
            Route::get('coaches/emony/withdraw', 'NewAdminController@admin_withdraw_index');
            Route::get('coaches/emony/summary', 'NewAdminController@admin_summary_index');
            #Categories
            Route::group(['prefix' => 'questions'], function () {
                Route::get('/', 'AdminController@questions_index')->name('admin.questions.index');
                Route::post('/answer', 'AdminController@questions_answer')->name('admin.questions.answer');
                Route::post('/assign', 'AdminController@questions_assign')->name('admin.questions.assign');
                Route::get('/solved/{id}', 'AdminController@questions_solved')->name('admin.questions.solved');
                Route::post('/solving_note', 'AdminController@solving_note')->name('admin.questions.solving_note');
            });
            Route::group(['prefix' => 'support'], function () {
                Route::get('/', 'SupportAdminController@index')->name('admin.support.index');
                Route::get('/dashboard', 'SupportAdminController@dashboard')->name('admin.support.dashboard');
                Route::get('/legacy', 'SupportAdminController@legacy')->name('admin.support.legacy');
                Route::get('/search-users', 'SupportAdminController@searchUsers')->name('admin.support.search_users');
                Route::get('/ticket/{ticketId}', 'SupportAdminController@show')->name('admin.support.show');
                Route::post('/ticket/{ticketId}/reply', 'SupportAdminController@reply')->name('admin.support.reply');
                Route::post('/ticket/{ticketId}/status', 'SupportAdminController@updateStatus')->name('admin.support.status');
                Route::post('/ticket/{ticketId}/assign', 'SupportAdminController@assign')->name('admin.support.assign');
                Route::get('/attachment/{attachmentId}', 'SupportAdminController@attachment')->name('admin.support.attachment');
                Route::group(['middleware' => ['can:ادارة الدعم']], function () {
                    Route::get('/settings', 'SupportAdminController@settings')->name('admin.support.settings');
                    Route::post('/settings', 'SupportAdminController@updateSettings')->name('admin.support.settings.update');
                    Route::post('/knowledge-base/rebuild', 'SupportAdminController@rebuildKnowledgeBase')->name('admin.support.knowledge_base.rebuild');
                });
            });
            Route::group(['prefix' => 'categories', 'middleware' => ['can:التصنيفات']], function () {
                Route::get('/', 'ProductController@categories_index')->name('admin.categories.index');
                Route::get('/create', 'ProductController@categories_create')->name('admin.categories.create');
                Route::post('/store', 'ProductController@categories_store')->name('admin.categories.store');
                Route::get('/edit/{id}', 'ProductController@categories_edit')->name('admin.categories.edit');
                Route::post('/update', 'ProductController@categories_update')->name('admin.categories.update');
                Route::get('/status/{id}', 'ProductController@categories_status')->name('admin.categories.status');
            });
            Route::group(['prefix' => 'courses'], function () {
                Route::get('/', 'CourseController@index')->name('admin.courses.index');
                Route::get('/create', 'ProductController@create')->name('admin.courses.create');
                Route::post('/store', 'CourseController@store')->name('admin.courses.store');
                Route::get('/edit/{id}', 'ProductController@edit')->name('admin.courses.edit');
                Route::post('/update', 'ProductController@update')->name('admin.courses.update');
                Route::get('/status/{id}', 'ProductController@status')->name('admin.courses.status');
            });
            Route::group(['prefix' => 'recorded-courses', 'middleware' => ['can:الكورسات المسجلة']], function () {
                Route::get('/', 'RecordedCourseController@index')->name('admin.recorded_courses.index');
                Route::post('/store', 'RecordedCourseController@store')->name('admin.recorded_courses.store');
                Route::get('/{id}/edit', 'RecordedCourseController@edit')->name('admin.recorded_courses.edit');
                Route::post('/{id}/update', 'RecordedCourseController@update')->name('admin.recorded_courses.update');
                Route::delete('/{id}/images/{imageId}', 'RecordedCourseController@delete_image')->name('admin.recorded_courses.delete_image');
                Route::delete('/{id}/pdf', 'RecordedCourseController@delete_pdf')->name('admin.recorded_courses.delete_pdf');
                Route::get('/users', 'RecordedCourseController@users')->name('admin.recorded_courses.users');
                Route::get('/users/{id}/contact-proofs', 'RecordedCourseController@get_contact_proofs')->name('admin.recorded_courses.contact_proofs.get');
                Route::get('/users/{id}/contact-proofs-draw', 'RecordedCourseController@contact_proofs_draw')->name('admin.recorded_courses.contact_proofs.draw');
                Route::post('/users/{id}/contact-proofs', 'RecordedCourseController@upload_contact_proofs')->name('admin.recorded_courses.contact_proofs.upload');
                Route::delete('/users/contact-proofs/{proofId}', 'RecordedCourseController@delete_contact_proof')->name('admin.recorded_courses.contact_proofs.delete');
                Route::get('/{id}/videos', 'RecordedCourseController@videos')->name('admin.recorded_courses.videos');
                Route::post('/{id}/videos/store', 'RecordedCourseController@videos_store')->name('admin.recorded_courses.videos.store');

                // Exams
                Route::get('/{id}/exam', 'RecordedCourseExamController@index')->name('admin.recorded_courses.exam.index');
                Route::post('/{id}/exam/settings', 'RecordedCourseExamController@updateSettings')->name('admin.recorded_courses.exam.update_settings');
                Route::post('/{id}/exam/questions', 'RecordedCourseExamController@storeQuestion')->name('admin.recorded_courses.exam.questions.store');
                Route::post('/{id}/exam/questions/update', 'RecordedCourseExamController@updateQuestion')->name('admin.recorded_courses.exam.questions.update');
                Route::post('/{id}/exam/questions/delete', 'RecordedCourseExamController@deleteQuestion')->name('admin.recorded_courses.exam.questions.delete');
                Route::get('/{id}/exam/preview', 'RecordedCourseExamController@preview')->name('admin.recorded_courses.exam.preview');
                Route::get('/{id}/exam/reports', 'RecordedCourseExamController@reports')->name('admin.recorded_courses.exam.reports');
                Route::get('/{id}/exam/reports/{examId}', 'RecordedCourseExamController@reportDetails')->name('admin.recorded_courses.exam.report_details');
            });
            #Variations
            Route::group(['prefix' => 'variations'], function () {
                Route::get('/', 'ProductController@variations_index')->name('admin.variations.index');
                Route::get('/create/{product_id}', 'ProductController@variations_create')->name('admin.variations.create');
                Route::post('/store', 'ProductController@variations_store')->name('admin.variations.store');
                Route::get('/edit/{product_id}', 'VariationController@edit')->name('admin.variations.edit');
                Route::post('/update', 'VariationController@update')->name('admin.variations.update');
                Route::post('/edit_desc', 'VariationController@edit_desc')->name('admin.variations.edit_desc');
                Route::post('/add_images', 'VariationController@add_images')->name('admin.variations.add_images');

            });
# Orders
            Route::group(['middleware' => ['can:الاوردرات']], function () {
                Route::get('orders/status/{status}', ['uses' => 'OrderController@index', 'as' => 'shop.orders.index']);
                Route::get('orders/print/{order_id}', ['uses' => 'OrderController@print_order', 'as' => 'shop.orders.print']);
                Route::get('orders/contract/{order_id}', ['uses' => 'OrderController@contract_order', 'as' => 'shop.orders.contract']);
                Route::get('orders/status/{status}/lookup', ['uses' => 'OrderController@search', 'as' => 'shop.orders.search']);
                Route::get('orders/{order_id}', ['uses' => 'OrderController@show', 'as' => 'shop.orders.show']);
                Route::post('orders/{order_id}/add/item', ['uses' => 'OrderController@addItemToOrder', 'as' => 'shop.orders.add.item', 'middleware' => 'admin']);
                Route::post('orders/{order_id}/change/status', ['uses' => 'OrderController@changeOrderStatus', 'as' => 'shop.orders.change.status']);
                Route::post('orders/{order_id}/change/status/{status}', ['uses' => 'OrderController@change_status', 'as' => 'shop.orders.change.statusByStatusId']);
                Route::post('orders/{order_id}/remove/product', ['uses' => 'OrderController@deleteOrderItem', 'as' => 'shop.orders.delete.product']);
                Route::post('orders/{order_id}/remove/package', ['uses' => 'OrderController@deleteOrderPackage', 'as' => 'shop.orders.delete.package', 'middleware' => 'admin']);
                Route::post('orders/{order_id}/description', ['uses' => 'OrderController@order_description', 'as' => 'shop.orders.add.description', 'middleware' => 'admin']);
                Route::post('orders/{order_id}/confirm/update', ['uses' => 'OrderController@confirmUpdate', 'as' => 'shop.orders.confirm_update', 'middleware' => ['admin', 'can:can-refund_pc']]);
            });
            #Images
            Route::group(['prefix' => 'images', 'middleware' => ['can:رفع الصور']], function () {
                Route::get('/{gallery_id}', 'ImageController@index')->name('admin.images.index');
                Route::get('delete/{image_id}', 'ImageController@delete')->name('admin.images.delete');
                Route::get('show/{id}', 'ImageController@show')->name('admin.images.show');
                Route::get('/{id}/replace', 'ImageController@replace')->name('admin.images.replace');
//                Route::get('/create', 'ProductController@coupons_create')->name('admin.coupons.create');
//                Route::post('/store', 'ProductController@coupons_store')->name('admin.coupons.store');
                Route::post('/upload/{gallery_id}', 'ImageController@upload')->name('admin.images.upload');
                Route::post('/replace/{image_id}/replace', 'ImageController@replace')->name('admin.images.replace');
                Route::get('/variation/{variation_id}/{image_id}/delete', 'ImageController@variation_image_delete')->name('admin.images.variation.delete');
            });

            #Products
            Route::group(['prefix' => 'checks', 'middleware' => ['can:اصدار الشيكات']], function () {
                Route::get('/', 'SuperAdminController@checks')->name('super_admin.checks.index');
                Route::post('/', 'SuperAdminController@releaseChecks')->name('super_admin.checks.release');
            });

            Route::group(['prefix' => 'commission-reports', 'middleware' => ['can:تقرير فرق العمولات']], function () {
                Route::get('/discrepancy', 'CommissionReportController@discrepancy')->name('admin.reports.commission.discrepancy');
                Route::get('/discrepancy/{node_id}', 'CommissionReportController@discrepancyDetails')->name('admin.reports.commission.discrepancy.details');
                Route::get('/discrepancy-orders/{node_id}', 'CommissionReportController@discrepancyDetailsOrders')->name('admin.reports.commission.discrepancy.details.orders');
                Route::get('/validate-node/{node_id}/{week_id}', 'CommissionReportController@validateNodeCommission')->name('admin.reports.commission.validate.node');
                Route::get('/shortfall', 'CommissionReportController@shortfall')->name('admin.reports.commission.shortfall');
                Route::get('/binary-extra', 'CommissionReportController@binaryExtra')->name('admin.reports.commission.binary_extra');
            });
            Route::group(['prefix' => 'content', 'middleware' => ['can:محتوى الموقع']], function () {
                Route::get('/', 'SuperAdminController@content_index')->name('admin.contents.index');
                Route::post('/update', 'SuperAdminController@content_update')->name('admin.contents.update');
            });
            Route::group(['prefix' => 'products', 'middleware' => ['can:ادارة المنتجات']], function () {
                Route::get('/', 'ProductController@index')->name('admin.products.index');
                Route::get('/create', 'ProductController@create')->name('admin.products.create');
                Route::get('/draw_variations/{p_id}', 'ProductController@draw_variations')->name('admin.products.variations');
                Route::get('/add_stock_draw/{variation_id}', 'ProductController@add_stock_draw')->name('admin.products.add_stock_draw');
                Route::post('/add_stock_store', 'ProductController@add_stock_store')->name('admin.products.add_stock_store');
                Route::get('/variation_feature/{product_id}/{variation_id}', 'ProductController@variation_feature')->name('admin.products.variation_feature');
                Route::post('/store', 'ProductController@store')->name('admin.products.store');
                Route::post('/update-price', 'ProductController@updatePrice')->name('admin.products.update_price');
                Route::post('/update-new', 'ProductController@updateNew')->name('admin.products.update_new');
                Route::get('/edit/{id}', 'ProductController@edit')->name('admin.products.edit');
                Route::post('/update', 'ProductController@update')->name('admin.products.update');
            });
            Route::group(['prefix' => 'product-promotions', 'middleware' => ['can:ادارة المنتجات']], function () {
                Route::get('/', 'Backend\ProductPromotionController@index')->name('admin.product_promotions.index');
                Route::post('/update', 'Backend\ProductPromotionController@update')->name('admin.product_promotions.update');
            });
            Route::group(['prefix' => 'bulk-group', 'middleware' => ['can:جروبات الرسائل']], function () {

                Route::get('/index', 'BulkGroupController@index')->name('admin.bulk.groups.index');
                Route::match(['get', 'post'], '/preview', 'BulkGroupController@preview')->name('admin.bulk.groups.preview');
                Route::post('/store', 'BulkGroupController@store')->name('admin.bulk.groups.store');

                Route::get('/edit/{id}', 'BulkGroupController@edit')->name('admin.bulk.groups.edit');
                Route::post('/update', 'BulkGroupController@update')->name('admin.bulk.groups.update');

                Route::get('/send/sms/{id}', 'BulkGroupController@send_sms')->name('admin.bulk.groups.send_sms');
                Route::post('/send/sms', 'BulkGroupController@send_sms_execute')->name('admin.bulk.groups.send_sms.execute');
                Route::get('/send/notification', 'BulkGroupController@send_notification')->name('admin.bulk.groups.send_notification');
            });
            Route::group(['prefix' => 'user-groups', 'middleware' => ['can:جروبات الرسائل']], function () {
                Route::get('/index', 'UserGroupController@index')->name('admin.user.groups.index');
                Route::post('/store', 'UserGroupController@store')->name('admin.user.groups.store');

                Route::get('/edit/{id}', 'UserGroupController@edit')->name('admin.user.groups.edit');
                Route::post('/update', 'UserGroupController@update')->name('admin.user.groups.update');

                Route::get('/send/sms/{id}', 'UserGroupController@send_sms')->name('admin.user.groups.send_sms');
                Route::post('/send/sms', 'UserGroupController@send_sms_execute')->name('admin.user.groups.send_sms.execute');
                Route::get('/send/notification', 'UserGroupController@send_notification')->name('admin.user.groups.send_notification');
            });
            Route::group(['prefix' => 'reports'], function () {
                Route::get('saving', 'ReportController@saving')->name('reports.saving');
                Route::get('/pc/annual_renew', 'ReportController@pc_annual_renew')->name('reports.pc_annual_renew');
                Route::get('/inventory', 'ReportController@inventory')->name('reports.inventory')->middleware('can:تقرير المخزن');
                Route::get('/warehouse-inventory', 'ReportController@warehouseInventory')->name('admin.reports.warehouse_inventory')->middleware('can:تقرير المخزن');
                Route::get('/index', 'EmployeeNoteController@admin')->name('reports.emp_reports')->middleware('can:تقارير الموظفين');
                Route::get('/ec', 'ReportController@ec')->name('admin.reports.ec')->middleware('can:تقرير EC');
                Route::get('/holding-balances', 'ReportController@holdingBalances')->name('admin.reports.holding_balances')->middleware('can:تقرير EC');

                Route::get('/annual_expires', 'ReportController@annual_expires')->name('admin.reports.annual_expires')->middleware('can:تقرير مدفوعات التجديد السنوي');
                Route::get('/annual-expired-users', 'ReportController@annualExpiredUsers')->name('admin.reports.annual_expired_users')->middleware('can:المستخدمين');
                Route::post('/annual_expires/refund', 'ReportController@annual_expires_refund')->name('admin.reports.annual_expires_refund')->middleware('can:تقرير مدفوعات التجديد السنوي');

                Route::get('/blocked_users', 'ReportController@blocked_users')->name('admin.reports.blocked_users')->middleware('can:تقرير مسحوبات المستخدمين المحظورين');
                Route::post('/blocked_users/refund', 'ReportController@blocked_users_refund')->name('admin.reports.blocked_users_refund')->middleware('can:تقرير مسحوبات المستخدمين المحظورين');

                Route::get('/weekly', 'ReportController@weekly')->name('admin.reports.weekly')->middleware('can:التقرير الاسبوعي');
                Route::get('/checks', 'ReportController@checks')->name('admin.reports.checks')->middleware('can:تقرير الشيكات');
                Route::get('/pc', 'ReportController@pc')->name('admin.reports.pc')->middleware('can:تقرير رصيد المشتريات');
                Route::get('/pc/expire/users', 'ReportController@user_expire_pc')->name('admin.reports.pc.users')->middleware('can:تقرير رصيد المشتريات المنتهى الصلاحية');
                Route::get('/pc/expire/users/refund/{id}', 'ReportController@refund_expire_pc')->name('admin.reports.pc.users.refund')->middleware('can:تقرير رصيد المشتريات المنتهى الصلاحية');
                Route::get('/rebuild_network', 'ReportController@rebuild_network')->name('admin.rebuild_network');
                Route::get('/sales', 'ReportController@sales')->name('admin.reports.sales')->middleware('can:تقرير رصيد المشتريات');
                Route::get('/negative_bv', 'ReportController@negativeBv')->name('admin.reports.negative_bv');
                Route::get('/users/binary-check', 'ReportController@usersBinaryCheck')->name('admin.reports.users.binary_check')->middleware('can:المستخدمين');
            });
            Route::group(['prefix' => 'notes'], function () {
                Route::get('/popup/{type}/{id}', 'NoteController@initial_popup');
                Route::post('store', 'NoteController@store')->name('admin.notes.store');
                Route::get('delete/{id}', 'NoteController@delete')->name('admin.notes.delete');
            });
            Route::group(['prefix' => 'user-alerts'], function () {
                Route::get('/popup/{user_id}', 'UserAlertController@initial_popup');
                Route::post('store', 'UserAlertController@store')->name('admin.user-alerts.store');
            });
            Route::group(['prefix' => 'EmployeeNote'], function () {
                Route::get('/index', 'EmployeeNoteController@index')->name('emp_reports.index');
                Route::get('/popup/today/{id}', 'EmployeeNoteController@initial_popup');
                Route::post('store', 'EmployeeNoteController@store')->name('emp_reports.store');
            });

            # Wallet Management (owner only)
            Route::group(['prefix' => 'wallets', 'middleware' => ['can:ادارة المحافظ والبنوك'], 'namespace' => 'Admin'], function () {
                Route::get('/', 'WalletManagementController@dashboard')->name('admin.wallets.dashboard');
                Route::get('/list', 'WalletManagementController@index')->name('admin.wallets.list');
                Route::get('/create', 'WalletManagementController@create')->name('admin.wallets.create');
                Route::post('/', 'WalletManagementController@store')->name('admin.wallets.store');
                Route::get('/income', 'WalletManagementController@incomeCreate')->name('admin.wallets.income.create');
                Route::post('/income', 'WalletManagementController@incomeStore')->name('admin.wallets.income.store');
                Route::get('/outcome', 'WalletManagementController@outcomeCreate')->name('admin.wallets.outcome.create');
                Route::post('/outcome', 'WalletManagementController@outcomeStore')->name('admin.wallets.outcome.store');
                Route::get('/report', 'WalletManagementController@report')->name('admin.wallets.report');
                Route::get('/api/{id}/summary', 'WalletManagementController@walletSummaryJson')->name('admin.wallets.api.summary')->where('id', '[0-9]+');
                Route::get('/{id}/edit', 'WalletManagementController@edit')->name('admin.wallets.edit')->where('id', '[0-9]+');
                Route::put('/{id}', 'WalletManagementController@update')->name('admin.wallets.update')->where('id', '[0-9]+');
                Route::delete('/{id}', 'WalletManagementController@destroy')->name('admin.wallets.destroy')->where('id', '[0-9]+');
                Route::post('/{id}/activate', 'WalletManagementController@activate')->name('admin.wallets.activate')->where('id', '[0-9]+');
                Route::post('/{id}/deactivate', 'WalletManagementController@deactivate')->name('admin.wallets.deactivate')->where('id', '[0-9]+');
                Route::post('/{id}/reconcile', 'WalletManagementController@reconcileStore')->name('admin.wallets.reconcile')->where('id', '[0-9]+');
                Route::get('/{id}', 'WalletManagementController@show')->name('admin.wallets.show')->where('id', '[0-9]+');
            });

            # System Issues
            Route::group(['prefix' => 'system-issues', 'namespace' => 'Backend'], function () {
                Route::get('/', 'SystemIssueController@index')->name('be.system-issues.index');
                Route::get('/refund-users', 'SystemIssueController@refundUsers')->name('be.system-issues.refund-users');
                Route::get('/create', 'SystemIssueController@create')->name('be.system-issues.create');
                Route::post('/store', 'SystemIssueController@store')->name('be.system-issues.store');
                Route::get('/{id}', 'SystemIssueController@show')->name('be.system-issues.show');
                Route::get('/{id}/edit', 'SystemIssueController@edit')->name('be.system-issues.edit');
                Route::put('/{id}', 'SystemIssueController@update')->name('be.system-issues.update');
                Route::delete('/{id}', 'SystemIssueController@destroy')->name('be.system-issues.destroy');
                Route::get('/search/users', 'SystemIssueController@searchUsers')->name('be.system-issues.search-users');
                Route::get('/search/leaders', 'SystemIssueController@searchLeaders')->name('be.system-issues.search-leaders');
                Route::post('/{id}/mark-solved', 'SystemIssueController@markAsSolved')->name('be.system-issues.mark-solved');
                Route::delete('/image/{id}', 'SystemIssueController@deleteImage')->name('be.system-issues.delete-image');
                Route::delete('/recording/{id}', 'SystemIssueController@deleteRecording')->name('be.system-issues.delete-recording');
            });

            # Promo Codes
            Route::group(['prefix' => 'promo-codes', 'namespace' => 'Backend'], function () {
                Route::get('/', 'PromoCodeController@index')->name('admin.promo_codes.index');
                Route::get('/create', 'PromoCodeController@create')->name('admin.promo_codes.create');
                Route::post('/store', 'PromoCodeController@store')->name('admin.promo_codes.store');
                Route::get('/report', 'PromoCodeController@report')->name('admin.promo_codes.report');
                Route::get('/report/export', 'PromoCodeController@exportReport')->name('admin.promo_codes.report.export');
                Route::get('/{id}/edit', 'PromoCodeController@edit')->name('admin.promo_codes.edit');
                Route::match(['post', 'put'], '/{id}/update', 'PromoCodeController@update')->name('admin.promo_codes.update');
                Route::match(['post', 'delete'], '/{id}/destroy', 'PromoCodeController@destroy')->name('admin.promo_codes.destroy');
                Route::post('/{id}/toggle-status', 'PromoCodeController@toggleStatus')->name('admin.promo_codes.toggle_status');
                Route::post('/{id}/toggle-featured', 'PromoCodeController@toggleFeatured')->name('admin.promo_codes.toggle_featured');
            });
        });


    });

    Auth::routes([
        'register' => false, // Registration Routes...
        'reset' => true,
        'verify' => false,
    ]);
});

Route::get('/general_fix', 'FixController@generalFix');
Route::get('/Fix_propgateBV', 'FixController@Fix_propgateBV');
Route::get('/mobile/otp/send', 'ToolsController@mobile_otp_send')->name('mobile_otp_send');
Route::get('/notifications/reload/count', 'ToolsController@notification_reload_count')->name('notification_reload_count');
Route::get('/notifications/show', 'ToolsController@notification_show')->name('notification_show');
Route::post('/set_pin_code', 'ToolsController@set_pin_code')->name('set_pin_code');
Route::get('/verify_pin_exist', 'ToolsController@verify_pin_exist')->name('verify_pin_exist');
Route::get('/show_pin_creation_form', 'ToolsController@show_pin_creation_form')->name('show_pin_creation_form');
Route::get('/get_available_nodes', 'ToolsController@get_available_nodes')->name('get_available_nodes');
Route::get('/get_cities', 'ToolsController@get_cities')->name('get_cities');
Route::get('/get_governorates', 'ToolsController@get_governorates')->name('get_governorates');
Route::get('/get_related_categories/{type}', 'ToolsController@get_related_categories')->name('get_related_categories');
Route::get('/images/pagination/{gallery_id}', 'ToolsController@images_pagination')->name('images_pagination');

# Network API
Route::get('matching_release', 'SuperAdminController@matching_release')->name('superAdmin.matching_release');
Route::get('api/network/descendants/lookup', 'Web\NetworkController@descendants')->name('auth.network.descendants.lookup');
Route::get('api/network/general/lookup', 'GuestController@general_lookup')->name('auth.network.general_lookup');
Route::post('api/network/descendant/accounts', 'Web\NetworkController@accounts')->name('auth.network.descendant.accounts');


//$app->post('api/network/descendant/accounts', ['uses' => 'Web\NetworkController@accounts', 'as' => 'auth.network.descendant.accounts']);

Route::get('/clear', function () {
    Artisan::call('optimize:clear');
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('config:cache');
    Artisan::call('view:clear');
    Artisan::call('permission:cache-reset');
    return "Cleared!";
});
