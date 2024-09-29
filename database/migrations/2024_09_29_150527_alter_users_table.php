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
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('designation_id')->nullable()->after('id');
            $table->dropUnique(['email']);
            $table->string('email')->nullable()->index()->change();
            $table->string('mobile')->nullable()->after('email');
            $table->boolean('status')->default(true)->nullable()->after('password');
            $table->foreign('designation_id')->references('id')->on('designations')->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['designation_id']);
            $table->dropIndex(['email']);
            $table->string('email')->unique()->change();
            $table->dropColumn(['designation_id', 'mobile', 'status']);
        });
    }
};
