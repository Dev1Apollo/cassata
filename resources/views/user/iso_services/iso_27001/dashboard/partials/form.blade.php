<div class="page-body">
    <div class="container-fluid">
        <form id="dashboardform" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
            <input type="hidden" name="id" value="{{ $Data['id'] ?? '' }}" />
            @csrf
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Gap Analysis') }}</div>
                                    <select name="gapAnalysis" id="gapAnalysis" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['gapAnalysis']) && $Data['gapAnalysis'] ==  'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['gapAnalysis']) && $Data['gapAnalysis'] ==  'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['gapAnalysis']) && $Data['gapAnalysis'] ==  'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Statement of Applicability') }}</div>
                                    <select name="statementOfApplicability" id="statementOfApplicability" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['statementOfApplicability']) && $Data['statementOfApplicability'] ==  'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['statementOfApplicability']) && $Data['statementOfApplicability'] ==  'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['statementOfApplicability']) && $Data['statementOfApplicability'] ==  'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Information Secuirty Policy') }}</div>
                                    <select name="informationSecuirtyPolicy" id="informationSecuirtyPolicy" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['informationSecuirtyPolicy']) && $Data['informationSecuirtyPolicy'] ==  'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="No" {{ isset($Data['informationSecuirtyPolicy']) && $Data['informationSecuirtyPolicy'] ==  'No' ? 'selected' : '' }}>No</option>
                                        <option value="Work-in-Progress" {{ isset($Data['informationSecuirtyPolicy']) && $Data['informationSecuirtyPolicy'] ==  'Work-in-Progress' ? 'selected' : '' }}>Work-in-Progress</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mt-2">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('One time training for Information Security team') }}</div>
                                    <select name="oneTimeTraining" id="oneTimeTraining" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['oneTimeTraining']) && $Data['oneTimeTraining'] ==  'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="Planned" {{ isset($Data['oneTimeTraining']) && $Data['oneTimeTraining'] ==  'Planned' ? 'selected' : '' }}>Planned</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Quarterly awareness session for all employees (including mailers, posters etc.)') }}</div>
                                    <select name="quarterlyAwareness" id="quarterlyAwareness" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['quarterlyAwareness']) && $Data['quarterlyAwareness'] ==  'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="Planned" {{ isset($Data['quarterlyAwareness']) && $Data['quarterlyAwareness'] ==  'Planned' ? 'selected' : '' }}>Planned</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Management Review Meeting (Quarterly)') }}</div>
                                    <select name="managementReviewMeeting" id="managementReviewMeeting" class="w-100 form-select" required>
                                        <option value="">Select</option>
                                        <option value="Yes" {{ isset($Data['managementReviewMeeting']) && $Data['managementReviewMeeting'] ==  'Yes' ? 'selected' : '' }}>Yes</option>
                                        <option value="Planned" {{ isset($Data['managementReviewMeeting']) && $Data['managementReviewMeeting'] ==  'Planned' ? 'selected' : '' }}>Planned</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mt-2">
                                <div class="col-md-12">
                                    <table style="width: 100%;" class="table table-stripped table-bordered display nowrap" id="Datatable">
                                        <tr>
                                            <td style="background-color: #B784A7; color: white;">Risk Remediation (monthly update)</td>
                                            <td style="background-color: #B784A7; color: white;"></td>
                                            <td style="background-color: #B784A7; color: white;"></td>
                                            <td style="background-color: #B784A7; color: white;"></td>
                                            <td style="background-color: #B784A7; color: white;"></td>
                                        </tr>
                                        <tr>
                                            <td style="background-color: #B784A7; color: white;">Status</td>
                                            <td style="background-color: #B784A7; color: white;">Critical</td>
                                            <td style="background-color: #B784A7; color: white;">High</td>
                                            <td style="background-color: #B784A7; color: white;">Medium</td>
                                            <td style="background-color: #B784A7; color: white;">Low</td>
                                        </tr>
                                        <tr>
                                            <td>Closed</td>
                                            <td><input name="riskRemediationClosedCritical" value="{{ $Data['riskRemediationClosedCritical'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Closed Critical Count') }}"></td>
                                            <td><input name="riskRemediationClosedHigh" value="{{ $Data['riskRemediationClosedHigh'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Closed High Count') }}"></td>
                                            <td><input name="riskRemediationClosedMedium" value="{{ $Data['riskRemediationClosedHigh'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Closed Medium Count') }}"></td>
                                            <td><input name="riskRemediationClosedLow" value="{{ $Data['riskRemediationClosedLow'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Closed Low Count') }}"></td>
                                        </tr>
                                        <tr>
                                            <td>Open</td>
                                            <td><input name="riskRemediationOpenCritical" value="{{ $Data['riskRemediationOpenCritical'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Open Critical Count') }}"></td>
                                            <td><input name="riskRemediationOpenHigh" value="{{ $Data['riskRemediationOpenHigh'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Open High Count') }}"></td>
                                            <td><input name="riskRemediationOpenMedium" value="{{ $Data['riskRemediationOpenMedium'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Open Medium Count') }}"></td>
                                            <td><input name="riskRemediationOpenLow" value="{{ $Data['riskRemediationOpenLow'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Open Low Count') }}"></td>
                                        </tr>
                                        <tr>
                                            <td>Work-in Progress</td>
                                            <td><input name="riskRemediationWorkinCritical" value="{{ $Data['riskRemediationWorkinCritical'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Work-in Progress Critical Count') }}"></td>
                                            <td><input name="riskRemediationWorkinHigh" value="{{ $Data['riskRemediationWorkinHigh'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Work-in Progress High Count') }}"></td>
                                            <td><input name="riskRemediationWorkinMedium" value="{{ $Data['riskRemediationWorkinMedium'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Work-in Progress Medium Count') }}"></td>
                                            <td><input name="riskRemediationWorkinLow" value="{{ $Data['riskRemediationWorkinLow'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Work-in Progress Low Count') }}"></td>
                                        </tr>
                                        <tr>
                                            <td>Total</td>
                                            <td><input name="riskRemediationTotalCritical" value="{{ $Data['riskRemediationTotalCritical'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Total Critical Count') }}"></td>
                                            <td><input name="riskRemediationTotalHigh" value="{{ $Data['riskRemediationTotalHigh'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Total High Count') }}"></td>
                                            <td><input name="riskRemediationTotalMedium" value="{{ $Data['riskRemediationTotalMedium'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Total Medium Count') }}"></td>
                                            <td><input name="riskRemediationTotalLow" value="{{ $Data['riskRemediationTotalLow'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Total Low Count') }}"></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="row g-3 mt-2">
                                <div class="col-md-12">
                                    <table style="width: 100%;" class="table table-stripped table-bordered display nowrap" id="Datatable">
                                        <tr>
                                            <td style="background-color: #B784A7; color: white;">Security Incident (Breach) Report & Tracker (Weekly)</td>
                                            <td style="background-color: #B784A7; color: white;">Count</td>
                                        </tr>
                                        <tr>
                                            <td>Total Reported Security Incidents / Breaches -YTD (Year To Date)</td>
                                            <td><input name="securityIncidentYTD" value="{{ $Data['securityIncidentYTD'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Total Reported Security Incidents / Breaches -YTD Count') }}"></td>
                                        </tr>
                                        <tr>
                                            <td>Resolved</td>
                                            <td><input name="securityIncidentResolved" value="{{ $Data['securityIncidentResolved'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Resolved Count') }}"></td>
                                        </tr>
                                        <tr>
                                            <td>Open</td>
                                            <td><input name="securityIncidentOpen" value="{{ $Data['securityIncidentOpen'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Open Count') }}"></td>
                                        </tr>
                                        <tr>
                                            <td>Reported to Cert-IN</td>
                                            <td><input name="securityIncidentReportedtoCertIN" value="{{ $Data['securityIncidentReportedtoCertIN'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Reported to Cert-IN Count') }}"></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="row g-3 mt-2">
                                <div class="col-md-12">
                                    <table style="width: 100%;" class="table table-stripped table-bordered display nowrap" id="Datatable">
                                        <tr>
                                            <td style="background-color: #B784A7; color: white;">Audit findings & Remediation tracker</td>
                                            <td colspan="3" style="background-color: #B784A7; color: white;">Internal</td>
                                            <td colspan="3" style="background-color: #B784A7; color: white;">External</td>
                                        </tr>
                                        <tr>
                                            <td style="background-color: #B784A7; color: white;"></td>
                                            <td style="background-color: #B784A7; color: white;">Total</td>
                                            <td style="background-color: #B784A7; color: white;">Closed</td>
                                            <td style="background-color: #B784A7; color: white;">Work-in-Progress</td>
                                            <td style="background-color: #B784A7; color: white;">Total</td>
                                            <td style="background-color: #B784A7; color: white;">Closed</td>
                                            <td style="background-color: #B784A7; color: white;">Work-in-Progress</td>
                                        </tr>
                                        <tr>
                                            <td>Major NCs</td>
                                            <td><input name="InternalTotalMajorNCs" value="{{ $Data['InternalTotalMajorNCs'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Major NCs Count') }}"></td>
                                            <td><input name="InternalClosedMajorNCs" value="{{ $Data['InternalClosedMajorNCs'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Major NCs Count') }}"></td>
                                            <td><input name="InternalWorkinMajorNCs" value="{{ $Data['InternalWorkinMajorNCs'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Major NCs Count') }}"></td>
                                            <td><input name="ExternalTotalMajorNCs" value="{{ $Data['ExternalTotalMajorNCs'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Major NCs Count') }}"></td>
                                            <td><input name="ExternalClosedMajorNCs" value="{{ $Data['ExternalClosedMajorNCs'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Major NCs Count') }}"></td>
                                            <td><input name="ExternalWorkinMajorNCs" value="{{ $Data['ExternalWorkinMajorNCs'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Major NCs Count') }}"></td>
                                        </tr>
                                        <tr>
                                            <td>Monor NCs</td>
                                            <td><input name="InternalTotalMonorNCs" value="{{ $Data['InternalTotalMonorNCs'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Monor NCs Count') }}"></td>
                                            <td><input name="InternalClosedMonorNCs" value="{{ $Data['InternalClosedMonorNCs'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Monor NCs Count') }}"></td>
                                            <td><input name="InternalWorkinMonorNCs" value="{{ $Data['InternalWorkinMonorNCs'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Monor NCs Count') }}"></td>
                                            <td><input name="ExternalTotalMonorNCs" value="{{ $Data['ExternalTotalMonorNCs'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Monor NCs Count') }}"></td>
                                            <td><input name="ExternalClosedMonorNCs" value="{{ $Data['ExternalClosedMonorNCs'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Monor NCs Count') }}"></td>
                                            <td><input name="ExternalWorkinMonorNCs" value="{{ $Data['ExternalWorkinMonorNCs'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Monor NCs Count') }}"></td>
                                        </tr>
                                        <tr>
                                            <td>Observations / Improvments</td>
                                            <td><input name="InternalTotalObservations" value="{{ $Data['InternalTotalObservations'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Observations / Improvments Count') }}"></td>
                                            <td><input name="InternalClosedObservations" value="{{ $Data['InternalClosedObservations'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Observations / Improvments Count') }}"></td>
                                            <td><input name="InternalWorkinObservations" value="{{ $Data['InternalWorkinObservations'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Observations / Improvments Count') }}"></td>
                                            <td><input name="ExternalTotalObservations" value="{{ $Data['ExternalTotalObservations'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Observations / Improvments Count') }}"></td>
                                            <td><input name="ExternalClosedObservations" value="{{ $Data['ExternalClosedObservations'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Observations / Improvments Count') }}"></td>
                                            <td><input name="ExternalWorkinObservations" value="{{ $Data['ExternalWorkinObservations'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Observations / Improvments Count') }}"></td>
                                        </tr>
                                        <tr>
                                            <td>Total</td>
                                            <td><input name="InternalTotalTotal" value="{{ $Data['InternalTotalTotal'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Total Count') }}"></td>
                                            <td><input name="InternalClosedTotal" value="{{ $Data['InternalClosedTotal'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Total Count') }}"></td>
                                            <td><input name="InternalWorkinTotal" value="{{ $Data['InternalWorkinTotal'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Total Count') }}"></td>
                                            <td><input name="ExternalTotalTotal" value="{{ $Data['ExternalTotalTotal'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Total Count') }}"></td>
                                            <td><input name="ExternalClosedTotal" value="{{ $Data['ExternalClosedTotal'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Total Count') }}"></td>
                                            <td><input name="ExternalWorkinTotal" value="{{ $Data['ExternalWorkinTotal'] ?? '' }}"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" type="text" class="form-control" placeholder="{{ __('Enter Total Count') }}"></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                        </div>
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <input name="module_name" id="module_name" type="hidden" class="form-control" />
                                <button type="submit" class="btn btn-primary">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>