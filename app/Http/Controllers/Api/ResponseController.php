<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;

class ResponseController extends Controller
{
    public function index(Complaint $complaint)
    {
        if (
            auth()->user()->role === 'masyarakat' &&
            $complaint->user_id !== auth()->id()
        ) {
            abort(403);
        }

        return response()->json(
            $complaint->responses()
                ->with('user')
                ->latest()
                ->get(),
            200
        );
    }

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
            return response()->json([
                'message' => 'Laporan sudah final dan tidak dapat menerima tanggapan.',
            ], 422);
        }

        $validated = $request->validate([
            'isi_tanggapan' => [
                'required',
                'string',
                'min:5',
                'max:2000',
            ],
        ]);

        $response = $complaint->responses()->create([
            'user_id' => auth()->id(),
            'isi_tanggapan' => $validated['isi_tanggapan'],
        ]);

        return response()->json([
            'message' => 'Tanggapan berhasil dibuat.',
            'data' => $response,
        ], 201);
    }
}
