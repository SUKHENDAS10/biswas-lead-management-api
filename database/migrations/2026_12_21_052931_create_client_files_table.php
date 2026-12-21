
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_files', function (Blueprint $table) {
            $table->id();

            // Client who owns the file
            $table->foreignId('client_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Admin who uploaded the file
            $table->foreignId('uploaded_by')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('original_name');
            $table->string('file_path')->unique();
            $table->string('file_type', 20);
            $table->unsignedBigInteger('file_size');
            $table->string('document_type', 50);

            $table->timestamps();

            $table->index(['client_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_files');
    }
};
