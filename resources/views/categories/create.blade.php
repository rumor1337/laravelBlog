<x-layout>
    <x-slot:title>Izveidot jaunu kategoriju</x-slot:title>

    <section class="form-card">
        <div class="section-header">
            <h1>Izveidot jaunu kategoriju</h1>
            <p>Pievieno jaunu kategoriju publicējumiem.</p>
        </div>

        <form action="/categories" method="POST" class="form-stack">
            @csrf
            <div class="field">
                <label for="name">Nosaukums</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            </div>
            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror

            <div class="form-actions">
                <button type="submit" class="button button--primary">Izveidot</button>
            </div>
        </form>
    </section>
</x-layout>
         