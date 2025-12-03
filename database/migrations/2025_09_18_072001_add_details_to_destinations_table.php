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
        Schema::table('destinations', function (Blueprint $table) {
            $table->string('ticket_price')->nullable()->after('image');
            $table->string('opening_hours')->nullable()->after('ticket_price');
            $table->text('facilities')->nullable()->after('opening_hours');
            $table->string('whatsapp')->nullable()->after('facilities');
            $table->string('map')->nullable()->after('whatsapp');
            $table->json('gallery')->nullable()->after('map');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            $table->dropColumn([
                'image',
                'ticket_price',
                'opening_hours',
                'facilities',
                'whatsapp',
                'map',
                'gallery',
            ]);
        });
    }
};
