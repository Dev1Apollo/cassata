@if(isset($specification['submissions']['csf_specification_notes']) && !empty($specification['submissions']['csf_specification_notes']))
<div class="modal modal-blur fade modal-lg" id="NoteInfoModal-{{$note['id']}}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Notes') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p><?php echo $note['notes']; ?></p>
            </div>
        </div>
    </div>
</div>
@endif

@if(isset($detail['notes']) && !empty($detail['notes']))
<div class="modal modal-blur fade modal-lg" id="NoteInfoModal-{{$note['id']}}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Notes') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p><?php echo $note['notes']; ?></p>
            </div>
        </div>
    </div>
</div>
@endif