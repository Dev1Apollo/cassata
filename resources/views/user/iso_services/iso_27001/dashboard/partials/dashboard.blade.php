<style>
    .iso-dash-block {
        background-color: #156082;
        border: 2px solid #092a38;
        text-align: center;
        height: 75px;
        border-radius: 10px;
        margin: 10px;
        align-content: center;
    }

    .iso-dash-block-blank {
        background-color: #156082;
        border: 2px solid #092a38;
        text-align: center;
        height: 25px;
        border-radius: 10px;
        margin: 10px;
    }

    .iso-dash-block a {
        color: #fff;
        text-align: center;
        font-size: 20px;
    }
</style>
<div class="container-fluid">
    <!-- <div class="row">
        <div class="col-lg-9"> -->
    <div class="row">
        <div class="col-lg-3">
            <?php
            //dd($DashboardData);
            $id = "";
            $policyId = "";
            $ProcedureRequiredId = "";
            $DocumentID = "";
            if (!empty($DashboardData)) {
                $id = $DashboardData['Iso270001Dashboard']['id'] ?? '';
                $policyId = $DashboardData['Iso270001DashboardPolicy']['id'] ?? 0;
                $ProcedureRequiredId = $DashboardData['Iso270001DashboardProcedureRequired']['id'] ?? 0;
                $DocumentID = $DashboardData['Iso270001DashboardDocument']['id'] ?? 0;
            }
            ?>
            <?php
            $gapAnalysis = 0;
            if (!empty($DashboardData)) {
                if ($DashboardData['Iso270001Dashboard']['gapAnalysis'] == 'Yes' || $DashboardData['Iso270001Dashboard']['gapAnalysis'] == 'Work-in-Progress') {
                    if ($DashboardData['Iso270001Dashboard']['gapAnalysis'] == 'Yes') {
                        $gapAnalysis = round((1 * 100) / 100, 2);
                    }
                    if ($DashboardData['Iso270001Dashboard']['gapAnalysis'] == 'Work-in-Progress') {
                        $DashboardData['Iso270001Dashboard']['gapAnalysis'];
                        $gapAnalysis = round((0.5 * 100) / 100, 2);
                    }
                } else {
                    $gapAnalysis = 0;
                }
            }
            ?>
            <div class="iso-dash-block-blank">
                &nbsp;
                <!-- <span class="percentage-text">
                    <div class="radial-progress" style="--value:  {{ $gapAnalysis }};">
                        <div class="progress-value"> {{ $gapAnalysis }}%</div>
                    </div>
                </span> -->
            </div>

            <div class="iso-dash-block">
                <a href="{{ route('user.iso27001.dashboardform', $id) }}">
                    Gap Analysis
                </a>
            </div>
        </div>
        <div class="col-lg-3">
            <?php
            $gapAnalysis = 0;
            if (!empty($DashboardData)) {
                if ($DashboardData['Iso270001Dashboard']['statementOfApplicability'] == 'Yes' || $DashboardData['Iso270001Dashboard']['statementOfApplicability'] == 'Work-in-Progress') {
                    if ($DashboardData['Iso270001Dashboard']['gapAnalysis'] == 'Yes') {
                        $gapAnalysis = round((1 * 100) / 100, 2);
                    }
                    if ($DashboardData['Iso270001Dashboard']['gapAnalysis'] == 'Work-in-Progress') {
                        $DashboardData['Iso270001Dashboard']['gapAnalysis'];
                        $gapAnalysis = round((0.5 * 100) / 100, 2);
                    }
                } else {
                    $gapAnalysis = 0;
                }
            }
            ?>
            <div class="iso-dash-block-blank">
                &nbsp;
            </div>
            <div class="iso-dash-block">

                <a href="{{ route('user.iso27001.dashboardform', $id) }}">
                    Statement of Applicability
                </a>
            </div>
            <div class="iso-dash-block">
                <a href="{{ route('user.iso27001.dashboardform', $id) }}">
                    Information Security Policy
                </a>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="iso-dash-block-blank">
                &nbsp;
            </div>
            <div class="iso-dash-block">
                <a href="{{ route('user.iso27001.dashboardformpolicy',[$policyId,$id]) }}">
                    Policies
                </a>
            </div>
            <div class="iso-dash-block">
                <a href="{{ route('user.iso27001.dashboardformProcedures',[$ProcedureRequiredId,$id]) }}">
                    Procedures
                </a>
            </div>
            <div class="iso-dash-block">
                <a href="{{ route('user.iso27001.dashboardformOtherDocument',[$DocumentID,$id]) }}">
                    Other Documents
                </a>
            </div>
            <div class="iso-dash-block">
                <a href="{{ route('user.iso27001.dashboardform', $id) }}">
                    Training
                </a>
            </div>
        </div>
        <div class="col-lg-3">
            <div class="iso-dash-block-blank">
                &nbsp;
            </div>
            <div class="iso-dash-block">
                <a href="{{ route('user.iso27001.dashboardform', $id) }}">
                    Awareness
                </a>
            </div>
            <div class="iso-dash-block">
                <a href="{{ route('user.iso27001.dashboardform', $id) }}">
                    Asset & Risk Register
                </a>
            </div>
            <div class="iso-dash-block">
                <a href="{{ route('user.iso27001.dashboardform', $id) }}">
                    Management Review Meeting
                </a>
            </div>
            <div class="iso-dash-block">
                <a href="{{ route('user.iso27001.dashboardform', $id) }}">
                    Security Incident (Breach) Report & Tracker
                </a>
            </div>
            <div class="iso-dash-block">
                <a href="{{ route('user.iso27001.dashboardform', $id) }}">
                    Audit Findings & Remediation Tracker
                </a>
            </div>

        </div>
    </div>
    <!-- </div>
        <div class="col-lg-3"></div>
    </div> -->
</div>