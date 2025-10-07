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
                            <input type="hidden" name="year" value="{{ $year ?? '' }}">
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <div class="form-label">{{ __('Assessment Id') }}</div>
                                        <input name="assessment_id" readonly @if(!empty($vaptAssetClassWise) && $vaptAssetClassWise['is_final']==1) {{ 'readonly disabled' }} @endif type="text" value="{{ $ReferenceId ?? ''  }}" class="form-control" placeholder="{{ __('Enter Assessment ID') }}" />
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Asset Class') }}</div>
                                        <input name="asset_class" type="hidden" value="{{ !empty($finding['asset_class']) ? $finding['asset_class'] : ''  }}" class="form-control" placeholder="{{ __('Enter Asset Class') }}" />
                                        <select class="form-select" readonly disabled name="asset_class">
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
                                        <div class="form-label required">{{ __('Tag Vulnerability ID') }}</div>
                                        @php
                                        $selectedVulnerabilities = collect($vaptAssetClassWise['vulnerabilities'] ?? [])->pluck('tag_vulnerability_id')->toArray();
                                        @endphp
                                        <select name="tag_vulnerability_id[]" @if(!empty($vaptAssetClassWise) && $vaptAssetClassWise['is_final']==1) {{ 'readonly disabled' }} @endif class="select2" multiple>
                                            <option value="">Select Stage</option>
                                            @foreach($vaptFindingDetails as $detail)
                                            <option value="{{ $detail['vulnerability_id'] }}" {{ in_array($detail['vulnerability_id'], $selectedVulnerabilities) ? 'selected' : '' }}>{{ $detail['vulnerability_id'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-label required">{{ __('Status') }}</div>
                                        <select name="status" @if(!empty($vaptAssetClassWise) && $vaptAssetClassWise['is_final']==1) {{ 'readonly disabled' }} @endif class="form-control">
                                            <option value="">Select Status</option>
                                            <option value="Open" {{ !empty($vaptAssetClassWise['status']) && $vaptAssetClassWise['status']=="Open" ? 'selected' : ''  }}>Open</option>
                                            <option value="Close" {{ !empty($vaptAssetClassWise['status']) && $vaptAssetClassWise['status']=="Close" ? 'selected' : ''  }}>Close</option>
                                        </select>
                                    </div>

                                </div>

                                <!-- ['vulnerabilities'] -->
                                <div id="vulnerability-container">
                                    @if(!empty($vaptAssetClassWise))
                                    @foreach ($vaptAssetClassWise['impact'] as $impact)
                                    <div class="row g-3 mt-1 vuln-row">
                                        <div class="col-md">
                                            <div class="form-label required">{{ __('Vulnerabilities') }}</div>
                                            <input name="vulnerabilities[]" @if(!empty($vaptAssetClassWise) && $vaptAssetClassWise['is_final']==1) {{ 'readonly disabled' }} @endif value="{{ $impact['vulnerabilities'] ?? '' }}" readonly placeholder="List of vulnerabilities affecting network infrastructure (e.g., router misconfigurations)." class="form-control" />
                                        </div>
                                        <div class="col-md">
                                            <div class="form-label required">{{ __('Impact Description') }}</div>
                                            <textarea name="description[]" minlength="30" @if(!empty($vaptAssetClassWise) && $vaptAssetClassWise['is_final']==1) {{ 'readonly disabled' }} @endif rows="3" placeholder="Potential for unauthorized access to network resources, disruption of services." class="form-control">{{ $impact['description'] ?? '' }}</textarea>
                                            <small class="text-muted">Minimum 30 characters required.</small>
                                        </div>
                                        <div class="col-md">
                                            <div class="form-label required">{{ __('Impact Level') }}</div>
                                            <select class="form-select" @if(!empty($vaptAssetClassWise) && $vaptAssetClassWise['is_final']==1) {{ 'readonly disabled' }} @endif name="impact_level[]" required onchange="updateSelectColor(this)">
                                                <option value="">Select</option>
                                                @foreach(ratingsMaster('impact_rating') as $rating)
                                                <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}" @if(isset($impact['impact_level']) && $impact['impact_level']==$rating['value']) selected @endif>{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md">
                                            <div class="form-label required">{{ __('Probability') }}</div>
                                            <select class="form-select" @if(!empty($vaptAssetClassWise) && $vaptAssetClassWise['is_final']==1) {{ 'readonly disabled' }} @endif name="probability[]" required onchange="updateSelectColor(this)">
                                                <option value="">Select</option>
                                                @foreach(ratingsMaster('impact_rating') as $rating)
                                                <option style="background-color:{{$rating['color_code']}}" data-color="{{$rating['color_code']}}" value="{{$rating['value']}}" @if(isset($impact['probability']) && $impact['probability']==$rating['value']) selected @endif>{{$rating['value']}} - {{$rating['display_value']}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md">
                                            <?php
                                            $risk_level = "";
                                            $impact_level = $impact['impact_level'];
                                            $probability = $impact['probability'];
                                            $riskScore = $impact_level * $probability;
                                            $bgColor = "";
                                            if ($riskScore > 20) {
                                                $risk_level = "Critical";
                                                $bgColor = "#FF0000"; // Red
                                            } else if ($riskScore >= 16) {
                                                $risk_level = "High";
                                                $bgColor = "#ED7D31"; // Orange
                                            } else if ($riskScore >= 6) {
                                                $risk_level = "Medium";
                                                $bgColor = "#FFC000"; // Yellow
                                            } else {
                                                $risk_level = "Low";
                                                $bgColor = "#008000"; // Green
                                            }
                                            ?>
                                            <div class="risk-rating-container">
                                                <b>Risk Rating:</b>
                                                <span class="form-control risk-rating" style="background-color: {{ $bgColor }}; color: black;">{{ $risk_level }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                    @endif

                                </div>
                            </div>

                        </div>
                        <!-- Submit Button -->
                        @if(!empty($vaptAssetClassWise) && $vaptAssetClassWise['is_final']==1)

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