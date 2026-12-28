<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class ResponseController extends Controller
{
    public function store(Request $request, Complaint $complaint)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        if (
            in_array(
                $complaint->status,
                ['completed', 'rejected'],
                true
            )
        ) {
            return back()->with(
                'error',
                'Laporan sudah berstatus final dan tidak dapat menerima tanggapan.'
            );
        }

        $validated = $request->validate([
            'isi_tanggapan' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],
        ]);

        $complaint->responses()->create([
            'user_id' => auth()->id(),
            'isi_tanggapan' => $validated['isi_tanggapan'],
        ]);

        return back()->with(
            'success',
            'Tanggapan berhasil dikirim.'
        );
    }
}
