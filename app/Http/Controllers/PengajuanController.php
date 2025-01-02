<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\Input;
use App\Models\Media;
use App\Models\User;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Validator;

class PengajuanController extends Controller
{
    public function submit(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category' => 'required|in:karyawan,wirausaha',
            'inputs' => 'required|array',
            'inputs.*.files' => 'nullable|array',
            'inputs.*.files.*' => 'file|mimes:jpg,jpeg,png,pdf',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $pengajuan = Pengajuan::create([
                'user_id' => Auth::id(),
                'type' => $request->category,
                'status' => 'pending',
                'note' => $request->note ?? null,
            ]);

            foreach ($request->inputs as $index => $inputData) {
                $input = Input::create([
                    'pengajuan_id' => $pengajuan->id,
                    'item' => $inputData['item'],
                ]);

                if (isset($inputData['files']) && is_array($inputData['files'])) {
                    foreach ($inputData['files'] as $file) {
                        $path = $file->store('uploads', 'public');

                        Media::create([
                            'inputs_id' => $input->id,
                            'url' => $path,
                        ]);
                    }
                }
            }

            return redirect()->route('dashboard.pengajuan')->with('success', 'Pengajuan berhasil disubmit!');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menyimpan pengajuan: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $pengajuan = Pengajuan::findOrFail($id);

            foreach ($pengajuan->inputs as $input) {
                foreach ($input->media as $media) {
                    Storage::disk('public')->delete($media->url);
                    $media->delete();
                }
                $input->delete();
            }

            $pengajuan->delete();

            DB::commit();

            return back()->with('success', 'Pengajuan berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Terjadi kesalahan saat menghapus pengajuan: ' . $e->getMessage());
        }
    }

    public function edit(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'category' => 'required|in:karyawan,wirausaha',
            'inputs' => 'required|array',
            'inputs.*.files' => 'nullable|array',
            'inputs.*.files.*' => 'file|mimes:jpg,jpeg,png,pdf',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            foreach ($request->inputs as $inputData) {
                if (isset($inputData['item'])) {
                    $input = Input::find($inputData['id']);
                    $input->update([
                        'item' => $inputData['item'],
                    ]);
                    if (isset($inputData['files'])) {
                        foreach ($inputData['files'] as $file) {
                            $path = $file->store('uploads', 'public');

                            Media::create([
                                'inputs_id' => $input->id,
                                'url' => $path,
                            ]);
                        }
                    }
                }
            }
            return redirect()->route('dashboard.pengajuan.edit', $id)->with('success', 'Pengajuan berhasil diupdate!');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat mengupdate pengajuan: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $pengajuan = Pengajuan::with(['inputs.media'])->findOrFail($id);

        // Update pengajuan status back to pending since it's being modified
        $pengajuan->update([
            'status' => 'pending'
        ]);

        // Handle deleted media
        if ($request->has('deleted_media')) {
            $deletedMediaString = $request->deleted_media[0]; // Get the comma-separated string
            if (!empty($deletedMediaString)) {
                $deletedMediaIds = explode(',', $deletedMediaString);

                foreach ($deletedMediaIds as $mediaId) {
                    $media = Media::find($mediaId);
                    if ($media) {
                        // Delete file from storage
                        Storage::disk('public')->delete($media->url);
                        // Delete record from database
                        $media->delete();
                    }
                }
            }
        }

        // Handle file uploads for each input
        foreach ($pengajuan->inputs as $input) {
            $inputId = $input->id;

            // Check if there are new files for this input
            if ($request->hasFile("files_$inputId")) {
                $files = $request->file("files_$inputId");

                foreach ($files as $file) {
                    // Store the new file
                    $path = $file->store('pengajuan', 'public');

                    // Create new media record
                    Media::create([
                        'inputs_id' => $inputId,
                        'url' => $path
                    ]);
                }
            }
        }

        return redirect()->route('dashboard.pengajuan.edit', $pengajuan->id)
            ->with('success', 'Pengajuan berhasil diperbarui');
    }

    public function updateAdminPreview(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'nullable|in:pending,approved,rejected,returned',
            'note' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $pengajuan = Pengajuan::findOrFail($id);

            if ($request->has('status')) {
                $pengajuan->update([
                    'status' => $request->status,
                ]);
            }

            if ($request->has('note')) {
                $pengajuan->update([
                    'note' => $request->note,
                ]);
            }

            return back()->with('success', 'Pengajuan berhasil diupdate!');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat mengupdate pengajuan: ' . $e->getMessage());
        }
    }

    public function dashboardStats()
    {
        $totalNasabah = User::where('role', 'nasabah')->count();
        $totalAdmin = User::where('role', 'admin')->count();
        $totalPengajuan = Pengajuan::count();
        $pengajuanBaru = Pengajuan::where('status', 'pending')->count();
        $pengajuanBerhasil = Pengajuan::where('status', 'approved')->count();
        $pengajuanDitolak = Pengajuan::where('status', 'rejected')->count();
        $pengajuanDikembalikan = Pengajuan::where('status', 'returned')->count();
        $nasabahKaryawan = Pengajuan::where('type', 'karyawan')->count();
        $nasabahWirausaha = Pengajuan::where('type', 'wirausaha')->count();
        $latestPengajuan = Pengajuan::with('user')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get(['user_id', 'created_at']);

        return view('pages.dashboard.main', compact(
            'totalNasabah',
            'totalAdmin',
            'totalPengajuan',
            'pengajuanBaru',
            'pengajuanBerhasil',
            'pengajuanDitolak',
            'pengajuanDikembalikan',
            'nasabahKaryawan',
            'nasabahWirausaha',
            'latestPengajuan'
        ));
    }

    public function getMyPengajuan()
    {
        try {
            $pengajuans = Pengajuan::where('user_id', Auth::id())->get();
            return view('pages.dashboard.pengajuan.main', compact('pengajuans'));
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat memuat pengajuan Anda: ' . $e->getMessage());
        }
    }

    public function getMyVerifikasi()
    {
        try {
            $pengajuans = Pengajuan::where('user_id', Auth::id())->get();
            return view('pages.dashboard.pengajuan.manajemen', compact('pengajuans'));
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat memuat verifikasi Anda: ' . $e->getMessage());
        }
    }

    public function getMyPreview($id)
    {
        try {
            $pengajuans = Pengajuan::where('user_id', Auth::id())
                ->with(['inputs.media'])
                ->findOrFail($id);

            return view('pages.dashboard.pengajuan.preview', compact('pengajuans'));
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat memuat preview pengajuan: ' . $e->getMessage());
        }
    }

    public function getMyEdit($id)
    {
        try {
            $pengajuans = Pengajuan::where('user_id', Auth::id())
                ->with(['inputs.media'])
                ->findOrFail($id);

            return view('pages.dashboard.pengajuan.edit', compact('pengajuans'));
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat memuat pengajuan untuk diubah: ' . $e->getMessage());
        }
    }

    public function getListPengajuan()
    {
        try {
            $pengajuans = Pengajuan::with(['user'])->get();

            return view('pages.dashboard.pengajuan.verifikasi', compact('pengajuans'));
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat memuat daftar pengajuan: ' . $e->getMessage());
        }
    }
}
