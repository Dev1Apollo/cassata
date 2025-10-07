<div class="card-header">
    <ul class="nav nav-tabs card-header-tabs nav-fill" data-bs-toggle="tabs" role="tablist">
        <li class="nav-item" role="presentation">
            <a href="{{ route('user.indian_compliance.sebiCs.index') }}" class="nav-link {{ Route::is('user.indian_compliance.sebiCs.index') ? 'active' : '' }}">SEBI CS Framework</a>
        </li>
        <li class="nav-item" role="presentation">
            <a href="{{ route('user.indian_compliance.sebiCs.basic') }}" class="nav-link {{ Route::is('user.indian_compliance.sebiCs.basic') ? 'active' : '' }}">Basic</a>
        </li>
        <li class="nav-item" role="presentation">
            <a href="{{ route('user.indian_compliance.sebiCs.general') }}" class="nav-link {{ Route::is('user.indian_compliance.sebiCs.general') ? 'active' : '' }}">General</a>
        </li>
        <li class="nav-item" role="presentation">
            <a href="{{ route('user.indian_compliance.sebiCs.standard') }}" class="nav-link {{ Route::is('user.indian_compliance.sebiCs.standard') ? 'active' : '' }}">Part I - Standards</a>
        </li>
        <li class="nav-item" role="presentation">
            <a href="{{ route('user.indian_compliance.sebiCs.guideline') }}" class="nav-link {{ Route::is('user.indian_compliance.sebiCs.guideline') ? 'active' : '' }}">Part II - Guidelines</a>
        </li>
        <li class="nav-item" role="presentation">
            <a href="{{ route('user.indian_compliance.sebiCs.compliance_formats') }}" class="nav-link {{ Route::is('user.indian_compliance.sebiCs.compliance_formats') ? 'active' : '' }}">Part III - Formats</a>
        </li>
        <li class="nav-item" role="presentation">
            <a href="{{ route('user.indian_compliance.sebiCs.annexures') }}" class="nav-link {{ Route::is('user.indian_compliance.sebiCs.annexures') ? 'active' : '' }}">Part IV Annexures</a>
        </li>
    </ul>
</div>