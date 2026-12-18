<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentDocumentRequest;
use App\Http\Requests\ValidateStudentDocumentRequest;
use App\Models\Student;
use App\Models\StudentDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function store(StoreStudentDocumentRequest $request, Student $student): RedirectResponse
    {
        $file = $request->file('archivo');
        $ruta = $file->store("student-documents/{$student->id}", 'local');

        $document = StudentDocument::withTrashed()
            ->where('student_id', $student->id)
            ->where('document_requirement_id', $request->validated('document_requirement_id'))
            ->first();

        if ($document !== null && $document->ruta !== null && $document->ruta !== $ruta) {
            Storage::disk('local')->delete($document->ruta);
        }

        $attributes = [
            'nombre_original' => $file->getClientOriginalName(),
            'ruta' => $ruta,
            'mime' => $file->getMimeType() ?: 'application/octet-stream',
            'tamano_bytes' => $file->getSize(),
            'estatus' => 'entregado',
            'validado_por' => null,
            'validado_at' => null,
            'observaciones' => $request->validated('observaciones'),
        ];

        if ($document !== null) {
            if ($document->trashed()) {
                $document->restore();
            }

            $document->update($attributes);
        } else {
            $student->documents()->create($attributes + [
                'document_requirement_id' => $request->validated('document_requirement_id'),
            ]);
        }

        return back()->with('status', 'Documento cargado correctamente.');
    }

    public function download(StudentDocument $document): StreamedResponse
    {
        $this->authorize('download', $document);

        abort_unless(Storage::disk('local')->exists($document->ruta), 404, 'El archivo no existe.');

        return Storage::disk('local')->download($document->ruta, $document->nombre_original);
    }

    public function view(StudentDocument $document): StreamedResponse
    {
        $this->authorize('view', $document);

        abort_unless(Storage::disk('local')->exists($document->ruta), 404, 'El archivo no existe.');

        return Storage::disk('local')->response(
            $document->ruta,
            $document->nombre_original,
            ['Cache-Control' => 'private, no-store'],
            'inline',
        );
    }

    public function actualizarEstatus(ValidateStudentDocumentRequest $request, StudentDocument $document): RedirectResponse
    {
        $estatus = $request->validated('estatus');

        $document->fill([
            'estatus' => $estatus,
            'observaciones' => $request->validated('observaciones'),
            'validado_por' => $estatus === 'validado' ? $request->user()->id : null,
            'validado_at' => $estatus === 'validado' ? now() : null,
        ]);

        $document->save();

        return back()->with('status', 'Estatus del documento actualizado.');
    }

    public function destroy(StudentDocument $document): RedirectResponse
    {
        $this->authorize('delete', $document);

        Storage::disk('local')->delete($document->ruta);
        $document->delete();

        return back()->with('status', 'Documento eliminado.');
    }
}
