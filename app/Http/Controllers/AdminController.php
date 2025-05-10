<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    private $adminPassword = 'admin123'; // Mot de passe simple pour l'admin

    /**
     * Affiche la page de connexion admin
     */
    public function login()
    {
        return view('admin.login');
    }

    /**
     * Vérifie les identifiants de connexion
     */
    public function authenticate(Request $request)
    {
        $request->validate([
            'password' => 'required',
        ]);

        // Vérification simple du mot de passe
        if ($request->password === $this->adminPassword) {
            session(['admin_logged_in' => true]);
            return redirect()->route('admin.reviews');
        }

        return back()->withErrors(['password' => 'Mot de passe incorrect']);
    }

    /**
     * Déconnexion de l'admin
     */
    public function logout()
    {
        session()->forget('admin_logged_in');
        return redirect()->route('admin.login');
    }

    /**
     * Affiche la liste des avis (avec option de suppression)
     */
    public function reviews()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $reviews = Review::orderBy('created_at', 'desc')->get();
        return view('admin.reviews', compact('reviews'));
    }

    /**
     * Supprime un avis
     */
    public function deleteReview($id)
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $review = Review::findOrFail($id);
        $review->delete();

        return redirect()->route('admin.reviews')->with('success', 'Avis supprimé avec succès');
    }
}
