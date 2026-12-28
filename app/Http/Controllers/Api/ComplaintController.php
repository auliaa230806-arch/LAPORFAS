<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $query = Complaint::with([
            'category',
            'user',
            'responses.user',
            'attachments',
        ])->latest();

        if (auth()->user()->role === 'masyarakat') {
            $query->where('user_id', auth()->id());
        }

        if ($request->filled('q')) {
            $q = $request->input('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('lokasi', 'like', "%{$q}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        return response()->json(
            $query->paginate(10)->withQueryString(),
            200
        );
    }

    public function show(Complaint $complaint)
    {
        if (
            auth()->user()->role === 'masyarakat' &&
            $complaint->user_id !== auth()->id()
        ) {
            abort(403);
        }

        $complaint->load([
            'category',
            'user',
            'attachments',
            'responses.user',
            'logs',
        ]);

        return response()->json($complaint, 200);
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'masyarakat', 403);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'judul' => ['required', 'string', 'max:150'],
            'isi' => ['required', 'string', 'min:10'],
            'lokasi' => ['required', 'string', 'max:255'],
        ]);

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';

        $complaint = Complaint::create($validated);

        return response()->json([
            'message' => 'Laporan berhasil dibuat.',
            'data' => $complaint,
        ], 201);
    }

    public function update(Request $request, Complaint $complaint)
    {
        abort_unless(
            $complaint->user_id === auth()->id() &&
            auth()->user()->role === 'masyarakat',
            403
        );

        abort_if($complaint->status !== 'pending', 403);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'judul' => ['required', 'string', 'max:150'],
            'isi' => ['required', 'string', 'min:10'],
            'lokasi' => ['required', 'string', 'max:255'],
        ]);

        $complaint->update($validated);

        return response()->json([
            'message' => 'Laporan berhasil diperbarui.',
            'data' => $complaint,
        ], 200);
    }

    public function destroy(Complaint $complaint)
    {
        abort_unless(
            $complaint->user_id === auth()->id() &&
            auth()->user()->role === 'masyarakat',
            403
        );

        abort_if($complaint->status !== 'pending', 403);

        $complaint->delete();

        return response()->json([
            'message' => 'Laporan berhasil dihapus.',
        ], 200);
    }
}
