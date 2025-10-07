<div class="page-header d-print-none">
    <div class="container-fluid">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{ __('Add Business Impact Analysis (BIA)'." (".$year.")") }}
                </h2>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-fluid">

        <form id="vaptForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
            @csrf
            @if(isset($assets['id']))
            @method('PUT')
            @endif
            <input type="hidden" name="finding_id" value="{{ $finding['id'] ?? '' }}" />
            <input type="hidden" name="id" value="{{ $vaptBia['id'] ?? '' }}" />
            <input type="hidden" name="year" value="{{ $year ?? '' }}" />
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Finding ID</label>
                                    <input type="text" name="vapt_finding_ID" value="{{ $finding['finding_ID'] ?? '' }}" class="form-control" readonly>
                                </div>
                                <?php
                                $vulnerability_name = "";
                                foreach ($finding['details'] as $details) {
                                    $vulnerability_name .= $details['vulnerability_name'] . ",";
                                }
                                $vulnerability_name = rtrim($vulnerability_name, ",");
                                ?>
                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Vulnerability Name</label>
                                    <input type="text" name="vulnerability_name" value="{{ $vulnerability_name ?? '' }}" class="form-control" placeholder="{{ __('Name or title of the identified vulnerability.') }}" readonly>
                                </div>

                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Asset Affected</label>
                                    <textarea type="text" maxlength="255" readonly rows="3" name="asset_affected" class="form-control" placeholder="{{ __('The specific asset impacted (e.g., server, application, database).') }}">{{ $finding['asset_class'] ?? '' }}</textarea>
                                </div>

                                <!-- User Inputs Section -->
                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Business Function Impacted</label>
                                    <textarea name="business_function_impacted" rows="3" @if(!empty($vaptBia) && $vaptBia['is_final']==1) {{ 'readonly' }} @endif class="form-control" placeholder="{{ __('The critical business function(s) affected by the vulnerability (e.g., payment processing, customer data).') }}" required>{{ $vaptBia['business_function_impacted'] ?? '' }}</textarea>
                                </div>

                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Operational Impact</label>
                                    <textarea name="operational_impact" rows="3" class="form-control" @if(!empty($vaptBia) && $vaptBia['is_final']==1) {{ 'readonly' }} @endif placeholder="{{ __('Description of how the vulnerability disrupts operations (e.g., downtime, reduced efficiency).') }}" required>{{ $vaptBia['operational_impact'] ?? '' }}</textarea>
                                </div>

                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Financial Impact</label>
                                    <textarea type="text" maxlength="255" rows="3" name="financial_impact" @if(!empty($vaptBia) && $vaptBia['is_final']==1) {{ 'readonly' }} @endif class="form-control" placeholder="{{ __('Estimated financial losses due to the vulnerability (e.g., lost revenue, penalties).') }}" required>{{ $vaptBia['financial_impact'] ?? '' }}</textarea>
                                </div>

                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Reputational Impact</label>
                                    <textarea name="reputational_impact" rows="3" class="form-control" @if(!empty($vaptBia) && $vaptBia['is_final']==1) {{ 'readonly' }} @endif placeholder="{{ __('Potential damage to the organization\'s reputation (e.g., customer trust loss, media exposure).') }}" required>{{ $vaptBia['reputational_impact'] ?? '' }}</textarea>
                                </div>

                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Regulatory/Compliance Impact</label>
                                    <textarea name="regulatory_compliance_impact" rows="3" class="form-control" @if(!empty($vaptBia) && $vaptBia['is_final']==1) {{ 'readonly' }} @endif placeholder="{{ __('Legal or compliance risks associated with the vulnerability (e.g., GDPR, HIPAA violations).') }}" required>{{ $vaptBia['regulatory_compliance_impact'] ?? '' }}</textarea>
                                </div>

                                <!-- RTO & RPO -->
                                <!-- <div class="grid grid-cols-2 gap-4 col-md-3">
                                    <div>
                                        <label class="block mb-1 font-semibold">Recovery Time Objective (RTO)</label>
                                        <input type="time" value="{{ $vaptBia['recovery_time_objective'] ?? '' }}" placeholder="{{ __('Maximum acceptable time to restore the affected business function after disruption.') }}" name="recovery_time_objective" class="form-control" required>
                                    </div>
                                    <div>
                                        <label class="block mb-1 font-semibold">Recovery Point Objective (RPO)</label>
                                        <input type="time" value="{{ $vaptBia['recovery_point_objective'] ?? '' }}" placeholder="{{ __('Maximum acceptable data loss measured in time (e.g., last backup point).') }}" name="recovery_point_objective" class="form-control" required>
                                    </div>
                                </div> -->
                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Recovery Time Objective (RTO)</label>
                                    <?php
                                    // Extract existing RTO value if available, defaulting to "00:00:00"
                                    $rtoValue = $vaptBia['recovery_time_objective'] ?? '00:00:00';
                                    // Ensure the value has a proper format
                                    $timeParts = explode(':', $rtoValue);
                                    // Set default values to avoid undefined array key errors
                                    $rtoHours = isset($timeParts[0]) ? sprintf('%02d', (int)$timeParts[0]) : '00';
                                    $rtoMinutes = isset($timeParts[1]) ? sprintf('%02d', (int)$timeParts[1]) : '00';
                                    $rtoSeconds = isset($timeParts[2]) ? sprintf('%02d', (int)$timeParts[2]) : '00';
                                    ?>
                                    <div class="d-flex">
                                        <!-- Hours Dropdown -->
                                        <select name="rto_hours" class="form-select me-1" @if(!empty($vaptBia) && $vaptBia['is_final']==1) readonly disabled @endif required>
                                            <option value="">HH</option>
                                            @for($i = 0; $i <= 99; $i++)
                                                <option value="{{ sprintf('%02d', $i) }}" {{ $rtoHours == sprintf('%02d', $i) ? 'selected' : '' }}>
                                                {{ sprintf('%02d', $i) }}
                                                </option>
                                                @endfor
                                        </select>

                                        <!-- Minutes Dropdown -->
                                        <select name="rto_minutes" class="form-select me-1" @if(!empty($vaptBia) && $vaptBia['is_final']==1) readonly disabled @endif required>
                                            <option value="">MM</option>
                                            @for($i = 0; $i <= 59; $i++)
                                                <option value="{{ sprintf('%02d', $i) }}" {{ $rtoMinutes == sprintf('%02d', $i) ? 'selected' : '' }}>
                                                {{ sprintf('%02d', $i) }}
                                                </option>
                                                @endfor
                                        </select>

                                        <!-- Seconds Dropdown -->
                                        <select name="rto_seconds" class="form-select" @if(!empty($vaptBia) && $vaptBia['is_final']==1) readonly disabled @endif required>
                                            <option value="">SS</option>
                                            @for($i = 0; $i <= 59; $i++)
                                                <option value="{{ sprintf('%02d', $i) }}" {{ $rtoSeconds == sprintf('%02d', $i) ? 'selected' : '' }}>
                                                {{ sprintf('%02d', $i) }}
                                                </option>
                                                @endfor
                                        </select>
                                    </div>
                                    <!-- <input type="text" maxlength="3" @if(!empty($vaptBia) && $vaptBia['is_final']==1) {{ 'readonly' }} @endif oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" value="{{ $vaptBia['recovery_time_objective'] ?? '' }}" placeholder="{{ __('Maximum acceptable time to restore the affected business function after disruption.') }}" name="recovery_time_objective" class="form-control" required> -->
                                </div>
                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Recovery Point Objective (RPO)</label>
                                    <?php
                                    // Extract existing RTO value if available, defaulting to "00:00:00"
                                    $rpoValue = $vaptBia['recovery_point_objective'] ?? '00:00:00';
                                    // Ensure the value has a proper format
                                    $timeParts = explode(':', $rpoValue);
                                    // Set default values to avoid undefined array key errors
                                    $rpoHours = isset($timeParts[0]) ? sprintf('%02d', (int)$timeParts[0]) : '00';
                                    $rpoMinutes = isset($timeParts[1]) ? sprintf('%02d', (int)$timeParts[1]) : '00';
                                    $rpoSeconds = isset($timeParts[2]) ? sprintf('%02d', (int)$timeParts[2]) : '00';
                                    ?>
                                    <div class="d-flex">
                                        <!-- Hours Dropdown -->
                                        <select name="rpo_hours" class="form-select me-1" @if(!empty($vaptBia) && $vaptBia['is_final']==1) readonly disabled @endif required>
                                            <option value="">HH</option>
                                            @for($i = 0; $i <= 99; $i++)
                                                <option value="{{ sprintf('%02d', $i) }}" {{ $rpoHours == sprintf('%02d', $i) ? 'selected' : '' }}>
                                                {{ sprintf('%02d', $i) }}
                                                </option>
                                                @endfor
                                        </select>

                                        <!-- Minutes Dropdown -->
                                        <select name="rpo_minutes" class="form-select me-1" @if(!empty($vaptBia) && $vaptBia['is_final']==1) readonly disabled @endif required>
                                            <option value="">MM</option>
                                            @for($i = 0; $i <= 59; $i++)
                                                <option value="{{ sprintf('%02d', $i) }}" {{ $rpoMinutes == sprintf('%02d', $i) ? 'selected' : '' }}>
                                                {{ sprintf('%02d', $i) }}
                                                </option>
                                                @endfor
                                        </select>

                                        <!-- Seconds Dropdown -->
                                        <select name="rpo_seconds" class="form-select" @if(!empty($vaptBia) && $vaptBia['is_final']==1) readonly disabled @endif required>
                                            <option value="">SS</option>
                                            @for($i = 0; $i <= 59; $i++)
                                                <option value="{{ sprintf('%02d', $i) }}" {{ $rpoSeconds == sprintf('%02d', $i) ? 'selected' : '' }}>
                                                {{ sprintf('%02d', $i) }}
                                                </option>
                                                @endfor
                                        </select>
                                    </div>
                                    <!-- <input type="text" maxlength="3" @if(!empty($vaptBia) && $vaptBia['is_final']==1) {{ 'readonly' }} @endif oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" value="{{ $vaptBia['recovery_point_objective'] ?? '' }}" placeholder="{{ __('Maximum acceptable data loss measured in time (e.g., last backup point).') }}" name="recovery_point_objective" class="form-control" required> -->
                                </div>
                                <!-- Risk Level -->
                                <?php
                                $submittedRiskLevel = isset($vaptBia['risk_level']) ? $vaptBia['risk_level'] : null;

                                if (!$submittedRiskLevel) {
                                    // Extract risk scores
                                    if (!empty($classWise['impact'])) {
                                        $riskScores = array_column($classWise['impact'], 'risk_score');

                                        // Calculate average risk score
                                        //$averageRiskScore = count($riskScores) > 0 ? array_sum($riskScores) / count($riskScores) : 0;
                                        $averageRiskScore = !empty($riskScores) ? max($riskScores) : 0;

                                        // Determine risk level based on average risk score
                                        if ($averageRiskScore > 20) {
                                            $risk_level = "Critical";
                                        } elseif ($averageRiskScore >= 16) {
                                            $risk_level = "High";
                                        } elseif ($averageRiskScore >= 6) {
                                            $risk_level = "Medium";
                                        } else {
                                            $risk_level = "Low";
                                        }
                                    }
                                } else {
                                    $risk_level = $submittedRiskLevel; // Use submitted value if available
                                }
                                ?>
                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Risk Level</label>
                                    <select name="risk_level" @if((!empty($vaptBia) && $vaptBia['is_final']==1) || isset($risk_level)) {{ 'readonly' }} @endif class="form-select ratingColorSelect" required>
                                        <option value="">Select Risk Level</option>
                                        <option value="Critical" style="background-color: #FF0000; color: white; vertical-align: middle;"
                                            data-color="#FF0000" {{ isset($risk_level) && $risk_level == 'Critical' ? 'selected' : '' }}>Critical</option>
                                        <option value="High" style="background-color: #ED7D31; color: white; vertical-align: middle;"
                                            data-color="#ED7D31" {{ isset($risk_level) && $risk_level == 'High' ? 'selected' : '' }}>High</option>
                                        <option value="Medium" style="background-color: #FFC000; color: white; vertical-align: middle;"
                                            data-color="#FFC000" {{ isset($risk_level) && $risk_level == 'Medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="Low" style="background-color: #008000; color: white; vertical-align: middle;"
                                            data-color="#008000" {{ isset($risk_level) && $risk_level == 'Low' ? 'selected' : '' }}>Low</option>
                                    </select>
                                </div>

                                <!-- Mitigation Priority -->
                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Mitigation Priority</label>
                                    <select name="mitigation_priority" @if(!empty($vaptBia) && $vaptBia['is_final']==1) {{ 'readonly disabled' }} @endif class="form-select ratingColorSelect" required>
                                        <option value="">Select Priority</option>
                                        <option value="Urgent" style="background-color: #FF0000; color: white; vertical-align: middle;"
                                            data-color="#FF0000" {{ isset($vaptBia['mitigation_priority']) && $vaptBia['mitigation_priority'] == 'Urgent' ? 'selected' : '' }}>Urgent</option>
                                        <option value="High" style="background-color: #ED7D31; color: white; vertical-align: middle;"
                                            data-color="#ED7D31" {{ isset($vaptBia['mitigation_priority']) && $vaptBia['mitigation_priority'] == 'High' ? 'selected' : '' }}>High</option>
                                        <option value="Medium" style="background-color: #FFC000; color: white; vertical-align: middle;"
                                            data-color="#FFC000" {{ isset($vaptBia['mitigation_priority']) && $vaptBia['mitigation_priority'] == 'Medium' ? 'selected' : '' }}>Medium</option>
                                        <option value="Low" style="background-color: #008000; color: white; vertical-align: middle;"
                                            data-color="#008000" {{ isset($vaptBia['mitigation_priority']) && $vaptBia['mitigation_priority'] == 'Low' ? 'selected' : '' }}>Low</option>
                                    </select>
                                </div>
                            </div>

                        </div>
                        @if(!empty($vaptBia) && $vaptBia['is_final'] == 1)
                        @else
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <!-- <button type="submit" class="btn btn-primary">
                                    Submit
                                </button> -->
                                <button value="Save" type="submit" class="btn btn-primary">
                                    Submit
                                </button>
                                <!-- <button type="submit" name="button_action" id="baselineButton" value="Baseline" class="btn btn-success">
                                    BASELINE
                                </button> -->
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>