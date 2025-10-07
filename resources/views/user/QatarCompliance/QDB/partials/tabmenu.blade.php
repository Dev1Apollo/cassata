<div class="card-header">
    <ul class="nav nav-tabs card-header-tabs nav-fill" data-bs-toggle="tabs" role="tablist">
        <li class="nav-item" role="presentation">
            <a href="{{ route('user.qatar_compliance.qdb.index') }}"
                class="nav-link {{ Route::is('user.qatar_compliance.qdb.index') ? 'active' : '' }}">Introduction
            </a>
        </li>
        <!-- <li class="nav-item" role="presentation">
            <a href="{{ route('user.indian_compliance.sebiCs.basic') }}" class="nav-link {{ Route::is('user.indian_compliance.sebiCs.basic') ? 'active' : '' }}">Basic</a>
        </li> -->
        <li class="nav-item" role="presentation">
            <a href="{{ route('user.qatar_compliance.qdb.FundamentalSecurityRequirement') }}"
                class="nav-link {{ Route::is('user.qatar_compliance.qdb.FundamentalSecurityRequirement') ? 'active' : '' }}">Fundamental
                Security Requirement</a>
        </li>
    </ul>
</div>