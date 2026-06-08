<x-layout>
    <x-slot:title>Visi publicējumi</x-slot:title>

    <h1>Visi publicējumi</h1>

    <ul>
        @foreach ($posts as $post)
            <li><a href="/posts/{{ $post->id }}">{{ $post->title }}</a></li>
        @endforeach
    </ul>
</x-layout>
         