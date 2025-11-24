<div class="filament-box p-4 mb-6">
    <h2 class="text-lg font-bold mb-2">Top 3 des plus grandes entrées</h2>
    <table class="min-w-full text-sm">
        <thead>
            <tr>
                <th class="text-left">Nom</th>
                <th class="text-left">Quantité</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($entrees as $entree)
                <tr>
                    <td>{{ $entree->nom }}</td>
                    <td>{{ $entree->quantite }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
