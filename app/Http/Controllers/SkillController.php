<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SkillController extends Controller
{
    public function index(): Response
    {
        $skills = Skill::where('user_id', auth()->id())->get();

        return Inertia::render('Skills/Index', [
            'skills' => $skills,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'level' => 'nullable|string|max:255',
        ]);

        Skill::create([
            'user_id' => auth()->id(),
            'name'    => $request->name,
            'level'   => $request->level,
        ]);

        return back()->with('success', 'Skill added.');
    }

    public function update(Request $request, Skill $skill): RedirectResponse
    {
        $this->authorize('update', $skill);

        $request->validate([
            'name'  => 'required|string|max:255',
            'level' => 'nullable|string|max:255',
        ]);

        $skill->update($request->only('name', 'level'));

        return back()->with('success', 'Skill updated.');
    }

    public function destroy(Skill $skill): RedirectResponse
    {
        $this->authorize('delete', $skill);

        $skill->delete();

        return back()->with('success', 'Skill deleted.');
    }
}