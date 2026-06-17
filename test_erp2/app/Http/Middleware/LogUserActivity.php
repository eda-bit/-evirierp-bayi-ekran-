<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Log;

class LogUserActivity
{
    public function handle(Request $request, Closure $next)
    {
        // Test için her sayfada log ekle (geçici)
        if (auth()->check()) {
            try {
                Log::create([
                    'user_id' => auth()->id(),
                    'action' => 'test',
                    'table_name' => 'middleware_test',
                    'ip_address' => $request->ip()
                ]);
            } catch (\Exception $e) {
                // Hatayı görmek için
                dd('Log hatası: ' . $e->getMessage());
            }
        }
        
        return $next($request);
    }
}