<?php

namespace App\Http\Controllers;

use App\Models\TransaksiPenerimaanKas;
use App\Models\TransaksiPengeluaranKas;
use Illuminate\Http\Request;
use App\Models\Pelanggan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Total pendapatan bulan ini
        $monthlyIncome = TransaksiPenerimaanKas::whereMonth('tanggal_transaksi', now()->month)
            ->sum('jumlah_pembayaran');

        // Total pendapatan tahun ini
        $yearlyIncome = TransaksiPenerimaanKas::whereYear('tanggal_transaksi', now()->year)
            ->sum('jumlah_pembayaran');

        // Total pengeluaran bulan ini
        $monthlyExpense = TransaksiPengeluaranKas::whereMonth('tanggal_transaksi', now()->month)
            ->sum('jumlah_pengeluaran');

        // Total pengeluaran tahun ini
        $yearlyExpense = TransaksiPengeluaranKas::whereYear('tanggal_transaksi', now()->year)
            ->sum('jumlah_pengeluaran');

        // Data pendapatan bulanan (per hari)
        $monthlyData = TransaksiPenerimaanKas::whereMonth('tanggal_transaksi', now()->month)
            ->selectRaw('SUM(jumlah_pembayaran) as total, DAY(tanggal_transaksi) as day')
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->day => (float)$item->total];
            });

        // Data pengeluaran bulanan (per hari)
        $monthlyExpenseData = TransaksiPengeluaranKas::whereMonth('tanggal_transaksi', now()->month)
            ->selectRaw('SUM(jumlah_pengeluaran) as total, DAY(tanggal_transaksi) as day')
            ->groupBy('day')
            ->orderBy('day')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->day => (float)$item->total];
            });

        // Data pendapatan tahunan (per bulan)
        $yearlyData = TransaksiPenerimaanKas::whereYear('tanggal_transaksi', now()->year)
            ->selectRaw('SUM(jumlah_pembayaran) as total, MONTH(tanggal_transaksi) as month')
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->month => (float)$item->total];
            });

        // Data member aktif & tidak aktif
        $memberAktif = Pelanggan::whereDate('tanggal_berakhir_membership', '>=', Carbon::today())->count();
        $memberTidakAktif = Pelanggan::whereDate('tanggal_berakhir_membership', '<', Carbon::today())->count();

        // Daftar nama member aktif
        $memberAktifList = Pelanggan::whereDate('tanggal_berakhir_membership', '>=', Carbon::today())
            ->pluck('nama_lengkap');

        // Daftar nama member tidak aktif beserta tanggal berakhir membership
        $memberTidakAktifList = Pelanggan::whereDate('tanggal_berakhir_membership', '<', Carbon::today())
            ->orderBy('tanggal_berakhir_membership', 'desc')
            ->pluck('nama_lengkap', 'tanggal_berakhir_membership');

//         // Notifikasi: Member habis hari ini
// $today = Carbon::today();
// $notifMemberExpiredToday = Pelanggan::whereDate('tanggal_berakhir_membership', $today)->get();

// // Notifikasi: Member perpanjang hari ini (contoh: updated_at hari ini dan tanggal_berakhir_membership > updated_at)
// $notifMemberRenewedToday = Pelanggan::whereDate('updated_at', $today)
//     ->whereColumn('tanggal_berakhir_membership', '>', 'updated_at')
//     ->get();

// // Notifikasi: Pembayaran perpanjang member hari ini (misal dari TransaksiPenerimaanKas, keterangan mengandung 'perpanjang')
// $notifPaymentToday = TransaksiPenerimaanKas::whereDate('tanggal_transaksi', $today)
//     ->where('keterangan', 'like', '%perpanjang%')
//     ->get();

        // Kirim data ke view
        return view('dashboard', compact(
            'monthlyIncome',
            'yearlyIncome',
            'monthlyExpense',
            'yearlyExpense',
            'monthlyData',
            'yearlyData',
            'monthlyExpenseData',
            'memberAktif',
            'memberTidakAktif',
            'memberAktifList',
            'memberTidakAktifList'
            // 'notifMemberExpiredToday',
            // 'notifMemberRenewedToday',
            // 'notifPaymentToday'
        ));
    }
}