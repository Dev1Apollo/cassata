@if(request('year'))
<?php $year = request('year'); ?>
@endif
<div class="page-body">
    <div class="container-fluid">
        <form id="SebiGeneralForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
            <input type="hidden" name="id" value="{{ $existingData['id'] ?? '' }}" />
            <input type="hidden" name="year" value="{{ $year ?? '' }}" />

            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" name="cci_mii_re_monitoring" value="1" {{ isset($existingData['cci_mii_re_monitoring']) && $existingData['cci_mii_re_monitoring'] ? 'checked' : '' }}>
                                        <span class="form-check-label">11 Cyber Capability Index (CCI) for MIIs and Qualified REs shall help these REs to monitor and assess their progress and cyber resilience on a periodic basis.</span>
                                    </label>
                                </div>
                                <div class="col-md">
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" name="soc_mechanism" value="1" {{ isset($existingData['soc_mechanism']) && $existingData['soc_mechanism'] ? 'checked' : '' }}>
                                        <span class="form-check-label">12 CSCRF mandates that all REs are required to establish appropriate security monitoring mechanisms through Security Operation Centre (SOC). The onboarding of SOC can be done through RE’s own/ group SOC or Market SOC or any other third-party managed SOC for continuous monitoring of security events and timely detection of anomalous activities.</span>
                                    </label>
                                </div>
                                <div class="col-md">
                                    <label class="form-label required">13 CSCRF mandates NSE and BSE to set up Market SOC (M-SOC) with the objective of providing cybersecurity solutions to such categories of REs.</label>
                                    <input type="text" readonly value="{{ $tenant['address'] ?? '' }}" class="form-control" name="market_soc_location" placeholder="Enter Location">
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md-4">
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" name="structured_reporting" value="1" {{ isset($existingData['structured_reporting']) && $existingData['structured_reporting'] ? 'checked' : '' }}>
                                        <span class="form-check-label">15 In order to simplify and streamline the reporting of compliance, structured formats for reports and submissions have been provided in the CSCRF.</span>
                                    </label>
                                </div>
                                <div class="col-md">
                                    <div class="form-label"></div>
                                    <div>
                                        <label class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="compliance_timeline_one" value="2025-01-01" {{ (isset($existingData['compliance_timeline_one']) && $existingData['compliance_timeline_one'] == '1') ? 'checked' : '' }}>
                                            <span class="form-check-label">17.1 For six categories of REs where cybersecurity and cyber resilience circular already exists – by January 01, 2025.</span>
                                        </label>
                                        <label class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="compliance_timeline_two" value="2025-04-01" {{ (isset($existingData['compliance_timeline_two']) && $existingData['compliance_timeline_two'] == '1') ? 'checked' : '' }}>
                                            <span class="form-check-label">17.2 For other REs where CSCRF is being issued for the first time – by April 01, 2025.</span>
                                        </label>
                                    </div>
                                </div>

                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" name="systems_procedures" value="1" {{ isset($existingData['systems_procedures']) && $existingData['systems_procedures'] ? 'checked' : '' }}>
                                        <span class="form-check-label">18.1 REs shall put in place appropriate systems and procedures to ensure compliance with the provisions (i.e., applicable standards and guidelines) of CSCRF, and conduct cyber audit as per CSCRF after the above-mentioned timelines.</span>
                                    </label>
                                </div>
                                <div class="col-md">
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" name="cyber_audit_reports" value="1" {{ isset($existingData['cyber_audit_reports']) && $existingData['cyber_audit_reports'] ? 'checked' : '' }}>
                                        <span class="form-check-label">18.2 Cyber audit reports along with other required documents shall be submitted as per timelines provided in the CSCRF.</span>
                                    </label>
                                </div>
                                <div class="col-md">
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" name="compliance_reporting" value="1" {{ isset($existingData['compliance_reporting']) && $existingData['compliance_reporting'] ? 'checked' : '' }}>
                                        <span class="form-check-label">19 The reporting of compliance with respect to CSCRF shall be done to the authority as per the existing mechanism of reporting for cybersecurity audit.</span>
                                    </label>
                                </div>
                            </div>
                            <hr />
                            <div class="col-md">
                                2 <strong>Critical Systems:</strong> Entities shall identify and classify their critical IT systems. Following systems shall be included in critical systems (both on premise and cloud): (Check all that apply)
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" name="critical_systems_adverse_impact" value="1" {{ isset($existingData['critical_systems_adverse_impact']) && $existingData['critical_systems_adverse_impact'] ? 'checked' : '' }}>
                                        <span class="form-check-label">a. Any system, if compromised, that will have an adverse impact on core and critical business operations.</span>
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required">Notes</label>
                                    <textarea type="text" class="form-control" minlength="30" name="critical_systems_adverse_notes" placeholder="Enter Notes">{{ $existingData['critical_systems_adverse_notes'] ?? '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" name="critical_systems_regulatory_data" value="1" {{ isset($existingData['critical_systems_regulatory_data']) && $existingData['critical_systems_regulatory_data'] ? 'checked' : '' }}>
                                        <span class="form-check-label">b. Stores/ transmits data as per regulatory requirements.</span>
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required">Notes</label>
                                    <textarea type="text" class="form-control" minlength="30" name="critical_systems_regulatory_notes" placeholder="Enter Notes">{{ $existingData['critical_systems_regulatory_notes'] ?? '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" name="critical_systems_connected_devices" value="1" {{ isset($existingData['critical_systems_connected_devices']) && $existingData['critical_systems_connected_devices'] ? 'checked' : '' }}>
                                        <span class="form-check-label">c. Devices/ network through which critical systems are connected (through trusted channels).</span>
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required">Notes</label>
                                    <textarea type="text" class="form-control" minlength="30" name="critical_systems_connected_notes" placeholder="Enter Notes">{{ $existingData['critical_systems_connected_notes'] ?? '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" name="critical_systems_internet_facing" value="1" {{ isset($existingData['critical_systems_internet_facing']) && $existingData['critical_systems_internet_facing'] ? 'checked' : '' }}>
                                        <span class="form-check-label">d. Internet facing applications/ systems.</span>
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required">Notes</label>
                                    <textarea type="text" class="form-control" minlength="30" name="critical_systems_internet_notes" placeholder="Enter Notes">{{ $existingData['critical_systems_internet_notes'] ?? '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" name="critical_systems_client_facing" value="1" {{ isset($existingData['critical_systems_client_facing']) && $existingData['critical_systems_client_facing'] ? 'checked' : '' }}>
                                        <span class="form-check-label">e. Client facing application/ systems.</span>
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required">Notes</label>
                                    <textarea type="text" class="form-control" minlength="30" name="critical_systems_client_notes" placeholder="Enter Notes">{{ $existingData['critical_systems_client_notes'] ?? '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" name="critical_systems_ancillary" value="1" {{ isset($existingData['critical_systems_ancillary']) && $existingData['critical_systems_ancillary'] ? 'checked' : '' }}>
                                        <span class="form-check-label">f. All the ancillary systems used for accessing/ communicating with critical systems either for operations or for maintenance.</span>
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required">Notes</label>
                                    <textarea type="text" class="form-control" minlength="30" name="critical_systems_ancillary_notes" placeholder="Enter Notes">{{ $existingData['critical_systems_ancillary_notes'] ?? '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                            </div>

                            <hr />
                            <div class="col-md">
                                7 <strong>Cybersecurity Incident (Incident):</strong>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <label class="form-check">
                                        <input class="form-check-input" type="checkbox" name="cert_in_compliance" value="1" {{ isset($existingData['cert_in_compliance']) && $existingData['cert_in_compliance'] ? 'checked' : '' }}>
                                        <span class="form-check-label">CERT-In Cybersecurity directions: directions: https://www.cert-in.org.in/PDF/FAQs_on_CyberSecurityDirections_May2022.pdf</span>
                                    </label>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required">Notes</label>
                                    <textarea type="text" class="form-control" minlength="30" name="cert_in_notes" placeholder="Enter Notes">{{ $existingData['cert_in_notes'] ?? '' }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-transparent mt-auto">
                        <div class="btn-list justify-content-center">
                            <!-- <button type="submit" class="btn btn-primary">
                                    Submit
                                </button> -->
                            <button name="button_action" value="Save" type="submit" class="btn btn-primary">
                                Submit
                            </button>
                            <!-- <button type="submit" name="button_action" id="baselineButton" value="Baseline" class="btn btn-success">
                                BASELINE
                            </button> -->
                        </div>
                    </div>

                </div>
            </div>

        </form>
    </div>
</div>