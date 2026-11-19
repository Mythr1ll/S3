<?php

namespace App\Controllers;

use App\Core\View;
//use App\Models\Experimentation;

class HomeController
{
    public function index(): void
    {
        //$experimentations = (new Experimentation())->latestOpen();
        View::render('home', ['experimentations' => []]);
    }

    public function about(): void
    {
        View::render('àpropos', ['pageTitle' => 'À propos']);
    }

    public function contact(): void
    {
        $success = $_SERVER['REQUEST_METHOD'] === 'POST';
        View::render('contact', ['pageTitle' => 'Contact', 'success' => $success]);
    }

    public function experimentations(): void
    {
        //$experimentations = (new Experimentation())->allOpen();
        View::render('experimentations', [
            'pageTitle' => 'Expérimentations',
            //'experimentations' => $experimentations,
        ]);
    }
}
