<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration: Create product_group_pricing table
 *
 * Defines the price, availability, BV points, and commission settings
 * for each product (or package) in each country group.
 *
 * KEY RULES:
 * - A product can be hidden/disabled per group without affecting other groups.
 * - The price is stored in the group's trading currency.
 * - BV (business volume / points) can differ per group.
 * - The stored price snapshot on order_items is immutable after purchase.
 * - If no pricing row exists for a group, the product is NOT available there.
 *
 * product_id refers to the products table.
 * country_group_id refers to country_groups table.
 */
class CreateProductGroupPricingTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('product_group_pricing')) {
            Schema::create('product_group_pricing', function (Blueprint $table) {
                $table->increments('id');
                $table->unsignedInteger('product_id');
                $table->unsignedInteger('country_group_id');

                // Price in the group's trading currency
                $table->decimal('price', 15, 4)->default(0)
                    ->comment('Selling price in group currency');

                // Basic/cost price (mirrors product.basic_price logic)
                $table->decimal('basic_price', 15, 4)->nullable()
                    ->comment('Basic/cost price in group currency');

                // Discounted price (when running a promotion)
                $table->decimal('price_discounted', 15, 4)->nullable();

                // The currency of these prices (denormalized from group)
                $table->string('currency_code', 10)->nullable();

                // BV / business volume points for binary balance
                // Per decision: BV is unified (1 BV = 1 BV across all groups)
                // But the number of BV units earned per purchase can differ per group
                $table->decimal('product_bv', 10, 4)->default(0)
                    ->comment('BV/points earned from this product in this group');

                // Direct commission amount override in group wallet currency
                // NULL = use commission plan default
                $table->decimal('direct_commission_amount', 15, 4)->nullable()
                    ->comment('Optional override: fixed DC amount for this product in this group. NULL = use plan default');

                // PC (Purchase Credit) amount if applicable
                $table->decimal('product_pc', 15, 4)->nullable();

                // Visibility and purchasability flags
                $table->boolean('is_visible')->default(true)
                    ->comment('Whether product shows in storefront for this group');
                $table->boolean('is_purchasable')->default(true)
                    ->comment('Whether product can be bought in this group (false=visible but not buyable)');

                // Optional validity window for this price
                $table->date('price_valid_from')->nullable();
                $table->date('price_valid_to')->nullable();

                $table->unsignedInteger('updated_by')->nullable();
                $table->timestamps();

                // Each product has exactly one pricing record per group
                $table->unique(['product_id', 'country_group_id'], 'pgp_product_group_unique');
                $table->index('country_group_id');
                $table->index('product_id');

                $table->foreign('country_group_id')->references('id')->on('country_groups');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('product_group_pricing');
    }
}
