<?php

namespace App\Http\Controllers;

use App\Models\ProfilKesehatanSummary;
use Illuminate\Http\Request;

class ProfilKesehatanSummaryController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->get('tahun', '2024');

        $summaries = ProfilKesehatanSummary::where('tahun', $tahun)
            ->orderBy('urutan')
            ->get();

        return view('profil-kesehatan.ringkasan', compact('summaries', 'tahun'));
    }
}