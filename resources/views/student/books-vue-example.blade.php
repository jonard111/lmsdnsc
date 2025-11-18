@extends('layouts.app')

@section('title', 'Books - Vue.js Example')

@section('page-title', 'Books with Vue.js')

@section('sidebar-menu')
    <a href="{{ route('student.dashboard') }}" class="nav-link">
        <i class="fas fa-chart-bar me-2"></i><span>Dashboard</span>
    </a>
    <a href="{{ route('student.books') }}" class="nav-link active">
        <i class="fas fa-book-open me-2"></i><span>Books</span>
    </a>
@endsection

@section('content')
    <div id="app" v-cloak>
        <!-- Search Bar Component -->
        <search-bar 
            :books="{{ json_encode($books ?? []) }}"
            @search="handleSearch"
            @select="handleBookSelect"
        ></search-bar>

        <!-- Books Grid using Vue -->
        <div class="row">
            <div 
                v-for="book in filteredBooks" 
                :key="book.id"
                class="col-12 col-sm-6 col-md-4 col-lg-3"
            >
                <book-card 
                    :book="book"
                    @reserve="handleReserve"
                ></book-card>
            </div>
        </div>

        <!-- Empty State -->
        <div v-if="filteredBooks.length === 0" class="text-center py-5">
            <p class="text-muted">No books found.</p>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Pass data from Laravel to Vue
    document.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById('app')) {
            const appData = {
                books: @json($books ?? []),
                user: @json(Auth::user())
            };
            
            // Make data available to Vue components
            window.appData = appData;
        }
    });
</script>
@vite(['resources/js/app.js'])
@endpush


