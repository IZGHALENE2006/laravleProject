<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Admin Dashboard</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Total rooms</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $totalRooms }}</p>
                </div>
                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Available rooms</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $availableRooms }}</p>
                </div>
                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Total reservations</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $totalReservations }}</p>
                </div>
                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Confirmed reservations</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $confirmedReservations }}</p>
                </div>
                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Cancelled reservations</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ $cancelledReservations }}</p>
                </div>
                <div class="rounded-lg bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Total revenue</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900">{{ number_format($totalRevenue, 2) }} MAD</p>
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <a href="{{ route('admin.chambres.index') }}" class="rounded-lg bg-white p-6 shadow-sm hover:bg-gray-50">
                    <p class="text-lg font-semibold text-gray-900">Manage rooms</p>
                    <p class="mt-2 text-sm text-gray-600">Create, update, delete, and review all hotel rooms.</p>
                </a>
                <a href="{{ route('admin.reservations.index') }}" class="rounded-lg bg-white p-6 shadow-sm hover:bg-gray-50">
                    <p class="text-lg font-semibold text-gray-900">Manage reservations</p>
                    <p class="mt-2 text-sm text-gray-600">Review bookings, confirm reservations, and cancel when needed.</p>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
