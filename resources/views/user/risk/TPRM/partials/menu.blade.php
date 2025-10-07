<!-- steps-counter -->
<ul class="steps steps-cyan  my-4">
    <li class="step-item {{ Route::is('user.tprm.index') ? 'active' : '' }}">
        <a style="color: #909191;" href="{{ route('user.tprm.index') }}">
            <span class="step-circle">{{ $tpraCount['screening'] }}</span>
            <span class="step-value"> Screening</span>
        </a>

    </li>
    <li class="step-item {{ Route::is('user.tprm.diligence') ? 'active' : '' }}">
        <a style="color: #909191;" href="{{ route('user.tprm.diligence') }}">
            <span class="step-circle">{{ $tpraCount['diligence'] }}</span>
            <span class="step-value">Diligence</span>
        </a>

    </li>
    <li class="step-item {{ Route::is('user.tprm.decision') ? 'active' : '' }}">
        <a style="color: #909191;" href="{{ route('user.tprm.decision') }}">
            <span class="step-circle">{{ $tpraCount['decision'] }}</span>
            <span class="step-value">Decision</span>
        </a>
    </li>
    <!-- <li class="step-item"><a style="color: #909191;" href="#">Monitoring</a></li> -->
    <li class="step-item {{ Route::is('user.tprm.monitoring') ? 'active' : '' }}">
        <a style="color: #909191;" href="{{ route('user.tprm.monitoring') }}">
            <span class="step-circle">{{ $tpraCount['monitoring'] }}</span>
            <span class="step-value">Monitoring</span>
        </a>
    </li>
</ul>