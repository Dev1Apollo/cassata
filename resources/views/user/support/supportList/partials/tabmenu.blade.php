<div class="card-header">
    <ul class="nav nav-tabs card-header-tabs nav-fill" data-bs-toggle="tabs" role="tablist">
        <li class="nav-item" role="presentation">

            <a href="{{ route("user.support.supportlist") }}" class="nav-link {{ Route::is("user.support.supportlist") ? 'active' : '' }}">My Tickets</a>
        </li>
        <li class="nav-item" role="presentation">
            <a href="{{ route("user.support.supportuserticketlist") }}" class="nav-link {{ Route::is("user.support.supportuserticketlist") ? 'active' : '' }}">View Users Tickets</a>

        </li>
    </ul>
</div>