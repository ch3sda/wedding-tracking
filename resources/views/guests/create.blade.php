@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Add Guest</h1>

<form method="POST" action="{{ route('guests.store') }}" 
      class="rounded-lg border border-gray-200 bg-white dark:border-blue-300 
             dark:bg-white/[0.03] md:p-6 shadow max-w-lg">
    @csrf

    <div class="mb-4">
        <label class="block mb-1 font-medium">Name</label>
        <input type="text" name="name" class="border p-2 w-full rounded" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-medium">Money (USD)</label>
        <input type="number" name="money_usd" class="border p-2 w-full rounded" step="0.01">
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-medium">Money (KHR)</label>
        <input type="number" name="money_khr" class="border p-2 w-full rounded" step="100">
    </div>

    <div class="mb-4">
        <label class="block mb-1 font-medium">Note</label>
        <textarea name="note" class="border p-2 w-full rounded"></textarea>
    </div>

    <button type="submit" 
            class="bg-blue-500 hover:bg-blue-600 transition text-white px-4 py-2 rounded-lg">
        ➕ Add Guest
    </button>
</form>
@endsection
