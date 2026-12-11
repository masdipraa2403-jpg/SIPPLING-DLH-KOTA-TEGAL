<?php

namespace App\Http\Controllers\AdminBidang;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Services\PengajuanNotificationService;

class PengaduanController extends Controller
{
    //Menampilkan daftar pengaduan sesuai bidang Admin.

    public function index(Request $request)
    {
        $user = Auth::user();
        $bidangId = Auth::user()->bidang_id;
        $search = $request->input('search');
        $jenisPengajuan = $request->input('jenis_pengajuan', 'semua');

        $pengaduans = Pengaduan::with(['masyarakat', 'kategori', 'bidang'])
            // Batasi data sesuai bidang admin yang login
            ->where('bidang_id', $bidangId)

            // Filter berdasarkan jenis pengajuan
            ->when(
                in_array($jenisPengajuan, ['pengaduan', 'permohonan']),
                function ($query) use ($jenisPengajuan) {
                    $query->where('jenis_pengajuan', $jenisPengajuan);
                }
            )

            // Pencarian data
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', '%' . $search . '%')
                        ->orWhere('lokasi', 'like', '%' . $search . '%')
                        ->orWhereHas('masyarakat', function ($q) use ($search) {
                            $q->where('nama', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('kategori', function ($q) use ($search) {
                            $q->where('nama_layanan', 'like', '%' . $search . '%');
                        });
                });
            })

            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin-bidang.pengaduan.index',
            compact('user', 'pengaduans', 'search', 'jenisPengajuan')
        );
    }

    public function show(Pengaduan $pengaduan)
    {
        $this->authorizePengaduan($pengaduan);

        $pengaduan->load([
            'masyarakat',
            'kategori',
            'bidang',
            'penanganan.petugas'
        ]);

        return view(
            'admin-bidang.pengaduan.show',
            compact('pengaduan')
        );
    }


    /**
     * Menyetujui pengaduan.
     *
     * Status:
     * diajukan -> menunggu_penanganan
     */
    public function setujui(Pengaduan $pengaduan)
    {
        $this->authorizePengaduan($pengaduan);

        // Hanya pengajuan yang masih diajukan yang dapat disetujui.
        if ($pengaduan->status !== 'diajukan') {
            return redirect()
                ->back()
                ->with('error', 'Pengajuan sudah diproses sebelumnya.');
        }

        $pengaduan->update([
            'status' => 'menunggu_penanganan',
        ]);

        // Kirim notifikasi persetujuan.
        app(PengajuanNotificationService::class)
            ->kirimNotifikasiStatus(
                $pengaduan,
                'menunggu_penanganan',
                Auth::id()
            );

        return redirect()
            ->route('admin-bidang.pengaduan.show', $pengaduan->id)
            ->with('success', 'Pengajuan berhasil disetujui.');
    }

    /**
     * Menolak pengaduan.
     *
     * Status:
     * diajukan -> ditolak
     */
    public function tolak(Request $request, Pengaduan $pengaduan)
    {
        $this->authorizePengaduan($pengaduan);

        if ($pengaduan->status !== 'diajukan') {
            return redirect()
                ->back()
                ->with('error', 'Pengajuan sudah diproses sebelumnya.');
        }

        $request->validate([
            'alasan_penolakan' => 'required|string|max:5000',
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
            'alasan_penolakan.max' => 'Alasan penolakan maksimal 5.000 karakter.',
        ]);

        $pengaduan->update([
            'status' => 'ditolak',
            'alasan_penolakan' => $request->alasan_penolakan,
        ]);

        return redirect()
            ->route('admin-bidang.pengaduan.show', $pengaduan->id)
            ->with('success', 'Pengajuan berhasil ditolak.');
    }

    //Menampilkan form edit pengaduan.
    public function edit(Pengaduan $pengaduan)
    {
        $this->authorizePengaduan($pengaduan);
        $pengaduan->load(['masyarakat', 'kategori', 'bidang']);
        $kategoris = Kategori::where('bidang_id', Auth::user()->bidang_id)
            ->orderBy('nama_layanan')
            ->get();
        return view('admin-bidang.pengaduan.edit', compact('pengaduan', 'kategoris'));
    }

    //Memperbarui pengaduan.
    public function update(Request $request, Pengaduan $pengaduan)
    {
        $this->authorizePengaduan($pengaduan);
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'lokasi' => ['required', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:menunggu,diproses,selesai,ditolak'],
        ]);
        $kategori = Kategori::where('id', $validated['kategori_id'])
            ->where('bidang_id', Auth::user()->bidang_id)
            ->firstOrFail();
        $data = [
            'kategori_id' => $kategori->id,
            'judul' => $validated['judul'],
            'deskripsi' => $validated['deskripsi'],
            'lokasi' => $validated['lokasi'],
            'status' => $validated['status'],
        ];
        if ($request->hasFile('foto')) {
            if ($pengaduan->foto && Storage::disk('public')->exists($pengaduan->foto)) {
                Storage::disk('public')->delete($pengaduan->foto);
            }
            $data['foto'] = $request->file('foto')->store('pengaduan', 'public');
        }
        $pengaduan->update($data);
        return redirect()->route('admin-bidang.pengaduan.show', $pengaduan->id)->with('success', 'Data pengaduan berhasil diperbarui.');
    }

    //Menghapus pengaduan.
    //public function destroy(Pengaduan $pengaduan)
    //{
       // $this->authorizePengaduan($pengaduan);

        //if ($pengaduan->foto && Storage::disk('public')->exists($pengaduan->foto)) {
            //Storage::disk('public')->delete($pengaduan->foto);
        //}
        //$pengaduan->delete();
        //return redirect()->route('admin-bidang.pengaduan.index')->with('success', 'Data pengaduan berhasil dihapus.');
    //}

    //Memastikan pengaduan berada pada bidang Admin yang login.
    private function authorizePengaduan(Pengaduan $pengaduan)
    {
        if ($pengaduan->bidang_id !== Auth::user()->bidang_id) {
            abort(403, 'Anda tidak memiliki akses ke pengaduan ini.');
        }
    }
}