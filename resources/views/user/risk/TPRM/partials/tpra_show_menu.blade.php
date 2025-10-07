<ul class="steps steps-cyan steps-counter my-4">
    <li class="step-item {{ !empty($data) && ($data['is_Screening_Done'] == 0 && $data['is_diligence_done'] == 0 ) ? 'active' : '' }}">Screening</li>
    <li class="step-item {{ !empty($data) && ($data['is_Screening_Done'] == 1 && $data['is_diligence_done'] == 0) ? 'active' : '' }}">Diligence</li>
    <li class="step-item {{ !empty($data) && ($data['is_Screening_Done'] == 1 && $data['is_diligence_done'] == 1) ? 'active' : '' }}">Decision</li>
    <li class="step-item {{ !empty($data) && ($data['vendor']['vendor_status'] == 'Approved') ? 'active' : '' }}"><a style="color: #909191;" href="#">Monitoring</a></li>
    <!--<li class="step-item {{ Route::is('user.tprm.monitoring') ? 'active' : '' }}"><a style="color: #909191;" href="{{ route('user.tprm.monitoring') }}">Monitoring</a></li>-->
</ul>