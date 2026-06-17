<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Listeleme
    public function index()
    {
        // Tüm projeleri çek, ilişkili creator ve files ile birlikte
        $projects = Project::with('files', 'creator')->get();
        // Blade dosyasına gönder
        return view('projects.index', compact('projects'));
    }

    // Form
    public function create()
    {
        return view('projects.create');
    }

    // Kaydet
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        Project::create([
            'client_id' => $request->client_id,
            'title' => $request->title,
            'note' => $request->note,
            'priority' => $request->priority ?? 'normal',
            'status' => 'atamasiz',
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('projects.index')->with('success', 'Proje oluşturuldu');
    }

    // Düzenleme
    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    // Güncelleme
    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $project->update($request->only('client_id','title','note','priority','status'));

        return redirect()->route('projects.index')->with('success', 'Proje güncellendi');
    }
}