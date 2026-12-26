<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::table('faqs', function (Blueprint $table) {
      if (!Schema::hasColumn('faqs', 'btn_text')) {
        $table->string('btn_text')->nullable()->after('answer');
      }
      if (!Schema::hasColumn('faqs', 'btn_url')) {
        $table->string('btn_url')->nullable()->after('btn_text');
      }
    });
  }

  public function down(): void
  {
    Schema::table('faqs', function (Blueprint $table) {
      if (Schema::hasColumn('faqs', 'btn_url')) {
        $table->dropColumn('btn_url');
      }
      if (Schema::hasColumn('faqs', 'btn_text')) {
        $table->dropColumn('btn_text');
      }
    });
  }
};
