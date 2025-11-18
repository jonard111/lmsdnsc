{{-- Vue.js App Container --}}
<div id="app" v-cloak>
    @yield('vue-content')
</div>

@push('scripts')
<script>
    // Vue app data can be passed from Laravel
    window.appData = @json([
        'user' => Auth::user(),
        'csrfToken' => csrf_token(),
    ]);
</script>
@endpush


