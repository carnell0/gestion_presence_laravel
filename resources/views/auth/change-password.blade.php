@extends('layouts.app')

@section('title', 'Changer le mot de passe')

@section('content')
<div class="row justify-content-center">
	<div class="col-md-6">
		<div class="card">
			<div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
				<h4 class="mb-0">
					<i class="fas fa-key me-2"></i>Changement de mot de passe obligatoire
				</h4>
				<a href="{{ url()->previous() }}" class="btn btn-outline-secondary btn-sm">
					<i class="fas fa-arrow-left me-1"></i>Retour
				</a>
			</div>
			<div class="card-body">
				<div class="alert alert-info">
					<i class="fas fa-info-circle me-2"></i>
					Pour des raisons de sécurité, vous devez changer votre mot de passe avant de continuer.
				</div>

				@if($errors->any())
					<div class="alert alert-danger">
						<ul class="mb-0">
							@foreach($errors->all() as $error)
								<li>{{ $error }}</li>
							@endforeach
						</ul>
					</div>
				@endif

				<form method="POST" action="{{ route('password.change.store') }}">
					@csrf
					<div class="mb-3">
						<label for="current_password" class="form-label">
							<i class="fas fa-lock me-1"></i>Mot de passe actuel
						</label>
						<div class="input-group">
							<input type="password" class="form-control @error('current_password') is-invalid @enderror"
								   id="current_password" name="current_password" required>
							<button class="btn btn-outline-secondary" type="button" id="toggleCurrent">
								<i class="far fa-eye" id="iconCurrent"></i>
							</button>
							@error('current_password')
								<div class="invalid-feedback d-block">{{ $message }}</div>
							@enderror
						</div>
					</div>

					<div class="mb-3">
						<label for="password" class="form-label">
							<i class="fas fa-key me-1"></i>Nouveau mot de passe
						</label>
						<div class="input-group">
							<input type="password" class="form-control @error('password') is-invalid @enderror"
								   id="password" name="password" required>
							<button class="btn btn-outline-secondary" type="button" id="toggleNew">
								<i class="far fa-eye" id="iconNew"></i>
							</button>
							@error('password')
								<div class="invalid-feedback d-block">{{ $message }}</div>
							@enderror
						</div>
						<div class="form-text">Minimum 8 caractères</div>
					</div>

					<div class="mb-3">
						<label for="password_confirmation" class="form-label">
							<i class="fas fa-key me-1"></i>Confirmer le nouveau mot de passe
						</label>
						<div class="input-group">
							<input type="password" class="form-control"
								   id="password_confirmation" name="password_confirmation" required>
							<button class="btn btn-outline-secondary" type="button" id="toggleConfirm">
								<i class="far fa-eye" id="iconConfirm"></i>
							</button>
						</div>
					</div>

					<div class="d-flex justify-content-between">
						<a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
							<i class="fas fa-arrow-left me-1"></i>Retour
						</a>
						<button type="submit" class="btn btn-warning">
							<i class="fas fa-save me-2"></i>Changer le mot de passe
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

@endsection

@push('scripts')
<script>
(function() {
	function bindToggle(btnId, inputId, iconId) {
		const btn = document.getElementById(btnId);
		const input = document.getElementById(inputId);
		const icon = document.getElementById(iconId);
		if (!btn || !input || !icon) return;
		btn.addEventListener('click', function() {
			const isPwd = input.getAttribute('type') === 'password';
			input.setAttribute('type', isPwd ? 'text' : 'password');
			icon.classList.toggle('fa-eye');
			icon.classList.toggle('fa-eye-slash');
		});
	}
	bindToggle('toggleCurrent', 'current_password', 'iconCurrent');
	bindToggle('toggleNew', 'password', 'iconNew');
	bindToggle('toggleConfirm', 'password_confirmation', 'iconConfirm');
})();
</script>
@endpush
