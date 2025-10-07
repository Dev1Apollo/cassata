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
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <!-- {{ route("user.risk_assessment.dpia2") }} -->
                    <a href="javascript:history.go(-1)" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container mt-5">
    <h2></h2>
    <form action="{{ route('user.risk_assessment.dpia2.update', $dpia_id) }}" method="post">@csrf
        <input type="hidden" name="step" value="{{$question_step}}">
        <input type="hidden" name="dpia_id" value="{{$dpia_id}}">
        @if($question_step == 1)
        <table class="table table-bordered question-table">
            <thead>
                <tr>
                    <th style="background-color: #B784A7; color: white;" class="text-center">Question</th>
                    <th style="background-color: #B784A7; color: white;" class="text-center">Explanation</th>
                    <th style="background-color: #B784A7; color: white;" class="text-center">Response (YES/NO)</th>
                </tr>
            </thead>
            <tbody>
                <!-- Row 1 -->
                @foreach($questions as $question)
                <?php
                $details = \App\Models\DpiaQuestionDetail::getSelectedAnswer($question, $dpia_details);
                $notes = \App\Models\DpiaQuestionNote::where('dpia_question_id', $question['id'])->get();
                //$notes = \App\Models\DpiaQuestionNote::where(['dpia_question_id' => $question['id'], "dpia_risk_id" => $details['dpia_risk_id']])->get();
                // dd($details);
                ?>
                <tr>
                    <td>{{$question['question']}}</td>
                    <td><?php echo $question['explanation']; ?></td>
                    <td>
                        <select class="form-select" name="answers[{{$question['id']}}]" required {{ !empty($details['answer']) ? 'disabled' : '' }}>
                            <option value="">Select</option>
                            <option value="YES" @if(isset($details['answer']) && $details['answer']=="YES" ) selected @endif>YES</option>
                            <option value="NO" @if(isset($details['answer']) && $details['answer']=="NO" ) selected @endif>NO</option>
                        </select>

                        <!-- Notes area for each question -->
                        <textarea name="notes[{{$question['id']}}]" class="mt-2 form-control" minlength="30" placeholder="Enter notes here">{{ old('notes.'.$question['id']) }}</textarea>
                        <small class="text-muted">Minimum 30 characters required.</small>
                        <p class="form-control mt-2"><a class="ownerNotesSummary" href="javascript:;" data-bs-toggle="modal" data-bs-target="#notesHistoryModal" onclick="loadNotesHistory({{ $question['id'] }}, {{ isset($dpia_details['dpia_id']) ? $dpia_details['dpia_id'] : 'null' }})">INITIAL CHECK NOTES</a></p>

                    </td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="3" class="text-end">
                        <button name="save" type="submit" class="btn btn-primary">Save</button>
                        <button name="save_next" type="submit" href="" class="btn btn-secondary">Save & Next</button>
                    </td>
                </tr>
            </tbody>
        </table>
        @elseif($question_step == 2)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th class="text-center" style="font-weight: 900;">REF #</th>
                    <th class="text-center" style="font-weight: 900;">Requirement</th>
                    <th class="text-center" style="font-weight: 900;">Action</th>
                </tr>

            </thead>
            <tbody>
                @foreach($questions as $question)
                @if($question['dropdown_show'] == 0 && empty($question['ref']))
                <tr>
                    <td colspan="1"><strong>{{$question['requirement']}}</strong></td>
                </tr>
                @elseif($question['dropdown_show'] == 0 && !empty($question['ref']))
                <tr>
                    <td>{{$question['ref']}}</td>
                    <td>{{$question['requirement']}}</td>
                    <td></td>
                </tr>
                @else
                <?php
                $details = \App\Models\DpiaQuestionDetail::getSelectedAnswer($question, $dpia_details);
                $notes = \App\Models\DpiaQuestionNote::where('dpia_question_id', $question['id'])->get();
                ?>

                <tr>
                    <td>{{$question['ref']}}</td>
                    <td>{{$question['requirement']}}</td>
                    <td>
                        <select class="form-control" name="answers[{{$question['id']}}]" required {{ !empty($details['answer']) ? 'disabled' : '' }}>
                            <option value="">Select</option>
                            <option value="YES" @if(isset($details['answer']) && $details['answer']=="YES" ) selected @endif>YES</option>
                            <option value="NO" @if(isset($details['answer']) && $details['answer']=="NO" ) selected @endif>NO</option>
                            <option value="Need to Discuss" @if(isset($details['answer']) && $details['answer']=="Need to Discuss" ) selected @endif>Need to Discuss</option>
                        </select>
                        <!-- Notes area for each question -->
                        <textarea name="notes[{{$question['id']}}]" minlength="30" class="mt-2 form-control" placeholder="Enter notes here">{{ old('notes.'.$question['id']) }}</textarea>
                        <small class="text-muted">Minimum 30 characters required.</small>
                        <!-- Button to trigger modal for Notes History -->

                        <p class="form-control mt-2"><a class="ownerNotesSummary" href="javascript:;" data-bs-toggle="modal" data-bs-target="#notesHistoryModal" onclick="loadNotesHistory({{ $question['id'] }}, {{ $dpia_details['dpia_id'] }})">INITIAL CHECK NOTES</a></p>


                    </td>
                </tr>
                @endif
                @endforeach
                <tr>
                    <td colspan="3" class="text-end">
                        <button type="submit" name="save" class="btn btn-primary">Save</button>
                    </td>
                </tr>
            </tbody>
        </table>
        @endif
    </form>
</div>



<!-- Modal for Notes History -->
<div class="modal fade modal-blur" id="notesHistoryModal" tabindex="-1" aria-labelledby="notesHistoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="notesHistoryModalLabel">Notes History</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Notes Table -->
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Created On</th>
                            <th>Created By</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody id="notesHistoryTable">
                        <!-- Data will be loaded here via JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Viewing Individual Note -->
<div class="modal fade" id="viewNoteModal" tabindex="-1" aria-labelledby="viewNoteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewNoteModalLabel">View Note</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="noteContent"></p>
            </div>
        </div>
    </div>
</div>



<script>
    function loadNotesHistory(questionId, dpia_id) {
        // Make an AJAX request to fetch notes for this question
        $.ajax({
            url: '/user/get-notes-history/' + questionId + '/' + dpia_id,
            method: 'GET',
            success: function(response) {
                let notesTable = '';
                if (response.notes.length > 0) {
                    response.notes.forEach(function(note) {
                        notesTable += `
                        <tr>
                            <td>${new Date(note.created_at).toLocaleDateString()}</td>
                            <td>${note.user.name}</td>
                            <td><a href="#" onclick="showNoteModal('${note.note}'); return false;">View Note</a></td>
                        </tr>`;
                    });
                } else {
                    notesTable = `<tr><td colspan="3">No notes available.</td></tr>`;
                }
                $('#notesHistoryTable').html(notesTable); // Insert into modal table
                $('#notesHistoryModal').modal('show'); // Show the modal
            },
            error: function(err) {
                console.log(err);
            }
        });
    }

    function showNoteModal(note) {
        // Open second modal and display the note content
        $('#noteContent').text(note);
        $('#viewNoteModal').modal('show');
    }
</script>
@endsection