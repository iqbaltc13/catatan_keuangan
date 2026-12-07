<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $t) {
            $t->bigIncrements('id');
            $t->date('date');
            $t->string('type', 12);                                   // pemasukan | pengeluaran | pindah
            $t->foreignId('account_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('target_account_id')->nullable()->constrained('accounts')->nullOnDelete(); // khusus 'pindah'
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title')->nullable();                          // nama barang / toko / sumber (dari chat)
            $t->decimal('quantity', 12, 2)->nullable();
            $t->string('unit', 20)->nullable();
            $t->bigInteger('amount');                                 // rupiah, tanpa desimal
            $t->text('descriptions')->nullable();                     // keterangan bebas
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // jejak asal data
            $t->string('source', 20)->default('manual');              // manual | excel | telegram
            $t->foreignId('telegram_message_id')->nullable()->constrained('telegram_messages')->nullOnDelete();
            $t->unsignedSmallInteger('line_no')->nullable();          // baris ke-n dalam chat
            $t->boolean('is_locked')->default(false);                 // true = diedit manual, tidak ditimpa re-parse
            $t->string('import_batch')->nullable();

            $t->timestamps();
            $t->softDeletes();

            $t->index(['date', 'type']);
            $t->index(['telegram_message_id', 'line_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
