<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NarrativeTemplate;
use App\Models\Recommendation;
use Illuminate\Http\Request;

class NarrativeTemplateController extends Controller
{
    public function index()
    {
        $templates = NarrativeTemplate::with('recommendation')
            ->orderBy('type')
            ->get()
            ->groupBy('type');

        return view('admin.narrative-templates.index', compact('templates'));
    }

    public function create()
    {
        $recommendations = Recommendation::all();
        return view('admin.narrative-templates.create', compact('recommendations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'recommendation_id' => 'nullable|exists:recommendations,id',
            'type' => 'required|in:opening,reflection,strength,challenge,future,motivation,closing',
            'content' => 'required|string|max:1000',
        ]);

        $validated['is_active'] = $request->has('is_active');

        NarrativeTemplate::create($validated);

        return redirect()->route('admin.narrative-templates.index')->with('success', 'Template berhasil ditambahkan.');
    }

    public function edit(NarrativeTemplate $narrative_template)
    {
        $recommendations = Recommendation::all();
        return view('admin.narrative-templates.edit', [
            'template' => $narrative_template,
            'recommendations' => $recommendations,
        ]);
    }

    public function update(Request $request, NarrativeTemplate $narrative_template)
    {
        $validated = $request->validate([
            'recommendation_id' => 'nullable|exists:recommendations,id',
            'type' => 'required|in:opening,reflection,strength,challenge,future,motivation,closing',
            'content' => 'required|string|max:1000',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $narrative_template->update($validated);

        return redirect()->route('admin.narrative-templates.index')->with('success', 'Template berhasil diperbarui.');
    }

    public function destroy(NarrativeTemplate $narrative_template)
    {
        $narrative_template->delete();
        return redirect()->route('admin.narrative-templates.index')->with('success', 'Template berhasil dihapus.');
    }
}