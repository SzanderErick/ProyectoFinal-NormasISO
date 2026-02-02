<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Control de Accesos') }}
        </h2>
    </x-slot>

    @livewire('admin.gestion-accesos')
</x-app-layout>
