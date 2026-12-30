<?php

namespace App\Http\Controllers;

use App\Models\Aduan;
use App\Models\Barang;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();
        $query = Aduan::query();

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        $stats = [
            'total_barang' => Barang::count(),
            'stok_menipis' => Barang::where('stok', '<=', 5)->count(),
            'total_aduan'  => (clone $query)->count(),
            'menunggu'     => (clone $query)->where('status', 'menunggu')->count(),
            'diproses'     => (clone $query)->where('status', 'diproses')->count(),
            'selesai'      => (clone $query)->where('status', 'selesai')->count(),
        ];

        $aduanTerbaru = (clone $query)
            ->with(['user', 'barang'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'aduanTerbaru'));
    }
}
