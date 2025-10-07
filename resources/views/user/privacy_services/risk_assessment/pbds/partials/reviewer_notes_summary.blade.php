<div class="modal modal-blur fade modal-lg" id="ReviewerNotesModal-{{$detail['id']}}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Notes History') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-striped table-bordered">
                  <thead>
                    <tr>
                        <th scope="col">Created On</th>
                      <th scope="col">Created By</th>
                      <th scope="col">Notes</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($detail['reviewer_notes_info'] as $nkey=> $note)
                        <tr>
                          <td>{{formatDateTime($note['created_at'])}}</td>
                          <td>{{$note['created_user']['name']}}</td>
                          <td>
                              <a href="javascript:;" data-modal_id="NoteInfoModal-{{$note['id']}}" class="noteInfo">View Notes</a>
                          </td>
                        </tr>
                    @endforeach
                  </tbody>
                </table>
            </div>
        </div>
    </div>
</div>