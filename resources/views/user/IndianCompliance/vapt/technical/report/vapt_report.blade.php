@extends('user.layouts.layout')
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">
<!-- Page header -->
<div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.partials.flash')
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{ $title }}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route('user.indian_compliance.technical.index') }}" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page body -->
<?php
$totalVulnerabilities = 0;
$criticalVulnerabilities = 0;
$HighVulnerabilities = 0;
$MediumVulnerabilities = 0;
$LowVulnerabilities = 0;
$InformationalVulnerabilities = 0;
$affectedSystems = [];
$vulnerabilityTypes = [];
$recommendedActions = [];
foreach ($finding['findings'] as $finding) {
    $totalVulnerabilities += count($finding['details']);
    foreach ($finding['details'] as $detail) {
        $hostname = $detail['hostname'] ?? 'Unknown';
        if (!isset($affectedSystems[$hostname])) {
            $affectedSystems[$hostname] = 0;
        }
        $affectedSystems[$hostname]++;
        $vulnName = $detail['vulnerability_name'] ?? 'Unknown';
        if (!isset($vulnerabilityTypes[$vulnName])) {
            $vulnerabilityTypes[$vulnName] = 0;
        }
        $vulnerabilityTypes[$vulnName]++;
        if (isset($detail['severity_level']) && $detail['severity_level'] === 'Critical') {
            $criticalVulnerabilities++;
        }
        if (isset($detail['severity_level']) && $detail['severity_level'] === 'High') {
            $HighVulnerabilities++;
        }
        if (isset($detail['severity_level']) && $detail['severity_level'] === 'Medium') {
            $MediumVulnerabilities++;
        }
        if (isset($detail['severity_level']) && $detail['severity_level'] === 'Low') {
            $LowVulnerabilities++;
        }
        if (isset($detail['severity_level']) && $detail['severity_level'] === 'Informational') {
            $InformationalVulnerabilities++;
        }

        $remediation = $detail['remediation_steps'] ?? 'No Recommendation';

        if (!in_array($remediation, $recommendedActions)) {
            $recommendedActions[] = $remediation;
        }
    }
}
arsort($affectedSystems);
arsort($vulnerabilityTypes);

?>

<div class="page-body">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <div id="table-default" style="  overflow-x: auto;">
                        <table class="table table-stripped table-bordered table-responsive " id="Datatable">
                            <thead>
                                <tr>
                                    <th style="background-color: #B784A7; color: white;">Category</th>
                                    <!-- <th style="background-color: #B784A7; color: white;">Description</th> -->
                                    <th style="background-color: #B784A7; color: white;">Count</th>
                                    <th style="background-color: #B784A7; color: white;">Severity Distribution</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Total Vulnerabilities</td>
                                    <!-- <td>Overall number of vulnerabilities identified across all systems and applications.</td> -->
                                    <td>{{ $totalVulnerabilities  }}</td>
                                    <td>--</td>
                                </tr>
                                <tr>
                                    <td>Critical Vulnerabilities</td>
                                    <!-- <td>Number of vulnerabilities classified as Critical (e.g., those with high CVSS scores).</td> -->
                                    <td>{{ $criticalVulnerabilities }}</td>
                                    <td>Critical</td>
                                </tr>
                                <tr>
                                    <td>High Vulnerabilities</td>
                                    <!-- <td>Number of vulnerabilities classified as High.</td> -->
                                    <td>{{ $HighVulnerabilities }}</td>
                                    <td>High</td>
                                </tr>
                                <tr>
                                    <td>Medium Vulnerabilities</td>
                                    <!-- <td>Number of vulnerabilities classified as Medium.</td> -->
                                    <td>{{ $MediumVulnerabilities }}</td>
                                    <td>Medium</td>
                                </tr>
                                <tr>
                                    <td>Low Vulnerabilities</td>
                                    <!-- <td>Number of vulnerabilities classified as Low.</td> -->
                                    <td>{{ $LowVulnerabilities }}</td>
                                    <td>Low</td>
                                </tr>
                                <tr>
                                    <td>Informational Findings</td>
                                    <!-- <td>Number of findings that are informational or not classified as vulnerabilities.</td> -->
                                    <td>{{ $InformationalVulnerabilities }}</td>
                                    <td>Informational</td>
                                </tr>
                                <tr>
                                    <td>Top Affected Systems</td>
                                    <!-- <td>List of the top systems or applications with the most vulnerabilities.</td> -->
                                    <td colspan="2">
                                        <?php
                                        $systems = "";
                                        foreach ($affectedSystems as $system => $count) {
                                            //echo "System: $system - Vulnerabilities: $count\n";
                                            $systems .= $system . " ,";
                                        }
                                        echo rtrim($systems, ",");
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Most Common Vulnerability Types</td>
                                    <!-- <td>Types of vulnerabilities most frequently encountered (e.g., SQL Injection, Cross-Site Scripting).</td> -->
                                    <td colspan="2">
                                        <?php
                                        $Types = "";
                                        foreach ($vulnerabilityTypes as $type => $count) {
                                            //echo "$type: $count occurrences\n";
                                            $Types .= $type . " ,";
                                        }
                                        echo rtrim($Types, ",");
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Recommended Actions</td>
                                    <!-- <td>Summary of key remediation steps or recommendations for addressing identified vulnerabilities.</td> -->
                                    <td colspan="2">
                                        <?php
                                        $Actions = "";
                                        foreach ($recommendedActions as $action) {
                                            $Actions .= $action . " ,";
                                        }
                                        echo rtrim($Actions, ",");
                                        ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@stop
@section('javascript')
@parent

@stop