<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateElektroniksTable extends Migration
{
    public function up()
    {
        Schema::create('elektroniks', function (Blueprint $table) {
            $table->bigIncrements('elektronik_id');
            $table->string('nomor_seri', 50)->unique();
            $table->string('nama_barang', 150);
            $table->string('merk', 80);
            $table->integer('harga');
            $table->integer('stok')->default(0);
            $table->string('garansi', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('elektroniks');
    }
}
