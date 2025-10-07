<div class="card-header">
    <ul class="nav nav-tabs card-header-tabs nav-fill" data-bs-toggle="tabs" role="tablist">
        <li class="nav-item" role="presentation">
            <a href="{{ route('user.ksa_compliance.pdpl.index') }}" class="nav-link {{ Route::is('user.ksa_compliance.pdpl.index') ? 'active' : '' }}"> الدليل الإرشادي (Guide)</a>
        </li>
        <li class="nav-item" role="presentation">
            <a href="{{ route('user.ksa_compliance.pdpl.evaluation_regulation') }}" class="nav-link {{ Route::is('user.ksa_compliance.pdpl.evaluation_regulation') ? 'active' : '' }}">أداة التقييم للائحة(Evaluation Tool for the Regulation)</a>
        </li>
        <li class="nav-item" role="presentation">
            <a href="{{ route('user.ksa_compliance.pdpl.system_evaluation') }}" class="nav-link {{ Route::is('user.ksa_compliance.pdpl.system_evaluation') ? 'active' : '' }}">أداة التقييم للنظام (System Evaluation Tool)</a>
        </li>
    </ul>
</div>