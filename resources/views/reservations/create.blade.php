<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">New Reservation</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            @if ($selectedChambre)
                <div class="mb-5 rounded-lg bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Selected room</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">Room {{ $selectedChambre->numero }} · {{ $selectedChambre->type }} · {{ number_format($selectedChambre->prix, 2) }} MAD/night</p>
                </div>
            @endif

            <form method="POST" action="{{ route('reservations.store') }}" class="space-y-6 rounded-lg bg-white p-6 shadow-sm">
                @csrf
                @php($isAdminView = false)
                @include('reservations._form')
                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('chambres.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Cancel</a>
                    <x-primary-button>Create reservation</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
