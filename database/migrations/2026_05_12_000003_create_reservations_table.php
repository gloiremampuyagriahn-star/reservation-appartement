<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('apartment_id')->constrained()->onDelete('cascade');
            $table->string('client_nom')->nullable();
            $table->string('client_postnom')->nullable();
            $table->string('client_prenom')->nullable();
            $table->string('client_sexe')->nullable();
            $table->string('client_telephone')->nullable();
            $table->string('client_email')->nullable();
            $table->string('client_nationalite')->nullable();
            $table->string('client_photo')->nullable();
            $table->date('check_in');
            $table->date('check_out');
            $table->text('message')->nullable();
            $table->enum('status', ['En attente', 'Approuvée', 'Refusée'])->default('En attente');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('reservations');
    }
};
