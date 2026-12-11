@if($bolsa->any())
    <div class="alert alert-danger border-0 py-2 small">
        @foreach($bolsa->all() as $error)
            <div><i class="fa-solid fa-circle-exclamation me-1"></i> {{ $error }}</div>
        @endforeach
    </div>
@endif
