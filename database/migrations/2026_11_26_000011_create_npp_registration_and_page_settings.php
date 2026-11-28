<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('npp_label')->nullable();
            $table->string('packaging_spec')->nullable();
            $table->string('carton_spec')->nullable();
            $table->string('shelf_life')->nullable();
            $table->boolean('is_npp_visible')->default(true);
            $table->index(['is_active', 'is_npp_visible'], 'products_npp_visibility_index');
        });

        Schema::create('npp_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('phone', 30);
            $table->string('company')->nullable();
            $table->string('province', 100);
            $table->string('sales_channel', 100);
            $table->string('need', 100);
            $table->text('notes')->nullable();
            $table->timestamp('viewed_at')->nullable();
            $table->timestamps();

            $table->index(['viewed_at', 'created_at'], 'npp_registrations_viewed_created_index');
            $table->index('province');
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('npp_registrations');

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_npp_visibility_index');
            $table->dropColumn([
                'npp_label',
                'packaging_spec',
                'carton_spec',
                'shelf_life',
                'is_npp_visible',
            ]);
        });
    }
};
