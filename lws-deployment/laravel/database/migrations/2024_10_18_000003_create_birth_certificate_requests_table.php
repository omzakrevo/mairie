<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('birth_certificate_requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique();
            
            // Informations du demandeur
            $table->string('requester_lastname');
            $table->string('requester_firstname');
            $table->string('requester_phone');
            $table->string('requester_email');
            $table->text('requester_address');
            
            // Informations de la personne concernée
            $table->string('person_lastname');
            $table->string('person_firstname');
            $table->date('person_birth_date');
            $table->string('person_birth_place');
            
            // Informations des parents
            $table->string('father_name');
            $table->string('mother_name');
            
            // Lien familial
            $table->string('family_relationship');
            
            // Mode de retrait
            $table->enum('pickup_method', ['presentiel', 'postal'])->default('presentiel');
            
            // Pièces jointes
            $table->json('attachments')->nullable();
            
            // Statut et traitement
            $table->enum('status', ['recu', 'en_traitement', 'pret', 'rejete'])->default('recu');
            $table->text('admin_notes')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            
            $table->timestamps();
            
            $table->index('reference_number');
            $table->index('status');
            $table->index('requester_email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('birth_certificate_requests');
    }
};

