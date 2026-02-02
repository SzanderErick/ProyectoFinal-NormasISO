<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Catálogo de Documentos') }}
        </h2>
    </x-slot>

    @livewire('catalogo-documentos')
</x-app-layout>
