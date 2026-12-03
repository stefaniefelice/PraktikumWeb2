<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ExperienceController extends Controller
{
    private function rules(): array
    {
        return [
            'position' => 'required|max:100',
            'company'  => 'required|max:100',
            'period'   => 'required|max:50',
        ];
    }

    public function index()
    {
        return view('experiences.index', [
            'experiences' => Experience::orderByDesc('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Experience::create($request->validate($this->rules()));

        Cache::forget('portfolio.experiences');

        return back()->with('success', 'Pengalaman ditambahkan.');
    }

    public function update(Request $request, Experience $experience)
    {
        $experience->update($request->validate($this->rules()));

        Cache::forget('portfolio.experiences');

        return back()->with('success', 'Pengalaman diperbarui.');
    }

    public function destroy(Experience $experience)
    {
        $experience->delete();

        Cache::forget('portfolio.experiences');

        return back()->with('success', 'Pengalaman dihapus.');
    }
}