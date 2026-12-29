<?php

namespace App\Support;

use Illuminate\Http\Request;

class TableQuery
{
    public const PER_PAGE_OPTIONS = [10, 25, 50, 100];

    public static function perPage(Request $request, int $default = 25): int
    {
        $n = (int) $request->input('per_page', $default);
        $n = in_array($n, self::PER_PAGE_OPTIONS, true) ? $n : $default;
        $request->attributes->set('per_page', $n);

        return $n;
    }

    /**
     * @param array<string,string> $columns  nama di URL => ekspresi SQL (whitelist, bukan input user)
     * @param string|null $tieBreak  mis. 'transactions.id desc' supaya urutan stabil antar halaman
     */
    public static function sort($query, Request $request, array $columns, string $defaultKey, string $defaultDir = 'desc', ?string $tieBreak = null)
    {
        $key = $request->input('sort');
        $custom = is_string($key) && isset($columns[$key]);
        if (!$custom) {
            $key = $defaultKey;
        }
        $dir = $custom ? ($request->input('dir') === 'desc' ? 'desc' : 'asc') : $defaultDir;

        // dipakai komponen header untuk menandai kolom aktif
        $request->attributes->set('sort_key', $key);
        $request->attributes->set('sort_dir', $dir);

        $query->reorder()->orderByRaw($columns[$key] . ' ' . $dir . ' NULLS LAST');
        if ($tieBreak) {
            $query->orderByRaw($tieBreak);
        }

        return $query;
    }
}
