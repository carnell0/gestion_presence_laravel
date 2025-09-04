@extends('layouts.app')

@section('title', 'Historique des Présences')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-history me-2"></i>Mon Historique de Présences</h1>
    <a href="{{ route('collaborator.dashboard') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Retour
    </a>
</div>

<!-- Filtres -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('collaborator.history') }}">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="date_from" class="form-label">Date de début</label>
                    <input type="date" class="form-control" id="date_from" name="date_from"
                           value="{{ request('date_from') }}">
                </div>
                <div class="col-md-4">
                    <label for="date_to" class="form-label">Date de fin</label>
                    <input type="date" class="form-control" id="date_to" name="date_to"
                           value="{{ request('date_to') }}">
                </div>
                <div class="col-md-4">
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
                            <th>Date</th>
                            <th>Heure</th>
                            <th>Jour de la semaine</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($presences as $presence)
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
