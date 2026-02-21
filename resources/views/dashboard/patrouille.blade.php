@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Patrouilles</h1>
    <p>Visualisez les trajets et statuts des patrouilles sur la carte.</p>

    <div id="map" style="height: 400px; width: 100%; margin-bottom: 2rem;"></div>

    @if(empty($patrouilles) || count($patrouilles) === 0)
        <div class="alert alert-info">Aucune patrouille enregistrée pour le moment.</div>
    @else
        <ul>
            @foreach($patrouilles as $patrouille)
                <li>{{ $patrouille->nom ?? 'Patrouille' }}</li>
            @endforeach
        </ul>
    @endif
</div>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var map = L.map('map').setView([5.348, -4.027], 7); // Centre Côte d'Ivoire
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '© OpenStreetMap'
        }).addTo(map);
        // Exemple de marker (à remplacer par les trajets réels)
        // L.marker([5.348, -4.027]).addTo(map).bindPopup('Patrouille exemple');
    });
</script>
@endpush
@endsection
// Fichier supprimé
