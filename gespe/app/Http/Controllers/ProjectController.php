<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller {
    public function index() {
        $projects = Project::with('teams','tasks')->get();
        return view('projects.index', compact('projects'));
    }

    public function create() {
        $teams = Team::all();
        $teachers = User::where('role','teacher')->get();
        return view('projects.create', compact('teams','teachers'));
    }

    public function store(Request $request) {
        $project = Project::create($request->all());
        $project->teams()->sync($request->team_ids);
        return redirect()->route('projects.index');
    }

    public function show(Project $project) {
        $project->load('teams','tasks');
        return view('projects.show', compact('project'));
    }
}