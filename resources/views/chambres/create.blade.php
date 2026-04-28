<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Create Room</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('admin.chambres.store') }}" class="space-y-6 rounded-lg bg-white p-6 shadow-sm">
                @csrf
                @include('chambres._form')
                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('admin.chambres.index') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Cancel</a>
                    <x-primary-button>Create room</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
