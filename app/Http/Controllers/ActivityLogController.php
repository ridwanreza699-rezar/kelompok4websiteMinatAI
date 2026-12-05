<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;

class ActivityLogController extends Controller
{
    // Menampilkan riwayat aktivitas
    public function index()
    {
        $activities = ActivityLog::with('user')
            ->latest()
            ->paginate(15);

        return view('admin.activities.index', compact('activities'));
    }

    // Menghapus satu aktivitas
    public function destroy(ActivityLog $activity)
    {
        $activity->delete();

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Satu riwayat aktivitas berhasil dihapus.');
    }

    // Menghapus seluruh riwayat
    public function destroyAll()
    {
        ActivityLog::query()->delete();

        return redirect()
            ->route('admin.activities.index')
            ->with('success', 'Seluruh riwayat aktivitas berhasil dihapus.');
    }
}
