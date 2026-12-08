<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Commande,Contact,Modele};
class DashboardController extends Controller { public function index(){return view('admin.dashboard',['stats'=>['modeles'=>Modele::count(),'commandes'=>Commande::count(),'contacts'=>Contact::count(),'nouvelles'=>Commande::where('statut','nouvelle')->count()],'modeles'=>Modele::with('category')->latest()->limit(5)->get(),'commandes'=>Commande::with('modele')->latest()->limit(5)->get(),'contacts'=>Contact::latest()->limit(5)->get()]);} }
