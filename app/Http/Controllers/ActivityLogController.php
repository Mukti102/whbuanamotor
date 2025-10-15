<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ActivityLogController extends Controller
{
    /**
     * Tampilkan semua log aktivitas.
     */
    public function index()
    {
        // gunakan pagination agar tidak berat jika log banyak
        $logs = ActivityLog::with('user')->get();
        return view('pages.Log.index', compact('logs'));
    }

    /**
     * Hapus semua log aktivitas.
     */
    public function clear()
    {   
        try {
            ActivityLog::truncate(); // hapus semua data log
            return redirect()->back()->with('success', 'Semua log aktivitas berhasil dihapus.');
        } catch (Exception $e) {
            Log::info('clear',['message' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Gagal menghapus semua log: ' . $e->getMessage());
        }
    }

    /**
     * Hapus satu log berdasarkan ID.
     */
    public function destroy($id)
    {
        try {
            $log = ActivityLog::findOrFail($id);
            $log->delete();
            return redirect()->back()->with('success', 'Log berhasil dihapus.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus log: ' . $e->getMessage());
        }
    }
}
