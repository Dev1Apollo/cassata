<div class="modal modal-blur fade modal-lg" id="SpecificationNotesModal-{{$specification['submissions']['SubmissionId']}}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Notes History') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-vcenter table-mobile-md card-table">
                        <thead>
                            <tr>
                                <th>Created On</th>
                                <th>Created By</th>
                                <th>Status</th>
                                <th>Notes</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($specification['submissions']['dmf_specification_notes'] as $nkey=> $note)
                            <tr>
                                <td data-label="Created On">

                                    <div class="d-flex py-1 align-items-center">
                                        <div class="flex-fill">
                                            <div class="font-weight-medium">{{formatDateTime($note['created_at'])}}</div>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Created By">
                                    <div class="d-flex py-1 align-items-center">
                                        <div class="flex-fill">
                                            <div class="font-weight-medium">{{$note['created_user']['name'] ?? ""}}</div>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Status">
                                    <?php $iStatus = "";
                                    if ($note['iStatus'] == 1) {
                                        $iStatus = 'Implemented';
                                    } elseif ($note['iStatus'] == 2) {
                                        $iStatus = 'In Progress';
                                    } elseif ($note['iStatus'] == 3) {
                                        $iStatus = 'Not Applicable';
                                    } else {
                                        $iStatus = '-';
                                    }
                                    ?>
                                    <div class="d-flex py-1 align-items-center">
                                        <div class="flex-fill">
                                            <div class="font-weight-medium">{{ $iStatus }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Notes">

                                    <div class="d-flex py-1 align-items-center">
                                        <div class="flex-fill">
                                            <!-- <div class="font-weight-medium">{!! $note['notes'] !!}</div> -->
                                            <a href="javascript:;" data-modal_id="NoteInfoModal-{{$note['id']}}" class="noteInfo">View Notes</a>
                                            @include('user.KSA_compliance.dmf.partials.note_description')
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>