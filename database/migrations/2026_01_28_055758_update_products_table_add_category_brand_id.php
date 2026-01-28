<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Drop old string columns if they exist
            if (Schema::hasColumn('products', 'category')) {
                $table->dropColumn('category');
            }
            if (Schema::hasColumn('products', 'brand')) {
                $table->dropColumn('brand');
            }
            
            // Add foreign key columns
            $table->unsignedBigInteger('category_id')->nullable()->after('name');
            $table->unsignedBigInteger('brand_id')->nullable()->after('category_id');
            
            // Add foreign key constraints
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
            $table->foreign('brand_id')->references('id')->on('brands')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeignKey(['category_id']);
            $table->dropForeignKey(['brand_id']);
            $table->dropColumn(['category_id', 'brand_id']);
            
            // Add back old columns if needed
            $table->string('category')->nullable();
            $table->string('brand')->nullable();
        });
    }
};
