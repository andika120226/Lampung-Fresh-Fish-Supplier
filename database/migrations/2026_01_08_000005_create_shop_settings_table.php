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
        Schema::create('shop_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('text'); // text, boolean, json
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Insert default settings
        DB::table('shop_settings')->insert([
            [
                'key' => 'emergency_close',
                'value' => 'false',
                'type' => 'boolean',
                'description' => 'Emergency shop closure toggle',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'emergency_close_message',
                'value' => 'Toko sedang tutup sementara. Mohon maaf atas ketidaknyamanannya.',
                'type' => 'text',
                'description' => 'Message shown during emergency closure',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'monthly_target_income',
                'value' => '10000000',
                'type' => 'text',
                'description' => 'Target monthly income in Rupiah',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shop_settings');
    }
};
