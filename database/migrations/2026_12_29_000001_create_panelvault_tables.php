<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('categories')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';

                $table->increments('id');
                $table->string('name', 100)->unique('uq_categories_name');
                $table->string('code', 30)->unique('uq_categories_code');
                $table->string('description', 255)->default('');
                $table->dateTime('created_at');
                $table->dateTime('updated_at');
            });
        }

        if (! Schema::hasTable('assets')) {
            Schema::create('assets', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';

                $table->increments('id');
                $table->unsignedInteger('category_id');
                $table->string('asset_code', 50)->unique('uq_assets_code');
                $table->string('name', 150)->index('idx_assets_name');
                $table->string('brand', 100)->default('');
                $table->string('serial_number', 100)->default('');
                $table->string('location', 120)->default('');
                $table->string('pic_name', 100)->default('');
                $table->unsignedInteger('quantity')->default(1);
                $table->decimal('unit_price', 15, 2)->default(0);
                $table->date('purchase_date')->nullable();
                $table->string('status', 30)->default('aktif')->index('idx_assets_status');
                $table->text('notes')->nullable();
                $table->dateTime('created_at');
                $table->dateTime('updated_at');

                $table->index('category_id', 'idx_assets_category_id');
                $table->foreign('category_id', 'fk_assets_category')
                    ->references('id')
                    ->on('categories')
                    ->onUpdate('cascade')
                    ->onDelete('restrict');
            });
        }

        if (! Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->engine = 'InnoDB';
                $table->charset = 'utf8mb4';
                $table->collation = 'utf8mb4_unicode_ci';

                $table->increments('id');
                $table->string('action', 30);
                $table->string('entity_type', 40);
                $table->unsignedInteger('entity_id')->nullable();
                $table->string('entity_label', 160);
                $table->string('details', 255)->default('');
                $table->string('ip_address', 45)->default('');
                $table->dateTime('created_at')->index('idx_logs_created_at');

                $table->index(['entity_type', 'entity_id'], 'idx_logs_entity');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('assets');
        Schema::dropIfExists('categories');
    }
};
