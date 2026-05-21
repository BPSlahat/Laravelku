<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Izin;

class IzinController extends Controller
{
    public function index()
    {
        $data = Izin::all();
        return view('izin.index', compact('data'));
    }

    public function create()
    {
        return view('izin.create');
    }

    public function store(Request $request)
    {
        Izin::create([
            'nama' => $request->nama,
            'nip' => $request->nip,
            'alasan' => $request->alasan,
            'tanggal' => $request->tanggal,
            'jam_keluar' => $request->jam_keluar,
            'jam_kembali' => $request->jam_kembali,
        ]);

        return redirect('/izin');
    }

    public function edit($id)
    {
        $izin = Izin::findOrFail($id);

        return view('izin.edit', compact('izin'));
    }

    public function update(Request $request, $id)
    {
        $izin = Izin::findOrFail($id);

        $izin->update([
            'nama' => $request->nama,
            'nip' => $request->nip,
            'alasan' => $request->alasan,
            'tanggal' => $request->tanggal,
            'jam_keluar' => $request->jam_keluar,
            'jam_kembali' => $request->jam_kembali,
        ]);

        return redirect('/izin');
    }

    public function destroy($id)
    {
        $izin = Izin::findOrFail($id);
        $izin->delete();

        return redirect('/izin');
    }
}