<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Comprar Documento') }}
        </h2>
    </x-slot>

    @livewire('comprar-documento', ['documentoId' => $documentoId])
</x-app-layout>
