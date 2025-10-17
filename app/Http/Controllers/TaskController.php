<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Récupérer la liste des taches.
        $tasks = Task::All();
        // Verification si le code génère une erreur (débuguer).
        //dd($tasks);
        //$catogories = Category::All();
        return view('index', compact('tasks'));
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       //Validation des Champs du formlaire 
       $validated = $request->validate([
            'description' =>'required'
       ]);

       $validated['state'] = 0;

       //Enregistrement en base
       Task::create($validated);
       return redirect()->route('task.index');
    }
    
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }
    
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        //Changer l'etat d'une tache
        $task->update('state');
        
        return redirect()->route('task.index');
    }
        
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
            // Requete pour supprimer la tache 
            $task->delete();
            
            // redirection apres suppression
            return redirect()->route('task.index');
    }
}