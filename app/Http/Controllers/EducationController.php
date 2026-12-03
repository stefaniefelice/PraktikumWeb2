<?php

namespace App\Http\Controllers;

use App\Models\Education;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class EducationController extends Controller
{
    private function rules(): array
    {
        return [
            'institution' => 'required|max:100',
            'major'       => 'required|max:100',
            'period'      => 'required|max:50',
        ];
    }

    public function index()
    {
        return view('educations.index', [
            'educations' => Education::orderByDesc('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Education::create($request->validate($this->rules()));

        Cache::forget('portfolio.educations');

        return back()->with('success', 'Pendidikan ditambahkan.');
    }

    public function update(Request $request, Education $education)
    {
        $education->update($request->validate($this->rules()));

        Cache::forget('portfolio.educations');

        return back()->with('success', 'Pendidikan diperbarui.');
    }

    public function destroy(Education $education)
    {
        $education->delete();

        Cache::forget('portfolio.educations');

        return back()->with('success', 'Pendidikan dihapus.');
    }
}