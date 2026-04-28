<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Room {{ $chambre->numero }}</h2>
            @if ($isAdminView)
                <a href="{{ route('admin.chambres.edit', $chambre) }}" class="inline-flex items-center rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">Edit Room</a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
            <section class="overflow-hidden rounded-lg bg-white shadow-sm lg:col-span-2">
                <div class="aspect-[16/9] bg-gray-200">
                    @if ($chambre->image)
                        <img src="{{ $chambre->image }}" alt="Room {{ $chambre->numero }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center bg-gray-800 text-white">Room {{ $chambre->numero }}</div>
                    @endif
                </div>
                <div class="space-y-5 p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-medium text-gray-500">{{ $chambre->type }} · {{ $chambre->confort }}</p>
                            <h3 class="text-2xl font-bold text-gray-900">{{ number_format($chambre->prix, 2) }} MAD / night</h3>
                        </div>
                        <span class="rounded-full bg-gray-100 px-3 py-1 text-sm font-semibold text-gray-700">{{ $chambre->statusLabel() }}</span>
                    </div>

                    <p class="text-gray-700">{{ $chambre->description ?: 'This room is ready for online reservation.' }}</p>

                    <div class="flex flex-wrap gap-2">
                        @foreach ($chambre->equipements_list as $item)
                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">{{ $item }}</span>
                        @endforeach
                    </div>
                </div>
            </section>

            <aside class="rounded-lg bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-gray-900">Check availability</h3>
                <form method="GET" action="{{ route($isAdminView ? 'admin.chambres.show' : 'chambres.show', $chambre) }}" class="mt-4 space-y-4">
                    <div>
                        <x-input-label for="date_debut" value="Arrival" />
                        <x-text-input id="date_debut" name="date_debut" type="date" class="mt-1 block w-full" :value="$filters['date_debut'] ?? ''" />
                    </div>
                    <div>
                        <x-input-label for="date_fin" value="Departure" />
                        <x-text-input id="date_fin" name="date_fin" type="date" class="mt-1 block w-full" :value="$filters['date_fin'] ?? ''" />
                    </div>
                    <x-primary-button>Check</x-primary-button>
                </form>

                @if (! is_null($isAvailableForDates))
                    <div class="mt-5 rounded-md {{ $isAvailableForDates ? 'bg-emerald-50 text-emerald-800' : 'bg-red-50 text-red-800' }} px-4 py-3 text-sm">
                        {{ $isAvailableForDates ? 'This room is available for those dates.' : 'This room is not available for those dates.' }}
                    </div>
                @endif

                @if (! $isAdminView)
                    <a href="{{ route('reservations.create', ['chambre_id' => $chambre->id]) }}" class="mt-5 block rounded-md bg-gray-900 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-gray-700">Reserve this room</a>
                @endif
            </aside>
        </div>
    </div>
</x-app-layout>
