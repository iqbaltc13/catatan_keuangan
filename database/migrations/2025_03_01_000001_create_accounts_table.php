<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('accounts', function (Blueprint $t) {
            $t->bigIncrements('id');
            $t->string('name')->unique();
            $t->text('descriptions')->nullable();
            $t->bigInteger('opening_balance')->default(0); // saldo awal; saldo berjalan DIHITUNG dari transaksi
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
