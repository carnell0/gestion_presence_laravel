<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Presence;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
	/**
	 * Tableau de bord administrateur
	 */
	public function index()
	{
		$stats = [
			'total_users' => User::where('role', 'collaborateur')->count(),
			'active_users' => User::where('role', 'collaborateur')->where('is_active', true)->count(),
			'presences_today' => Presence::whereDate('date', today())->count(),
			'presences_this_month' => Presence::whereMonth('date', now()->month)->count(),
		];

		// Présences récentes
		$recent_presences = Presence::with('user')
			->orderBy('date', 'desc')
			->orderBy('time', 'desc')
			->limit(10)
			->get();

		// Présences par équipe aujourd'hui
		$presences_by_team_today = Presence::with('user')
			->whereDate('date', today())
			->get()
			->groupBy('user.team')
			->map(function ($presences) {
				return $presences->count();
			});

		return view('admin.dashboard', compact('stats', 'recent_presences', 'presences_by_team_today'));
	}
}
