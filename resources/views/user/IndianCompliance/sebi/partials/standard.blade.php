<!-- Page body -->
<div class="page-body">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <form id="SebiStandardForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
                    <input type="hidden" name="id" value="{{ $SebiBasicFrom['id'] ?? '' }}" />
                    <input type="hidden" name="year" value="{{ $year ?? '' }}" />
                    <div class="table-responsive">
                        <div id="table-default" style="  overflow-x: auto;">
                            <table class="table table-stripped table-bordered table-responsive " id="Datatable">
                                <thead class="text-center">
                                    <tr>
                                        <th width="5%" style="background-color: #B784A7; color: white;">
                                            <!-- {{ __('Cyber Resilience Goal') }} -->
                                            Cyber Resilience<br /> Goal
                                        </th>
                                        <th width="5%" style="background-color: #B784A7; color: white;">
                                            <!-- {{ __('Cyber Security Function') }} -->
                                            Cyber Security<br /> Function
                                        </th>
                                        <th width="5%" style="background-color: #B784A7; color: white;">
                                            <!-- {{ __('Control Number') }} -->
                                            Control<br /> Number
                                        </th>
                                        <th width="5%" style="background-color: #B784A7; color: white;">
                                            {{ __('Provision') }}
                                        </th>
                                        <th width="5%" style="background-color: #B784A7; color: white;">
                                            {{ __('Objective') }}
                                        </th>
                                        <th width="10%" style="background-color: #B784A7; color: white;">
                                            <!-- {{ __('Standard Code') }} -->
                                            Standard<br /> Code
                                        </th>
                                        <th width="10%" style="background-color: #B784A7; color: white;">
                                            {{ __('Standard Name') }}
                                        </th>
                                        <th width="15%" style="background-color: #B784A7; color: white;">
                                            {{ __('Applicability') }}
                                        </th>
                                        <th width="15%" style="background-color: #B784A7; color: white;">
                                            {{ __('Status') }}
                                        </th>
                                        <th width="15%" style="background-color: #B784A7; color: white;">
                                            {{ __('Remarks') }}
                                        </th>

                                    </tr>
                                </thead>
                                <tbody class="table-tbody text-center">
                                    <?php $i = 1; ?>
                                    @foreach($sebi_cscrfs['sebi_cscrf'] as $sebi_cscrf)
                                    <tr>
                                        <td>
                                            {{ $sebi_cscrf->CyberResilienceGoal }}
                                        </td>
                                        <td>
                                            {{ $sebi_cscrf->CybersecurityFunction }}
                                        </td>
                                        <td>
                                            {{ $sebi_cscrf->ControlNumber }}
                                        </td>
                                        <td>
                                            {!! $sebi_cscrf->Provision !!}
                                        </td>
                                        <td style='text-align: left;'>
                                            {!! $sebi_cscrf->Objective !!}
                                        </td>
                                        <td style='text-align: left;'>
                                            {{ $sebi_cscrf->StandardCode }}
                                        </td>
                                        <td style='text-align: left;'>
                                            {!! $sebi_cscrf->StandardName !!}
                                        </td>
                                        <td>
                                            <select name="applicability" class="form-control">
                                                <option value="">Select</option>
                                                <option value="Applicable" @if(isset($SebiBasicFrom['applicability']) && $SebiBasicFrom['applicability']=='Applicable' ) {{ 'selected' }} @endif>Applicable</option>
                                                <option value="Exempted" @if(isset($SebiBasicFrom['applicability']) && $SebiBasicFrom['applicability']=='Exempted' ) {{ 'selected' }} @endif>Exempted</option>
                                            </select>
                                        </td>
                                        <td>
                                            <select name="status" class="form-control">
                                                <option value="">Select</option>
                                                <option value="Compliant" @if(isset($SebiBasicFrom['status']) && $SebiBasicFrom['status']=='Compliant' ) {{ 'selected' }} @endif>Compliant</option>
                                                <option value="In-Progress" @if(isset($SebiBasicFrom['status']) && $SebiBasicFrom['status']=='In-Progress' ) {{ 'selected' }} @endif>In-Progress</option>
                                            </select>
                                        </td>
                                        <td>
                                            <textarea class="form-control" type="text" minlength="30" rows="3" name="remarks" placeholder="Enter Remarks">
                                            {{ isset($SebiBasicFrom['remarks']) && $SebiBasicFrom['status'] != "" ? $SebiBasicFrom['status'] : "" }}
                                            </textarea>
                                            <small class="text-muted">Minimum 30 characters required.</small>

                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <!-- <div class="form-label required">{{ __('Upload Document') }}</div>
                                    <input type="file" name="files[]" class="form-control" multiple> -->

                            <div class="form-label required">{{ __('Select Document') }}</div>
                            <select name="document_id[]" class="select2 w-100" multiple>
                                <option value="">Please Select</option>
                                <?php $docs = array(); ?>
                                @if(!empty($specification['DocumentSubmission']))
                                <?php $docs = array_column($specification['DocumentSubmission'], 'document_id'); ?>
                                @endif
                                @foreach($sebi_cscrfs['documents'] as $document)
                                <option value="{{ $document['id'] }}" @if(in_array($document['id'],$docs)) selected="" @endif>{{ $document['version'] }} {{ $document['document_name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <br />
                    <div class="card-footer bg-transparent mt-auto">
                        <div class="btn-list justify-content-center">
                            <!-- <button type="submit" class="btn btn-primary">
                                    Submit
                                </button> -->
                            <button name="button_action" value="Save" type="submit" class="btn btn-primary">
                                Save
                            </button>
                            <button type="submit" name="button_action" id="baselineButton" value="Baseline" class="btn btn-success">
                                BASELINE
                            </button>
                        </div>
                    </div>

                </form>

            </div>

        </div>
    </div>
</div>