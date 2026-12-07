<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// BAHAN MENTAH: chat Telegram disimpan apa adanya, terpisah dari tabel transactions.
return new class extends Migration {
    public function up(): void
    {
        Schema::create('telegram_messages', function (Blueprint $t) {
            $t->bigIncrements('id');
            $t->bigInteger('chat_id');
            $t->bigInteger('telegram_message_id');
            $t->bigInteger('update_id')->nullable();
            $t->string('chat_title')->nullable();
            $t->bigInteger('sender_id')->nullable();
            $t->string('sender_name')->nullable();
            $t->text('text')->nullable();
            $t->timestampTz('message_date');
            $t->timestampTz('edited_at')->nullable();
            $t->string('parse_status', 20)->default('pending'); // pending|parsed|failed|ignored
            $t->timestampTz('parsed_at')->nullable();
            $t->text('parse_note')->nullable();
            $t->jsonb('payload')->nullable();
            $t->timestamps();

            $t->unique(['chat_id', 'telegram_message_id']);
            $t->index('parse_status');
            $t->index('message_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('telegram_messages');
    }
};
