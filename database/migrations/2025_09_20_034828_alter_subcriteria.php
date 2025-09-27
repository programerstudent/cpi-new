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
        Schema::table('subcriterias', function (Blueprint $table) {
            $table->string('unit')->after('weight')->nullable();
            $table->decimal('max')->after('weight')->default(0);
            $table->decimal('min')->after('weight')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subcriterias', function (Blueprint $table) {
            $table->dropColumn(['unit', 'max', 'min']);
        });
    }
};
