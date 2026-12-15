<x-layout :title="$genre->name">
    <ul>
        @forelse ($genre->books as $book)
            <li>
                <a href="{{ route('books.show', $book) }}">
                    {{ $book->title }}
                </a>
            </li>
        @empty
            <li>Nessun libro associato a questo genere.</li>
        @endforelse
    </ul>

    <p><a href="{{ route('genres.index') }}">Torna ai generi</a></p>
</x-layout>