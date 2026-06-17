<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    // Dosya yükleme formu
    public function create(Project $project)
    {
        return view('files.create', compact('project'));
    }

    // Dosya kaydetme
    public function store(Request $request, Project $project)
    {
        $request->validate([
            'file' => 'required|file',
            'source_language' => 'required|string',
            'target_language' => 'required|string',
        ]);

        $path = $request->file('file')->store('files');

        File::create([
            'project_id' => $project->id,
            'file_name' => $request->file('file')->getClientOriginalName(),
            'file_path' => $path,
            'source_language' => $request->source_language,
            'target_language' => $request->target_language,
            'word_count' => $request->word_count,
            'status' => 'beklemede',
        ]);

        return redirect()->route('projects.index')->with('success', 'Dosya yüklendi');
    }
}