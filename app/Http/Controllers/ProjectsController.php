<?php

namespace App\Http\Controllers;

class ProjectsController extends Controller
{
    public function index()
    {
        $judul = "Portofolio Project Zahwa Atmaja";
        return view('welcome', compact('judul'));
    }

    public function projects()
    {
        return view('projects');
    }
}
