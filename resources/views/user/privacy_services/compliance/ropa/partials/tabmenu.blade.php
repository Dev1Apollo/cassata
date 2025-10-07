<div class="card-header">
    <ul class="nav nav-tabs card-header-tabs nav-fill" data-bs-toggle="tabs" role="tablist">
        <li class="nav-item" role="presentation">
            <a href="{{ route('user.privacy_services.compliance.ropa') }}"
                class="nav-link {{ Route::is('user.privacy_services.compliance.ropa') ? 'active' : '' }}">ROPA
                list</a>
        </li>
        <li class="nav-item" role="presentation">
            <a href="{{ route('user.privacy_services.compliance.ropa_processing') }}"
                class="nav-link {{ Route::is('user.privacy_services.compliance.ropa_processing') ? 'active' : '' }}">Processing
                list</a>
        </li>
        <li class="nav-item" role="presentation">
            <a href="{{ route('user.privacy_services.compliance.ropa_template') }}"
                class="nav-link {{ Route::is('user.privacy_services.compliance.ropa_template') ? 'active' : '' }}">Template
                of a
                record of processing form</a>
        </li>
        <!-- <li class="nav-item" role="presentation">
            <a href="{{ route('user.indian_compliance.sebiCs.general') }}"
                class="nav-link {{ Route::is('user.indian_compliance.sebiCs.general') ? 'active' : '' }}">Example of a
                completed record of processing form</a>
        </li> -->
    </ul>
</div>