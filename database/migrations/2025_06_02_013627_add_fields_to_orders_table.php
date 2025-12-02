<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToOrdersTable extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            // Cek dulu apakah kolom 'status' sudah ada
            if (!Schema::hasColumn('orders', 'status')) {
                $table->string('status')->default('pending')->after('game_id');
            }

            // Cek apakah kolom 'payment_method' sudah ada
            if (!Schema::hasColumn('orders', 'payment_method')) {
                $table->string('payment_method')->nullable()->after('status');
            }

            // Cek apakah kolom 'payment_number' sudah ada
            if (!Schema::hasColumn('orders', 'payment_number')) {
                $table->string('payment_number')->nullable()->after('payment_method');
            }
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            // Kita drop kolom hanya kalau memang ada
            if (Schema::hasColumn('orders', 'payment_number')) {
                $table->dropColumn('payment_number');
            }
            if (Schema::hasColumn('orders', 'payment_method')) {
                $table->dropColumn('payment_method');
            }
            if (Schema::hasColumn('orders', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
}
