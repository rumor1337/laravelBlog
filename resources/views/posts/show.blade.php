<x-layout>
    <x-slot:title>{{$post->title}}</x-slot:title>

    <article class="post-card">
        <p class="eyebrow">{{ $post->category->name }}</p>
        <h1>{{$post->title}}</h1>
        <p class="post-body">{{$post->content}}</p>

        <div class="action-row action-row--post">
            <form action="/posts/{{$post->id}}/edit" method="GET">
                <button type="submit" class="button button--secondary">labot</button>
            </form>

            <form action="/posts/{{$post->id}}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="button button--danger">dzēst</button>
            </form>
        </div>
    </article>

    <section class="comments-card">
        <div class="section-header">
            <h2>Komentāri</h2>
            <p>Pievieno jaunu komentāru vai pārvaldi esošos.</p>
        </div>

        <form action="/posts/{{ $post->id }}/comments" method="POST" class="comment-form">
            @csrf
            <div class="field">
                <label for="author">Autors:</label>
                <input type="text" id="author" name="author" value="{{ old('author') }}" required>
            </div>
            @error('author')
                <p class="error">{{ $message }}</p>
            @enderror
            <div class="field">
                <label for="content">Komentārs:</label>
                <textarea id="content" name="content" required>{{ old('content') }}</textarea>
            </div>
            @error('content')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit" class="button button--primary">Pievienot komentāru</button>
        </form>

        <ul class="comment-list">
            @forelse ($post->comments as $comment)
                <li class="comment-item">
                    <div>
                        <strong>{{ $comment->author }}</strong>
                        <p>{{ $comment->content }}</p>
                    </div>

                    <div class="action-row">
                        <form action="/comments/{{ $comment->id }}/edit" method="GET">
                            <button type="submit" class="button button--secondary">labot</button>
                        </form>

                        <form action="/comments/{{ $comment->id }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="button button--danger">dzēst</button>
                        </form>
                    </div>
                </li>
            @empty
                <li class="comment-empty">Nav komentāru.</li>
            @endforelse
        </ul>
    </section>

</x-layout>
         