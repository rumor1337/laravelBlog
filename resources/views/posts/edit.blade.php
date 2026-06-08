<x-layout>
    <x-slot:title>Rediģēt publicējumu</x-slot:title>

    <section class="form-card">
        <div class="section-header">
            <h1>Rediģēt publicējumu</h1>
            <p>Pielāgo virsrakstu, saturu vai kategoriju.</p>
        </div>

        <form action="/posts/{{$post->id}}" method="POST" class="form-stack">
            @csrf
            @method('PUT')
            <div class="field">
                <label for="title">Virsraksts</label>
                <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" required>
            </div>
            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror
            <div class="field">
                <label for="content">Saturs</label>
                <textarea id="content" name="content" required>{{ old('content', $post->content) }}</textarea>
            </div>
            @error('content')
                <p class="error">{{ $message }}</p>
            @enderror
            <div class="field">
                <label for="category_id">Kategorija</label>
                <select id="category_id" name="category_id" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            @error('category_id')
                <p class="error">{{ $message }}</p>
            @enderror

            <div class="form-actions">
                <button type="submit" class="button button--primary">Saglabāt</button>
            </div>
        </form>
    </section>
</x-layout>
         