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
        Schema::table('uploads', function (Blueprint $table) {
            $table->string('stored_filename')->nullable()->after('filename');
            $table->bigInteger('file_size')->nullable()->after('filepath');
            $table->string('file_type')->nullable()->after('file_size');
            $table->text('description')->nullable()->after('file_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('uploads', function (Blueprint $table) {
            $table->dropColumn(['stored_filename', 'file_size', 'file_type', 'description']);
        });
    }
};
