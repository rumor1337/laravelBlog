<x-layout>
    <x-slot:title>{{$category->name}}</x-slot:title>

    <article class="post-card">
        <p class="eyebrow">Kategorija</p>
        <h1>{{$category->name}}</h1>

        <div class="action-row action-row--post">
            <form action="/categories/{{$category->id}}/edit" method="GET">
                <button type="submit" class="button button--secondary">labot</button>
            </form>

            <form action="/categories/{{$category->id}}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="button button--danger">dzēst</button>
            </form>
        </div>
    </article>

</x-layout>
         