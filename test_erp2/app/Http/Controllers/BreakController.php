<?php

namespace App\Http\Controllers;

use App\Models\BreakType;
use App\Models\UserBreak;
use App\Helpers\LogHelper;
use Illuminate\Http\Request;

class BreakController extends Controller
{
    /**
     * Mola ayarları sayfası (SADECE ADMIN)
     */
    public function settings()
    {
        $breaks = BreakType::all();
        return view('breaks.settings', compact('breaks'));
    }

    /**
     * Yeni mola ekle (SADECE ADMIN)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'duration' => 'required|integer|min:1'
        ]);

        BreakType::create([
            'name' => $request->name,
            'duration' => $request->duration,
            'is_active' => true
        ]);

        LogHelper::log('create', 'Yeni mola eklendi: ' . $request->name, 'break_types');

        return redirect()->back()->with('success', 'Mola başarıyla eklendi');
    }

    /**
     * Mola sil (SADECE ADMIN)
     */
    public function destroy($id)
    {
        $break = BreakType::findOrFail($id);
        $name = $break->name;
        $break->delete();

        LogHelper::log('delete', 'Mola silindi: ' . $name, 'break_types', $id);

        return redirect()->back()->with('success', 'Mola silindi');
    }

    /**
     * Mola listesini getir (AJAX için)
     */
    public function list()
    {
        $breaks = BreakType::where('is_active', true)->get();
        return response()->json($breaks);
    }

    /**
     * Mola başlat
     */
    public function start(Request $request)
    {
        $request->validate([
            'break_id' => 'required|exists:break_types,id'
        ]);

        // Aktif molası var mı kontrol et
        $activeBreak = UserBreak::where('user_id', auth()->id())
            ->where('status', 'active')
            ->first();

        if ($activeBreak) {
            return response()->json(['error' => 'Zaten aktif molanız var'], 400);
        }

        $breakType = BreakType::find($request->break_id);

        $userBreak = UserBreak::create([
            'user_id' => auth()->id(),
            'break_type_id' => $request->break_id,
            'start_time' => now(),
            'remaining_seconds' => $breakType->duration * 60,
            'status' => 'active'
        ]);

        LogHelper::log('break_start', 'Mola başlatıldı: ' . $breakType->name, 'user_breaks', $userBreak->id);

        return response()->json([
            'success' => true,
            'break' => $userBreak,
            'remaining' => $breakType->duration * 60
        ]);
    }

    /**
     * Mola bitir
     */
    public function end(Request $request)
    {
        $request->validate([
            'user_break_id' => 'required|exists:user_breaks,id'
        ]);

        $userBreak = UserBreak::where('id', $request->user_break_id)
            ->where('user_id', auth()->id())
            ->where('status', 'active')
            ->firstOrFail();

        $userBreak->end_time = now();
        $userBreak->status = 'completed';
        $userBreak->save();

        $duration = now()->diffInMinutes($userBreak->start_time);
        $breakType = $userBreak->breakType;

        LogHelper::log('break_end', 
            'Mola sonlandı: ' . $breakType->name . ' - ' . $duration . ' dakika', 
            'user_breaks', 
            $userBreak->id
        );

        return response()->json(['success' => true]);
    }

    /**
     * Aktif molayı kontrol et
     */
    public function active()
    {
        $userBreak = UserBreak::with('breakType')
            ->where('user_id', auth()->id())
            ->where('status', 'active')
            ->first();

        if ($userBreak) {
            $elapsed = now()->diffInSeconds($userBreak->start_time);
            $remaining = ($userBreak->breakType->duration * 60) - $elapsed;

            return response()->json([
                'active' => true,
                'break' => $userBreak,
                'remaining' => $remaining > 0 ? $remaining : 0,
                'remaining_formatted' => $this->formatSeconds($remaining > 0 ? $remaining : 0)
            ]);
        }

        return response()->json(['active' => false]);
    }

    /**
     * Tüm aktif molalar (mola durumu sayfası için)
     */
    public function activeAll()
    {
        $activeBreaks = UserBreak::with(['user', 'breakType'])
            ->where('status', 'active')
            ->get()
            ->map(function ($item) {
                $elapsed = now()->diffInSeconds($item->start_time);
                $remaining = ($item->breakType->duration * 60) - $elapsed;
                
                return [
                    'id' => $item->id,
                    'user' => $item->user,
                    'break' => $item->breakType,
                    'start_time' => $item->start_time,
                    'elapsed' => $this->formatSeconds($elapsed),
                    'remaining' => $this->formatSeconds($remaining > 0 ? $remaining : 0),
                    'status' => $remaining > 0 ? 'devam' : 'asım'
                ];
            });

        return response()->json($activeBreaks);
    }

    /**
     * Mola durumları sayfası
     */
    public function status()
    {
        return view('breaks.status');
    }

    /**
     * Saniyeyi dakika:saniye formatına çevir
     */
    private function formatSeconds($seconds)
    {
        $minutes = floor($seconds / 60);
        $secs = $seconds % 60;
        return sprintf('%02d:%02d', $minutes, $secs);
    }
}