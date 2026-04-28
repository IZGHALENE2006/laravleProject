<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Reservation #{{ $reservation->id }}</h2>
            @if ($reservation->status !== 'cancelled')
                <a href="{{ route($isAdminView ? 'admin.reservations.edit' : 'reservations.edit', $reservation) }}" class="inline-flex items-center rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-700">Edit</a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 sm:px-6 lg:grid-cols-3 lg:px-8">
            <section class="rounded-lg bg-white p-6 shadow-sm lg:col-span-2">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Room</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">Room {{ $reservation->chambre->numero }} · {{ $reservation->chambre->type }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Client</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $reservation->user->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Arrival</p>
                        <p class="mt-1 text-gray-900">{{ $reservation->date_debut->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Departure</p>
                        <p class="mt-1 text-gray-900">{{ $reservation->date_fin->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Guests</p>
                        <p class="mt-1 text-gray-900">{{ $reservation->nombre_personnes }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Status</p>
                        <p class="mt-1 text-gray-900">{{ $reservation->statusLabel() }}</p>
                    </div>
                </div>

                <div class="mt-6 border-t pt-6">
                    <p class="text-sm font-medium text-gray-500">Total price</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900">{{ number_format($reservation->prix_total, 2) }} MAD</p>
                </div>
            </section>

            <aside class="rounded-lg bg-white p-6 shadow-sm">
                <h3 class="text-lg font-semibold text-gray-900">Payment</h3>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Status</dt>
                        <dd class="font-semibold text-gray-900">{{ $reservation->payment?->status ?? 'pending' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Method</dt>
                        <dd class="font-semibold text-gray-900">{{ $reservation->payment?->method ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Transaction</dt>
                        <dd class="font-semibold text-gray-900">{{ $reservation->payment?->transaction_id ?? '-' }}</dd>
                    </div>
                </dl>

                @if (($reservation->payment?->status ?? 'pending') !== 'paid' && $reservation->status !== 'cancelled')
                    <form method="POST" action="{{ route($isAdminView ? 'admin.payments.store' : 'payments.store', $reservation) }}" class="mt-6 space-y-4">
                        @csrf
                        <div>
                            <x-input-label for="method" value="Payment method" />
                            <select id="method" name="method" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                <option value="stripe">Stripe</option>
                                <option value="paypal">PayPal</option>
                                <option value="cash">Cash</option>
                            </select>
                        </div>
                        <button class="w-full rounded-md bg-gray-900 px-4 py-3 text-sm font-semibold text-white hover:bg-gray-700">Simulate payment</button>
                    </form>
                @endif

                @if ($reservation->status !== 'cancelled')
                    <form method="POST" action="{{ route($isAdminView ? 'admin.reservations.destroy' : 'reservations.destroy', $reservation) }}" class="mt-4" onsubmit="return confirm('Cancel this reservation?')">
                        @csrf
                        @method('DELETE')
                        <button class="w-full rounded-md border border-red-300 px-4 py-3 text-sm font-semibold text-red-700 hover:bg-red-50">Cancel reservation</button>
                    </form>
                @endif
            </aside>
        </div>
    </div>
</x-app-layout>
