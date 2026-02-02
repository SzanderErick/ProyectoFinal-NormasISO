<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Verificar Pagos') }}
        </h2>
    </x-slot>

    @livewire('admin.verificar-pagos')
</x-app-layout>
