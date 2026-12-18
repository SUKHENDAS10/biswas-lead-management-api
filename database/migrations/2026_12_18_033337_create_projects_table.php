<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            // Project belongs to a client
            $table->foreignId('client_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('project_name');
            $table->text('description')->nullable();

            $table->string('status')->default('Pending');

            // Project completion percentage
            $table->unsignedTinyInteger('progress')->default(0);

            $table->date('start_date')->nullable();
            $table->date('deadline')->nullable();

            $table->timestamps();

            $table->index(['client_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
