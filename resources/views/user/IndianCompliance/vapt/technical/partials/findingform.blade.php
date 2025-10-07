<div class="page-header d-print-none">
    <div class="container-fluid">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{$title}}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route('user.indian_compliance.technical.findingList', $finding['vapt_id'] ?? $id ?? '') }}" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid">
        <form id="vaptDetailForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
            @csrf
            @if(isset($detail['id']))
            @method('PUT')
            @endif
            <input type="hidden" name="vapt_id" value="{{ $finding['vapt_id'] ?? $id ?? '' }}">

            <input type="hidden" name="id" value="{{ $finding['id'] ?? '' }}">
            <input type="hidden" name="year" value="{{ $year ?? '' }}">

            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        @if(isset($ReferenceId))
                        <?php
                        $ReferenceId = $ReferenceId; ?>
                        @else
                        <?php
                        $ReferenceId = $finding['finding_ID'] ?? "";
                        ?>
                        @endif
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <div class="form-label">{{ __('Finding Id') }}</div>
                                    <input name="finding_ID" readonly type="text" value="{{ $ReferenceId ?? ''  }}" class="form-control" placeholder="{{ __('Enter Finding ID') }}" />
                                </div>

                                <div class="col-md-3">
                                    <div class="form-label required">{{ __('Asset Class') }}</div>
                                    <!-- <input name="asset_class" type="text" value="{{ !empty($finding['asset_class']) ? $finding['asset_class'] : ''  }}" class="form-control" placeholder="{{ __('Enter Asset Class') }}" /> -->
                                    <select class="form-select" required @if(isset($finding['is_final']) && $finding['is_final']==1) {{ 'readonly disabled' }} @endif name="asset_class">
                                        <option value="">Select Asset Class</option>
                                        @foreach ($threat_details['threat']['threat_rows'] as $AssetClass)
                                        <option value="{{ $AssetClass['name'] }}" @if(!empty($finding['asset_class']) && $finding['asset_class']==$AssetClass['name']) selected @endif>{{ $AssetClass['name'] }}</option>
                                        @endforeach
                                        <!-- <option value="Network Infrastructure" @if(!empty($finding['asset_class']) && $finding['asset_class']=='Network Infrastructure' ) selected @endif>Network Infrastructure</option>
                                        <option value="Servers" @if(!empty($finding['asset_class']) && $finding['asset_class']=='Servers' ) selected @endif>Servers</option>
                                        <option value="Endpoints" @if(!empty($finding['asset_class']) && $finding['asset_class']=='Endpoints' ) selected @endif>Endpoints</option>
                                        <option value="Applications" @if(!empty($finding['asset_class']) && $finding['asset_class']=='Applications' ) selected @endif>Applications</option>
                                        <option value="Data" @if(!empty($finding['asset_class']) && $finding['asset_class']=='Data' ) selected @endif>Data</option> -->
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label required">{{ __('Status') }}</div>
                                    <select name="Status" required @if(isset($finding['is_final']) && $finding['is_final']==1) {{ 'readonly disabled' }} @endif class="form-control">
                                        <option value="">Select Status</option>
                                        <option value="Applicable" {{ !empty($finding['Status']) && $finding['Status']=="Applicable" ? 'selected' : ''  }}>Applicable</option>
                                        <option value="Not Applicable" {{ !empty($finding['Status']) && $finding['Status']=="Not Applicable" ? 'selected' : ''  }}>Not Applicable</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label required">{{ __('Stage') }}</div>
                                    <select name="Stage" required @if(isset($finding['is_final']) && $finding['is_final']==1) {{ 'readonly disabled' }} @endif class="form-control">
                                        <option value="">Select Stage</option>
                                        <option value="Accepted" {{ !empty($finding['Stage']) && $finding['Stage']=="Accepted" ? 'selected' : ''  }}>Accepted</option>
                                        <option value="Mitigated" {{ !empty($finding['Stage']) && $finding['Stage']=="Mitigated" ? 'selected' : ''  }}>Mitigated</option>
                                        <option value="Closed" {{ !empty($finding['Stage']) && $finding['Stage']=="Closed" ? 'selected' : ''  }}>Closed</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-label">{{ __('Assessment Date') }}</div>
                                    <?php
                                    $assessment_date = "";
                                    if (!empty($finding['details'])) {
                                        $assessment_date = $finding['details'][0]['assessment_date'];
                                    } else if (!empty($assets['assessment_date'])) {
                                        $assessment_date = $assets['assessment_date'];
                                    } else {
                                        $assessment_date = $vapt['Date'];
                                    }
                                    ?>
                                    <input name="assessment_date" type="date" onclick="this.showPicker()" max="9999-12-31" min="{{ date('Y-m-d', strtotime('-90 days')) }}" @if(isset($finding['is_final']) && $finding['is_final']==1) {{ 'disabled' }} @endif value="{{ $assessment_date ?? date('Y-m-d')  }}" class="form-control" placeholder="{{ __('The date when the assessment was conducted.') }}" />
                                </div>
                            </div>
                            <hr />
                        </div>

                        <div id="ObservationTable">
                            @if(empty($finding['details']))
                            <div class="card-body observation-row" style="margin-top: 10px;">
                                <h5 class="finding-title">Finding-1</h5>
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <div class="form-label">{{ __('IP Address') }}</div>
                                        <input name="ip_address[]" maxlength="50" type="text" value="{{ !empty($assets['ip_address']) ? $assets['ip_address'] : ''  }}" class="form-control" placeholder="{{ __('The specific IP address being assessed.') }}" />
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label">{{ __('Host Name') }}</div>
                                        <div class="row g-2">
                                            <div class="col">
                                                <input name="hostname[]" maxlength="150" type="text" value="{{ !empty($assets['hostname']) ? $assets['hostname'] : ''  }}" class="form-control" placeholder="{{ __('The hostname associated with the IP address (if applicable).') }}" />
                                            </div>
                                            <div class="col-auto align-self-center">
                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="<p>The hostname associated with the IP address (if applicable).</p>" data-bs-html="true">?</span>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Vulnerability ID') }}</div>
                                        <div class="row g-2">
                                            <div class="col">
                                                <input name="vulnerability_id[]" required maxlength="16" type="text" value="{{ !empty($assets['vulnerability_id']) ? $assets['vulnerability_id'] : ''  }}" class="form-control" placeholder="{{ __('Unique identifier for the vulnerability (e.g., CVE or custom ID).') }}" />
                                            </div>
                                            <div class="col-auto align-self-center">
                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="<p>Unique identifier for the vulnerability (e.g., CVE or custom ID).</p>" data-bs-html="true">?</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Vulnerability Name') }}</div>
                                        <div class="row g-2">
                                            <div class="col">
                                                <input name="vulnerability_name[]" required maxlength="250" type="text" value="{{ !empty($assets['vulnerability_name']) ? $assets['vulnerability_name'] : ''  }}" class="form-control" placeholder="{{ __('Name or title of the identified vulnerability.') }}" />
                                            </div>
                                            <div class="col-auto align-self-center">
                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="<p>Name or title of the identified vulnerability.</p>" data-bs-html="true">?</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label">{{ __('Description') }}</div>
                                        <div class="row g-2">
                                            <div class="col">
                                                <input name="description[]" type="text" maxlength="255" value="{{ !empty($assets['description']) ? $assets['description'] : ''  }}" class="form-control" placeholder="{{ __('Detailed explanation of the vulnerability, including how it can be exploited.') }}" />
                                            </div>
                                            <div class="col-auto align-self-center">
                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="<p>Detailed explanation of the vulnerability, including how it can be exploited.</p>" data-bs-html="true">?</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Severity Level') }}</div>
                                        <select name="severity_level[]" id="severity_level" class="form-select ratingColorSelect" required>
                                            <option value="">Select Severity Level</option>
                                            <option value="Critical" style="background-color:#FF0000; color:white;" data-color="#FF0000" {{ !empty($assets['severity_level']) && $assets['severity_level']=="Critical" ? 'selected' : ''  }}>Critical</option>
                                            <option value="High" style="background-color:#ED7D31; color:white;" data-color="#ED7D31" {{ !empty($assets['severity_level']) && $assets['severity_level']=="High" ? 'selected' : ''  }}>High</option>
                                            <option value="Medium" style="background-color:#FFC000; color:white;" data-color="#FFC000" {{ !empty($assets['severity_level']) && $assets['severity_level']=="Medium" ? 'selected' : ''  }}>Medium</option>
                                            <option value="Low" style="background-color:#008000; color:white;" data-color="#008000" {{ !empty($assets['severity_level']) && $assets['severity_level']=="Low" ? 'selected' : ''  }}>Low</option>
                                            <option value="Informational" style="background-color:#A9D0BE; color:white;" data-color="#A9D0BE" {{ !empty($assets['severity_level']) && $assets['severity_level']=="Informational" ? 'selected' : ''  }}>Informational</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Risk Score (CVSS)') }}</div>
                                        <div class="row g-2">
                                            <div class="col">
                                                <input name="risk_score[]" required maxlength="3" id="risk_score" type="text" value="{{ !empty($assets['risk_score']) ? $assets['risk_score'] : ''  }}" class="form-control" placeholder="{{ __('Common Vulnerability Scoring System (CVSS) score for the vulnerability.') }}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" />
                                            </div>
                                            <div class="col-auto align-self-center">
                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="<p>Common Vulnerability Scoring System (CVSS) score for the vulnerability.</p>" data-bs-html="true">?</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Affected Components') }}</div>
                                        <div class="row g-2">
                                            <div class="col">
                                                <input name="affected_components[]" required maxlength="255" type="text" value="{{ !empty($assets['affected_components']) ? $assets['affected_components'] : ''  }}" class="form-control" placeholder="{{ __('Specific components impacted (e.g., ports, services, software versions).') }}" />
                                            </div>
                                            <div class="col-auto align-self-center">
                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="<p>Specific components impacted (e.g., ports, services, software versions).</p>" data-bs-html="true">?</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Exploitability') }}</div>
                                        <select name="exploitability[]" required class="form-select ratingColorSelect">
                                            <option value="">Select Status</option>
                                            <option value="Easy" style="background-color:#008000; color:white;" data-color="#008000" {{ !empty($assets['exploitability']) && $assets['exploitability']=="Easy" ? 'selected' : ''  }}>Easy</option>
                                            <option value="Moderate" style="background-color:#FFC000; color:white;" data-color="#FFC000" {{ !empty($assets['exploitability']) && $assets['exploitability']=="Moderate" ? 'selected' : ''  }}>Moderate</option>
                                            <option value="Hard" style="background-color:#ED7D31; color:white;" data-color="#ED7D31" {{ !empty($assets['exploitability']) && $assets['exploitability']=="Hard" ? 'selected' : ''  }}>Hard</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Impact') }}</div>
                                        <div class="row g-2">
                                            <div class="col">
                                                <input name="impact[]" required type="text" maxlength="255" value="{{ !empty($assets['impact']) ? $assets['impact'] : ''  }}" class="form-control" placeholder="{{ __('Potential consequences of exploitation (e.g., data breach, unauthorized access).') }}" />
                                            </div>
                                            <div class="col-auto align-self-center">
                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="<p>Potential consequences of exploitation (e.g., data breach, unauthorized access).</p>" data-bs-html="true">?</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Tools Used') }}</div>
                                        <div class="row g-2">
                                            <div class="col">
                                                <input name="tools_used[]" required maxlength="255" type="text" value="{{ !empty($assets['tools_used']) ? $assets['tools_used'] : ''  }}" class="form-control" placeholder="{{ __('Tools or methods used to identify the vulnerability (e.g., Nmap, Burp Suite).') }}" />
                                            </div>
                                            <div class="col-auto align-self-center">
                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="<p>Tools or methods used to identify the vulnerability (e.g., Nmap, Burp Suite).</p>" data-bs-html="true">?</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Remediation Steps') }}</div>
                                        <div class="row g-2">
                                            <div class="col">
                                                <input name="remediation_steps[]" required maxlength="255" type="text" value="{{ !empty($assets['remediation_steps']) ? $assets['remediation_steps'] : ''  }}" class="form-control" placeholder="{{ __('Recommended actions to mitigate or resolve the vulnerability.') }}" />
                                            </div>
                                            <div class="col-auto align-self-center">
                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="<p>Recommended actions to mitigate or resolve the vulnerability.</p>" data-bs-html="true">?</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Status') }}</div>
                                        <select name="status[]" required class="form-select">
                                            <option value="">Select Status</option>
                                            <option value="Open" {{ !empty($assets['status']) && $assets['status']=="Open" ? 'selected' : ''  }}>Open</option>
                                            <option value="In Progress" {{ !empty($assets['status']) && $assets['status']=="In Progress" ? 'selected' : ''  }}>In Progress</option>
                                            <option value="Resolved" {{ !empty($assets['status']) && $assets['status']=="Resolved" ? 'selected' : ''  }}>Resolved</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label">{{ __('Comments/Notes') }}</div>
                                        <textarea name="comments[]" minlength="30" rows="3" type="text" value="{{ !empty($assets['comments']) ? $assets['comments'] : ''  }}" class="form-control" placeholder="{{ __('Additional observations or context regarding the finding.') }}"></textarea>
                                        <small class="text-muted">Minimum 30 characters required.</small>
                                    </div>
                                </div>
                            </div>
                            @else
                            <?php $iCounter = 1; ?>
                            @foreach($finding['details'] as $key => $detail)
                            <div class="card-body observation-row" style="margin-top: 10px;">
                                <h5 class="finding-title">Finding-{{ $iCounter; }}</h5>
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <div class="form-label">{{ __('IP Address') }}</div>
                                        <input name="ip_address[]" @if(isset($finding['is_final']) && $finding['is_final']==1) {{ 'readonly' }} @endif maxlength="50" type="text" value="{{ !empty($detail['ip_address']) ? $detail['ip_address'] : ''  }}" class="form-control" placeholder="{{ __('The specific IP address being assessed.') }}" />
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label">{{ __('Host Name') }}</div>
                                        <div class="row g-2">
                                            <div class="col">
                                                <input name="hostname[]" @if(isset($finding['is_final']) && $finding['is_final']==1) {{ 'readonly' }} @endif maxlength="150" type="text" value="{{ !empty($detail['hostname']) ? $detail['hostname'] : ''  }}" class="form-control" placeholder="{{ __('The hostname associated with the IP address (if applicable).') }}" />
                                            </div>
                                            <div class="col-auto align-self-center">
                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="<p>The hostname associated with the IP address (if applicable).</p>" data-bs-html="true">?</span>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- <div class="col-md-3">
                                        <div class="form-label">{{ __('Assessment Date') }}</div>
                                        <input name="assessment_date[]" type="date" value="{{ !empty($detail['assessment_date']) ? $detail['assessment_date'] : ''  }}" class="form-control" placeholder="{{ __('The date when the assessment was conducted.') }}" />
                                    </div> -->

                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Vulnerability ID') }}</div>
                                        <div class="row g-2">
                                            <div class="col">
                                                <input name="vulnerability_id[]" required @if(isset($finding['is_final']) && $finding['is_final']==1) {{ 'readonly' }} @endif maxlength="16" type="text" value="{{ !empty($detail['vulnerability_id']) ? $detail['vulnerability_id'] : ''  }}" class="form-control" placeholder="{{ __('Unique identifier for the vulnerability (e.g., CVE or custom ID).') }}" />
                                            </div>
                                            <div class="col-auto align-self-center">
                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="<p>Unique identifier for the vulnerability (e.g., CVE or custom ID).</p>" data-bs-html="true">?</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Vulnerability Name') }}</div>
                                        <div class="row g-2">
                                            <div class="col">
                                                <input name="vulnerability_name[]" required maxlength="255" type="text" @if(isset($finding['is_final']) && $finding['is_final']==1) {{ 'readonly' }} @endif value="{{ !empty($detail['vulnerability_name']) ? $detail['vulnerability_name'] : ''  }}" class="form-control" placeholder="{{ __('Name or title of the identified vulnerability.') }}" />
                                            </div>
                                            <div class="col-auto align-self-center">
                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="<p>Name or title of the identified vulnerability.</p>" data-bs-html="true">?</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label">{{ __('Description') }}</div>
                                        <div class="row g-2">
                                            <div class="col">
                                                <input name="description[]" maxlength="255" @if(isset($finding['is_final']) && $finding['is_final']==1) {{ 'readonly' }} @endif type="text" value="{{ !empty($detail['description']) ? $detail['description'] : ''  }}" class="form-control" placeholder="{{ __('Detailed explanation of the vulnerability, including how it can be exploited.') }}" />
                                            </div>
                                            <div class="col-auto align-self-center">
                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="<p>Detailed explanation of the vulnerability, including how it can be exploited.</p>" data-bs-html="true">?</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Severity Level') }}</div>
                                        <select name="severity_level[]" required @if(isset($finding['is_final']) && $finding['is_final']==1) {{ 'readonly disabled' }} @endif class="form-select" id="severity_level">
                                            <option value="">Select Severity Level</option>
                                            <option value="Critical" {{ !empty($detail['severity_level']) && $detail['severity_level']=="Critical" ? 'selected' : ''  }}>Critical</option>
                                            <option value="High" {{ !empty($detail['severity_level']) && $detail['severity_level']=="High" ? 'selected' : ''  }}>High</option>
                                            <option value="Medium" {{ !empty($detail['severity_level']) && $detail['severity_level']=="Medium" ? 'selected' : ''  }}>Medium</option>
                                            <option value="Low" {{ !empty($detail['severity_level']) && $detail['severity_level']=="Low" ? 'selected' : ''  }}>Low</option>
                                            <option value="Informational" {{ !empty($detail['severity_level']) && $detail['severity_level']=="Informational" ? 'selected' : ''  }}>Informational</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Risk Score (CVSS)') }}</div>
                                        <div class="row g-2">
                                            <div class="col">
                                                <input name="risk_score[]" required maxlength="3" type="text" @if(isset($finding['is_final']) && $finding['is_final']==1) {{ 'readonly' }} @endif value="{{ !empty($detail['risk_score']) ? $detail['risk_score'] : ''  }}" class="form-control" placeholder="{{ __('Common Vulnerability Scoring System (CVSS) score for the vulnerability.') }}" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" />
                                            </div>
                                            <div class="col-auto align-self-center">
                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="<p>Common Vulnerability Scoring System (CVSS) score for the vulnerability.</p>" data-bs-html="true">?</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Affected Components') }}</div>
                                        <div class="row g-2">
                                            <div class="col">
                                                <input name="affected_components[]" required @if(isset($finding['is_final']) && $finding['is_final']==1) {{ 'readonly' }} @endif maxlength="255" type="text" value="{{ !empty($detail['affected_components']) ? $detail['affected_components'] : ''  }}" class="form-control" placeholder="{{ __('Specific components impacted (e.g., ports, services, software versions).') }}" />
                                            </div>
                                            <div class="col-auto align-self-center">
                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="<p>Specific components impacted (e.g., ports, services, software versions).</p>" data-bs-html="true">?</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Exploitability') }}</div>
                                        <select name="exploitability[]" required @if(isset($finding['is_final']) && $finding['is_final']==1) {{ 'readonly disabled' }} @endif class="form-select">
                                            <option value="">Select Status</option>
                                            <option value="Easy" {{ !empty($detail['exploitability']) && $detail['exploitability']=="Easy" ? 'selected' : ''  }}>Easy</option>
                                            <option value="Moderate" {{ !empty($detail['exploitability']) && $detail['exploitability']=="Moderate" ? 'selected' : ''  }}>Moderate</option>
                                            <option value="Hard" {{ !empty($detail['exploitability']) && $detail['exploitability']=="Hard" ? 'selected' : ''  }}>Hard</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Impact') }}</div>
                                        <div class="row g-2">
                                            <div class="col">
                                                <input name="impact[]" required maxlength="255" type="text" @if(isset($finding['is_final']) && $finding['is_final']==1) {{ 'readonly' }} @endif value="{{ !empty($detail['impact']) ? $detail['impact'] : ''  }}" class="form-control" placeholder="{{ __('Potential consequences of exploitation (e.g., data breach, unauthorized access).') }}" />
                                            </div>
                                            <div class="col-auto align-self-center">
                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="<p>Potential consequences of exploitation (e.g., data breach, unauthorized access).</p>" data-bs-html="true">?</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Tools Used') }}</div>
                                        <div class="row g-2">
                                            <div class="col">
                                                <input name="tools_used[]" required maxlength="255" type="text" value="{{ !empty($detail['tools_used']) ? $detail['tools_used'] : ''  }}" @if(isset($finding['is_final']) && $finding['is_final']==1) {{ 'readonly' }} @endif class="form-control" placeholder="{{ __('Tools or methods used to identify the vulnerability (e.g., Nmap, Burp Suite).') }}" />
                                            </div>
                                            <div class="col-auto align-self-center">
                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="<p>Tools or methods used to identify the vulnerability (e.g., Nmap, Burp Suite).</p>" data-bs-html="true">?</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Remediation Steps') }}</div>
                                        <div class="row g-2">
                                            <div class="col">
                                                <input name="remediation_steps[]" required @if(isset($finding['is_final']) && $finding['is_final']==1) {{ 'readonly' }} @endif maxlength="255" type="text" value="{{ !empty($detail['remediation_steps']) ? $detail['remediation_steps'] : ''  }}" class="form-control" placeholder="{{ __('Recommended actions to mitigate or resolve the vulnerability.') }}" />
                                            </div>
                                            <div class="col-auto align-self-center">
                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top" data-bs-content="<p>Recommended actions to mitigate or resolve the vulnerability.</p>" data-bs-html="true">?</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Status') }}</div>
                                        <select name="status[]" required @if(isset($finding['is_final']) && $finding['is_final']==1) {{ 'readonly disabled' }} @endif class="form-select">
                                            <option value="">Select Status</option>
                                            <option value="Open" {{ !empty($detail['status']) && $detail['status']=="Open" ? 'selected' : ''  }}>Open</option>
                                            <option value="In Progress" {{ !empty($detail['status']) && $detail['status']=="In Progress" ? 'selected' : ''  }}>In Progress</option>
                                            <option value="Resolved" {{ !empty($detail['status']) && $detail['status']=="Resolved" ? 'selected' : ''  }}>Resolved</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label">{{ __('Comments/Notes') }}</div>
                                        <textarea name="comments[]" minlength="30" rows="3" type="text" @if(isset($finding['is_final']) && $finding['is_final']==1) {{ 'readonly' }} @endif value="{{ !empty($detail['comments']) ? $detail['comments'] : ''  }}" class="form-control" placeholder="{{ __('Additional observations or context regarding the finding.') }}">{{ !empty($detail['comments']) ? $detail['comments'] : ""  }}</textarea>
                                        <small class="text-muted">Minimum 30 characters required.</small>
                                    </div>
                                </div>
                            </div>
                            <hr />
                            <?php $iCounter++; ?>
                            @endforeach
                            @endif
                        </div>
                    </div>

                    @if(isset($finding['is_final']) && $finding['is_final']==1)
                    @else
                    <br />
                    <input type="button" class="btn btn-sm btn-primary" style="width: 6%;margin-bottom: 10px;margin-left: 20px;" id="addNewAuditControl" value="Add More" />
                    @endif
                    @if(isset($finding['is_final']) && $finding['is_final']==1)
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
        </form>
    </div>
</div>