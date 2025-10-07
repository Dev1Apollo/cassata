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
                    <a href="{{ route('user.indian_compliance.technical.assetClassImpactList', $vaptAssetClassWise['vapt_finding_id'] ?? $id ?? '') }}" class="btn btn-primary d-none d-sm-inline-block">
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
            <!-- <form action="{{ route('user.indian_compliance.technical.assetClassImpactStore') }}" method="POST"> -->
            @csrf
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">

                            @if(isset($ReferenceId))
                            <?php
                            $ReferenceId = $ReferenceId; ?>
                            @else
                            <?php
                            $ReferenceId = $vaptAssetClassWise['assessment_id'] ?? "";
                            ?>
                            @endif
                            <input type="hidden" name="vapt_finding_id" value="{{ $vaptAssetClassWise['vapt_finding_id'] ?? $id ?? '' }}">
                            <input type="hidden" name="vapt_id" value="{{ $vaptAssetClassWise['vapt_id'] ?? '' }}">
                            <input type="hidden" name="id" value="{{ $vaptAssetClassWise['id'] ?? '' }}">
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Assessment ID') }}</div>
                                        <input name="assessment_id" readonly type="text" value="{{ $ReferenceId ?? ''  }}" class="form-control" placeholder="{{ __('Enter Assessment ID') }}" />
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Asset Class') }}</div>
                                        <!-- <input name="asset_class" type="text" value="{{ !empty($vaptAssetClassWise['asset_class']) ? $vaptAssetClassWise['asset_class'] : ''  }}" class="form-control" placeholder="{{ __('Enter Asset Class') }}" /> -->
                                        <select class="form-select" name="asset_class">
                                            <option value="">Select Asset Class</option>
                                            <option value="Network Infrastructure" @if(!empty($vaptAssetClassWise['asset_class']) && $vaptAssetClassWise['asset_class']=='Network Infrastructure' ) selected @endif>Network Infrastructure</option>
                                            <option value="Servers" @if(!empty($vaptAssetClassWise['asset_class']) && $vaptAssetClassWise['asset_class']=='Servers' ) selected @endif>Servers</option>
                                            <option value="Endpoints" @if(!empty($vaptAssetClassWise['asset_class']) && $vaptAssetClassWise['asset_class']=='Endpoints' ) selected @endif>Endpoints</option>
                                            <option value="Applications" @if(!empty($vaptAssetClassWise['asset_class']) && $vaptAssetClassWise['asset_class']=='Applications' ) selected @endif>Applications</option>
                                            <option value="Data" @if(!empty($vaptAssetClassWise['asset_class']) && $vaptAssetClassWise['asset_class']=='Data' ) selected @endif>Data</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Tag Vulnerability ID') }}</div>
                                        @php
                                        $selectedVulnerabilities = collect($vaptAssetClassWise['vulnerabilities'] ?? [])->pluck('tag_vulnerability_id')->toArray();
                                        @endphp
                                        <select name="tag_vulnerability_id[]" class="select2" multiple>
                                            <option value="">Select Stage</option>
                                            @foreach($vaptFindingDetails as $detail)
                                            <option value="{{ $detail['vulnerability_id'] }}" {{ in_array($detail['vulnerability_id'], $selectedVulnerabilities) ? 'selected' : '' }}>{{ $detail['vulnerability_id'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Status') }}</div>
                                        <select name="status" class="form-control">
                                            <option value="">Select Status</option>
                                            <option value="Open" {{ !empty($vaptAssetClassWise['status']) && $vaptAssetClassWise['status']=="Open" ? 'selected' : ''  }}>Open</option>
                                            <option value="Close" {{ !empty($vaptAssetClassWise['status']) && $vaptAssetClassWise['status']=="Close" ? 'selected' : ''  }}>Close</option>
                                        </select>
                                    </div>

                                </div>
                            </div>
                            <?php
                            $vulnString = collect($vaptFindingDetails)->pluck('vulnerability_name')->implode(',');
                            ?>

                            <!-- <input type="hidden" name="vulnerabilities" value="{{ $vulnString }}" /> -->
                            <table class="table table-stripped table-bordered table-responsive ">
                                <thead>
                                    <tr>
                                        <th style="background-color: #B784A7; color: white;">Asset Class</th>
                                        <th style="background-color: #B784A7; color: white;">Vulnerabilities</th>
                                        <th style="background-color: #B784A7; color: white;">Impact Description</th>
                                        <th style="background-color: #B784A7; color: white;">Risk Level</th>
                                    </tr>
                                </thead>

                                @if(empty($vaptAssetClassWiseImpacts))
                                <tr>
                                    <td>Network Infrastructure
                                        <input type="hidden" name="asset_class_name[]" value="{{ 'Network Infrastructure' }}" />
                                    </td>
                                    <td>
                                        <textarea name="vulnerabilities[]" minlength="30" rows="3" placeholder="List of vulnerabilities affecting network infrastructure (e.g., router misconfigurations)." class="form-control"></textarea>

                                    </td>
                                    <td>
                                        <textarea name="description[]" minlength="30" rows="3" placeholder="Potential for unauthorized access to network resources, disruption of services." class="form-control"></textarea>
                                    </td>
                                    <td>
                                        <select id="risk_level" class="form-select" name="risk_level[]" required>
                                            <option value="">Select</option>
                                            <option value="Low">Low</option>
                                            <option value="Medium">Medium</option>
                                            <option value="High">High</option>
                                            <option value="Critical">Critical</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Servers
                                        <input type="hidden" name="asset_class_name[]" value="{{ 'Servers' }}" />
                                    </td>
                                    <td>
                                        <textarea name="vulnerabilities[]" minlength="30" rows="3" placeholder="List of vulnerabilities affecting servers (e.g., outdated software)." class="form-control"></textarea>
                                    </td>
                                    <td>
                                        <textarea name="description[]" minlength="30" rows="3" placeholder="Risk of data breaches, server compromise leading to service disruption." class="form-control"></textarea>
                                    </td>
                                    <td>
                                        <select id="risk_level" class="form-select" name="risk_level[]" required>
                                            <option value="">Select</option>
                                            <option value="Low">Low</option>
                                            <option value="Medium">Medium</option>
                                            <option value="High">High</option>
                                            <option value="Critical">Critical</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Endpoints
                                        <input type="hidden" name="asset_class_name[]" value="{{ 'Endpoints' }}" />
                                    </td>
                                    <td>
                                        <textarea name="vulnerabilities[]" minlength="30" rows="3" placeholder="List of vulnerabilities affecting endpoints (e.g., unpatched operating systems)." class="form-control"></textarea>
                                    </td>
                                    <td><textarea name="description[]" minlength="30" rows="3" placeholder="Increased risk of malware infections, unauthorized access to sensitive data." class="form-control"></textarea></td>
                                    <td>
                                        <select id="risk_level" class="form-select" name="risk_level[]" required>
                                            <option value="">Select</option>
                                            <option value="Low">Low</option>
                                            <option value="Medium">Medium</option>
                                            <option value="High">High</option>
                                            <option value="Critical">Critical</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Applications
                                        <input type="hidden" name="asset_class_name[]" value="{{ 'Applications' }}" />
                                    </td>
                                    <td>
                                        <textarea name="vulnerabilities[]" minlength="30" rows="3" placeholder="List of vulnerabilities affecting applications (e.g., SQL injection)." class="form-control"></textarea>
                                    </td>
                                    <td>
                                        <textarea name="description[]" minlength="30" rows="3" placeholder="Potential for data breaches, unauthorized access to application functionality." class="form-control"></textarea>
                                    </td>
                                    <td>
                                        <select id="risk_level" class="form-select" name="risk_level[]" required>
                                            <option value="">Select</option>
                                            <option value="Low">Low</option>
                                            <option value="Medium">Medium</option>
                                            <option value="High">High</option>
                                            <option value="Critical">Critical</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Data
                                        <input type="hidden" name="asset_class_name[]" value="{{ 'Data' }}" />
                                    </td>
                                    <td>
                                        <textarea name="vulnerabilities[]" minlength="30" rows="3" placeholder="List of vulnerabilities affecting data security (e.g., weak encryption)." class="form-control"></textarea>
                                    </td>
                                    <td>
                                        <textarea name="description[]" minlength="30" rows="3" placeholder="Risk of data breaches, unauthorized access to sensitive information." class="form-control"></textarea>
                                    </td>
                                    <td>
                                        <select id="risk_level" class="form-select" name="risk_level[]" required>
                                            <option value="">Select</option>
                                            <option value="Low">Low</option>
                                            <option value="Medium">Medium</option>
                                            <option value="High">High</option>
                                            <option value="Critical">Critical</option>
                                        </select>
                                    </td>
                                </tr>
                                @else
                                @foreach($vaptAssetClassWiseImpacts as $impacts)
                                <tr>
                                    <td>{{ $impacts['asset_class_name'] }}
                                        <input type="hidden" name="asset_class_name[]" value="{{ $impacts['asset_class_name'] }}" />
                                    </td>
                                    <td>
                                        @if($impacts['asset_class_name'] == 'Network Infrastructure')
                                        <textarea name="vulnerabilities[]" minlength="30" rows="3" placeholder="List of vulnerabilities affecting network infrastructure (e.g., router misconfigurations)." class="form-control">{{ $impacts['vulnerabilities'] }}</textarea>
                                        @elseif($impacts['asset_class_name'] == 'Servers')
                                        <textarea name="vulnerabilities[]" minlength="30" rows="3" placeholder="List of vulnerabilities affecting servers (e.g., outdated software)." class="form-control">{{ $impacts['vulnerabilities'] }}</textarea>
                                        @elseif($impacts['asset_class_name'] == 'Endpoints')
                                        <textarea name="vulnerabilities[]" minlength="30" rows="3" placeholder="List of vulnerabilities affecting endpoints (e.g., unpatched operating systems)." class="form-control">{{ $impacts['vulnerabilities'] }}</textarea>
                                        @elseif($impacts['asset_class_name'] == 'Applications')
                                        <textarea name="vulnerabilities[]" minlength="30" rows="3" placeholder="List of vulnerabilities affecting applications (e.g., SQL injection)." class="form-control">{{ $impacts['vulnerabilities'] }}</textarea>
                                        @elseif($impacts['asset_class_name'] == 'Data')
                                        <textarea name="vulnerabilities[]" minlength="30" rows="3" placeholder="List of vulnerabilities affecting data security (e.g., weak encryption)." class="form-control">{{ $impacts['vulnerabilities'] }}</textarea>
                                        @else
                                        <textarea name="vulnerabilities[]" minlength="30" rows="3" placeholder="Enter Vulnerabilities" class="form-control">{{ $impacts['vulnerabilities'] }}</textarea>
                                        @endif

                                    </td>
                                    <td>
                                        @if($impacts['asset_class_name'] == 'Network Infrastructure')
                                        <textarea name="description[]" rows="3" minlength="30" placeholder="Potential for unauthorized access to network resources, disruption of services." class="form-control">{{ $impacts['description'] }}</textarea>
                                        @elseif($impacts['asset_class_name'] == 'Servers')
                                        <textarea name="description[]" rows="3" minlength="30" placeholder="Risk of data breaches, server compromise leading to service disruption." class="form-control">{{ $impacts['description'] }}</textarea>
                                        @elseif($impacts['asset_class_name'] == 'Endpoints')
                                        <textarea name="description[]" rows="3" minlength="30" placeholder="Increased risk of malware infections, unauthorized access to sensitive data." class="form-control">{{ $impacts['description'] }}</textarea>
                                        @elseif($impacts['asset_class_name'] == 'Applications')
                                        <textarea name="description[]" rows="3" minlength="30" placeholder="Potential for data breaches, unauthorized access to application functionality." class="form-control">{{ $impacts['description'] }}</textarea>
                                        @elseif($impacts['asset_class_name'] == 'Data')
                                        <textarea name="description[]" rows="3" minlength="30" placeholder="Risk of data breaches, unauthorized access to sensitive information." class="form-control">{{ $impacts['description'] }}</textarea>
                                        @else
                                        <textarea name="description[]" rows="3" minlength="30" placeholder="Enter Description" class="form-control">{{ $impacts['description'] }}</textarea>
                                        @endif
                                    </td>
                                    <td>
                                        <select id="risk_level" class="form-select" name="risk_level[]" required>
                                            <option value="">Select</option>
                                            <option value="Low" {{ isset($impacts['risk_level']) && $impacts['risk_level'] == 'Low' ? 'selected' : '' }}>Low</option>
                                            <option value="Medium" {{ isset($impacts['risk_level']) && $impacts['risk_level'] == 'Medium' ? 'selected' : '' }}>Medium</option>
                                            <option value="High" {{ isset($impacts['risk_level']) && $impacts['risk_level'] == 'High' ? 'selected' : '' }}>High</option>
                                            <option value="Critical" {{ isset($impacts['risk_level']) && $impacts['risk_level'] == 'Critical' ? 'selected' : '' }}>Critical</option>
                                        </select>
                                    </td>
                                </tr>
                                @endforeach
                                @endif
                                </tbody>
                            </table>
                        </div>
                        <!-- Submit Button -->
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <!-- <button type="submit" class="btn btn-primary">
                                    Submit
                                </button> -->
                                <button value="Save" type="submit" class="btn btn-primary">
                                    Save
                                </button>
                                <!-- <button type="submit" name="button_action" id="baselineButton" value="Baseline" class="btn btn-success">
                                    BASELINE
                                </button> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>