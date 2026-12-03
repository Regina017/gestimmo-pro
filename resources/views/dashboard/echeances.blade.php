@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4 text-warning">
        ⏳ Contrats à échéance
    </h2>

    <div class="alert alert-warning">

        <h5 class="mb-2">
            Résumé
        </h5>

        <strong>
            {{ count($listeEcheances) }}
        </strong>

        contrat(s) arrivent à échéance prochainement.

    </div>

    <div class="card shadow">

        <div class="card-body">

            <table class="table table-bordered table-striped">

                <thead>

                    <tr>
                        <th>Contrat</th>
                        <th>Locataire</th>
                        <th>Logement</th>
                        <th>Date fin</th>
                        <th>Jours restants</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse($listeEcheances as $contrat)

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
                                {{ \Carbon\Carbon::parse($contrat->date_fin)->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ now()->diffInDays($contrat->date_fin) }}
                                jour(s)
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="text-center">

                                ✅ Aucune échéance proche

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection