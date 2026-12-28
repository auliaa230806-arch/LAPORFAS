<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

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

        $statusLama = $complaint->status;
        $statusBaru = $validated['status'];

        if ($statusLama === $statusBaru) {
            return back()->with('error', 'Status tidak berubah.');
        }

        if ($statusLama === 'completed' || $statusLama === 'rejected') {
            return back()->with(
                'error',
                'Laporan yang sudah final tidak dapat diubah.'
            );
        }

        if (
            $statusBaru === 'completed' &&
            !$complaint->responses()->exists()
        ) {
            return back()->with(
                'error',
                'Laporan harus memiliki tanggapan sebelum diselesaikan.'
            );
        }

        DB::transaction(function () use (
            $complaint,
            $statusLama,
            $statusBaru
        ) {
            $complaint->update([
                'status' => $statusBaru,
            ]);

            $complaint->logs()->create([
                'status_lama' => $statusLama,
                'status_baru' => $statusBaru,
                'waktu' => now(),
            ]);
        });

        return back()->with('success', 'Status laporan berhasil diperbarui.');
    }
}
