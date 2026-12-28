<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->index('status', 'complaints_status_index');
            $table->index('category_id', 'complaints_category_id_index');
            $table->index('user_id', 'complaints_user_id_index');
        });
    }

    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            $table->dropIndex('complaints_status_index');
            $table->dropIndex('complaints_category_id_index');
            $table->dropIndex('complaints_user_id_index');
        });
    }
};
