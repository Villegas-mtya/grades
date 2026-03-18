<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    // Mostrar formulario para crear actividad
    public function create($subject)
    {
        return view('activities.create', ['subject_id' => $subject]);
    }

    // Guardar actividad
    public function store(Request $request)
    {
        Activity::create($request->all());

        return redirect('/subjects/' . $request->subject_id);
    }

    // Mostrar formulario de edición
    public function edit(Activity $activity)
    {
        return view('activities.edit', compact('activity'));
    }

    // Actualizar actividad
    public function update(Request $request, Activity $activity)
    {
        $activity->update($request->all());

        return redirect('/subjects/' . $activity->subject_id);
    }

    // Eliminar actividad
    public function destroy(Activity $activity)
    {
        $subject_id = $activity->subject_id;

        $activity->delete();

        return redirect('/subjects/' . $subject_id);
    }
}