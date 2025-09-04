@extends('layouts.app')

@section('title', 'Dashboard Collaborateur')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-tachometer-alt me-2"></i>Mon Dashboard</h1>
    <small class="text-muted">{{ now()->format('d/m/Y H:i') }}</small>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <i class="fas fa-calendar-day fa-3x mb-3"></i>
                <h4>Présence Aujourd'hui</h4>
                @if($today_presence)
                    <p class="mb-0">Marquée à {{ $today_presence->time }}</p>
                    <span class="badge bg-success mt-2">Présent</span>
                @else
                    <p class="mb-0">Pas encore marquée</p>
                    <form action="{{ route('collaborator.mark-presence') }}" method="POST" class="mt-3">
                        @csrf
                        <button type="submit" class="btn btn-light">
                            <i class="fas fa-check me-1"></i>Marquer ma présence
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <i class="fas fa-calendar-alt fa-3x mb-3"></i>
                <h4>Présences ce Mois</h4>
                <h2>{{ $presences_this_month->count() }}</h2>
                <p class="mb-0">Jours de présence</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-history me-2"></i>Mes Présences Récentes</h5>
            </div>
            <div class="card-body">
                @if($presences_this_month->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Heure</th>
                                    <th>Jour de la semaine</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($presences_this_month as $presence)
                                    <tr>
                                        <td>{{ $presence->date->format('d/m/Y') }}</td>
                                        <td>{{ $presence->time }}</td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ $presence->date->locale('fr')->dayName }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="text-center mt-3">
                        <a href="{{ route('collaborator.history') }}" class="btn btn-outline-primary">
                            <i class="fas fa-history me-1"></i>Voir tout l'historique
                        </a>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-calendar-times fa-3x mb-3"></i>
                        <h4>Aucune présence ce mois</h4>
                        <p>Commencez par marquer votre présence</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
