<!-- steps-counter -->
<ul class="steps steps-cyan  my-4">
    <li class="step-item {{ Route::is('user.threat.profile') ? 'active' : '' }}">
        <a style="color: #909191;" href="{{ route('user.threat.profile',['year' => $year]) }}">
            <span class="step-circle">1</span>
            <span class="step-value"> Threat Profile</span>
        </a>

    </li>
    <li class="step-item {{ Route::is('user.bia.index') ? 'active' : '' }}">
        <a style="color: #909191;" href="{{ route('user.bia.index',['year' => $year]) }}">
            <span class="step-circle">2</span>
            <span class="step-value">BIA</span>
        </a>

    </li>
    <li class="step-item {{ Route::is('user.threat.defination') ? 'active' : '' }}">
        <a style="color: #909191;" href="{{ route('user.threat.defination',['year' => $year]) }}">
            <span class="step-circle">3</span>
            <span class="step-value">Threat Definition</span>
        </a>
    </li>
    <!-- <li class="step-item"><a style="color: #909191;" href="#">Monitoring</a></li> -->
    <li class="step-item {{ Route::is('user.risk.register') ? 'active' : '' }}">
        <a style="color: #909191;" href="{{ route('user.risk.register',['year' => $year]) }}">
            <span class="step-circle">4</span>
            <span class="step-value">Risk Register</span>
        </a>
    </li>
</ul>