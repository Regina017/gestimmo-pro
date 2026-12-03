@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2 class="text-danger mb-0">
            🔴 Loyers impayés
        </h2>

        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
            ← Retour au tableau de bord
        </a>

    </div>

    <div class="alert alert-danger">

        <h5 class="mb-2">
            Résumé des impayés
        </h5>

        <p class="mb-0">
            <strong>{{ count($listeImpayes) }}</strong>
            contrat(s) impayé(s) pour le mois en cours.
        </p>

    </div>

    <div class="card shadow">

        <div class="card-header bg-danger text-white">
            <strong>Liste détaillée des loyers impayés</strong>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-light">
                        <tr>
                            <th># Contrat</th>
                            <th>Locataire</th>
                            <th>Logement</th>
                            <th>Loyer</th>
                            <th>Date fin contrat</th>
                            <th>Statut</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($listeImpayes as $contrat)

                            <tr>

                                <td>#{{ $contrat->id }}</td>

                                <td>
                                    {{ $contrat->locataire->prenom ?? '' }}
                                    {{ $contrat->locataire->nom ?? '' }}
                                </td>

                                <td>
                                    {{ $contrat->logement->numero ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ number_format($contrat->loyer, 2, ',', ' ') }} $
                                </td>

                                <td>
                                    {{ $contrat->date_fin ? $contrat->date_fin->format('d/m/Y') : 'N/A' }}
                                </td>

                                <td>
                                    <span class="badge bg-danger">
                                        Aucun paiement reçu ce mois-ci
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="text-center">

                                    <div class="alert alert-success mb-0">

                                        ✅ Aucun impayé détecté

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection