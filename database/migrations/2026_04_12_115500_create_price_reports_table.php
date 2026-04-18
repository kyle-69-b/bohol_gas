<?php
// database/migrations/xxxx_create_price_reports_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('price_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('fuel_type', ['Regular', 'Premium', 'Diesel']);
            $table->decimal('price', 8, 2);
            $table->string('photo_path');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('verified_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('fuel_type');
            $table->index('price');
            $table->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('price_reports');
    }
};
