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
    Schema::table('books', function (Blueprint $table) {
        $table->date('published_date')->default('2000-01-01')->change();
    });
}

public function down(): void
{
    Schema::table('books', function (Blueprint $table) {
        $table->date('published_date')->default(null)->change();
    });
}
};
