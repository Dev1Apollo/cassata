@if($basic_info['type'] =="create" || (isset($pbd['created_by']) && auth()->user()->id == $pbd['created_by']))
<div class="form-floating">
    @if(isset($detail['initial_check']) && $detail['initial_check'] == "Yes")
    <input type="hidden" name="initial_check[]" value="{{$detail['initial_check']}}">
    @endif
    <select class="form-select" aria-label="Floating label select example" @if(isset($detail['initial_check']) &&
        $detail['initial_check']=="Yes" ) disabled @else name="initial_check[]" required @endif>
        <option value="">Please Select</option>
        @foreach($yesno_array as $yesNo)
        <option value="{{$yesNo}}" @if(isset($detail['initial_check']) && $detail['initial_check']==$yesNo) selected
            @endif>{{$yesNo}}</option>
        @endforeach
    </select>
    <label for="floatingSelect">INITIAL CHECK</label>
</div>
<br>
@if(isset($detail['owner_notes_info']) && !empty($detail['owner_notes_info']))
<p class="form-control"><a class="ownerNotesSummary" href="javascript:;"
        data-modal_id="OwnerNotesModal-{{$detail['id']}}">INITIAL CHECK NOTES</a></p>
@include('user.privacy_services.risk_assessment.pbds.partials.owner_notes_summary')
@endif
@if(isset($detail['final_check']) && !empty($detail['final_check']))
<div class="form-floating">
    <select class="form-select" aria-label="Floating label select example" disabled>
        <option value="">Please Select</option>
        @foreach($yesno_array as $yesNo)
        <option value="{{$yesNo}}" @if(isset($detail['final_check']) && $detail['final_check']==$yesNo) selected @endif>
            {{$yesNo}}</option>
        @endforeach
    </select>
    <label for="floatingSelect">FINAL CHECK</label>
</div>
<br>
@endif
@if(isset($detail['status']))
<p class="form-control" @if(empty($detail['status'])) style="display: none;" @endif>Status : {{$detail['status']}}</p>
@endif
@if(isset($detail['reviewer_notes_info']) && !empty($detail['reviewer_notes_info']))
<p class="form-control"><a class="reviewerNotesSummary" href="javascript:;"
        data-modal_id="ReviewerNotesModal-{{$detail['id']}}">FINAL CHECK NOTES</a></p>
@include('user.privacy_services.risk_assessment.pbds.partials.reviewer_notes_summary')
@endif
@if(isset($detail['status']) && $detail['status'] =="Pass")
@else
<textarea class="form-control" minlength="30" name="owner_notes[{{$dkey}}]" rows="10" cols="50"
    placeholder="Enter notes here..."></textarea>
<small class="text-muted">Minimum 30 characters required.</small>
@endif
@endif
@if($basic_info['type'] =="edit" && auth()->user()->id == $pbd['assigned_to'])
<div class="form-floating">
    <input type="hidden" name="initial_check[]" value="{{$detail['initial_check']}}">
    <select class="form-select" aria-label="Floating label select example" disabled>
        <option value="">Please Select</option>
        @foreach($yesno_array as $yesNo)
        <option value="{{$yesNo}}" @if(isset($detail['initial_check']) && $detail['initial_check']==$yesNo) selected
            @endif>{{$yesNo}}</option>
        @endforeach
    </select>
    <label for="floatingSelect">INITIAL CHECK</label>
</div>
<br>
@if(isset($detail['owner_notes_info']) && !empty($detail['owner_notes_info']))
<p class="form-control"><a class="ownerNotesSummary" href="javascript:;"
        data-modal_id="OwnerNotesModal-{{$detail['id']}}">INITIAL CHECK NOTES</a></p>
@include('user.privacy_services.risk_assessment.pbds.partials.owner_notes_summary')
@endif
<div class="form-floating">
    @if(isset($detail['status']) && $detail['status'] == "Pass")
    <input type="hidden" name="final_check[]" value="{{$detail['final_check']}}">
    @endif
    <select class="form-select finalCheck" aria-label="Floating label select example" name="final_check[]"
        @if(isset($detail['status']) && $detail['status']=="Pass" ) disabled @else required @endif>
        <option value="">Please Select</option>
        @foreach($yesno_array as $yesNo)
        <option data-initial_check="{{$detail['initial_check']}}" value="{{$yesNo}}" @if(isset($detail['final_check'])
            && $detail['final_check']==$yesNo) selected @endif>{{$yesNo}}</option>
        @endforeach
    </select>
    <label for="floatingSelect">FINAL CHECK</label>
</div>
<br>
<p class="form-control finalStatus" @if(empty($detail['status'])) style="display: none;" @endif>Status :
    {{$detail['status']}}</p>
@if(isset($detail['reviewer_notes_info']) && !empty($detail['reviewer_notes_info']))
<p class="form-control"><a class="reviewerNotesSummary" href="javascript:;"
        data-modal_id="ReviewerNotesModal-{{$detail['id']}}">FINAL CHECK NOTES</a></p>
@include('user.privacy_services.risk_assessment.pbds.partials.reviewer_notes_summary')
@endif
<textarea class="form-control" minlength="30" name="reviewer_notes[]" rows="10" cols="50"
    placeholder="Enter notes here..."></textarea>
<small class="text-muted">Minimum 30 characters required.</small>
@endif

@include('user.privacy_services.risk_assessment.pbds.partials.note_description')