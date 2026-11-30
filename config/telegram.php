<?php

$list = fn (string $key) => array_values(array_filter(array_map('trim', explode(',', env($key, '')))));

return [
    'bot_token'          => env('TELEGRAM_BOT_TOKEN'),
    'webhook_secret'     => env('TELEGRAM_WEBHOOK_SECRET'),
    // kosong = terima semua chat. Isi dengan chat_id grup (contoh: -1001234567890)
    'allowed_chat_ids'   => $list('TELEGRAM_ALLOWED_CHAT_IDS'),
    // pesan dari user_id ini dianggap PEMASUKAN (mis. Puput). Selain itu default pengeluaran.
    'income_sender_ids'  => $list('TELEGRAM_INCOME_SENDER_IDS'),
    // nama akun (tabel accounts) yg dipakai untuk transaksi dari Telegram. Kosong = tanpa akun.
    'default_account'    => env('TELEGRAM_DEFAULT_ACCOUNT', 'Cash'),
    // true = setiap chat masuk langsung di-parse (via queue). false = parse manual / artisan.
    'auto_parse'         => env('TELEGRAM_AUTO_PARSE', true),
    // angka tanpa suffix K/jt di bawah ini dianggap bukan nominal (hindari "Es teh 2" terbaca Rp2)
    'min_plain_amount'   => 500,
];
