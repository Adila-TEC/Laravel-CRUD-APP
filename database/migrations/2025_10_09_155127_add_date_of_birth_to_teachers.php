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
        Schema::table('teachers', function (Blueprint $table) {
            $table->string('email')->unique();
            $table->integer('age');
            $table->date('date_of_birth')->nullable();
            $table->enum('gender',['male','female'])->default('male');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropColumn('email');
            $table->dropColumn('age');
            $table->dropColumn('date_of_birth');
            $table->dropColumn('gender');   
        });
    }
};
