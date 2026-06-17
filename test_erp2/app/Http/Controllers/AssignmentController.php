<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\File;
use App\Models\User;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function create(File $file)
    {
        $translators = User::where('role', 'çevirmen')->get();
        return view('assignments.create', compact('file', 'translators'));
    }

    public function store(Request $request, File $file)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        Assignment::create([
            'file_id' => $file->id,
            'user_id' => $request->user_id,
            'status' => 'müsait',
        ]);

        return redirect()->route('projects.index')->with('success', 'Çevirmen atandı');
    }
}