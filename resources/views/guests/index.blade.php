@extends('layouts.app')

@section('content')
<h1 class="text-3xl font-bold mb-6">Guests</h1>

<div class="flex md:justify-between gap-4 md:gap-0 mb-4">
    <input type="text" id="search" placeholder="🔍 Search guest..." 
           class="border p-2 rounded-lg" value="{{ $search ?? '' }}">
    <a href="{{ route('guests.create') }}" 
       class="bg-green-500 hover:bg-green-600 transition text-white px-4 py-2 rounded-lg">
       ➕ Add New
    </a>
</div>

<div id="guest-table">
    @include('guests.table', ['guests' => $guests, 'showActions' => true])
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
$(document).ready(function() {

    function loadGuests(url = null) {
        let query = $('#search').val();
        $.ajax({
            url: url || "{{ route('guests.index') }}",
            type: 'GET',
            data: { search: query },
            success: function(data) {
                $('#guest-table').html(data);
            }
        });
    }

    // Live search
    $('#search').on('input', function() {
        loadGuests();
    });

    // Pagination click (delegated)
    $(document).on('click', '#guest-table .pagination a', function(e) {
        e.preventDefault();
        let url = $(this).attr('href');
        if (url) loadGuests(url);
    });

});
</script>
@endsection
