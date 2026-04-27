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
        Schema::table('surats', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('status')->default('Menunggu Persetujuan')->after('ringkasan');
            $table->string('file_surat')->nullable()->after('file_pdf');
            $table->text('alasan_penolakan')->nullable()->after('status');
            $table->string('nomor_surat')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surats', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'status', 'file_surat', 'alasan_penolakan']);
            $table->string('nomor_surat')->nullable(false)->change();
        });
    }
};
