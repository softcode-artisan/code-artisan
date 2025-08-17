@if (session('success'))
<div class="alert alert-success bg-success text-light border-0 alert-dismissible fade show" role="alert">
    <span class="text-white">{{ session('success') }}</span>
    <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">×</button>
</div>
@endif

@if (session('error'))
<div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
    <span class="text-white">{{ session('error') }}</span>
    {{-- <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">×</button> --}}
    <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">×</button>
</div>
@endif

@if (session('info'))
<div class="alert alert-info bg-info text-light border-0 alert-dismissible fade show" role="alert">
    <span class="text-white">{{ session('info') }}</span>
    <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">×</button>
</div>
@endif

@if (session('message'))
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <span class="text-white">{{ session('message') }}</span>
    <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">×</button>
</div>
@endif
