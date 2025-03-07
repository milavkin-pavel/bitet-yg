<?php

use App\Models\Ticket;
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
        Schema::create('ticket_passengers', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignIdFor(Ticket::class)->index();
            $table->string('family');
            $table->string('name');
            $table->string('otchestvo');
            $table->enum('gender', ['М', 'Ж']);
            $table->enum('type', ['ПОЛНЫЙ', 'ДЕТСКИЙ']);
            $table->date('birthday');
            $table->string('idCitizen');
            $table->integer('numberBaggage');
            $table->enum('typeDocument', [1, 3, 4, 5, 9])->default(1);
            $table->string('numberDocument');
            $table->integer('numberSeat');
            $table->float('price');
            $table->float('priceBaggage');
            $table->float('priceServiceCharge');
            $table->string('telefon');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_passengers');
    }
};
