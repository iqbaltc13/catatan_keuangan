<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Support\TableQuery;

class CategoryController extends Controller
{
    private const SORT = [
        'name'         => 'lower(categories.name)',
        'type'         => 'categories.type',
        'descriptions' => 'lower(categories.descriptions)',
    ];

    public function index(Request $request)
    {
        $query = Category::query()->when($request->type, fn ($q, $t) => $q->where('type', $t));

        $categories = TableQuery::sort($query, $request, self::SORT, 'type', 'asc', 'categories.name asc')
            ->paginate(TableQuery::perPage($request))
            ->withQueryString();

        return view('category.index', ['categories' => $categories, 'type' => $request->type]);
    }

    public function create()
    {
        return view('category.form', ['category' => null]);
    }

    public function store(Request $request)
    {
        Category::create($this->validated($request));
        return redirect()->route('category')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        return view('category.form', ['category' => Category::findOrFail($id)]);
    }

    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);
        $category->update($this->validated($request, $category->id));
        return redirect()->route('category')->with('success', 'Kategori berhasil diubah');
    }

    public function destroy(string $id)
    {
        Category::findOrFail($id)->delete(); // transaksi terkait menjadi "tanpa kategori"
        return redirect()->route('category')->with('success', 'Kategori berhasil dihapus!');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'type'         => ['required', Rule::in(Transaction::TYPES)],
            'name'         => ['required', 'string', 'max:255',
                Rule::unique('categories')->where('type', $request->input('type'))->ignore($ignoreId)],
            'descriptions' => ['nullable', 'string'],
        ]);
    }
}
