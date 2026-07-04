<div class="card card-vintage p-3 h-100">
    <h2 class="h5">{{ $title }}</h2>
    <ul class="list-group list-group-flush">
        @forelse($items as $item)<li class="list-group-item bg-transparent">{{ $item }}</li>@empty<li class="list-group-item bg-transparent text-muted">No records yet.</li>@endforelse
    </ul>
</div>
