<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ $isAdminView ? __('Reservations Management') : __('My Reservations') }}
            </h2>
            @unless ($isAdminView)
                <a href="{{ route('reservations.create') }}" class="inline-flex items-center rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">New Reservation</a>
            @endunless
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Room</th>
                                @if ($isAdminView)
                                    <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Client</th>
                                @endif
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Dates</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-gray-500">Payment</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">Total</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-gray-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse ($reservations as $reservation)
                                <tr>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm font-medium text-gray-900">Room {{ $reservation->chambre->numero }}</td>
                                    @if ($isAdminView)
                                        <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-600">{{ $reservation->user->name }}</td>
                                    @endif
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-600">
                                        {{ $reservation->date_debut->format('M d, Y') }} to {{ $reservation->date_fin->format('M d, Y') }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm">
                                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">{{ $reservation->statusLabel() }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-sm text-gray-600">{{ $reservation->payment?->status ?? 'pending' }}</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-right text-sm font-semibold text-gray-900">{{ number_format($reservation->prix_total, 2) }} MAD</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-right text-sm">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route($isAdminView ? 'admin.reservations.show' : 'reservations.show', $reservation) }}" class="rounded-md border border-gray-300 px-3 py-2 font-semibold text-gray-700 hover:bg-gray-50">View</a>
                                            @if ($reservation->status !== 'cancelled')
                                                <a href="{{ route($isAdminView ? 'admin.reservations.edit' : 'reservations.edit', $reservation) }}" class="rounded-md border border-gray-300 px-3 py-2 font-semibold text-gray-700 hover:bg-gray-50">Edit</a>
                                                <form method="POST" action="{{ route($isAdminView ? 'admin.reservations.destroy' : 'reservations.destroy', $reservation) }}" onsubmit="return confirm('Cancel this reservation?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="rounded-md border border-red-300 px-3 py-2 font-semibold text-red-700 hover:bg-red-50">Cancel</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isAdminView ? 7 : 6 }}" class="px-4 py-8 text-center text-sm text-gray-600">No reservations yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-6">
                {{ $reservations->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
