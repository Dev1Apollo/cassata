<div class="card-header">
    <ul class="nav nav-tabs card-header-tabs nav-fill" data-bs-toggle="tabs" role="tablist">
        @php
        $isoType = null;
        if (Route::is('user.iso27001.mrr.*')) {
        $isoType = 'iso27001';
        } elseif (Route::is('user.iso22301.mrr.*')) {
        $isoType = 'iso22301';
        } elseif (Route::is('user.iso27701.mrr.*')) {
        $isoType = 'iso27701';
        }
        @endphp
        @php
        $id = $id ?? null; // Ensure $id is always defined
        @endphp
        <li class="nav-item" role="presentation">
            @if(!$id)
            <a href="{{ route("user.$isoType.mrr.create") }}" class="nav-link {{ Route::is("user.$isoType.mrr.create") ? 'active' : '' }}">Management Review Meeting</a>
            @else
            <a href="#" class="nav-link {{ Route::is("user.$isoType.mrr.create") ? 'active' : '' }}">Management Review Meeting</a>
            @endif
        </li>
        <li class="nav-item" role="presentation">

            @if(!$id)
            <a href="{{ route("user.$isoType.mrr.circular_create") }}" class="nav-link {{ Route::is("user.$isoType.mrr.circular_create") ? 'active' : '' }}">Management Circular</a>
            @else
            <a href="{{ route("user.$isoType.mrr.circular_edit" ,$id ?? '') }}" class="nav-link {{ Route::is("user.$isoType.mrr.circular_edit") ? 'active' : '' }}">Management Circular</a>
            @endif
        </li>
    </ul>
</div>