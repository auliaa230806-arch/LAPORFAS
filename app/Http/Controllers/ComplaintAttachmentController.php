<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\ComplaintAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ComplaintAttachmentController extends Controller
{
    public function store(Request $request, Complaint $complaint)
    {
        abort_unless(
            $complaint->user_id === auth()->id() ||
            auth()->user()->role === 'admin',
            403
        );

        abort_if($complaint->status !== 'pending', 403);

        $validated = $request->validate([
            'foto' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
            'keterangan' => ['nullable', 'string', 'max:255'],
                'nullable',
                'string',
                 'max:255',
             ],
        );

        $path = $request->file('foto')->store(
            'complaints',
            'public'
        );

        $complaint->attachments()->create([
            'file_path' => $path,
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return back()->with('success', 'Foto berhasil diunggah.');
    }

    public function destroy(ComplaintAttachment $attachment)
    {
        $complaint = $attachment->complaint;

        abort_unless(
            $complaint->user_id === auth()->id() ||
            auth()->user()->role === 'admin',
            403
        );

        abort_if($complaint->status !== 'pending', 403);

        Storage::disk('public')->delete($attachment->file_path);

        $attachment->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }
}
