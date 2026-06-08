<x-layout>
    <x-slot:title>Rediģēt kategoriju</x-slot:title>

    <h1>Rediģēt kategoriju</h1>

    <form action="/categories/{{$category->id}}" method="POST">
        @csrf
        @method('PUT')
        <div>
            <label for="name">nosaukums:</label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required>
        </div>
        @error('name')
            <p class="error">{{ $message }}</p>
        @enderror
        
        <div class="form-actions">
            <button type="submit" class="button button--primary">Publicēt</button>
        </div>
    </form>
</x-layout>
         