<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('description');
            $table->decimal('prix', 10, 0);
            $table->string('image')->nullable();
            $table->string('categorie'); // coupe, cone, sundae, special
            $table->json('toppings')->nullable();
            $table->boolean('disponible')->default(true);
            $table->boolean('coup_de_coeur')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};