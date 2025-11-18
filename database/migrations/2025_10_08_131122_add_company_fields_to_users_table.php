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
           $table->string('document_of_company')->nullable()->after('remember_token');
            $table->string('pan_number', 50)->nullable()->after('document_of_company');
            $table->string('contact_number', 20)->nullable()->after('pan_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
         $table->dropColumn(['document_of_company', 'pan_number', 'contact_number']);

        });
    }
};
