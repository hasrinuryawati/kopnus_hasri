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
        Schema::table('jobs', function (Blueprint $table) {
            $table->index(['status', 'deleted_at', 'published_at', 'id'], 'jobs_status_idx');
            $table->index(['employer_id', 'deleted_at', 'id'], 'jobs_employer_id_idx');
            $table->fullText(['title', 'description'], 'jobs_fulltext_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropIndex('jobs_status_idx');
            $table->dropIndex('jobs_employer_id_idx');
            $table->dropIndex('jobs_fulltext_idx');
        });
    }
};
