<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dashboard_promotions', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150)->nullable();
            $table->string('video_path')->nullable();
            $table->timestamps();
        });

        $now = now();
        DB::table('dashboard_promotions')->insert([
            'id' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('dashboard_promotions');
    }
};
