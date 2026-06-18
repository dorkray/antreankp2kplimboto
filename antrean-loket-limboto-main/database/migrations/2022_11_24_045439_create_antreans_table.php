<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('antreans', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nik_atau_npwp');
            $table->string('no_telpon');
            $table->date('date');
            $table->time('time');
            $table->integer('no_urut')->nullable();
            $table->enum('status', ['selesai', 'belum dilayani', 'sedang berlangsung', 'skip']);
            $table->foreignId('layanan_id')->constrained()->onUpdate('cascade');
            $table->foreignId('loket_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnUpdate()->nullOnDelete();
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
        Schema::dropIfExists('antreans');
    }
};
