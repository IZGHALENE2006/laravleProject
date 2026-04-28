<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ $isAdminView ? __('Room Management') : __('Available Rooms') }}
            </h2>
            @if ($isAdminView)
                <a href="{{ route('admin.chambres.create') }}" class="inline-flex items-center rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">
                    Add Room
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route($isAdminView ? 'admin.chambres.index' : 'chambres.index') }}" class="grid gap-4 rounded-lg bg-white p-5 shadow-sm md:grid-cols-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700" for="type">Type</label>
                    <select id="type" name="type" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm">
                        <option value="">All</option>
                        @foreach ($types as $type)
                            <option value="{{ $type }}" @selected(($filters['type'] ?? '') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700" for="confort">Confort</label>
                    <select id="confort" name="confort" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm">
                        <option value="">All</option>
                        @foreach ($conforts as $confort)
                            <option value="{{ $confort }}" @selected(($filters['confort'] ?? '') === $confort)>{{ $confort }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700" for="prix_min">Min price</label>
                    <input id="prix_min" name="prix_min" type="number" min="0" step="0.01" value="{{ $filters['prix_min'] ?? '' }}" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700" for="prix_max">Max price</label>
                    <input id="prix_max" name="prix_max" type="number" min="0" step="0.01" value="{{ $filters['prix_max'] ?? '' }}" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700" for="date_debut">Arrival</label>
                    <input id="date_debut" name="date_debut" type="date" value="{{ $filters['date_debut'] ?? '' }}" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700" for="date_fin">Departure</label>
                    <input id="date_fin" name="date_fin" type="date" value="{{ $filters['date_fin'] ?? '' }}" class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm">
                </div>

                <div class="flex gap-3 md:col-span-6">
                    <button class="rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">Filter</button>
                    <a href="{{ route($isAdminView ? 'admin.chambres.index' : 'chambres.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Reset</a>
                </div>
            </form>

            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($chambres as $chambre)
                    <article class="overflow-hidden rounded-lg bg-white shadow-sm">
                        <div class="aspect-[4/3] bg-gray-200">
                            @if ($chambre->image)
                                <img src="{{ $chambre->image }}" alt="Room {{ $chambre->numero }}" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full items-center justify-center bg-gray-800 text-sm font-semibold uppercase tracking-wide text-white">
                                    Room {{ $chambre->numero }}
                                </div>
                            @endif
                        </div>
                        <div class="space-y-4 p-5">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">Room {{ $chambre->numero }}</h3>
                                    <p class="text-sm text-gray-500">{{ $chambre->type }} · {{ $chambre->confort }}</p>
                                </div>
                                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">{{ $chambre->statusLabel() }}</span>
                            </div>

                            <p class="line-clamp-3 text-sm text-gray-600">{{ $chambre->description ?: 'Comfortable family hotel room ready for your stay.' }}</p>

                            <div class="flex flex-wrap gap-2">
                                @foreach ($chambre->equipements_list as $item)
                                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">{{ $item }}</span>
                                @endforeach
                            </div>

                            <div class="flex items-center justify-between border-t pt-4">
                                <p class="text-lg font-bold text-gray-900">{{ number_format($chambre->prix, 2) }} MAD <span class="text-sm font-medium text-gray-500">/ night</span></p>
                                <div class="flex gap-2">
                                    <a href="{{ route($isAdminView ? 'admin.chambres.show' : 'chambres.show', $chambre) }}" class="rounded-md border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">View</a>
                                    @if ($isAdminView)
                                        <a href="{{ route('admin.chambres.edit', $chambre) }}" class="rounded-md bg-gray-900 px-3 py-2 text-sm font-semibold text-white hover:bg-gray-700">Edit</a>
                                    @else
                                        <a href="{{ route('reservations.create', ['chambre_id' => $chambre->id]) }}" class="rounded-md bg-gray-900 px-3 py-2 text-sm font-semibold text-white hover:bg-gray-700">Reserve</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-lg bg-white p-8 text-center text-gray-600 md:col-span-2 xl:col-span-3">
                        No rooms match the current filters.
                    </div>
                @endforelse
            </div>

            {{ $chambres->links() }}
        </div>
    </div>
</x-app-layout>
