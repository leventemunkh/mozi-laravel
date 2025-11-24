<?php

namespace App\Http\Controllers;

use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FilmController extends Controller
{
    public function index()
    {
        $films = Film::orderBy('ev','asc')->paginate(15);
        return view('films.index', compact('films'));
    }

    public function create()
    {
        return view('films.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cim' => ['required','string','max:255'],
            'ev' => ['required','integer','between:1900,2100'],
            'hossz' => ['required','integer','min:1','max:500'],
        ]);
        Film::create($data);
        return redirect()->route('films.index')->with('ok','Film hozzáadva.');
    }

    public function edit(Film $film)
    {
        return view('films.edit', compact('film'));
    }

    public function update(Request $request, Film $film)
    {
        $data = $request->validate([
            'cim' => ['required','string','max:255'],
            'ev' => ['required','integer','between:1900,2100'],
            'hossz' => ['required','integer','min:1','max:500'],
        ]);
        $film->update($data);
        return redirect()->route('films.index')->with('ok','Film frissítve.');
    }

    public function destroy(Film $film)
    {
        $film->delete();
        return redirect()->route('films.index')->with('ok','Film törölve.');
    }
}
