<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
	/**
	 * Afficher la liste des collaborateurs
	 */
	public function index()
	{
		$users = User::where('role', 'collaborateur')->paginate(10);
		return view('admin.users.index', compact('users'));
	}

	/**
	 * Afficher le formulaire de création
	 */
	public function create()
	{
		return view('admin.users.create');
	}

	/**
	 * Créer un nouveau collaborateur
	 */
	public function store(Request $request)
	{
		$request->validate([
			'name' => 'required|string|max:255',
			'email' => 'required|string|email|max:255|unique:users',
			'team' => 'required|string|max:255',
		]);

		User::create([
			'name' => $request->name,
			'email' => $request->email,
			'team' => $request->team,
			'password' => Hash::make('password123'), // Mot de passe par défaut
			'role' => 'collaborateur',
			'is_active' => true,
			'password_changed' => false,
		]);

		return redirect()->route('admin.users.index')
			->with('success', 'Collaborateur créé avec succès');
	}

	/**
	 * Afficher les détails d'un collaborateur
	 */
	public function show(User $user)
	{
		return view('admin.users.show', compact('user'));
	}

	/**
	 * Afficher le formulaire d'édition
	 */
	public function edit(User $user)
	{
		return view('admin.users.edit', compact('user'));
	}

	/**
	 * Mettre à jour un collaborateur
	 */
	public function update(Request $request, User $user)
	{
		$request->validate([
			'name' => 'required|string|max:255',
			'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
			'team' => 'required|string|max:255',
		]);

		$user->update($request->only(['name', 'email', 'team']));

		return redirect()->route('admin.users.index')
			->with('success', 'Collaborateur mis à jour avec succès');
	}

	/**
	 * Désactiver un collaborateur
	 */
	public function destroy(User $user)
	{
		$user->update(['is_active' => false]);

		return redirect()->route('admin.users.index')
			->with('success', 'Collaborateur désactivé avec succès');
	}

	/**
	 * Réactiver un collaborateur
	 */
	public function activate(User $user)
	{
		$user->update(['is_active' => true]);

		return redirect()->route('admin.users.index')
			->with('success', 'Collaborateur réactivé avec succès');
	}
}
