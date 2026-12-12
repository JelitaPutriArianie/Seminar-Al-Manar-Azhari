<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seminars', function (Blueprint $table) {
            if (!Schema::hasColumn('seminars', 'harga')) {
                $table->unsignedInteger('harga')->default(0)->after('tanggal');
            }
        });

        Schema::table('registrations', function (Blueprint $table) {
            if (!Schema::hasColumn('registrations', 'metode_pembayaran')) {
                $table->string('metode_pembayaran', 30)->nullable()->after('seminar_id');
            }
            if (!Schema::hasColumn('registrations', 'status_pembayaran')) {
                $table->string('status_pembayaran', 20)->default('lunas')->after('metode_pembayaran');
            }
            if (!Schema::hasColumn('registrations', 'kode_pembayaran')) {
                $table->string('kode_pembayaran', 60)->nullable()->after('status_pembayaran');
            }
        });
    }

    public function down(): void
    {
        Schema::table('seminars', function (Blueprint $table) {
            if (Schema::hasColumn('seminars', 'harga')) {
                $table->dropColumn('harga');
            }
        });

        Schema::table('registrations', function (Blueprint $table) {
            foreach (['metode_pembayaran', 'status_pembayaran', 'kode_pembayaran'] as $col) {
                if (Schema::hasColumn('registrations', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};