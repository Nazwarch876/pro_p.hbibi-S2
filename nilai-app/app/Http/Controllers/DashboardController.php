<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Nilai;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa = Siswa::count();
        $totalNilai = Nilai::count();
        $rataNilai = Nilai::avg('rata_rata') ?? 0;

        $chartData = [
            Nilai::whereBetween('rata_rata', [80, 100])->count(),
            Nilai::whereBetween('rata_rata', [70, 79])->count(),
            Nilai::whereBetween('rata_rata', [60, 69])->count(),
            Nilai::where('rata_rata', '<', 60)->count(),
        ];

        $topSiswa = Nilai::with('siswa')
            ->orderByDesc('rata_rata')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalSiswa',
            'totalNilai',
            'rataNilai',
            'chartData',
            'topSiswa'
        ));
    }
}