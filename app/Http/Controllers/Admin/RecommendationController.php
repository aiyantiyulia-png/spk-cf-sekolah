<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Recommendation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RecommendationController extends Controller
{
    public function index()
    {
        $recommendations = Recommendation::withCount('stages')->get();
        return view('admin.recommendations.index', compact('recommendations'));
    }

    public function create()
    {
        return view('admin.recommendations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:recommendations,name',
            'description' => 'nullable|string',
        ]);

        $validated['code'] = Str::slug($validated['name'], '_');

        try {
            Recommendation::create($validated);
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->withErrors(['name' => 'Nama ini menghasilkan kode sistem yang sama dengan rekomendasi lain. Coba nama yang sedikit berbeda.'])->withInput();
        }

        return redirect()->route('admin.recommendations.index')->with('success', 'Rekomendasi berhasil dibuat.');
    }

    public function edit(Recommendation $recommendation)
    {
        $recommendation->load('stages');
        return view('admin.recommendations.edit', compact('recommendation'));
    }

    public function update(Request $request, Recommendation $recommendation)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $recommendation->update($validated);

        return redirect()->route('admin.recommendations.index')->with('success', 'Rekomendasi berhasil diperbarui.');
    }

    public function destroy(Recommendation $recommendation)
    {
        if (in_array($recommendation->code, ['bekerja', 'kuliah', 'wirausaha'])) {
            return back()->with('error', 'Rekomendasi dasar tidak boleh dihapus karena dipakai Level 1.');
        }

        try {
            $recommendation->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', 'Rekomendasi ini masih dipakai di riwayat hasil siswa, tidak bisa dihapus.');
        }

        return redirect()->route('admin.recommendations.index')->with('success', 'Rekomendasi berhasil dihapus.');
    }
}