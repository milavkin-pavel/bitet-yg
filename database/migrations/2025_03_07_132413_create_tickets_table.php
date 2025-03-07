<?php

use App\Models\User;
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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignIdFor(User::class)->index();
            $table->string("idVedomost");
            $table->uuid("uidVedomost");
            $table->integer('idArrivePlace');
            $table->integer('idDepartPlace');
            $table->json('listSeats');
            $table->string('idReservation');
            $table->uuid("uidReservation");
            $table->enum('status', ['Черновик', 'Создан', 'Оплачен', 'Возвращен', 'Отменен'])->default('Черновик');
            $table->date('departDate');
            $table->string('departTime', 5);
            $table->date('arriveDate');
            $table->string('arriveTime', 5);
            $table->string('nameRoute');
            $table->string('markaBus');
            $table->float('price');
            $table->string('travelTime', 5);
            $table->boolean('flagAirConditioner');
            $table->boolean('flagTV');
            $table->boolean('flagSeatsShiftedSide');
            $table->boolean('flagSteward');
            $table->boolean('flagWC');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
