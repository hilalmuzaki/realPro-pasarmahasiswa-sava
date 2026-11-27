<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class PublicAccessController extends Controller
{
    public function home()
    {
        return Inertia::render('PublicAccess/Home/Home', []);
    }

    public function cart()
    {
        return Inertia::render('PublicAccess/Cart', []);
    }

    public function favourites()
    {
        return Inertia::render('PublicAccess/Favourites', []);
    }

    public function notification()
    {
        return Inertia::render('PublicAccess/Notification', []);
    }
}
