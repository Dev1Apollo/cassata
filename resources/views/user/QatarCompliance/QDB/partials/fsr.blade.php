<div class="container-fluid mt-4" style="overflow-x:auto">
    <form id="FsrForm" action="javascript:;">@csrf
        <table class="table table-bordered" id="SoaTable">
            <thead class="thead-dark">
                <tr>
                    <th style="font-weight: bold;background-color: #B784A7; color: white;width: 5%;">Control <br /> Type
                    </th>
                    <th style="font-weight: bold;background-color: #B784A7; color: white;width: 5%;">Section <br />
                        Number</th>
                    <th style="font-weight: bold;background-color: #B784A7; color: white;width: 15%;">Section <br />
                        Name</th>
                    <th style="font-weight: bold;background-color: #B784A7; color: white;width: 30%;">Control /
                        Requirement <br />
                        Description</th>
                    <th style="font-weight: bold;background-color: #B784A7; color: white;width: 10%;">Compliance <br />
                        Status</th>
                    <th style="font-weight: bold;background-color: #B784A7; color: white;width: 20%;">Notes</th>
                    <th style="font-weight: bold;background-color: #B784A7; color: white;width: 10%;">Evidence</th>
                </tr>
            </thead>
            <tbody>
                @foreach($qdbs['qcFsrs'] as $detail)
                <input type="hidden" name="qc_fsr_id[]" value="{{$detail['id']}}">
                <input type="hidden" name="qc_fsr_control_id[]" value="{{$detail['qc_fsr_control_id']}}">

                <input type="hidden" name="SubmissionId[]" value="{{$detail['submission']['id'] ?? ''}}">

                <tr style="text-align: center;">
                    <td>{{$detail['control_type']}}</td>
                    <td style="font-weight: bold;">{{$detail['section_number']}}</td>
                    <td>{{$detail['section_name']}}</td>
                    <td style="text-align: left;">
                        {!! $detail['control_description']; !!}
                    <td>
                        <select class="form-control" name="status[]">
                            <option value="">Select</option>
                            @foreach($control_types as $type)
                            <option value="{{$type['value']}}" @if(isset($detail['submission']) &&
                                $detail['submission']['status']==$type['value']) selected @endif>{{$type['value']}}
                            </option>
                            @endforeach
                        </select>
                    </td>
                    <td>
                        <textarea name="remarks[]"
                            minlength="30"><?php echo $detail['submission']['submission'] ?? ""; ?></textarea>
                        <br /><small class="text-muted">Minimum 30 characters required.</small>
                        @if(isset($detail['submission']['notes']) && $detail['submission']['id'] != "")

                        <!-- <div class="col-md-10"> -->
                        <div class="form-label">&nbsp;</div>
                        <p class="form-control"><a class="SpecificationNotesSummary" href="javascript:;"
                                data-modal_id="SpecificationNotesModal-{{$detail['submission']['id']}}">CHECK
                                NOTES</a></p>
                        @include('user.QatarCompliance.QDB.partials.specification_notes_summary')
                        <!-- </div> -->

                        @endif
                    </td>
                    <td>
                        <select class="form-control" name="document_id[]">
                            <option value="">Select</option>
                            @foreach($qdbs['documents'] as $document)
                            <option value="{{$document['id']}}"
                                @if(isset($detail['submission']['documents'][0]['document_id']) &&
                                $detail['submission']['documents'][0]['document_id']==$document['id']) selected @endif>
                                {{$document['document_name']}}</option>
                            @endforeach
                        </select>
                    </td>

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