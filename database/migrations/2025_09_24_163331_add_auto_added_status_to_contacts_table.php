<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::table('contacts', function (Blueprint $table) {
            // Status alanını modifiye ediyoruz
            DB::statement("ALTER TABLE contacts MODIFY status ENUM('pending', 'accepted', 'blocked', 'auto_added') DEFAULT 'pending'");
        });
    }

    public function down()
    {
        Schema::table('contacts', function (Blueprint $table) {
            DB::statement("ALTER TABLE contacts MODIFY status ENUM('pending', 'accepted', 'blocked') DEFAULT 'pending'");
        });
    }
};
