<?php

namespace App\Http\Controllers;

use App\Http\Requests\DocumentRequirementRequest;
use App\Models\DocumentRequirement;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DocumentRequirementController extends Controller
{
    public function index(): View
    {
        return view('document-requirements.index', [
            'requirements' => DocumentRequirement::query()
                ->withCount('documents')
                ->orderBy('nombre')
                ->get(),
        ]);
    }

    public function store(DocumentRequirementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['obligatorio'] = $request->boolean('obligatorio');
        $data['activo'] = $request->boolean('activo');

        DocumentRequirement::create($data);

        return back()->with('status', 'Documento requerido creado.');
    }

    public function edit(DocumentRequirement $documentRequirement): View
    {
        return view('document-requirements.edit', [
            'requirement' => $documentRequirement,
        ]);
    }

    public function update(DocumentRequirementRequest $request, DocumentRequirement $documentRequirement): RedirectResponse
    {
        $data = $request->validated();
        $data['obligatorio'] = $request->boolean('obligatorio');
        $data['activo'] = $request->boolean('activo');

        $documentRequirement->update($data);

        return redirect()
            ->route('document-requirements.index')
            ->with('status', 'Documento requerido actualizado.');
    }

    public function destroy(DocumentRequirement $documentRequirement): RedirectResponse
    {
        if ($documentRequirement->documents()->exists()) {
            return back()->withErrors([
                'documento' => 'No se puede eliminar un documento requerido con archivos cargados. Desactívalo en su lugar.',
            ]);
        }

        $documentRequirement->delete();

        return redirect()
            ->route('document-requirements.index')
            ->with('status', 'Documento requerido eliminado.');
    }
}
