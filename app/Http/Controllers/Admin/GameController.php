<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Genre;
use App\Models\Mood;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class GameController extends Controller
{
    private array $difficulties = ['easy', 'medium', 'hard'];

    private array $playStyles = ['solo', 'multiplayer', 'both'];

    public function index()
    {
        return view('admin.games.index', [
            'games' => Game::with(['genre', 'moods'])
                ->withCount(['reviews', 'favorites'])
                ->latest()
                ->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.games.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $this->validatedData($request);
        $moodIds = $validated['moods'] ?? [];
        unset($validated['moods']);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('game-thumbnails', 'public');
        }

        $game = Game::create($validated);
        $game->moods()->sync($moodIds);

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil ditambahkan.');
    }

    public function show(Game $game)
    {
        return redirect()->route('games.show', $game->slug);
    }

    public function edit(Game $game)
    {
        return view('admin.games.edit', [
            ...$this->formData(),
            'game' => $game->load('moods'),
        ]);
    }

    public function update(Request $request, Game $game)
    {
        $validated = $this->validatedData($request, $game);
        $moodIds = $validated['moods'] ?? [];
        unset($validated['moods']);

        if ($request->hasFile('thumbnail')) {
            $game->deleteThumbnailFile();
            $validated['thumbnail'] = $request->file('thumbnail')->store('game-thumbnails', 'public');
        } else {
            unset($validated['thumbnail']);
        }

        $game->update($validated);
        $game->moods()->sync($moodIds);

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil diperbarui.');
    }

    public function destroy(Game $game)
    {
        $game->deleteThumbnailFile();
        $game->delete();

        return redirect()->route('admin.games.index')->with('success', 'Game berhasil dihapus.');
    }

    private function formData(): array
    {
        return [
            'genres' => Genre::orderBy('name')->get(),
            'moods' => Mood::orderBy('name')->get(),
            'difficulties' => $this->difficulties,
            'playStyles' => $this->playStyles,
        ];
    }

    private function validatedData(Request $request, ?Game $game = null): array
    {
        $validated = Validator::make($request->all(), [
            'genre_id' => ['nullable', 'exists:genres,id'],
            'title' => ['required', 'string', 'max:150'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('games', 'slug')->ignore($game),
            ],
            'description' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
            'roblox_url' => ['nullable', 'url', 'max:255'],
            'difficulty' => ['required', Rule::in($this->difficulties)],
            'play_style' => ['required', Rule::in($this->playStyles)],
            'min_age' => ['nullable', 'integer', 'min:0', 'max:100'],
            'is_featured' => ['nullable', 'boolean'],
            'moods' => ['nullable', 'array'],
            'moods.*' => ['exists:moods,id'],
        ])->validate();

        $validated['genre_id'] = $validated['genre_id'] ?? null;
        $validated['roblox_url'] = $validated['roblox_url'] ?? null;
        $validated['min_age'] = $validated['min_age'] ?? null;
        $validated['is_featured'] = $request->boolean('is_featured');

        return $validated;
    }
}
