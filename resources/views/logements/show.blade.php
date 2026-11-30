@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card shadow">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                Détails logement
            </h5>

            <a href="{{ route('logements.index') }}"
               class="btn btn-secondary">

                ← Retour

            </a>

        </div>

        <div class="card-body">

            <p>
                <strong>Numéro :</strong>
                {{ $logement->numero }}
            </p>

            <p>
                <strong>Type :</strong>
                {{ $logement->type }}
            </p>

            <p>
                <strong>Loyer :</strong>
                {{ number_format($logement->loyer, 2, ',', ' ') }} $
            </p>

            <p>
                <strong>Statut :</strong>

                @if($logement->statut === 'Occupé')

                    <span class="badge bg-success">
                        Occupé
                    </span>

                @else

                    <span class="badge bg-warning text-dark">
                        Vacant
                    </span>

                @endif

            </p>

        </div>

    </div>

</div>

@endsection