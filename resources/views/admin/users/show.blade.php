@extends('layouts.app')

@section('title', 'Détails du Collaborateur')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-user me-2"></i>Détails du Collaborateur</h1>
    <div>
        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning me-2">
            <i class="fas fa-edit me-1"></i>Modifier
        </a>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Retour
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-info-circle me-2"></i>Informations Personnelles</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Nom :</strong></td>
                        <td>{{ $user->name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Email :</strong></td>
                        <td>{{ $user->email }}</td>
                    </tr>
                    <tr>
                        <td><strong>Équipe :</strong></td>
                        <td><span class="badge bg-secondary">{{ $user->team }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Statut :</strong></td>
                        <td>
                            @if($user->is_active)
                                <span class="badge bg-success">Actif</span>
                            @else
                                <span class="badge bg-danger">Inactif</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Mot de passe :</strong></td>
                        <td>
                            @if($user->password_changed)
                                <span class="badge bg-success">Changé</span>
                            @else
                                <span class="badge bg-warning">Par défaut</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Créé le :</strong></td>
                        <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-calendar-check me-2"></i>Statistiques de Présence</h5>
            </div>
            <div class="card-body">
                @php
                    $total_presences = $user->presences()->count();
                    $presences_this_month = $user->presences()->whereMonth('date', now()->month)->count();
                    $last_presence = $user->presences()->latest('date')->first();
                @endphp

                <div class="row text-center">
                    <div class="col-6">
                        <h3 class="text-primary">{{ $total_presences }}</h3>
                        <p class="text-muted">Total Présences</p>
                    </div>
                    <div class="col-6">
                        <h3 class="text-info">{{ $presences_this_month }}</h3>
                        <p class="text-muted">Ce Mois</p>
                    </div>
                </div>

                @if($last_presence)
                    <hr>
                    <p><strong>Dernière présence :</strong></p>
                    <p class="text-muted">
                        {{ $last_presence->date->format('d/m/Y') }} à {{ $last_presence->time }}
                    </p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-history me-2"></i>Historique des Présences</h5>
            </div>
            <div class="card-body">
                @php
                    $recent_presences = $user->presences()->latest('date')->limit(10)->get();
                @endphp

                @if($recent_presences->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Heure</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent_presences as $presence)
                                    <tr>
                                        <td>{{ $presence->date->format('d/m/Y') }}</td>
                                        <td>{{ $presence->time }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-calendar-times fa-2x mb-3"></i>
                        <p>Aucune présence enregistrée</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
