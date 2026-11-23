<?php

namespace App\Controllers;

use App\Core\View;
//use App\Models\Experimentation;
//use App\Models\Notification;
//use App\Models\Inscription;

class HomeController
{
    public function index(): void
    {
        //$experimentations = (new Experimentation())->latestOpen();

        /*$notifications = [];
        if (isset($_SESSION['idUtilisateur'])) {
            $notifications = (new Notification())->latestForUser((int) $_SESSION['idUtilisateur']);
        }

        $inscriptions = [];
        if (isset($_SESSION['idUtilisateur'])) {
            $inscriptions = (new Inscription())->allForUser((int) $_SESSION['idUtilisateur']);
        }*/

        View::render('home', compact('experimentations', 'notifications', 'inscriptions'));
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

    public function mesExpeParticipant(): void
    {
        //$experimentations = (new Experimentation())->allOpen();

        View::render('mesExpeParticipant', [
            'pageTitle' => 'Mes expérimentations',
            //'experimentations' => $experimentations,
        ]);
    }
}