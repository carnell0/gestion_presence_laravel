@extends('layouts.app')

@section('title', 'Gestion des Présences')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-calendar-check me-2"></i>Gestion des Présences</h1>
    <a href="{{ route('admin.presences.stats') }}" class="btn btn-info">
        <i class="fas fa-chart-bar me-1"></i>Statistiques
    </a>
</div>

<!-- Filtres -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.presences.index') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="date" class="form-label">Date</label>
                    <input type="date" class="form-control" id="date" name="date"
                           value="{{ request('date') }}">
                </div>
                <div class="col-md-3">
                    <label for="team" class="form-label">Équipe</label>
                    <select class="form-select" id="team" name="team">
                        <option value="">Toutes les équipes</option>
                        @foreach($teams as $team)
                            <option value="{{ $team }}" {{ request('team') == $team ? 'selected' : '' }}>
                                {{ $team }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="user_id" class="form-label">Collaborateur</label>
                    <select class="form-select" id="user_id" name="user_id">
                        <option value="">Tous les collaborateurs</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i>Filtrer
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($presences->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Collaborateur</th>
                            <th>Équipe</th>
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($presences as $presence)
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
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.presences.show', $presence) }}" class="btn btn-sm btn-outline-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form action="{{ route('admin.presences.destroy', $presence) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Supprimer cette présence ?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center">
                {{ $presences->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center text-muted py-5">
                <i class="fas fa-calendar-times fa-3x mb-3"></i>
                <h4>Aucune présence trouvée</h4>
                <p>Modifiez vos critères de recherche</p>
            </div>
        @endif
    </div>
</div>
@endsection
