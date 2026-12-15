<x-layout :title="'Modifica: ' . $book->title">
    <div class="form-top-bar">
        <a href="{{ route('books.show', $book) }}" class="back-link">&larr; Torna al libro</a>
    </div>

    <div class="book-form-card">
        <form method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')   {{-- i form conoscono solo GET e POST: aggiunge il campo nascosto _method=PUT --}}

            @include('books._form', ['book' => $book])

            <div class="form-actions">
                <button type="submit">Aggiorna</button>
                <a href="{{ route('books.show', $book) }}" class="btn-cancel">Annulla</a>
            </div>
        </form>
    </div>
</x-layout>