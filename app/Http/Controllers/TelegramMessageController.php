<?php

namespace App\Http\Controllers;

use App\Models\TelegramMessage;
use App\Services\Telegram\MessageParser;
use App\Services\Telegram\MessageProcessor;
use Illuminate\Http\Request;
use App\Support\TableQuery;



class TelegramMessageController extends Controller
{
    private const SORT = [
        'date'   => 'telegram_messages.message_date',
        'sender' => 'lower(telegram_messages.sender_name)',
        'text'   => 'lower(coalesce(telegram_messages.corrected_text, telegram_messages.text))',
        'status' => 'telegram_messages.parse_status',
        'result' => '(select count(*) from transactions t where t.telegram_message_id = telegram_messages.id and t.deleted_at is null)',
    ];

    public function index(Request $request)
    {
        $query = TelegramMessage::query()
            ->withCount('transactions')
            ->when($request->status, fn ($q, $s) => $q->where('parse_status', $s))
            ->when($request->search, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('text', 'ilike', "%{$s}%")->orWhere('corrected_text', 'ilike', "%{$s}%")))
            ->when($request->from, fn ($q, $d) => $q->whereDate('message_date', '>=', $d))
            ->when($request->to, fn ($q, $d) => $q->whereDate('message_date', '<=', $d));

        $messages = TableQuery::sort($query, $request, self::SORT, 'date', 'desc', 'telegram_messages.id desc')
            ->paginate(TableQuery::perPage($request))
            ->withQueryString();

        return view('telegram.index', [
            'messages' => $messages,
            'filters'  => $request->only('status', 'search', 'from', 'to'),
            'counts'   => TelegramMessage::selectRaw('parse_status, count(*) c')->groupBy('parse_status')->pluck('c', 'parse_status'),
        ]);
    }

    /** Pratinjau hasil parse tanpa menyimpan (JSON untuk modal). */
    public function preview(TelegramMessage $message, MessageParser $parser)
    {
        return response()->json($parser->parseMessage($message));
    }

    public function parse(TelegramMessage $message, MessageProcessor $processor)
    {
        $processor->process($message);
        return back()->with('success', 'Pesan diparse.');
    }

    public function parsePending(MessageProcessor $processor)
    {
        $n = 0;
        TelegramMessage::where('parse_status', 'pending')->orderBy('message_date')
            ->chunkById(200, function ($chunk) use ($processor, &$n) {
                foreach ($chunk as $m) {
                    $processor->process($m);
                    $n++;
                }
            });
        return back()->with('success', "{$n} pesan diparse.");
    }

    public function ignore(TelegramMessage $message)
    {
        $message->update(['parse_status' => 'ignored']);
        return back();
    }

        public function edit(TelegramMessage $message)
    {
        return view('telegram.edit', ['message' => $message]);
    }

    /** Simpan koreksi lalu parse ulang. Teks asli tidak diubah. */
    public function update(Request $request, TelegramMessage $message, MessageProcessor $processor)
    {
        $data = $request->validate(['corrected_text' => ['required', 'string', 'max:5000']]);
        $text = str_replace("\r\n", "\n", $data['corrected_text']);
        $same = trim($text) === trim((string) $message->text);

        $message->update([
            'corrected_text' => $same ? null : $text,
            'corrected_at'   => $same ? null : now(),
            'corrected_by'   => $same ? null : $request->user()->id,
            'parse_status'   => 'pending',
        ]);

        $result = $processor->process($message->refresh());
        $skipped = count($result['skipped']);

        return redirect()->route('telegram-messages.index')->with('success',
            count($result['rows']) . ' baris terbaca' . ($skipped ? ", {$skipped} baris tidak terbaca" : '') . '.');
    }

    /** Kembalikan ke teks asli dari Telegram, lalu parse ulang. */
    public function reset(Request $request, TelegramMessage $message, MessageProcessor $processor)
    {
        $message->update(['corrected_text' => null, 'corrected_at' => null, 'corrected_by' => null, 'parse_status' => 'pending']);
        $processor->process($message->refresh());

        return redirect()->route('telegram-messages.index')->with('success', 'Dikembalikan ke teks asli dan diparse ulang.');
    }

    /** Pratinjau teks yang sedang diketik (belum disimpan). */
    public function previewText(Request $request, TelegramMessage $message, MessageParser $parser)
    {
        $request->validate(['text' => ['nullable', 'string', 'max:5000']]);

        $temp = new TelegramMessage(['text' => (string) $request->input('text'), 'sender_id' => $message->sender_id]);

        return response()->json($parser->parseMessage($temp));
    }
}
