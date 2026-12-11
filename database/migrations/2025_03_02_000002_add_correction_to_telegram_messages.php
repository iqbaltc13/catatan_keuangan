<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('telegram_messages', function (Blueprint $t) {
            $t->text('corrected_text')->nullable()->after('text');   // koreksi manual; text asli tidak diubah
            $t->timestampTz('corrected_at')->nullable()->after('corrected_text');
            $t->foreignId('corrected_by')->nullable()->after('corrected_at')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('telegram_messages', function (Blueprint $t) {
            $t->dropConstrainedForeignId('corrected_by');
            $t->dropColumn(['corrected_text', 'corrected_at']);
        });
    }
};
