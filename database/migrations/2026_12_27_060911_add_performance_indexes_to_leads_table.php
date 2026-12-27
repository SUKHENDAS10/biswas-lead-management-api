<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {

            // Index for status filtering
            $table->index('status', 'leads_status_index');

            // Composite index for status and date filtering
            $table->index(
                ['status', 'created_at'],
                'leads_status_created_at_index'
            );

            // Index for date-based sorting and filtering
            $table->index('created_at', 'leads_created_at_index');

        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {

            $table->dropIndex('leads_status_index');

            $table->dropIndex('leads_status_created_at_index');

            $table->dropIndex('leads_created_at_index');

        });
    }
};
