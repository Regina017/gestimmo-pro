@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4 text-danger">
        🔴 Loyers impayés
    </h2>

    <div class="alert alert-danger">

        <h5 class="mb-2">
            Résumé
        </h5>

        <strong>
            {{ count($listeImpayes) }}
        </strong>

        contrat(s) impayé(s) ce mois-ci.

    </div>

    <div class="card shadow">

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead>

                    <tr>
                        <th>Contrat</th>
                        <th>Locataire</th>
                        <th>Logement</th>
                        <th>Loyer</th>
                        <th>Raison</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($listeImpayes as $contrat)

                        <tr>

                            <td>
                                #{{ $contrat->id }}
                            </td>

                            <td>
                                {{ $contrat->locataire->nom ?? '' }}
                                {{ $contrat->locataire->prenom ?? '' }}
                            </td>

                            <td>
                                {{ $contrat->logement->numero ?? '' }}
                            </td>

                            <td>
                                {{ number_format($contrat->loyer,2,',',' ') }} $
                            </td>

                            <td>
                                🔴 Aucun paiement reçu pour le mois en cours
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="text-center">

                                ✅ Aucun impayé

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection