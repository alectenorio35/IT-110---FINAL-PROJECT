<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Inertia\Inertia;
use App\Http\Requests\StoreProjectRequest;

class ProjectController extends Controller
{
    public function dashboard(){
        return Inertia::render('Dashboard', [
            'projects' => Project::latest()->get(),
        ]);
    }

    public function index(){
    return Inertia::render('Welcome', [
        'projects' => Project::latest()->get(),
    ]);
    }
    public function manage(){
    return Inertia::render('Projects/Manage', [
        'projects' => Project::latest()->get(),
    ]);
    }
    public function store(StoreProjectRequest $request){
    Project::create($request->validated());

    return to_route('projects.manage');
    }
    public function update(StoreProjectRequest $request, Project $project){
    $project->update($request->validated());

    return to_route('projects.manage');
    }

    public function destroy(Project $project){
    $project->delete();

    return to_route('projects.manage');
    }
}
