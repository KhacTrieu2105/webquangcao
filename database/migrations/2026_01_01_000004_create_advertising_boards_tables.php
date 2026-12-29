<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('advertising_boards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('code', 50)->unique();
            $table->longText('description')->nullable();
            $table->string('address');
            $table->string('province', 100);
            $table->string('district', 100);
            $table->string('ward', 100)->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->decimal('width', 8, 2);
            $table->decimal('height', 8, 2);
            $table->decimal('area', 10, 2);
            $table->string('direction', 100)->nullable();
            $table->unsignedInteger('traffic_volume')->default(0);
            $table->string('lighting', 100)->nullable();
            $table->string('installation_position', 150)->nullable();
            $table->decimal('base_price', 15, 2);
            $table->enum('price_unit', ['day', 'week', 'month', 'year'])->default('month');
            $table->unsignedInteger('minimum_rental_days')->default(7);
            $table->enum('status', ['available', 'booked', 'pending', 'inactive'])->default('available');
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('rejection_reason')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->unsignedBigInteger('views_count')->default(0);
            $table->timestamps();

            $table->index(['latitude', 'longitude']);
            $table->index(['province', 'district']);
            $table->index(['status', 'approval_status']);
            $table->index(['category_id', 'base_price']);
        });

        Schema::create('advertising_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('board_id')->constrained('advertising_boards')->cascadeOnDelete();
            $table->string('image_path');
            $table->string('caption')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('advertising_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('board_id')->constrained('advertising_boards')->cascadeOnDelete();
            $table->string('name');
            $table->unsignedInteger('duration_days');
            $table->decimal('price', 15, 2);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('advertising_availabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('board_id')->constrained('advertising_boards')->cascadeOnDelete();
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['booked', 'held', 'blocked'])->default('booked');
            $table->unsignedBigInteger('order_id')->nullable();
            $table->string('note')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['board_id', 'start_date', 'end_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('advertising_availabilities');
        Schema::dropIfExists('advertising_prices');
        Schema::dropIfExists('advertising_images');
        Schema::dropIfExists('advertising_boards');
    }
};
