@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-danger text-white">

        <h4>🔴 Liste des impayés</h4>

    </div>

    <div class="card-body">

        <table class="table table-bordered">

            <thead>

                <tr>
                    <th>Locataire</th>
                    <th>Logement</th>
                    <th>Loyer</th>
                </tr>

            </thead>

            <tbody>

                @forelse($listeImpayes as $contrat)

                    <tr>

                        <td>{{ $contrat->locataire->nom ?? 'N/A' }}</td>

                        <td>{{ $contrat->logement->numero ?? 'N/A' }}</td>

                        <td>{{ number_format($contrat->loyer,2,',',' ') }} $</td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="3" class="text-center">
                            Aucun impayé
                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection