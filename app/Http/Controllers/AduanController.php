<?php

namespace App\Http\Controllers;

use App\Models\Aduan;
use App\Models\Barang;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AduanController extends Controller
{
    public function index(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $status = $request->input('status');

        $aduans = Aduan::with(['user', 'barang'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('aduan.index', compact('aduans', 'status'));
    }

    public function create()
    {
        $barangs = Barang::orderBy('nama_barang')->get();
        return view('aduan.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'barang_id'      => ['required', 'exists:barangs,id'],
            'jenis_aduan'    => ['required', 'in:stok_habis,selisih_stok,barang_rusak,lainnya'],
            'jumlah_selisih' => ['nullable', 'integer', 'min:0'],
            'prioritas'      => ['required', 'in:rendah,sedang,tinggi'],
            'deskripsi'      => ['required', 'string', 'min:10'],
            'bukti_foto'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('bukti_foto')) {
            $data['bukti_foto'] = $request->file('bukti_foto')->store('bukti-aduan', 'public');
        }

        $data['kode_aduan'] = 'ADN-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        $data['user_id']    = Auth::id();
        $data['status']     = 'menunggu';

        Aduan::create($data);

        return redirect()->route('aduan.index')->with('success', 'Aduan stok berhasil dikirim.');
    }

    public function show(Aduan $aduan)
    {
        /** @var User $user */
        $user = Auth::user();
        if (! $user->isAdmin() && $aduan->user_id !== $user->id) {
            abort(403);
        }

        $aduan->load(['user', 'barang']);
        return view('aduan.show', compact('aduan'));
    }

    public function tanggapi(Request $request, Aduan $aduan)
    {
        $data = $request->validate([
            'status'          => ['required', 'in:menunggu,diproses,selesai,ditolak'],
            'tanggapan_admin' => ['required', 'string', 'min:5'],
        ]);

        $aduan->update([
            'status'          => $data['status'],
            'tanggapan_admin' => $data['tanggapan_admin'],
            'ditanggapi_pada' => now(),
        ]);

        return redirect()->route('aduan.show', $aduan)->with('success', 'Status & tanggapan berhasil diperbarui.');
    }

    public function destroy(Aduan $aduan)
    {
        /** @var User $user */
        $user = Auth::user();

        if (! $user->isAdmin() && ($aduan->user_id !== $user->id || $aduan->status !== 'menunggu')) {
            return back()->with('error', 'Aduan yang sudah diproses tidak dapat dihapus.');
        }

        if ($aduan->bukti_foto) {
            Storage::disk('public')->delete($aduan->bukti_foto);
        }

        $aduan->delete();

        return redirect()->route('aduan.index')->with('success', 'Aduan berhasil dihapus.');
    }
}
