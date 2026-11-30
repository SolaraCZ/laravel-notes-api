<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NoteResource;
use App\Models\Note;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Symfony\Component\HttpFoundation\Response;

class NoteController extends Controller
{
    /**
     * Display a listing of the authenticated user's notes.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $notes = $request->user()->notes()
            ->orderBy('is_pinned', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return NoteResource::collection($notes);
    }

    /**
     * Store a newly created note for the authenticated user.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'is_pinned' => ['boolean'],
        ]);

        $note = $request->user()->notes()->create($validated);

        return (new NoteResource($note))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified note.
     */
    public function show(Request $request, Note $note): NoteResource
    {
        $this->authorizeNoteAccess($request, $note);

        return new NoteResource($note);
    }

    /**
     * Update the specified note.
     */
    public function update(Request $request, Note $note): NoteResource
    {
        $this->authorizeNoteAccess($request, $note);

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'is_pinned' => ['boolean'],
        ]);

        $note->update($validated);

        return new NoteResource($note);
    }

    /**
     * Remove the specified note.
     */
    public function destroy(Request $request, Note $note): JsonResponse
    {
        $this->authorizeNoteAccess($request, $note);

        $note->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    /**
     * Ensure the note belongs to the authenticated user.
     */
    private function authorizeNoteAccess(Request $request, Note $note): void
    {
        if ($note->user_id !== $request->user()->id) {
            abort(Response::HTTP_FORBIDDEN, 'You do not have access to this note.');
        }
    }
}