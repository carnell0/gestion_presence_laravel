<?php

namespace App\Http\Controllers;

use App\Models\Presence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CollaboratorController extends Controller
{
	/**
	 * Tableau de bord du collaborateur
	 */
	public function dashboard()
	{
		$user = Auth::user();

		// Vérifier si le mot de passe a été changé
		if (!$user->password_changed) {
			return redirect()->route('password.change');
		}

		// Présences du mois en cours
		$presences_this_month = Presence::where('user_id', $user->id)
			->whereMonth('date', now()->month)
			->orderBy('date', 'desc')
			->get();

		// Présence d'aujourd'hui
		$today_presence = Presence::where('user_id', $user->id)
			->whereDate('date', today())
			->first();

		return view('collaborator.dashboard', compact('presences_this_month', 'today_presence'));
	}

	/**
	 * Marquer sa présence
	 */
	public function markPresence()
	{
		$user = Auth::user();

		// Vérifier si le mot de passe a été changé
		if (!$user->password_changed) {
			return redirect()->route('password.change');
		}

		// Vérifier si déjà présent aujourd'hui
		$existing_presence = Presence::where('user_id', $user->id)
			->whereDate('date', today())
			->first();

		if ($existing_presence) {
			return redirect()->route('collaborator.dashboard')
				->with('error', 'Vous avez déjà marqué votre présence aujourd\'hui');
		}

		// Créer la présence
		Presence::create([
			'user_id' => $user->id,
			'date' => today(),
			'time' => now()->toTimeString(),
		]);

		return redirect()->route('collaborator.dashboard')
			->with('success', 'Présence marquée avec succès');
	}

	/**
	 * Historique des présences
	 */
	public function history(Request $request)
	{
		$user = Auth::user();

		$query = Presence::where('user_id', $user->id);

		// Filtre par date
		if ($request->filled('date_from')) {
			$query->whereDate('date', '>=', $request->date_from);
		}

		if ($request->filled('date_to')) {
			$query->whereDate('date', '<=', $request->date_to);
		}

		$presences = $query->orderBy('date', 'desc')
			->orderBy('time', 'desc')
			->paginate(15);

		return view('collaborator.history', compact('presences'));
	}
}
