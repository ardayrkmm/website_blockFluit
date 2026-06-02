<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mood;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class MoodController extends Controller
{
    public function index()
    {
        return view('admin.moods.index', [
            'moods' => Mood::withCount('games')->orderBy('name')->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.moods.create');
    }

    public function store(Request $request)
    {
        Mood::create($this->validatedData($request));

        return redirect()->route('admin.moods.index')->with('success', 'Mood berhasil ditambahkan.');
    }

    public function show(Mood $mood)
    {
        return redirect()->route('admin.moods.index');
    }

    public function edit(Mood $mood)
    {
        return view('admin.moods.edit', [
            'mood' => $mood,
        ]);
    }

    public function update(Request $request, Mood $mood)
    {
        $mood->update($this->validatedData($request, $mood));

        return redirect()->route('admin.moods.index')->with('success', 'Mood berhasil diperbarui.');
    }

    public function destroy(Mood $mood)
    {
        $mood->delete();

        return redirect()->route('admin.moods.index')->with('success', 'Mood berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Mood $mood = null): array
    {
        return Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:100'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('moods', 'slug')->ignore($mood),
            ],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
        ])->validate();
    }
}
