<!-- resources/views/incidents/create.blade.php -->
<div class="page-header d-print-none">
    <div class="container-fluid">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{$title}}
                </h2>
            </div>
            <!-- <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route('user.process_management.im.index') }}"
                        class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                </div>
            </div> -->
        </div>
    </div>
</div>

<div class="page-header d-print-none">
    <div class="container-fluid">
        <form id="HighLevelProcessForm" method="POST" action="javascript:;" autocomplete="off"
            enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="year" value="{{ $year }}">
            <!-- Section 1: Basic Information -->
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="col-md-12">
                                        <div class="text-center">
                                            <img src="{{ asset('assets/softwareImage/data-breach-workflow.jpeg') }}"
                                                alt="Data Breach Incident Management Workflow" class="img-fluid">
                                        </div>
                                        <input type="hidden" name="name" value="{{ $tenant['tenant_name'] }}" />
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="col-md-12">
                                        <label><strong> {{ $tenant['tenant_name'] }}'s Data Breach Incident Management
                                                Process:</strong></label>
                                        <?php $ProcessDocs = array(); ?>
                                        @if(isset($process))
                                        <?php  $ProcessDocs = array_column($process->toArray(), 'document_id'); ?>
                                        @endif
                                        <select name="process_documents[]" class="form-control select2" multiple>
                                            @foreach($documents as $document)
                                            <option value="{{ $document['id'] }}"
                                                @if(in_array($document['id'],$ProcessDocs)) selected="" @endif>
                                                {{ $document['document_name'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <label><strong>{{ $tenant['tenant_name'] }}'s Data Breach Incident Management
                                                Procedure:</strong></label>
                                        <?php $ProcedureDocs = array(); ?>
                                        @if(isset($procedure))
                                        <?php  $ProcedureDocs = array_column($procedure->toArray(), 'document_id'); ?>
                                        @endif
                                        <select name="procedure_documents[]" class="form-control select2" multiple>
                                            @foreach($documents as $document)
                                            <option value="{{ $document['id'] }}"
                                                @if(in_array($document['id'],$ProcedureDocs)) selected="" @endif>
                                                {{ $document['document_name'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <br />
                                    <button type="submit" class="btn btn-primary float-end">Save</button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>


@push('scripts')
<script>
$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Select documents",
        allowClear: true
    });
});
</script>
@endpush