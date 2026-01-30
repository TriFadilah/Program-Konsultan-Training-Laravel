<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrainingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('training', function (Blueprint $table) {
            $table->bigIncrements('training_id');
            // Definisi Foreign Key Manual (Standar Laravel 7)
            $table->foreignId('topik_id')->references('topik_id')->on('topik');
            $table->foreignId('trainer_id')->references('trainer_id')->on('trainer');
            $table->string('kode_training')->unique();
            $table->string('nama_training');
            $table->text('deskripsi');
            $table->decimal('harga', 15, 2);
            $table->integer('kuota');
            $table->enum('status', ['tersedia', 'penuh', 'selesai'])->default('tersedia');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('training');
    }
}
