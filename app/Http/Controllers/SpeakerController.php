<?php

namespace App\Http\Controllers;

use App\Models\Speaker;
use Illuminate\Http\Request;

class SpeakerController extends Controller
{
    private function aturan(): array
    {
        return [
            'nama'       => 'required|string|max:100',
            'keahlian'   => 'required|string|max:150',
            'institusi'  => 'required|string|max:150',
            'portofolio' => 'nullable|url|max:255',
        ];
    }

    public function index()
    {
        $speakers = Speaker::orderByDesc('id')->get();
        return view('speaker.index', compact('speakers'));
    }

    public function create()
    {
        return view('speaker.create');
    }

    public function store(Request $request)
    {
        Speaker::create($request->validate($this->aturan()));
        return redirect()->route('speaker.index')
            ->with('success', 'Data speaker berhasil disimpan.');
    }

    public function edit(Speaker $speaker)
    {
        return view('speaker.edit', compact('speaker'));
    }

    public function update(Request $request, Speaker $speaker)
    {
        $speaker->update($request->validate($this->aturan()));
        return redirect()->route('speaker.index')
            ->with('success', 'Data speaker berhasil diperbarui.');
    }

    public function destroy(Speaker $speaker)
    {
        $speaker->delete();
        return redirect()->route('speaker.index')
            ->with('success', 'Data speaker berhasil dihapus.');
    }
}