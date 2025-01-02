<?php

namespace App\Http\Controllers;

use App\Models\Ketersediaan;
use Illuminate\Http\Request;

class KetersediaanController extends Controller
{
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image',
            'stock' => 'required|integer',
            'price' => 'required|integer',
            'type' => 'required|string',
            'address' => 'required|string|max:255',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagePath = $image->store('ketersediaan', 'public');
            $validatedData['image'] = $imagePath;
        }

        $formSubmission = Ketersediaan::create($validatedData);

        return redirect()->route('dashboard.pengajuan.ketersediaan.main')
            ->with('success', 'Data berhasil di tambahkan');
    }

    public function destroy($id)
    {
        $formSubmission = Ketersediaan::findOrFail($id);
        $formSubmission->delete();

        return redirect()->route('dashboard.pengajuan.ketersediaan.main')
            ->with('success', 'Data berhasil dihapus');
    }
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image',
            'stock' => 'required|integer',
            'price' => 'required|integer',
            'type' => 'required|string',
            'address' => 'required|string|max:255',
        ]);

        $formSubmission = Ketersediaan::findOrFail($id);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagePath = $image->store('ketersediaan', 'public');
            $validatedData['image'] = $imagePath;
        }

        $formSubmission->update($validatedData);

        return redirect()->route('dashboard.pengajuan.ketersediaan.main')
            ->with('success', 'Data berhasil diperbarui');
    }

    public function show($id)
    {
        $ketersediaan = Ketersediaan::findOrFail($id);
        return view('pages.dashboard.pengajuan.ketersediaan.preview', compact('ketersediaan'));
    }

    public function getAll()
    {
        $ketersediaan = Ketersediaan::all();
        return view('pages.dashboard.pengajuan.ketersediaan.main', compact('ketersediaan'));
    }
}
