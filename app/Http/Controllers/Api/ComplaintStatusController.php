<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class ComplaintStatusController extends Controller
{
    public function update(Request $request, Complaint $complaint)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'verified',
                    'processing',
                    'completed',
                    'rejected',
                ]),
            ],
        ]);

        $old = $complaint->status;
        $new = $validated['status'];

        if ($old === $new) {
            return response()->json([
                'message' => 'Status tidak berubah.',
            ], 422);
        }

        if (in_array($old, ['completed', 'rejected'])) {
            return response()->json([
                'message' => 'Status laporan sudah final.',
            ], 422);
        }

        if (
            $new === 'completed' &&
            !$complaint->responses()->exists()
        ) {
            return response()->json([
                'message' => 'Laporan membutuhkan tanggapan sebelum selesai.',
            ], 422);
        }

        DB::transaction(function () use ($complaint, $old, $new) {
            $complaint->update(['status' => $new]);

            $complaint->logs()->create([
                'status_lama' => $old,
                'status_baru' => $new,
                'waktu' => now(),
            ]);
        });

        return response()->json([
            'message' => 'Status berhasil diperbarui.',
            'data' => $complaint->fresh(),
        ], 200);
    }
}
