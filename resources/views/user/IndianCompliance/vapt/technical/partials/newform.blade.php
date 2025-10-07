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
                    <a href="{{ route('user.am.index') }}" class="btn btn-primary d-none d-sm-inline-block">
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
            @if(isset($assets['id']))
            @method('PUT')
            @endif
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Executive Summary') }}</div>
                                    <input name="executive_summary" type="text" value="{{ !empty($assets['executive_summary']) ? $assets['executive_summary'] : ''  }}" class="form-control" placeholder="{{ __('Enter Executive Summary') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Assessment Scope') }}</div>
                                    <input name="assessment_scope" type="text" value="{{ !empty($assets['assessment_scope']) ? $assets['assessment_scope'] : ''  }}" class="form-control" placeholder="{{ __('Enter Assessment Scope') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Methodology') }}</div>
                                    <input name="methodology" type="text" value="{{ !empty($assets['methodology']) ? $assets['methodology'] : ''  }}" class="form-control" placeholder="{{ __('Enter Methodology') }}" />
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md">
                                    <div class="form-label">{{ __('Findings') }}</div>
                                    <input name="findings" type="text" value="{{ !empty($assets['findings']) ? $assets['findings'] : ''  }}" class="form-control" placeholder="{{ __('Enter Findings') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Remediation Guidance') }}</div>
                                    <input name="remediation_guidance" type="text" value="{{ !empty($assets['remediation_guidance']) ? $assets['remediation_guidance'] : ''  }}" class="form-control" placeholder="{{ __('Enter Remediation Guidance') }}" />
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('Conclusion') }}</div>
                                    <input name="conclusion" type="text" value="{{ !empty($assets['conclusion']) ? $assets['conclusion'] : ''  }}" class="form-control" placeholder="{{ __('Enter Conclusion') }}" />
                                </div>
                            </div>
                            <div class="row g-3 mt-1">
                                <div class="col-md-4">
                                    <div class="form-label required">{{ __('Appendices') }}</div>
                                    <input name="appendices" type="text" value="{{ !empty($assets['appendices']) ? $assets['appendices'] : ''  }}" class="form-control" placeholder="{{ __('Enter Appendices') }}" />
                                </div>
                            </div>
                        </div>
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