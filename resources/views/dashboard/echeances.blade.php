@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-warning">

        <h4>⏳ Contrats à échéance</h4>

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>

                <tr>
                    <th>Locataire</th>
                    <th>Logement</th>
                    <th>Date fin</th>
                </tr>

            </thead>

            <tbody>

                @forelse($listeEcheances as $contrat)

                    <tr>

                        <td>{{ $contrat->locataire->nom ?? 'N/A' }}</td>

                        <td>{{ $contrat->logement->numero ?? 'N/A' }}</td>

                        <td>{{ $contrat->date_fin->format('d/m/Y') }}</td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="3" class="text-center">
                            Aucune échéance
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection