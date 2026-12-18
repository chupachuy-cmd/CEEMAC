<?php

namespace App\Http\Controllers;

use App\Http\Requests\SchoolPeriodRequest;
use App\Models\SchoolPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SchoolPeriodController extends Controller
{
    public function index(): View
    {
        return view('periods.index', [
            'periods' => SchoolPeriod::query()->orderByDesc('fecha_inicio')->get(),
        ]);
    }

    public function store(SchoolPeriodRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['activo'] = $request->boolean('activo');

        SchoolPeriod::create($data);

        return back()->with('status', 'Periodo escolar creado.');
    }

    public function edit(SchoolPeriod $period): View
    {
        return view('periods.edit', ['period' => $period]);
    }

    public function update(SchoolPeriodRequest $request, SchoolPeriod $period): RedirectResponse
    {
        $data = $request->validated();
        $data['activo'] = $request->boolean('activo');

        $period->update($data);

        return redirect()->route('periods.index')->with('status', 'Periodo escolar actualizado.');
    }

    public function destroy(SchoolPeriod $period): RedirectResponse
    {
        $period->delete();

        return redirect()->route('periods.index')->with('status', 'Periodo escolar eliminado.');
    }
}
