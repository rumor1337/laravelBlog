<x-layout>
	<x-slot:title>Rediģēt komentāru</x-slot:title>

	<h1>Rediģēt komentāru</h1>

	<form action="/comments/{{ $comment->id }}" method="POST">
		@csrf
		@method('PUT')
		<div>
			<label for="author">Autors:</label>
			<input type="text" id="author" name="author" value="{{ old('author', $comment->author) }}" required>
		</div>
		@error('author')
			<p class="error">{{ $message }}</p>
		@enderror
		<div>
			<label for="content">Komentārs:</label>
			<textarea id="content" name="content" required>{{ old('content', $comment->content) }}</textarea>
		</div>
		@error('content')
			<p class="error">{{ $message }}</p>
		@enderror

		<button type="submit">Saglabāt</button>
	</form>
</x-layout>
