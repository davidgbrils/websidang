<?php

namespace App\Http\Controllers;

use App\Models\Sidang;
use App\Services\ScoringService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DosenWorkflowController extends Controller
{
    public function submitNilai(Request $request, Sidang $sidang, ScoringService $service): RedirectResponse
    {
        $data = $request->validate([
            'komponen' => ['required', 'array'],
            'komponen.*' => ['numeric', 'min:0', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $service->submit($sidang, $request->user()->dosen()->firstOrFail(), $data['komponen'], $data['catatan'] ?? null);

        return back()->with('status', 'Nilai berhasil disubmit.');
    }

    public function submitRevisi(Request $request, Sidang $sidang): RedirectResponse
    {
        $data = $request->validate([
            'catatan_revisi' => ['required', 'string', 'max:5000'],
        ]);

        DB::table('revisi_sidangs')->updateOrInsert(
            ['sidang_id' => $sidang->id, 'dosen_id' => $request->user()->dosen()->firstOrFail()->id],
            ['catatan_revisi' => $data['catatan_revisi'], 'status' => 'submitted', 'updated_at' => now(), 'created_at' => now()]
        );

        return back()->with('status', 'Revisi berhasil disubmit.');
    }
}
