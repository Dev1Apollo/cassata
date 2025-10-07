@extends('user.layouts.layout')
@section('content')
<style>
/* Table container styling */
.table-responsive-container {
    position: relative;
    width: 100%;
    overflow: auto;
    max-height: 70vh;
    border: 1px solid #dee2e6;
    margin-bottom: 20px;
}

/* Sticky headers */
#SoaTable thead th {
    position: sticky;
    top: 0;
    z-index: 10;
    background-color: #854771 !important !important;
    color: white !important;
}

/* Table styling */
#SoaTable {
    width: 100%;
    margin-bottom: 0;
    white-space: nowrap;
    text-wrap: auto;
}

/* Fixed first column */
/*#SoaTable td:first-child,
#SoaTable th:first-child {
    position: sticky;
    left: 0;
    background-color: white;
    z-index: 5;
}*/

/*#SoaTable th:first-child {
    z-index: -10;
    background-color: #854771 !important !important;
}
*/
/* Textarea styling */
#SoaTable textarea {
    width: 100%;
    min-height: 80px;
    resize: vertical;
}

/* Scrollbar styling */
.table-responsive-container::-webkit-scrollbar {
    height: 8px;
    width: 8px;
}

.table-responsive-container::-webkit-scrollbar-thumb {
    background: #854771 !important;
    border-radius: 4px;
}

.table-responsive-container::-webkit-scrollbar-track {
    background: #f1f1f1;
}

/* Control description formatting */
#SoaTable td:nth-child(4) {
    white-space: normal;
    /* max-width: 300px;
    min-width: 200px; */
}
</style>
<div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.partials.flash')
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{$title}}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <select class="form-select" name="past_year">
                        <option value="">{{ __('View Past Profile') }}</option>
                        @for($y = 2024; $y<=date('Y');$y++) <option value="{{$y}}" @if($year==$y) {{ 'selected' }}
                            @endif>{{$y}}</option>
                            @endfor
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid mt-4" style="overflow-x:auto">
    <?php
    // // dd($maxControlNoByCategory);
    $groupedCategories = [];
    $lastControlNoByCategory = [];

    // Group items by control_category
    foreach ($soa_details['soa_details'] as $item) {
        $category = $item['control_category'];
        if (!isset($groupedCategories[$category])) {
            $groupedCategories[$category] = [];
        }
        $groupedCategories[$category][] = $item;
    }

    // Find the last control_no for each category
    foreach ($groupedCategories as $category => $items) {
        $lastItem = end($items); // Get the last item in the category
        $lastControlNoByCategory[$category] = $lastItem['control_no'];
    }


    ?>
    <form id="SoaForm" action="javascript:;">@csrf
        <input type="hidden" name="year" value="{{ $year ?? date('Y') }}">
        <input type="hidden" name="iso_soa_id" value="{{ $soa_details['id'] ?? 0 }}">
        <div class="position-relative table-responsive-container">
            <table class="table table-bordered table-striped" id="SoaTable">
                <thead class="thead-dark">
                    <tr>
                        <th style="font-weight: bold;background-color: #B784A7; color: white;">Control Category</th>
                        <th style="font-weight: bold;background-color: #B784A7; color: white;">Control No.</th>
                        <th style="font-weight: bold;background-color: #B784A7; color: white;">Control Name</th>
                        <th style="font-weight: bold;background-color: #B784A7; color: white;">Controls Description</th>
                        <th style="font-weight: bold;background-color: #B784A7; color: white;">Type Of Control</th>
                        <th style="font-weight: bold;background-color: #B784A7; color: white;">Control Confidentiality
                        </th>
                        <th style="font-weight: bold;background-color: #B784A7; color: white;">Preserve Integrity</th>
                        <th style="font-weight: bold;background-color: #B784A7; color: white;">Ensure Availability</th>
                        <th style="font-weight: bold;background-color: #B784A7; color: white;">Applicability</th>
                        <th style="font-weight: bold;background-color: #B784A7; color: white;">Justification if 'Not
                            Applicable'</th>
                        <th style="font-weight: bold;background-color: #B784A7; color: white;">Implementation Status
                        </th>
                        <th style="font-weight: bold;background-color: #B784A7; color: white;">Compensatory Controls if
                            Status is 'Planned'</th>
                        <!-- <th style="font-weight: bold;background-color: #B784A7; color: white;">Policy</th>
                        <th style="font-weight: bold;background-color: #B784A7; color: white;">Process</th>
                        <th style="font-weight: bold;background-color: #B784A7; color: white;">Procedure</th>
                        <th style="font-weight: bold;background-color: #B784A7; color: white;">Template</th> -->
                        <th style="font-weight: bold;background-color: #B784A7; color: white;">Supporting Artifacts</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lastControlNoByCategory as $key => $value)
                    <input type="hidden" name="{{ $key }}" id="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    @foreach($soa_details['soa_details'] as $detail)

                    <input type="hidden" name="soa_detail_ids[]" value="{{$detail['id']}}">
                    <tr style="text-align: center;">
                        <td>{{$detail['control_category']}}</td>
                        <td style="font-weight: bold;">{{$detail['control_no']}}</td>
                        <td>{{$detail['control_name']}}</td>
                        <td style="text-align: left;">
                            <?php echo $detail['control_description']; ?>
                        <td>
                            @if(isset($soa_details['is_final']) && $soa_details['is_final'] ==1)
                            <select class="form-control" name="type_of_control[]" disabled="">
                                <option value="">Select</option>
                                @foreach($control_types as $type)
                                <option value="{{$type['value']}}" @if($detail['type_of_control']==$type['value'])
                                    selected @endif>{{$type['value']}}</option>
                                @endforeach
                            </select>
                            @else
                            <select class="form-control" name="type_of_control[]">
                                <option value="">Select</option>
                                @foreach($control_types as $type)
                                <option value="{{$type['value']}}" @if($detail['type_of_control']==$type['value'])
                                    selected @endif>{{$type['value']}}</option>
                                @endforeach
                            </select>
                            @endif
                        </td>
                        <td>
                            @if(isset($soa_details['is_final']) && $soa_details['is_final'] ==1)
                            <select class="form-control" name="control_confidentiality[]" disabled="">
                                <option value="">Select</option>
                                @foreach($yesno_array as $yesNo)
                                <option value="{{$yesNo}}" @if($detail['control_confidentiality']==$yesNo) selected
                                    @endif>
                                    {{$yesNo}}</option>
                                @endforeach
                            </select>
                            @else
                            <select class="form-control" name="control_confidentiality[]">
                                <option value="">Select</option>
                                @foreach($yesno_array as $yesNo)
                                <option value="{{$yesNo}}" @if($detail['control_confidentiality']==$yesNo) selected
                                    @endif>
                                    {{$yesNo}}</option>
                                @endforeach
                            </select>
                            @endif
                        </td>
                        <td>
                            @if(isset($soa_details['is_final']) && $soa_details['is_final'] ==1)
                            <select class="form-control" name="preserve_integrity[]" disabled="">
                                <option value="">Select</option>
                                @foreach($yesno_array as $yesNo)
                                <option value="{{$yesNo}}" @if($detail['preserve_integrity']==$yesNo) selected @endif>
                                    {{$yesNo}}</option>
                                @endforeach
                            </select>
                            @else
                            <select class="form-control" name="preserve_integrity[]">
                                <option value="">Select</option>
                                @foreach($yesno_array as $yesNo)
                                <option value="{{$yesNo}}" @if($detail['preserve_integrity']==$yesNo) selected @endif>
                                    {{$yesNo}}</option>
                                @endforeach
                            </select>
                            @endif

                        </td>
                        <td>
                            @if(isset($soa_details['is_final']) && $soa_details['is_final'] ==1)
                            <select class="form-control" name="ensure_availability[]" disabled="">
                                <option value="">Select</option>
                                @foreach($yesno_array as $yesNo)
                                <option value="{{$yesNo}}" @if($detail['ensure_availability']==$yesNo) selected @endif>
                                    {{$yesNo}}</option>
                                @endforeach
                            </select>
                            @else
                            <select class="form-control" name="ensure_availability[]">
                                <option value="">Select</option>
                                @foreach($yesno_array as $yesNo)
                                <option value="{{$yesNo}}" @if($detail['ensure_availability']==$yesNo) selected @endif>
                                    {{$yesNo}}</option>
                                @endforeach
                            </select>
                            @endif
                        </td>
                        <td>
                            @if(isset($soa_details['is_final']) && $soa_details['is_final'] ==1)
                            <select class="form-control" name="applicability[]" disabled="">
                                <option value="">Select</option>
                                @foreach($yesno_array as $yesNo)
                                <option value="{{$yesNo}}" @if($detail['applicability']==$yesNo) selected @endif>
                                    {{$yesNo}}
                                </option>
                                @endforeach
                            </select>
                            @else
                            <select class="form-control" name="applicability[]">
                                <option value="">Select</option>
                                @foreach($yesno_array as $yesNo)
                                <option value="{{$yesNo}}" @if($detail['applicability']==$yesNo) selected @endif>
                                    {{$yesNo}}
                                </option>
                                @endforeach
                            </select>
                            @endif
                        </td>
                        <td>
                            <textarea name="justification[]" minlength="30" @if(isset($soa_details['is_final']) &&
                                $soa_details['is_final']==1) {{ 'readonly' }}
                                @endif><?php echo $detail['justification']; ?></textarea>
                            <br /><small class="text-muted">Minimum 30 characters required.</small>
                        </td>
                        <td>
                            <select class="form-control" name="implementation_status[]">
                                <option value="">Select</option>
                                @foreach($implementation_status as $status)
                                <option value="{{$status['value']}}"
                                    @if($detail['implementation_status']==$status['value']) selected @endif>
                                    {{$status['value']}}</option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <textarea name="compensatory_controls[]"
                                minlength="30"><?php echo $detail['compensatory_controls']; ?></textarea>
                            <br /><small class="text-muted">Minimum 30 characters required.</small>
                        </td>
                        <td>
                            <?php $type = array(); ?>
                            @if(!empty($detail['artifact_type_details']))
                            <?php $type = array_column($detail['artifact_type_details'], 'artifact_type');  ?>
                            @endif
                            @if(isset($soa_details['is_final']) && $soa_details['is_final'] ==1)
                            Artifact Type : <br />
                            <select class="form-control select2" multiple name="category_id[{{$detail['id']}}][]"
                                disabled="">
                                <option value="">Please Select</option>
                                @foreach(categories('document') as $category)
                                <option value="{{$category['id']}}" @if(in_array($category['id'],$type)) selected=""
                                    @endif>{{$category['name']}}
                                </option>
                                @endforeach
                            </select>
                            <br />Link Artifact/s : <br />
                            <?php $docs = array(); ?>
                            @if(!empty($detail['document_details']))
                            <?php $docs = array_column($detail['document_details'], 'document_id');  ?>
                            @endif
                            <select class="select2" multiple name="document[{{$detail['id']}}][]" disabled="">
                                @foreach($documents as $document)
                                <option value="{{$document['id']}}" @if(in_array($document['id'],$docs)) selected=""
                                    @endif>{{$document['document_name']}}</option>
                                @endforeach
                            </select>
                            @else
                            Artifact Type : <br />
                            <select class="form-control select2" multiple name="category_id[{{$detail['id']}}][]">
                                <option value="">Please Select</option>
                                @foreach(categories('document') as $category)
                                <option value="{{$category['id']}}" @if(in_array($category['id'],$type)) selected=""
                                    @endif>{{$category['name']}}
                                </option>
                                @endforeach
                            </select>
                            <br />Link Artifact/s : <br />
                            <?php $docs = array(); ?>
                            @if(!empty($detail['document_details']))
                            <?php $docs = array_column($detail['document_details'], 'document_id');  ?>
                            @endif
                            <select class="select2" multiple name="document[{{$detail['id']}}][]">
                                @foreach($documents as $document)
                                <option value="{{$document['id']}}" @if(in_array($document['id'],$docs)) selected=""
                                    @endif>{{$document['document_name']}}</option>
                                @endforeach
                            </select>
                            @endif

                        </td>
                        <!-- <td>{{$detail['policy']}}</td>
                        <td>{{$detail['process']}}</td>
                        <td>{{$detail['procedure']}}</td>
                        <td>{{$detail['template']}}</td> -->
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if(isset($soa_details['is_final']) && $soa_details['is_final'] ==0)
        <br>
        <input type="button" class="btn btn-sm btn-primary" id="addNewSoa" value="Add More" />
        @endif
        <div class="card-footer bg-transparent mt-auto">
            <div class="btn-list justify-content-center">
                <button type="submit" name="button_action" class="btn btn-primary" value="Save">
                    Submit
                </button>
                @if(isset($soa_details['is_final']) && $soa_details['is_final'] ==0)
                <button type="submit" name="button_action" id="baselineButton" value="Baseline" class="btn btn-success">
                    BASELINE
                </button>
                @endif
            </div>
        </div>
    </form>
</div>
@stop
@section('javascript')
@parent
<script type="text/javascript">
var ajaxUrl = '{{ route("user.iso27001.soa.update") }}';
$(document).on('change', '[name=past_year]', function() {
    var year = $(this).find(":selected").val();
    window.location.href = base_url + '/user/iso27001/soa/?year=' + year
});
</script>
@include('user.iso_services.iso_27001.soa.partials.scripts')
@stop