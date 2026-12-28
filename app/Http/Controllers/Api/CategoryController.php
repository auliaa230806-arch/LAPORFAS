<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        return response()->json(
            Category::latest()->paginate(10),
            200
        );
    }

    public function show(Category $category)
    {
        return response()->json($category, 200);
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                'unique:categories,nama_kategori',
            ],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $category = Category::create($validated);

        return response()->json([
            'message' => 'Kategori berhasil dibuat.',
            'data' => $category,
        ], 201);
    }

    public function update(Request $request, Category $category)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'nama_kategori')
                    ->ignore($category->id),
            ],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $category->update($validated);

        return response()->json([
            'message' => 'Kategori berhasil diperbarui.',
            'data' => $category,
        ], 200);
    }

    public function destroy(Category $category)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        if ($category->complaints()->exists()) {
            return response()->json([
                'message' => 'Kategori masih digunakan laporan.',
            ], 422);
        }

        $category->delete();

        return response()->json([
            'message' => 'Kategori berhasil dihapus.',
        ], 200);
    }
}
