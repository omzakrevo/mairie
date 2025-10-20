<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('type', ['emploi', 'appel_offre', 'marche_public'])->default('appel_offre');
            $table->text('description');
            $table->string('reference')->unique();
            $table->date('deadline');
            $table->string('document_path')->nullable();
            $table->enum('status', ['draft', 'published', 'closed'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->integer('views')->default(0);
            $table->timestamps();
            
            $table->index(['status', 'deadline']);
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};

