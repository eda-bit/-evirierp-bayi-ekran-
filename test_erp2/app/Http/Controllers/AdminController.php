<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{

    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function users()
    {
        return view('admin.users');
    }

    public function translators()
    {
        return view('admin.translators');
    }

    // MOLALAR - Breaks
    public function breakSettings()
    {
        return view('admin.breaks.settings');
    }
    
    public function breakStatus()
    {
        return view('admin.breaks.status');
    }

    // RAPORLAR - Reports
    public function systemReports()
    {
        return view('admin.reports.system');
    }
    
    public function breakReports()
    {
        return view('admin.reports.break');
    }
    
    public function fileReports()
    {
        return view('admin.reports.file');
    }
    
     // AYARLAR - Settings
    public function userSettings()
    {
        return view('admin.settings.user');
    }
    
    public function systemSettings()
    {
        return view('admin.settings.system');
    }
    
    public function tariffSettings()
    {
        return view('admin.settings.tariff');
    }
    
    public function customerSettings()
    {
        return view('admin.settings.customer');
    }
}