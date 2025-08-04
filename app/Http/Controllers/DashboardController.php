<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Idea;
use App\Models\Institution;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        // Contar quantos projetos existem
        $totalProjects = Project::count();

        // Contar quantas ideias existem
        $totalIdeas = Idea::count();

        // Contar quantas instituições existem
        $totalInstitutions = Institution::count();

        // Projetos pendentes (exemplo de status 'pending')
        $pendingProjects = Project::where('status', 'pending')->count();

        // Projetos para exibir no carrossel (exemplo)
        $projectsFeatured = Project::select('id', 'title', 'image_path')->limit(5)->get();

        // Criadores exemplares (exemplo: usuários que criaram mais projetos)
        $topCreators = \App\Models\User::withCount('projects')
                        ->orderBy('projects_count', 'desc')
                        ->limit(5)
                        ->get(['id', 'name', 'profile_photo_path']);

        // Meus projetos (usuário logado)
        $user = Auth::user();
        $myProjects = $user ? $user->projects()->select('id', 'title', 'image_path')->get() : collect();

        return Inertia::render('Dashboard', [
            'stats' => [
                'totalProjects' => $totalProjects,
                'totalIdeas' => $totalIdeas,
                'totalInstitutions' => $totalInstitutions,
                'pendingProjects' => $pendingProjects,
            ],
            'projectsFeatured' => $projectsFeatured,
            'topCreators' => $topCreators,
            'myProjects' => $myProjects,
        ]);
    }
}
