@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Edit Guest</h1>

<form method="POST" action="{{ route('guests.update', $guest->id) }}" 
      class="rounded-lg border border-gray-200 bg-white dark:border-blue-300 
             dark:bg-white/[0.03] md:p-6 shadow max-w-lg">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block mb-1 font-medium">Name</label>
        <input type="text" value="{{ $guest->name }}" class="border p-2 w-full rounded bg-gray-100" disabled>
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-medium">Money (USD)</label>
        <input type="number" name="money_usd" value="{{ $guest->money_usd }}" class="border p-2 w-full rounded" step="0.01">
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-medium">Money (KHR)</label>
        <input type="number" name="money_khr" value="{{ $guest->money_khr }}" class="border p-2 w-full rounded" step="100">
    </div>

    <div class="mb-4 flex items-center space-x-2">
        <input type="hidden" name="attended" value="0">
        <input type="checkbox" name="attended" value="1" {{ $guest->attended ? 'checked' : '' }} class="h-4 w-4">
        <label class="font-medium">Attended</label>
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-medium">Note</label>
        <textarea name="note" class="border p-2 w-full rounded">{{ $guest->note }}</textarea>
    </div>

    <button type="submit" 
            class="bg-blue-500 hover:bg-blue-600 transition text-white px-4 py-2 rounded-lg">
        💾 Update Guest
    </button>
</form>
@endsection
