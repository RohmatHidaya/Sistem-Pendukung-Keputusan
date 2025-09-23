<x-app>
    <x-slot name="heading">
        Kriteria
    </x-slot>

    <div class="py-12">
        ini adalah kriteria
    </div>

    @foreach ($kriterias as $kriteria)
        {{ $kriteria->nama }}
        {{ $kriteria->bobot }}
        {{ $kriteria->sifat }}
    @endforeach

</x-app>
