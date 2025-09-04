<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Presence;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PresenceController extends Controller
{
	/**
	 * Afficher la liste des présences avec filtres
	 */
	public function index(Request $request)
	{
		$query = Presence::with('user');

		// Filtre par date
		if ($request->filled('date')) {
			$query->whereDate('date', $request->date);
		}

		// Filtre par équipe
		if ($request->filled('team')) {
			$query->whereHas('user', function ($q) use ($request) {
				$q->where('team', $request->team);
			});
		}

		// Filtre par collaborateur
		if ($request->filled('user_id')) {
			$query->where('user_id', $request->user_id);
		}

		$presences = $query->orderBy('date', 'desc')
			->orderBy('time', 'desc')
			->paginate(15);

		// Données pour les filtres
		$teams = User::where('role', 'collaborateur')
			->where('is_active', true)
			->distinct()
			->pluck('team')
			->filter();

		$users = User::where('role', 'collaborateur')
			->where('is_active', true)
			->get();

		return view('admin.presences.index', compact('presences', 'teams', 'users'));
	}

	/**
	 * Afficher les détails d'une présence
	 */
	public function show(Presence $presence)
	{
		return view('admin.presences.show', compact('presence'));
	}

	/**
	 * Supprimer une présence
	 */
	public function destroy(Presence $presence)
	{
		$presence->delete();

		return redirect()->route('admin.presences.index')
			->with('success', 'Présence supprimée avec succès');
	}

	/**
	 * Statistiques des présences
	 */
	public function stats()
	{
		$stats = [
			'total_presences' => Presence::count(),
			'presences_today' => Presence::whereDate('date', today())->count(),
			'presences_this_month' => Presence::whereMonth('date', now()->month)->count(),
			'active_users' => User::where('role', 'collaborateur')
				->where('is_active', true)
				->count(),
		];

		// Présences par équipe ce mois
		$presences_by_team = Presence::with('user')
			->whereMonth('date', now()->month)
			->get()
			->groupBy('user.team')
			->map(function ($presences) {
				return $presences->count();
			});

		return view('admin.presences.stats', compact('stats', 'presences_by_team'));
	}
}
