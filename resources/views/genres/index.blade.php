<x-layout title="Generi">
    <table>
        <thead>
            <tr>
                <th>Genere</th>
                <th>Numero libri</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($genres as $genre)
            <tr>
                <td>
                    <a href="{{ route('genres.show', $genre) }}">
                        {{ $genre->name }}
                    </a>
                </td>
                <td>{{ $genre->books_count }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="2">Nessun genere trovato.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</x-layout>