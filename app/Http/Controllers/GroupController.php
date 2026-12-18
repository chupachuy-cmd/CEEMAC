<?php

namespace App\Http\Controllers;

use App\Http\Requests\GroupRequest;
use App\Models\Group;
use App\Models\SchoolPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GroupController extends Controller
{
    public function index(): View
    {
        return view('groups.index', [
            'groups' => Group::query()->with('period')->withCount('courses')->orderBy('nombre')->get(),
            'periods' => SchoolPeriod::query()->orderByDesc('fecha_inicio')->get(),
        ]);
    }

    public function store(GroupRequest $request): RedirectResponse
    {
        Group::create($request->validated());

        return back()->with('status', 'Grupo creado.');
    }

    public function edit(Group $group): View
    {
        return view('groups.edit', [
            'group' => $group,
            'periods' => SchoolPeriod::query()->orderByDesc('fecha_inicio')->get(),
        ]);
    }

    public function update(GroupRequest $request, Group $group): RedirectResponse
    {
        $group->update($request->validated());

        return redirect()->route('groups.index')->with('status', 'Grupo actualizado.');
    }

    public function destroy(Group $group): RedirectResponse
    {
        $group->delete();

        return redirect()->route('groups.index')->with('status', 'Grupo eliminado.');
    }
}
