@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4 text-success">
        ✅ Paiements reçus
    </h2>

    <div class="alert alert-success">

        <h5 class="mb-2">
            Résumé
        </h5>

        <strong>
            {{ count($listePayes) }}
        </strong>

        paiement(s) reçu(s).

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
                        <th>Statut</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($listePayes as $contrat)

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
                                ✅ Paiement reçu
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="text-center">

                                Aucun paiement trouvé

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection