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
        Schema::table('transactions', function (Blueprint $table) {
            // Drop Foreign Key Transaction ke Customer dulu (kalau ada)
            // Nama constraint biasanya transactions_customer_id_foreign, tapi biar aman pakai array syntax
            // $table->dropForeign(['customer_id']); 
            // $table->dropColumn('customer_id');
            // Cuma karena ini sqlite/mysql beda behavior, kita asumsi standard:

            // Kita tambah user_id dulu
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->onDelete('cascade');
        });

        // Pindahkan data (opsional, tapi karena dev, kita skip complex migration logic, 
        // kita drop customer_id setelahnya. Data lama yg pakai customer_id akan hilang relasinya)

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn('customer_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
        });
    }
};
