<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\Siswa;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $nilai = Nilai::with('siswa')
            ->orderByDesc('rata_rata')
            ->get();

        return view('nilai.index', compact('nilai'));
    }

    public function create()
    {
        $siswa = Siswa::all();
        return view('nilai.create', compact('siswa'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id' => 'required',
            'mapel' => 'required',
            'tugas' => 'required|numeric',
            'uh' => 'required|numeric',
            'uts' => 'required|numeric',
            'uas' => 'required|numeric',
        ]);

        $rata = $this->hitungRata(
            $request->tugas,
            $request->uh,
            $request->uts,
            $request->uas
        );

        Nilai::create([
            'siswa_id' => $request->siswa_id,
            'mapel' => $request->mapel,
            'tugas' => $request->tugas,
            'uh' => $request->uh,
            'uts' => $request->uts,
            'uas' => $request->uas,
            'rata_rata' => $rata,
        ]);

        return redirect()->route('nilai.index');
    }

    public function edit($id)
    {
        $nilai = Nilai::findOrFail($id);
        $siswa = Siswa::all();

        return view('nilai.edit', compact('nilai', 'siswa'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'siswa_id' => 'required',
            'mapel' => 'required',
            'tugas' => 'required|numeric',
            'uh' => 'required|numeric',
            'uts' => 'required|numeric',
            'uas' => 'required|numeric',
        ]);

        $nilai = Nilai::findOrFail($id);

        $rata = $this->hitungRata(
            $request->tugas,
            $request->uh,
            $request->uts,
            $request->uas
        );

        $nilai->update([
            'siswa_id' => $request->siswa_id,
            'mapel' => $request->mapel,
            'tugas' => $request->tugas,
            'uh' => $request->uh,
            'uts' => $request->uts,
            'uas' => $request->uas,
            'rata_rata' => $rata,
        ]);

        return redirect()->route('nilai.index');
    }

    public function destroy($id)
    {
        Nilai::findOrFail($id)->delete();

        return redirect()->route('nilai.index');
    }

    // =========================
    // RANKING TOP 10 SISWA
    // =========================
    public function ranking()
    {
        $ranking = Nilai::with('siswa')
            ->orderByDesc('rata_rata')
            ->take(10)
            ->get();

        return view('nilai.ranking', compact('ranking'));
    }

    // =========================
    // HITUNG RATA-RATA
    // =========================
    private function hitungRata($tugas, $uh, $uts, $uas)
    {
        return ($tugas + $uh + $uts + $uas) / 4;
    }
}