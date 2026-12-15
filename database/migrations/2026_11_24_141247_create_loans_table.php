<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();

            // Se si cancella un utente, eliminiamo i suoi prestiti per non lasciare record orfani
            // legati a un account rimosso (in alternativa, se si vuole conservare lo storico,
            // si renderebbe user_id nullable e si userebbe nullOnDelete()).
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Se si cancella un libro dal catalogo, blocchiamo l'eliminazione con restrictOnDelete()
            // per non perdere lo storico dei prestiti passati (o per evitare di rimuovere un libro
            // ancora referenziato nello storico). Se invece preferisci eliminare a cascata anche
            // i prestiti, puoi usare cascadeOnDelete().
            $table->foreignId('book_id')
                ->constrained()
                ->restrictOnDelete();

            // Data del prestito obbligatoria
            $table->date('loaned_at');

            // Data di restituzione facoltativa (NULL finché il libro non è stato restituito)
            $table->date('returned_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};