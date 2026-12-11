<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('districts', function (Blueprint $table) {
            $table->foreignId('city_id')->constrained();
            $table->string('code', 10)->unique();
            $table->string('name', 100);
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('districts', function (Blueprint $table) {
            $table->dropForeign(['city_id']);
            $table->dropUnique(['code']);
            $table->dropColumn([
                'city_id',
                'code',
                'name',
                'deleted_at'
            ]);
        });
    }
};