<x-layout>
    <x-slot:title>Visas kategorijas</x-slot:title>

    <h1>Visas kategorijas</h1>

    <ul>
        @foreach ($categories as $category)
            <li><a href="/categories/{{ $category->id }}">{{ $category->name }}</a></li>
        @endforeach
    </ul>
</x-layout>
         