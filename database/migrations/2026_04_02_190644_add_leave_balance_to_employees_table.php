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
        Schema::table('employees', function (Blueprint $table) {
            // 30.00 jours par défaut (format décimal pour les demi-journées si besoin)
        $table->decimal('leave_balance', 8, 2)->default(30.00)->after('poste');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
        $table->dropColumn('leave_balance');
        });
    }
};
