<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShopSetting;
use App\Models\Holiday;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Display settings page
     */
    public function index()
    {
        $emergencyClose = ShopSetting::get('emergency_close', false);
        $emergencyMessage = ShopSetting::get('emergency_close_message', '');
        $monthlyTarget = ShopSetting::get('monthly_target_income', 10000000);

        $holidays = Holiday::orderBy('date', 'desc')->paginate(10);

        return view('admin.settings.index', compact(
            'emergencyClose',
            'emergencyMessage',
            'monthlyTarget',
            'holidays'
        ));
    }

    /**
     * Toggle emergency close
     */
    public function toggleEmergencyClose(Request $request)
    {
        $request->validate([
            'emergency_close' => 'required|boolean',
            'message' => 'nullable|string|max:255',
        ]);

        ShopSetting::set('emergency_close', $request->emergency_close, 'boolean');
        
        if ($request->message) {
            ShopSetting::set('emergency_close_message', $request->message, 'text');
        }

        $status = $request->emergency_close ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Emergency close berhasil {$status}.");
    }

    /**
     * Add holiday
     */
    public function addHoliday(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'name' => 'required|string|max:200',
            'note' => 'nullable|string|max:500',
        ]);

        Holiday::create([
            'date' => $request->date,
            'name' => $request->name,
            'note' => $request->note,
            'is_active' => true,
        ]);

        return back()->with('success', 'Hari libur berhasil ditambahkan.');
    }

    /**
     * Delete holiday
     */
    public function deleteHoliday(Holiday $holiday)
    {
        $holiday->delete();

        return back()->with('success', 'Hari libur berhasil dihapus.');
    }

    /**
     * Toggle holiday status
     */
    public function toggleHoliday(Holiday $holiday)
    {
        $holiday->is_active = !$holiday->is_active;
        $holiday->save();

        $status = $holiday->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Hari libur berhasil {$status}.");
    }
}
