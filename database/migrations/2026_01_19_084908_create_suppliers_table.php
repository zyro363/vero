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
    Schema::create('suppliers', function (Blueprint $table) {
        $table->id();
        
        // 1. Identitas (Wajib)
        $table->string('company_name');     // Nama PT / Toko (Contoh: PT. Segar Jaya)
        $table->string('contact_person');   // Nama Sales / PIC (Contoh: Mas Budi)
        
        // 2. Kontak (Biar gampang dihubungi)
        $table->string('phone');            // Nomor WA
        $table->string('email')->nullable();// Email (Opsional, siapa tau suppliernya dari kampung)
        
        // 3. Lokasi (Penting buat pengiriman)
        $table->string('region');           // Wilayah/Kota (Contoh: Padang Panjang)
        $table->text('address');            // Alamat Lengkap (Jalan, RT/RW, Patokan)
        
        // 4. Keuangan (PENTING buat transfer bayar buah)
        $table->string('bank_name')->nullable();    // Contoh: BRI / BCA
        $table->string('bank_number')->nullable();  // Contoh: 1234-5678-9000
        
        // 5. Status
        $table->boolean('is_active')->default(true); // Aktif/Tidak
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
