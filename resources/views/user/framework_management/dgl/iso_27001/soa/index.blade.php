@extends('user.layouts.layout')
@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid">
        @include('user.partials.flash')
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{$title}}
                </h2>
            </div>
        </div>
    </div>
</div>
<div class="container mt-4">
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
        <table class="table table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>Control Category</th>
                    <th>Control No.</th>
                    <th>Control Name</th>
                    <th>Controls Description</th>
                    <th>Type Of Control</th>
                    <th>Control Confidentiality</th>
                    <th>Preserve Integrity</th>
                    <th>Ensure Availability</th>
                    <th>Applicability</th>
                    <th>Justification if 'Not Applicable'</th>
                    <th>Implementation Status</th>
                    <th>Compensatory Controls if Status is 'Planned'</th>
                    <th>Policy</th>
                    <th>Process</th>
                    <th>Procedure</th>
                    <th>Template</th>
                </tr>
            </thead>
            <tbody>
                @foreach($soa_details['soa_details'] as $detail)
                <input type="hidden" name="soa_detail_ids[]" value="{{$detail['id']}}">
                <tr>
                    <td>{{$detail['control_category']}}</td>
                    <td>{{$detail['control_no']}}</td>
                    <td>{{$detail['control_name']}}</td>
                    <td>
                        <?php echo $detail['control_description']; ?>
                    <td>
                        <select class="form-control" name="type_of_control[]">
                            <option value="">Select</option>
                            @foreach($control_types as $type)
                            <option value="{{$type['value']}}" @if($detail['type_of_control']==$type['value']) selected @endif>{{$type['value']}}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <select class="form-control" name="control_confidentiality[]">
                            <option value="">Select</option>
                            @foreach($yesno_array as $yesNo)
                            <option value="{{$yesNo}}" @if($detail['control_confidentiality']==$yesNo) selected @endif>{{$yesNo}}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <select class="form-control" name="preserve_integrity[]">
                            <option value="">Select</option>
                            @foreach($yesno_array as $yesNo)
                            <option value="{{$yesNo}}" @if($detail['preserve_integrity']==$yesNo) selected @endif>{{$yesNo}}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <select class="form-control" name="ensure_availability[]">
                            <option value="">Select</option>
                            @foreach($yesno_array as $yesNo)
                            <option value="{{$yesNo}}" @if($detail['ensure_availability']==$yesNo) selected @endif>{{$yesNo}}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <select class="form-control" name="applicability[]">
                            <option value="">Select</option>
                            @foreach($yesno_array as $yesNo)
                            <option value="{{$yesNo}}" @if($detail['applicability']==$yesNo) selected @endif>{{$yesNo}}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <textarea name="justification[]"><?php echo $detail['justification']; ?></textarea>
                    </td>
                    <td>
                        <select class="form-control" name="implementation_status[]">
                            <option value="">Select</option>
                            @foreach($implementation_status as $status)
                            <option value="{{$status['value']}}" @if($detail['implementation_status']==$status['value']) selected @endif>{{$status['value']}}</option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <textarea name="compensatory_controls[]"><?php echo $detail['compensatory_controls']; ?></textarea>
                    </td>
                    <td>{{$detail['policy']}}</td>
                    <td>{{$detail['process']}}</td>
                    <td>{{$detail['procedure']}}</td>
                    <td>{{$detail['template']}}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="card-footer bg-transparent mt-auto">
            <div class="btn-list justify-content-center">
                <button type="submit" class="btn btn-primary">
                    Submit
                </button>
            </div>
        </div>
    </form>
</div>
@stop
@section('javascript')
@parent
<script type="text/javascript">
    var ajaxUrl = '{{ route("user.iso27001.soa.update") }}';
</script>
@include('user.iso_services.iso_27001.soa.partials.scripts')
@stop