<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ver Documento') }}
        </h2>
    </x-slot>

    @livewire('ver-documento', ['documentoId' => $documentoId])
</x-app-layout>
