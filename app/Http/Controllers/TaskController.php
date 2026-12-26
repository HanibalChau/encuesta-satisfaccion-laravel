<?php

namespace App\Http\Controllers;

use App\Models\task;
use Illuminate\Http\Request;
use App\Http\Requests\StoreEncuestaRequest;
use Illuminate\Validation\ValidationException;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   
        $review['reviews'] = task::latest()->paginate(10);
        return view('task.index', $review);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //dd($request->all());
        // Obtener únicamente los datos validados
        $validated = $request->validate([
            'nombre' => ['required','string','max:255'],
            'mail' => ['required','email','max:255'],
            'calificacion' => ['required','integer','min:1','max:5'],
            'comentarios' => ['nullable','string','max:500'],
        ]);

        // Guardar los datos en MySQL
        task::create($validated);

        //Enviar un mensaje de éxito al usuario
        return redirect('/')
            ->with('status', 'Tu opinión se registró correctamente, gracias!');
    }

    /**
     * Display the specified resource.
     */
    public function show(task $task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(task $task)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, task $task)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(task $task)
    {
        //
    }


}
