<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->string('pic_name')->nullable()->after('location');
            $table->string('pic_role')->nullable()->after('pic_name');
            $table->string('pic_phone')->nullable()->after('pic_role');
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropColumn(['pic_name', 'pic_role', 'pic_phone']);
        });
    }
};
