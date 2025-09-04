@extends('layouts.app')

@section('title', 'Dashboard Administrateur')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-tachometer-alt me-2"></i>Dashboard Administrateur</h1>
    <small class="text-muted">{{ now()->format('d/m/Y H:i') }}</small>
</div>

<!-- Statistiques -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $stats['total_users'] }}</h4>
                        <p class="mb-0">Total Collaborateurs</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $stats['active_users'] }}</h4>
                        <p class="mb-0">Actifs</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-user-check fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $stats['presences_today'] }}</h4>
                        <p class="mb-0">Présences Aujourd'hui</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar-day fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $stats['presences_this_month'] }}</h4>
                        <p class="mb-0">Ce Mois</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-calendar-alt fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Présences récentes -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-clock me-2"></i>Présences Récentes</h5>
            </div>
            <div class="card-body">
                @if($recent_presences->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Collaborateur</th>
                                    <th>Équipe</th>
                                    <th>Date</th>
                                    <th>Heure</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recent_presences as $presence)
                                    <tr>
                                        <td>
                                            <i class="fas fa-user me-1"></i>
                                            {{ $presence->user->name }}
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $presence->user->team }}</span>
                                        </td>
                                        <td>{{ $presence->date->format('d/m/Y') }}</td>
                                        <td>{{ $presence->time }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-calendar-times fa-3x mb-3"></i>
                        <p>Aucune présence récente</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Présences par équipe aujourd'hui -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-chart-pie me-2"></i>Présences par Équipe (Aujourd'hui)</h5>
            </div>
            <div class="card-body">
                @if($presences_by_team_today->count() > 0)
                    @foreach($presences_by_team_today as $team => $count)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span>{{ $team }}</span>
                            <span class="badge bg-primary">{{ $count }}</span>
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-chart-pie fa-2x mb-2"></i>
                        <p>Aucune présence aujourd'hui</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
