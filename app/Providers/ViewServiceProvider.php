<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/30/17
 * Time: 11:13 AM
 */

namespace App\Providers;


use App\Entities\Gallery;
use App\Models\Menu;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function register()
    {

    }

    public function boot()
    {
        Blade::directive('datetime', function ($expression) {
            return "<?php echo ($expression)->format('d/m/Y H:i'); ?>";
        });

        Blade::directive('money', function ($expression) {
            return "<?php echo is_numeric($expression)?number_format($expression):$expression; ?>";
        });

        View::share('defaults', [
            'description' => 'DOX is a lifestyle company that sells high quality and fashionable clothes, electronics, and lifestyle products in a way that guarantees total investments so you become an investor just by buying any product.',
            'image' => asset('images/dox-logo-landscape-hq.png')
        ]);

        # Super Admin Menu
        Event::listen('alpha_admin.menu.build', function (Menu $menu) {
            $urlPrefix = '/admin/';
            $menu->add(
                'admin',
                'Shop Admin',
                '/admin/dashboard.php?shop_id=1',
                ['manage_product'],
                null,
                "ion ion-arrow-right-b"
            );
            $menu->add(
                'index',
                'Dashboard',
                route('super_admin.index'),
                ['super_admin'],
                null,
                "ion ion-arrow-right-b"
            );

            $menu->add(
                'users',
                'Users',
                route('users_admin.index'),
                ['super_admin'],
                null,
                "ion ion-arrow-right-b"
            );
            $menu->add(
                'marketing',
                'Marketing Board',
                route('be.marketing.index'),
                ['super_admin'],
                null,
                "ion ion-arrow-right-b"
            );

            $menu->add(
                'shops',
                'Shops',
                route('super_admin.shops.index'),
                ['view_report'],
                null,
                "ion ion-arrow-right-b"
            );

            $menu->add(
                'promos',
                'Promos',
                route('super_admin.promo.index'),
                ['view_report'],
                null,
                "ion ion-arrow-right-b"
            );

            $menu->add(
                'binary_promo',
                'Binary Promo',
                route('admin.binary_promo.edit'),
                ['view_report'],
                null,
                "ion ion-arrow-right-b"
            );

            $menu->add(
                'transactions',
                'Transactions',
                route('super_admin.transactions.index'),
                ['view_report'],
                null,
                "ion ion-arrow-right-b"
            );

            $menu->add(
                'debit_credit',
                'Debit\Credit',
                '/',
                ['view_report'],
                null,
                "ion ion-arrow-right-b"
            );

            $menu->add(
                'user_permissions',
                'Permissions',
                route('super_admin.permissions.index'),
                ['view_report'],
                null,
                "ion ion-arrow-right-b"
            );

            $menu->add(
                'checks',
                'Checks',
                route('super_admin.checks.index'),
                ['view_report'],
                null,
                "ion ion-arrow-right-b"
            );

            $menu->add(
                'reports',
                'Reports',
                '#',
                ['view_report'],
                null,
                "ion ion-arrow-right-b"
            );
            $menu->add(
                'reports.summary',
                'Summary',
                route('super_admin.report.summary'),
                ['view_report'],
                null,
                "ion ion-arrow-right-b"
            );

        });

        # CMS Admin Menu
        Event::listen('admin.menu.build', function (Menu $menu) {
            $shop_id = 0;
            $urlPrefix = '/admin/';


            $menu->add(
                'users',
                'Users',
                $urlPrefix . 'users.php?shop_id=' . $shop_id,
                ['access_admin'],
                null,
                "ion ion-person"
            );

            $menu->add(
                'cards',
                'Cards',
                '#',
                ['view_report', 'can-manage_cards'],
                null,
                "ion ion-bag"
            );

            $menu->add(
                'cards.active',
                'Active Cards',
                route('admin.cards', ['status' => 1]),
                ['view_report', 'can-manage_cards'],
                null,
                "ion ion-bag"
            );

            $menu->add(
                'cards.inactive',
                'Inactive Cards',
                route('admin.cards', ['status' => 0]),
                ['view_report', 'can-manage_cards'],
                null,
                "ion ion-bag"
            );

            $menu->add(
                'galleries',
                'Galleries',
                '#',
                ['manage_shop'],
                null,
                "ion ion-image"
            );
            $galleries = Gallery::all();
            foreach ($galleries as $gallery)
                $menu->add(
                    'galleries.' . $gallery->slug,
                    $gallery->name,
                    route('gallery', ['gallery_id' => $gallery->id]),
                    ['manage_shop'],
                    null,
                    "ion ion-person"
                );

            $menu->add(
                'pages',
                'Pages',
                $urlPrefix . 'pages.php?shop_id=' . $shop_id,
                ['access_admin'],
                null,
                "ion ion-document"
            );

            $menu->add(
                'image_sliders',
                'Image Slideres',
                $urlPrefix . 'carousels.php?shop_id=' . $shop_id,
                ['access_admin'],
                null,
                "ion ion-android-playstore"
            );

            $menu->add(
                'news',
                'News',
                $urlPrefix . 'news.php?type=1&shop_id=' . $shop_id,
                ['access_admin'],
                null,
                "ion ion-paperclip"
            );

            $menu->add(
                'vigor',
                'Vigor',
                $urlPrefix . 'news.php?type=2&shop_id=' . $shop_id,
                ['access_admin'],
                null,
                "ion ion-egg"
            );

            $menu->add(
                'vigor_members',
                'Vigor Board',
                route('admin.vigor.member.list'),
                ['access_admin'],
                null,
                "ion ion-egg"
            );


            $menu->add(
                'categories',
                'Categories',
                $urlPrefix . 'categories.php?shop_id=' . $shop_id,
                ['access_admin'],
                null,
                "ion ion-levels"
            );

//            $menu->add(
//                'feedback',
//                'Feedback',
//                $urlPrefix . 'feedbacks.php?shop_id=' . $shop_id,
//                ['access_admin'],
//                null,
//                "ion ion-android-social-user"
//            );


        });

        # Shop Admin Menu
        Event::listen('shop_admin.menu.build', function (Menu $menu) {
            $shop_id = $menu->getParam('shop_id');
            $urlPrefix = '/admin/';
            $menu->add(
                'dashboard',
                'Dashboard',
                $urlPrefix . 'dashboard.php?shop_id=' . $shop_id,
                ['manage_shop'],
                null,
                "fa fa-dashboard"
            );

            $menu->add(
                'products',
                'Products',
                $urlPrefix . 'products.php?shop_id=' . $shop_id,
                ['manage_shop'],
                null,
                "ion ion-pricetags"
            );

            $menu->add(
                'product_trash',
                'Product Trash',
                $urlPrefix . 'product_trash.php?shop_id=' . $shop_id,
                ['access_admin'],
                null,
                "fa fa-trash"
            );

            $menu->add(
                'variation_manager',
                'Variation Manager',
                route('shop_admin.product.variation.index', ['shop_id' => $shop_id]),
                ['access_admin'],
                null,
                "ion ion-levels"
            );

            $menu->add(
                'variation_stock',
                'Stock',
                $urlPrefix . 'variations.php?shop_id=' . $shop_id,
                ['access_admin'],
                null,
                "ion ion-levels"
            );

            $menu->add(
                'orders',
                'Orders',
                '#',
                ['manage_shop'],
                null,
                "ion ion-bag"
            );

            $menu->add(
                'orders.not_delivered',
                'Not Delivered',
                route('shop.orders.index', ['shop_id' => $shop_id, 'status' => 0]),
                ['manage_shop']
            );

            $menu->add(
                'orders.pending',
                'Pending',
                route('shop.orders.index', ['shop_id' => $shop_id, 'status' => 1]),
                ['manage_shop']
            );
            $menu->add(
                'orders.delivered',
                'Delivered',
                route('shop.orders.index', ['shop_id' => $shop_id, 'status' => 2]),
                ['manage_shop']
            );$menu->add(
                'orders.mistakes',
                'Mistakes',
                route('shop.orders.index', ['shop_id' => $shop_id, 'status' => 3]),
                ['manage_shop']
            );$menu->add(
                'orders.archive',
                'Archive',
                route('shop.orders.index', ['shop_id' => $shop_id, 'status' => 4]),
                ['manage_shop']
            );$menu->add(
                'orders.NoAnswer',
                'NoAnswer',
                route('shop.orders.index', ['shop_id' => $shop_id, 'status' => 5]),
                ['manage_shop']
            );
            $menu->add(
                'orders.new_order',
                'New Order',
                $urlPrefix . 'new_order.php?shop_id=' . $shop_id,
                ['access_admin']
            );
//            $menu->add(
//                'orders_old',
//                'Orders (old)',
//                '#',
//                ['manage_shop'],
//                null,
//                "ion ion-bag"
//            );
//
//            $menu->add(
//                'orders_old.not_delivered',
//                'Not Delivered',
//                $urlPrefix . 'orders.php?shop_id=' . $shop_id,
//                ['manage_shop']
//            );
//
//            $menu->add(
//                'orders_old.pending',
//                'Pending',
//                $urlPrefix . 'orders.php?state=1&shop_id=' . $shop_id,
//                ['manage_shop']
//            );
//            $menu->add(
//                'orders_old.delivered',
//                'Delivered',
//                $urlPrefix . 'orders.php?state=2&shop_id=' . $shop_id,
//                ['manage_shop']
//            );

            $menu->add(
                'coupons',
                'Coupons',
                '#',
                ['manage_shop'],
                null,
                "ion ion-arrow-graph-down-right"
            );
            $menu->add(
                'coupons.pending',
                'Pending',
                route('shop.coupons.search', ['shop_id' => $shop_id, 'status' => 1]),
                ['manage_shop'],
                null,
                "ion ion-arrow-graph-down-right"
            );
            $menu->add(
                'coupons.delivered',
                'Delivered',
                route('shop.coupons', ['shop_id' => $shop_id, 'status' => 2]),
                ['manage_shop'],
                null,
                "ion ion-arrow-graph-down-right"
            );

            $menu->add(
                'user_orders',
                'User Orders',
                $urlPrefix . 'user_orders.php?shop_id=' . $shop_id,
                ['manage_shop'],
                null,
                "ion ion-search"
            );


            $menu->add(
                'stats',
                'Reports',
                '#',
                ['view_shop_report'],
                null,
                "ion ion-arrow-graph-up-right"
            );

            $menu->add(
                'stats.sales',
                'Sales Report',
                route('shop.reports.sales', ['shop_id' => $shop_id]),
                ['view_shop_report'],
                null,
                "ion ion-arrow-graph-up-right"
            );

            $menu->add(
                'stats.all_sales',
                'All Shops Sales',
                route('super_admin.report.sales', ['shop_id' => $shop_id]),
                ['view_shop_report'],
                null,
                "ion ion-arrow-right-b"
            );

            $menu->add(
                'stats.cost',
                'Cost Report',
                route('shop.reports.cost', ['shop_id' => $shop_id]),
                ['view_shop_report'],
                null,
                "ion ion-arrow-graph-up-right"
            );

        });

        # Transactions Admin Menu
        Event::listen('transactions.menu.build', function (Menu $menu) {
            $transaction_types = $menu->getParam('types');

            foreach ($transaction_types as $type)
                $menu->add(
                    $type->slug,
                    $type->name,
                    route('super_admin.transactions.type', ['type' => $type->id]),
                    ['super_admin'],
                    $type->id,
                    "ion ion-arrow-right-c"
                );
        });

        # Marketing Admin Menu
        Event::listen('marketing.menu.build', function (Menu $menu) {

            $menu->add(
                'dashboard',
                'Dashboard',
                route('be.marketing.index'),
                ['access_admin'],
                null,
                "fa fa-arrow-right"
            );

            # Reports
            $menu->add(
                'sales',
                'Sales Report',
                route('be.marketing.report.sales'),
                ['access_admin'],
                null,
                "fa fa-arrow-right"
            );
        });

        # Finance Management Menu
        Event::listen('finance.menu.build', function (Menu $menu) {
            $menu->add(
                'admin',
                'Shop Admin',
                '/admin/dashboard.php?shop_id=1',
                ['manage_product'],
                null,
                "ion ion-arrow-right-b"
            );
            $menu->add(
                'dashboard',
                'Dashboard',
                route('Finance.index'),
                ['access_finance'],
                null,
                "fa fa-arrow-right"
            );

            # Transactions
            $menu->add(
                'transactions',
                'Transactions',
                route('Finance.transactions.index'),
                ['super_admin'],
                null,
                "fa fa-arrow-right"
            );

            $menu->add(
                'installments',
                'Installments',
                route('Finance.installment.index'),
                ['access_finance'],
                null,
                "fa fa-arrow-right"
            );

            $menu->add(
                'purchase_credit',
                'Purchase Credit',
                route('Finance.credit.purchase_credit'),
                ['access_finance'],
                null,
                "fa fa-arrow-right"
            );
        });

        $this->cmsNavigation();
    }


    public function cmsNavigation()
    {
        Event::listen('cms.menu.build', function (Menu $menu) {

            $prefix = 'be.cms.';
            $basePermissions = ['access_admin'];

            $menu->add(
                'dashboard',
                'Dashboard',
                route($prefix . 'contact.list'),
                ['access_admin'],
                null,
                "fa fa-arrow-right"
            );

            $menu->add(
                'customers',
                'Customers',
                route($prefix . 'customer.list'),
                $basePermissions,
                null,
                "fa fa-arrow-right"
            );

            # Contacts
            $menu->add(
                'contacts',
                'Contacts',
                route($prefix . 'contact.list'),
                $basePermissions,
                null,
                "fa fa-arrow-right"
            );
        });

    }

    public function dashboardNavigation()
    {
        Event::listen('dashboard.menu.build', function (Menu $menu) {

            $menu->add(
                'dashboard',
                'Dashboard',
                route('be.marketing.index'),
                ['access_admin'],
                null,
                "fa fa-arrow-right"
            );

            # Reports
            $menu->add(
                'sales',
                'Sales Report',
                route('be.marketing.report.sales'),
                ['access_admin'],
                null,
                "fa fa-arrow-right"
            );
        });

    }

}