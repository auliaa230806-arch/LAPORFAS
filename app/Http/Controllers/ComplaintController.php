<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function index()
    {
        $query = Complaint::with(['category', 'user'])
            ->latest();

        if (auth()->user()->role === 'masyarakat') {
            $query->where('user_id', auth()->id());
        }

        $complaints = $query->paginate(10);

        return view('complaints.index', compact('complaints'));
    }

    public function create()
    {
        $categories = Category::orderBy('nama_kategori')->get();

        return view('complaints.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'judul' => ['required', 'string', 'max:150'],
            'isi' => ['required', 'string', 'min:10'],
            'lokasi' => ['required', 'string', 'max:255'],
        ]);

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';

        $complaint = Complaint::create($validated);

        return redirect()
            ->route('complaints.show', $complaint)
            ->with('success', 'Laporan berhasil dikirim.');
    }

    public function show(Complaint $complaint)
    {
        $this->authorizeComplaint($complaint);

        $complaint->load([
            'category',
            'user',
            'attachments',
            'responses.user',
            'logs',
        ]);

        return view('complaints.show', compact('complaint'));
    }

    public function edit(Complaint $complaint)
    {
        $this->authorizeComplaint($complaint);

        abort_if(
            $complaint->status !== 'pending',
            403,
            'Laporan yang sudah diproses tidak dapat diedit.'
        );

        $categories = Category::orderBy('nama_kategori')->get();

        return view('complaints.edit', compact(
            'complaint',
            'categories'
        ));
    }

    public function update(Request $request, Complaint $complaint)
    {
        $this->authorizeComplaint($complaint);

        abort_if($complaint->status !== 'pending', 403);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'judul' => ['required', 'string', 'max:150'],
            'isi' => ['required', 'string', 'min:10'],
            'lokasi' => ['required', 'string', 'max:255'],
        ]);

        $complaint->update($validated);

        return redirect()
            ->route('complaints.show', $complaint)
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(Complaint $complaint)
    {
        $this->authorizeComplaint($complaint);

        abort_if($complaint->status !== 'pending', 403);

        $complaint->delete();

        return redirect()
            ->route('complaints.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    private function authorizeComplaint(Complaint $complaint): void
    {
        if (
            auth()->user()->role === 'masyarakat' &&
            $complaint->user_id !== auth()->id()
        ) {
            abort(403, 'Kamu tidak memiliki akses ke laporan ini.');
        }
    }
}
