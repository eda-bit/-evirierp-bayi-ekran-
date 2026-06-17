<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Log;
use Illuminate\Http\Request;

class SystemLogController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Admin tüm logları görür, diğerleri sadece kendi loglarını
        if ($user->role === 'admin') {
            $logs = Log::with('user')
                ->orderBy('created_at', 'desc')
                ->paginate(50);
        } else {
            $logs = Log::with('user')
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->paginate(50);
        }
        
        return view('admin.reports.system', compact('logs'));
    }
}