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
                    <a href="{{ route('user.indian_compliance.technical.index') }}" class="btn btn-primary d-none d-sm-inline-block">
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
        <form id="vaptForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
            @csrf
            @if(isset($technical['id']))
            @method('POST')
            @endif
            <input type="hidden" name="id" value="{{ $technical['id'] ?? '' }}">
            <input type="hidden" name="year" value="{{ $year ?? '' }}">
            <input type="hidden" name="vapt_detail_id" value="{{ $technical['details']['id'] ?? '' }}">
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <?php $record_id = "";
                                //dd($ropaDetails); 
                                ?>
                                @if(isset($ReferenceId))
                                <?php
                                $ReferenceId = $ReferenceId; ?>
                                @else
                                <?php
                                $ReferenceId = $technical['Report_ID'] ?? "";
                                ?>
                                @endif
                                <div class="col-md">
                                    <div class="form-label">{{ __('Report Id') }}</div>
                                    <input name="Report_ID" readonly type="text" value="{{ $ReferenceId ?? ''  }}" class="form-control" placeholder="{{ __('Enter Report ID') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Date') }}</div>
                                    <input name="Date" onclick="this.showPicker()" @if(isset($technical['is_final']) && $technical['is_final']==1) {{ 'readonly' }} @endif type="date" max="9999-12-31" min="{{ date('Y-m-d', strtotime('-90 days')) }}" value="{{ !empty($technical['Date']) ? $technical['Date'] : date('Y-m-d')  }}" class="form-control" placeholder="{{ __('Enter Date') }}" required />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Type of Report') }}</div>
                                    <select name="type_of_report" @if(isset($technical['is_final']) && $technical['is_final']==1) {{ 'readonly disabled' }} @endif class="form-control" required placeholder="{{ __('Enter Type of Report') }}">
                                        <option value="">{{ __('Select') }}</option>
                                        <option value="{{ __('Technical') }}" {{ isset($technical['type_of_report']) && $technical['type_of_report'] == 'Technical' ? 'selected' : ''  }}>{{ __('Technical') }}</option>
                                        <option value="{{ __('Non Technical') }}" {{ isset($technical['type_of_report']) && $technical['type_of_report'] == 'Non Technical' ? 'selected' : ''  }}>{{ __('Non Technical') }}</option>
                                        <option value="{{ __('Hybrid') }}" {{ isset($technical['type_of_report']) && $technical['type_of_report'] == 'Hybrid' ? 'selected' : ''  }}>{{ __('Hybrid') }}</option>
                                        <option value="{{ __('Regulatory Filings') }}" {{ isset($technical['type_of_report']) && $technical['type_of_report'] == 'Regulatory Filings' ? 'selected' : ''  }}>{{ __('Regulatory Filings') }}</option>
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Report Title') }}</div>
                                    <input name="Report_Title" maxlength="150" type="text" @if(isset($technical['is_final']) && $technical['is_final']==1) {{ 'readonly' }} @endif value="{{ !empty($technical['Report_Title']) ? $technical['Report_Title'] : ''  }}" class="form-control" required placeholder="{{ __('Enter Report Title') }}" />
                                </div>

                            </div>
                            <div class="row g-3 mt-1">

                                <div class="col-md">
                                    <div class="form-label">{{ __('Executive Summary') }}</div>
                                    <textarea name="executive_summary" minlength="30" rows="3" type="text" class="form-control" @if(isset($technical['is_final']) && $technical['is_final']==1) {{ 'readonly' }} @endif placeholder="{{ __('Overview of assessment objectives, scope, findings, and key insights on vulnerabilities.') }}">{{ !empty($technical['details']['executive_summary']) ? $technical['details']['executive_summary'] : ''  }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                                <div class=" col-md">
                                    <div class="form-label">{{ __('Assessment Scope') }}</div>
                                    <textarea name="assessment_scope" minlength="30" rows="3" type="text" class="form-control" @if(isset($technical['is_final']) && $technical['is_final']==1) {{ 'readonly' }} @endif placeholder="{{ __('Systems, applications, or networks included in testing. Mention exclusions or limitations encountered.') }}">{{ !empty($technical['details']['assessment_scope']) ? $technical['details']['assessment_scope'] : ''  }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Methodology') }}</div>
                                    <textarea name="methodology" rows="3" minlength="30" type="text" class="form-control" @if(isset($technical['is_final']) && $technical['is_final']==1) {{ 'readonly' }} @endif placeholder="{{ __('Specify testing methods (manual/automated), tools used, techniques (e.g., scanning, penetration testing), and authentication details (if applicable).') }}">{{ !empty($technical['details']['methodology']) ? $technical['details']['methodology'] : ''  }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                            </div>
                            <div class="row g-3 mt-1">


                                <div class="col-md">
                                    <div class="form-label">{{ __('Findings') }}</div>
                                    <textarea name="findings" rows="3" minlength="30" type="text" class="form-control" @if(isset($technical['is_final']) && $technical['is_final']==1) {{ 'readonly' }} @endif placeholder="{{ __('List identified vulnerabilities, classify by severity (high, medium, low), and describe risks for each.') }}">{{ !empty($technical['details']['findings']) ? $technical['details']['findings'] : ''  }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Remediation Guidance') }}</div>
                                    <textarea name="remediation_guidance" minlength="30" rows="3" type="text" class="form-control" @if(isset($technical['is_final']) && $technical['is_final']==1) {{ 'readonly' }} @endif placeholder="{{ __('Provide mitigation steps for each vulnerability, prioritizing fixes based on risk levels.') }}">{{ !empty($technical['details']['remediation_guidance']) ? $technical['details']['remediation_guidance'] : ''  }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Conclusion') }}</div>
                                    <textarea name="conclusion" rows="3" minlength="30" type="text" class="form-control" @if(isset($technical['is_final']) && $technical['is_final']==1) {{ 'readonly' }} @endif placeholder="{{ __('Summarize cybersecurity posture and suggest improvements for security measures.') }}">{{ !empty($technical['details']['conclusion']) ? $technical['details']['conclusion'] : ''  }}</textarea>
                                    <small class="text-muted">Minimum 30 characters required.</small>
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <div class="form-label">{{ __('Appendices') }}</div>
                                    <!-- <textarea name="appendices" rows="3" type="text" class="form-control" @if(isset($technical['is_final']) && $technical['is_final']==1) {{ 'readonly' }} @endif placeholder="{{ __('Include supporting data (screenshots, logs, scan outputs) and references to industry standards (e.g., OWASP, NIST).') }}">{{ !empty($technical['details']['appendices']) ? $technical['details']['appendices'] : ''  }}</textarea> -->
                                    <select name="document_id[]" class="select2 w-100" multiple>
                                        <option value="">Please Select</option>
                                        <?php $docs = array(); ?>
                                        @if(isset($technical['documents']))
                                        <?php $docs = array_column($technical['documents'], 'document_id'); ?>
                                        @endif

                                        @foreach($documents as $document)
                                        <option value="{{ $document['id'] }}" @if(in_array($document['id'],$docs)) selected="" @endif>{{ $document['version'] }} {{ $document['document_name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Accepted by') }}</div>
                                    <select class="form-select" name="Accepted_by" @if(isset($technical['is_final']) && $technical['is_final']==1) {{ 'readonly disabled' }} @endif required>
                                        <option value="">Select</option>
                                        @foreach($users as $user)
                                        @if($user['id'] != auth()->user()->id)
                                        <option value="{{$user['id']}}" @if(!empty($technical['Accepted_by']) && !empty($technical['Accepted_by'])==$user['id']) selected @endif>{{$user['name']}}</option>
                                        @endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md">

                                    <div class="form-label required">{{ __('Status') }}</div>
                                    <select class="form-select" name="Status" @if(isset($technical['is_final']) && $technical['is_final']==1) {{ 'readonly disabled' }} @endif required>
                                        <option value="">Select Status</option>
                                        <option value="Open" @if(!empty($technical['Status']) && $technical['Status']=='Open' ) selected @endif>Open</option>
                                        <option value="In Progress" @if(!empty($technical['Status']) && $technical['Status']=='In Progress' ) selected @endif>In Progress</option>
                                        <option value="Resolved" @if(!empty($technical['Status']) && $technical['Status']=='Resolved' ) selected @endif>Resolved</option>
                                    </select>
                                </div>
                            </div>

                        </div>
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <!-- <button type="submit" class="btn btn-primary">
                                    Submit
                                </button> -->
                                @if(isset($technical['is_final']) && $technical['is_final'] ==1)
                                @else
                                <button value="Save" type="submit" class="btn btn-primary">
                                    Submit
                                </button>
                                <!-- <button type="submit" name="button_action" id="baselineButton" value="Baseline" class="btn btn-success">
                                    BASELINE
                                </button> -->
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </form>
    </div>
</div>