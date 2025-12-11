<?php

namespace App\Http\Controllers;

use App\Http\Requests\Note\UpdateNoteRequest;
use App\Http\Requests\SubNote\CreateSubNoteRequest;
use App\Http\Resources\SubNoteResource;
use App\Models\SubNote;
use Illuminate\Http\Request;

class SubNoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */  
    public function index()
    {
        $sub_notes = SubNote::all();
        return SubNoteResource::collection($sub_notes);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateSubNoteRequest $request)
    {
        $validate = $request->validated();
        
        $validate['is_completed'] = false;
        $subd_note = SubNote::create($validate);

        return response()->json([
            'message' => 'Sub Note created successfully',
        ], 201);
        
    }

    /**
     * Display the specified resource.
     */
    public function show(SubNote $subNote)
    {
        SubNoteResource::make($subNote);  
        return response()->json($subNote); 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateNoteRequest $request, SubNote $subNote)
    {
        $validate = $request->validated();
        $subNote->update($validate);

        return response()->json([
            'message' => 'Sub Note updated successfully',
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SubNote $subNote)
    {

        $subNote->delete();
        return response()->json([
            'message' => 'Sub Note deleted successfully',
        ], 200);
    }
}
