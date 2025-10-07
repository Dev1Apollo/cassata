<div class="page-header d-print-none">
    <div class="container-fluid">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    {{$title}}
                </h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route("user.departments.index") }}" class="btn btn-primary d-none d-sm-inline-block">
                        @include('user.partials.go_back')
                        {{ __('Go Back') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-fluid">
        <form id="DepartmentForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
            @csrf
            @if(isset($department['id']))
            @method('PUT')
            @endif
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md">
                                    <div class="form-label required">{{ __('Department Name') }}</div>
                                    <input name="name" maxlength="50" type="text" class="form-control"
                                        placeholder="{{ __('Enter Department Name') }}"
                                        value="{{(!empty($department['name']))?$department['name']: '' }}">
                                </div>
                                <div class="col-md">
                                    <div class="form-label">{{ __('HOD') }}</div>
                                    <select name="hod" class="form-select">
                                        <option value="">Please Select</option>
                                        @foreach($users as $user)
                                        <option value="{{$user['id']}}" @if(!empty($department['hod']) &&
                                            $department['hod']==$user['id']) selected @endif>{{$user['name']}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="process-section mt-4">
                                <h5>{{ __('Processes') }}</h5>
                                <div class="process-container">
                                    <!-- Existing processes or empty starter row -->
                                    @if(!empty($department['processes']))
                                    @foreach($department['processes'] as $index => $process)
                                    <div class="process-row row g-3 mb-3" data-index="{{ $index }}">
                                        <div class="col-md-6">
                                            <div class="form-label required">Process Name</div>
                                            <input name="processes[{{ $index }}][name]" type="text"
                                                class="form-control process-name" placeholder="Enter Process Name"
                                                pattern="[A-Za-z ]+" title="Only alphabetic characters allowed"
                                                maxlength="35"
                                                value="{{ old("processes.$index.name", $process['process_name'] ?? '') }}"
                                                required>
                                            <input type="hidden" name="processes[{{ $index }}][id]"
                                                value="{{ $process['id'] ?? '' }}">
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-label required">Process Owner</div>
                                            <select name="processes[{{ $index }}][owner]"
                                                class="form-select process-owner" required>
                                                <option value="">Please Select</option>
                                                @foreach($users as $user)
                                                <option value="{{ $user['id'] }}"
                                                    {{ (old("processes.$index.owner", $process['process_owner'] ?? '') == $user['id']) ? 'selected' : '' }}>
                                                    {{ $user['name'] }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="row g-3">
                                            <h6 class="mt-3 mb-2">Risk Impact Assessment (1-5 Scale)</h6>
                                                <div class="col-md">
                                                    <div class="form-label required">Legal</div>
                                                    <select name="processes[{{ $index }}][legal]" class="form-select risk-impact" required>
                                                        <option value="">Please Select</option>
                                                        <option value="5" {{ (old("processes.$index.legal", $process['w_one'] ?? '') == 5) ? 'selected' : '' }}>5 - Critical</option>
                                                        <option value="4" {{ (old("processes.$index.legal", $process['w_one'] ?? '') == 4) ? 'selected' : '' }}>4 - Major</option>
                                                        <option value="3" {{ (old("processes.$index.legal", $process['w_one'] ?? '') == 3) ? 'selected' : '' }}>3 - Moderate</option>
                                                        <option value="2" {{ (old("processes.$index.legal", $process['w_one'] ?? '') == 2) ? 'selected' : '' }}>2 - Minor</option>
                                                        <option value="1" {{ (old("processes.$index.legal", $process['w_one'] ?? '') == 1) ? 'selected' : '' }}>1 - Low</option>
                                                    </select>
                                                </div>
                                                <div class="col-md">
                                                    <div class="form-label required">Operations</div>
                                                    <select name="processes[{{ $index }}][operations]" class="form-select risk-impact" required>
                                                        <option value="">Please Select</option>
                                                        <option value="5" {{ (old("processes.$index.legal", $process['w_two'] ?? '') == 5) ? 'selected' : '' }}>5 - Critical</option>
                                                        <option value="4" {{ (old("processes.$index.legal", $process['w_two'] ?? '') == 4) ? 'selected' : '' }}>4 - Major</option>
                                                        <option value="3" {{ (old("processes.$index.legal", $process['w_two'] ?? '') == 3) ? 'selected' : '' }}>3 - Moderate</option>
                                                        <option value="2" {{ (old("processes.$index.legal", $process['w_two'] ?? '') == 2) ? 'selected' : '' }}>2 - Minor</option>
                                                        <option value="1" {{ (old("processes.$index.legal", $process['w_two'] ?? '') == 1) ? 'selected' : '' }}>1 - Low</option>
                                                        </select>
                                                </div>
                                                <div class="col-md">
                                                    <div class="form-label required">Financial</div>
                                                    <select name="processes[{{ $index }}][financial]" class="form-select risk-impact" required>
                                                        <option value="">Please Select</option>
                                                        <option value="5" {{ (old("processes.$index.legal", $process['w_three'] ?? '') == 5) ? 'selected' : '' }}>5 - Critical</option>
                                                        <option value="4" {{ (old("processes.$index.legal", $process['w_three'] ?? '') == 4) ? 'selected' : '' }}>4 - Major</option>
                                                        <option value="3" {{ (old("processes.$index.legal", $process['w_three'] ?? '') == 3) ? 'selected' : '' }}>3 - Moderate</option>
                                                        <option value="2" {{ (old("processes.$index.legal", $process['w_three'] ?? '') == 2) ? 'selected' : '' }}>2 - Minor</option>
                                                        <option value="1" {{ (old("processes.$index.legal", $process['w_three'] ?? '') == 1) ? 'selected' : '' }}>1 - Low</option>
                                                        </select>
                                                </div>
                                                <div class="col-md">
                                                    <div class="form-label required">Reputational</div>
                                                    <select name="processes[{{ $index }}][reputational]" class="form-select risk-impact" required>
                                                        <option value="">Please Select</option>
                                                        <option value="5" {{ (old("processes.$index.legal", $process['w_four'] ?? '') == 5) ? 'selected' : '' }}>5 - Critical</option>
                                                        <option value="4" {{ (old("processes.$index.legal", $process['w_four'] ?? '') == 4) ? 'selected' : '' }}>4 - Major</option>
                                                        <option value="3" {{ (old("processes.$index.legal", $process['w_four'] ?? '') == 3) ? 'selected' : '' }}>3 - Moderate</option>
                                                        <option value="2" {{ (old("processes.$index.legal", $process['w_four'] ?? '') == 2) ? 'selected' : '' }}>2 - Minor</option>
                                                        <option value="1" {{ (old("processes.$index.legal", $process['w_four'] ?? '') == 1) ? 'selected' : '' }}>1 - Low</option>
                                                    </select>
                                                </div>
                                                <div class="col-md">
                                                    <div class="form-label required">Health & Safety</div>
                                                    <select name="processes[{{ $index }}][healthsafety]" class="form-select risk-impact" required>
                                                        <option value="">Please Select</option>
                                                       <option value="5" {{ (old("processes.$index.legal", $process['w_five'] ?? '') == 5) ? 'selected' : '' }}>5 - Critical</option>
                                                        <option value="4" {{ (old("processes.$index.legal", $process['w_five'] ?? '') == 4) ? 'selected' : '' }}>4 - Major</option>
                                                        <option value="3" {{ (old("processes.$index.legal", $process['w_five'] ?? '') == 3) ? 'selected' : '' }}>3 - Moderate</option>
                                                        <option value="2" {{ (old("processes.$index.legal", $process['w_five'] ?? '') == 2) ? 'selected' : '' }}>2 - Minor</option>
                                                        <option value="1" {{ (old("processes.$index.legal", $process['w_five'] ?? '') == 1) ? 'selected' : '' }}>1 - Low</option>
                                                    </select>
                                                </div>
                                                <div class="col-md">
                                                <div class="form-label required">Sustainability</div>
                                                    <select name="processes[{{ $index }}][sustainability]" class="form-select risk-impact" required>
                                                        <option value="">Please Select</option>
                                                        <option value="5" {{ (old("processes.$index.legal", $process['w_six'] ?? '') == 5) ? 'selected' : '' }}>5 - Critical</option>
                                                        <option value="4" {{ (old("processes.$index.legal", $process['w_six'] ?? '') == 4) ? 'selected' : '' }}>4 - Major</option>
                                                        <option value="3" {{ (old("processes.$index.legal", $process['w_six'] ?? '') == 3) ? 'selected' : '' }}>3 - Moderate</option>
                                                        <option value="2" {{ (old("processes.$index.legal", $process['w_six'] ?? '') == 2) ? 'selected' : '' }}>2 - Minor</option>
                                                        <option value="1" {{ (old("processes.$index.legal", $process['w_six'] ?? '') == 1) ? 'selected' : '' }}>1 - Low</option>
                                                    </select>
                                                </div>
                                                <div class="col-md">
                                                    <div class="form-label required">RTO</div>
                                                    <select name="processes[{{ $index }}][rto]" class="form-select risk-impact" required>
                                                        <option value="">Please Select</option>
                                                        <option value="5" {{ (old("processes.$index.legal", $process['w_seven'] ?? '') == 5) ? 'selected' : '' }}>5 - Critical</option>
                                                        <option value="4" {{ (old("processes.$index.legal", $process['w_seven'] ?? '') == 4) ? 'selected' : '' }}>4 - Major</option>
                                                        <option value="3" {{ (old("processes.$index.legal", $process['w_seven'] ?? '') == 3) ? 'selected' : '' }}>3 - Moderate</option>
                                                        <option value="2" {{ (old("processes.$index.legal", $process['w_seven'] ?? '') == 2) ? 'selected' : '' }}>2 - Minor</option>
                                                        <option value="1" {{ (old("processes.$index.legal", $process['w_seven'] ?? '') == 1) ? 'selected' : '' }}>1 - Low</option>
                                                    </select>
                                                </div>
                                                <div class="col-md">
                                                    <div class="form-label required">RPO</div>
                                                    <select name="processes[{{ $index }}][rpo]" class="form-select risk-impact" required>
                                                        <option value="">Please Select</option>
                                                        <option value="5" {{ (old("processes.$index.legal", $process['w_eight'] ?? '') == 5) ? 'selected' : '' }}>5 - Critical</option>
                                                        <option value="4" {{ (old("processes.$index.legal", $process['w_eight'] ?? '') == 4) ? 'selected' : '' }}>4 - Major</option>
                                                        <option value="3" {{ (old("processes.$index.legal", $process['w_eight'] ?? '') == 3) ? 'selected' : '' }}>3 - Moderate</option>
                                                        <option value="2" {{ (old("processes.$index.legal", $process['w_eight'] ?? '') == 2) ? 'selected' : '' }}>2 - Minor</option>
                                                        <option value="1" {{ (old("processes.$index.legal", $process['w_eight'] ?? '') == 1) ? 'selected' : '' }}>1 - Low</option>
                                                    </select>
                                            </div>
                                        </div>
                                        <div class="score-display">
                                            <br />
                                            <h3>Process Risk Score: <span id="score-{{ $index }}"></span></h3>
                                            <!-- <small>Calculated based on risk impact assessments with equal weighting</small> -->
                                        </div>
                                        <!--<div class="col-md-1 d-flex align-items-end">
                                            <button type="button" class="btn btn-sm btn-danger remove-process"
                                                {{ $loop->first ? 'style="display: none;"' : '' }}>
                                                Remove
                                            </button>
                                        </div>-->
                                    </div>
                                    @endforeach
                                    @else
                                    <!-- Empty row for create form -->
                                    <div class="process-row row g-3 mb-3" data-index="0">
                                        <div class="col-md-6">
                                            <div class="form-label required">Process Name</div>
                                            <input name="processes[0][name]" type="text"
                                                class="form-control process-name" placeholder="Enter Process Name"
                                                pattern="[A-Za-z ]+" title="Only alphabetic characters allowed"
                                                maxlength="35" value="{{ old('processes.0.name', '') }}" required>
                                            <input type="hidden" name="processes[0][id]" value="">
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-label required">Process Owner</div>
                                            <select name="processes[0][owner]" class="form-select process-owner"
                                                required>
                                                <option value="">Please Select</option>
                                                @foreach($users as $user)
                                                <option value="{{ $user['id'] }}"
                                                    {{ old('processes.0.owner') == $user['id'] ? 'selected' : '' }}>
                                                    {{ $user['name'] }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12">
                                        <div class="row g-3">
                                            <h6 class="mt-3 mb-2">Risk Impact Assessment (1-5 Scale)</h6>
                                                <div class="col-md">
                                                    <div class="form-label required">Legal</div>
                                                    <select name="processes[0][legal]" class="form-select risk-impact" required>
                                                        <option value="">Please Select</option>
                                                        <option value="5">5 - Critical</option>
                                                        <option value="4">4 - Major</option>
                                                        <option value="3">3 - Moderate</option>
                                                        <option value="2">2 - Minor</option>
                                                        <option value="1">1 - Low</option>
                                                    </select>
                                                </div>
                                                <div class="col-md">
                                                    <div class="form-label required">Operations</div>
                                                    <select name="processes[0][operations]" class="form-select risk-impact" required>
                                                        <option value="">Please Select</option>
                                                        <option value="5">5 - Critical</option>
                                                        <option value="4">4 - Major</option>
                                                        <option value="3">3 - Moderate</option>
                                                        <option value="2">2 - Minor</option>
                                                        <option value="1">1 - Low</option>
                                                    </select>
                                                </div>
                                                <div class="col-md">
                                                    <div class="form-label required">Financial</div>
                                                    <select name="processes[0][financial]" class="form-select risk-impact" required>
                                                        <option value="">Please Select</option>
                                                        <option value="5">5 - Critical</option>
                                                        <option value="4">4 - Major</option>
                                                        <option value="3">3 - Moderate</option>
                                                        <option value="2">2 - Minor</option>
                                                        <option value="1">1 - Low</option>
                                                    </select>
                                                </div>
                                                <div class="col-md">
                                                    <div class="form-label required">Reputational</div>
                                                    <select name="processes[0][reputational]" class="form-select risk-impact" required>
                                                        <option value="">Please Select</option>
                                                        <option value="5">5 - Critical</option>
                                                        <option value="4">4 - Major</option>
                                                        <option value="3">3 - Moderate</option>
                                                        <option value="2">2 - Minor</option>
                                                        <option value="1">1 - Low</option>
                                                    </select>
                                                </div>
                                                <div class="col-md">
                                                    <div class="form-label required">Health & Safety</div>
                                                    <select name="processes[0][healthsafety]" class="form-select risk-impact" required>
                                                        <option value="">Please Select</option>
                                                        <option value="5">5 - Critical</option>
                                                        <option value="4">4 - Major</option>
                                                        <option value="3">3 - Moderate</option>
                                                        <option value="2">2 - Minor</option>
                                                        <option value="1">1 - Low</option>
                                                    </select>
                                                </div>
                                                <div class="col-md">
                                                <div class="form-label required">Sustainability</div>
                                                    <select name="processes[0][sustainability]" class="form-select risk-impact" required>
                                                        <option value="">Please Select</option>
                                                        <option value="5">5 - Critical</option>
                                                        <option value="4">4 - Major</option>
                                                        <option value="3">3 - Moderate</option>
                                                        <option value="2">2 - Minor</option>
                                                        <option value="1">1 - Low</option>
                                                    </select>
                                                </div>
                                                <div class="col-md">
                                                    <div class="form-label required">RTO</div>
                                                    <select name="processes[0][rto]" class="form-select risk-impact" required>
                                                        <option value="">Please Select</option>
                                                        <option value="5">5 - Critical</option>
                                                        <option value="4">4 - Major</option>
                                                        <option value="3">3 - Moderate</option>
                                                        <option value="2">2 - Minor</option>
                                                        <option value="1">1 - Low</option>
                                                    </select>
                                                </div>
                                                <div class="col-md">
                                                    <div class="form-label required">RPO</div>
                                                    <select name="processes[0][rpo]" class="form-select risk-impact" required>
                                                        <option value="">Please Select</option>
                                                        <option value="5">5 - Critical</option>
                                                        <option value="4">4 - Major</option>
                                                        <option value="3">3 - Moderate</option>
                                                        <option value="2">2 - Minor</option>
                                                        <option value="1">1 - Low</option>
                                                    </select>
                                            </div>
                                        </div>
                                        <div class="score-display">
                                            <br />
                                            <h3>Process Risk Score: <span id="score-0"></span></h3>
                                            <!-- <small>Calculated based on risk impact assessments with equal weighting</small> -->
                                        </div>
                                        </div>
                                        <!-- <div class="col-md-2 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger remove-process"
                                                style="display: none;">
                                                Remove
                                            </button>
                                        </div> -->
                                    </div>
                                    @endif
                                </div>

                                <div class="mb-3">
                                    <button type="button" class="btn btn-sm btn-primary add-process">
                                        <i class="fas fa-plus"></i> Add More
                                    </button>
                                </div>
                            </div>
                            <br>
                            <div class="col-md-3">
                                @php $activeChecked = "checked"; @endphp
                                @if(isset($department['status']))
                                @if($department['status'] ==0)
                                @php $activeChecked = ""; @endphp
                                @endif
                                @endif
                                <label class="form-check form-switch form-switch-lg">
                                    <input name="status" class="form-check-input custom-checkbox" type="checkbox"
                                        {{$activeChecked}}>
                                    <span class="form-check-label form-check-label-on">{{ __('Active') }}</span>
                                    <span class="form-check-label form-check-label-off">{{ __('Inctive') }}</span>
                                </label>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <button type="submit" class="btn btn-primary">
                                    Submit
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
/*document.addEventListener('DOMContentLoaded', function() {
    // Add process row
    document.querySelector('.add-process').addEventListener('click', function() {
        const container = document.querySelector('.process-container');
        const rows = document.querySelectorAll('.process-row');
        const newIndex = rows.length;

        const newRow = document.createElement('div');
        newRow.className = 'process-row row g-3 mb-3';
        newRow.dataset.index = newIndex;

        newRow.innerHTML = `
            <div class="col-md-6">
                <div class="form-label required">Process Name</div>
                <input name="processes[${newIndex}][name]" type="text" class="form-control process-name" 
                       placeholder="Enter Process Name" 
                       pattern="[A-Za-z ]+" 
                       title="Only alphabetic characters allowed"
                       maxlength="35" required>
            </div>
            <div class="col-md-5">
                <div class="form-label required">Process Owner</div>
                <select name="processes[${newIndex}][owner]" class="form-control process-owner" required>
                    <option value="">Please Select</option>
                    @foreach($users as $user)
                    <option value="{{$user['id']}}">{{$user['name']}}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-sm btn-danger remove-process">Remove</button>
            </div>
        `;

        container.appendChild(newRow);

        // Show remove buttons on all rows except first
        document.querySelectorAll('.remove-process').forEach(btn => {
            btn.style.display = 'block';
        });
    });

    // Remove process row
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-process')) {
            const row = e.target.closest('.process-row');
            row.remove();

            // Renumber remaining rows
            const rows = document.querySelectorAll('.process-row');
            rows.forEach((row, index) => {
                row.dataset.index = index;
                row.querySelector('.process-name').name = `processes[${index}][name]`;
                row.querySelector('.process-owner').name = `processes[${index}][owner]`;
            });

            // Hide remove button if only one row left
            if (rows.length === 1) {
                document.querySelector('.remove-process').style.display = 'none';
            }
        }
    });

    // Validate alphabetic input
    document.addEventListener('input', function(e) {
        if (e.target.classList.contains('process-name')) {
            e.target.value = e.target.value.replace(/[^A-Za-z ]/g, '');
        }
    });
});*/
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Select2
        $('.select2').select2();
        
        // Add process row
        document.querySelector('.add-process').addEventListener('click', function() {
            const container = document.querySelector('.process-container');
            const rows = document.querySelectorAll('.process-row');
            const newIndex = rows.length;

            const newRow = document.createElement('div');
            newRow.className = 'process-row row g-3 mb-3';
            newRow.dataset.index = newIndex;

            newRow.innerHTML = `
                <div class="col-md-6">
                    <div class="form-label required">Process Name</div>
                    <input name="processes[${newIndex}][name]" type="text" class="form-control process-name" 
                           placeholder="Enter Process Name" 
                           pattern="[A-Za-z ]+" 
                           title="Only alphabetic characters allowed"
                           maxlength="35" required>
                    <input type="hidden" name="processes[${newIndex}][id]" value="">
                </div>
                <div class="col-md-6">
                    <div class="form-label required">Process Owner</div>
                    <select name="processes[${newIndex}][owner]" class="form-select process-owner" required>
                        <option value="">Please Select</option>
                        @foreach($users as $user)
                        <option value="{{$user['id']}}">{{$user['name']}}</option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Risk Impact Assessment -->
                <div class="col-12">
                    <h6 class="mt-3 mb-2">Risk Impact Assessment (1-5 Scale)</h6>
                    <div class="row g-3">
                        <div class="col-md">
                            <div class="form-label required">Legal</div>
                            <select name="processes[${newIndex}][legal]" class="form-select risk-impact" required>
                                <option value="">Please Select</option>
                                <option value="5">5 - Critical</option>
                                <option value="4">4 - Major</option>
                                <option value="3">3 - Moderate</option>
                                <option value="2">2 - Minor</option>
                                <option value="1">1 - Low</option>
                            </select>
                        </div>
                        <div class="col-md">
                            <div class="form-label required">Operations</div>
                            <select name="processes[${newIndex}][operations]" class="form-select risk-impact" required>
                                <option value="">Please Select</option>
                                <option value="5">5 - Critical</option>
                                <option value="4">4 - Major</option>
                                <option value="3">3 - Moderate</option>
                                <option value="2">2 - Minor</option>
                                <option value="1">1 - Low</option>
                            </select>
                        </div>
                        <div class="col-md">
                            <div class="form-label required">Financial</div>
                            <select name="processes[${newIndex}][financial]" class="form-select risk-impact" required>
                                <option value="">Please Select</option>
                                <option value="5">5 - Critical</option>
                                <option value="4">4 - Major</option>
                                <option value="3">3 - Moderate</option>
                                <option value="2">2 - Minor</option>
                                <option value="1">1 - Low</option>
                            </select>
                        </div>
                        <div class="col-md">
                            <div class="form-label required">Reputational</div>
                            <select name="processes[${newIndex}][reputational]" class="form-select risk-impact" required>
                                <option value="">Please Select</option>
                                <option value="5">5 - Critical</option>
                                <option value="4">4 - Major</option>
                                <option value="3">3 - Moderate</option>
                                <option value="2">2 - Minor</option>
                                <option value="1">1 - Low</option>
                            </select>
                        </div>
                        <div class="col-md">
                            <div class="form-label required">Health & Safety</div>
                            <select name="processes[${newIndex}][healthsafety]" class="form-select risk-impact" required>
                                <option value="">Please Select</option>
                                <option value="5">5 - Critical</option>
                                <option value="4">4 - Major</option>
                                <option value="3">3 - Moderate</option>
                                <option value="2">2 - Minor</option>
                                <option value="1">1 - Low</option>
                            </select>
                        </div>
                        <div class="col-md">
                            <div class="form-label required">Sustainability</div>
                            <select name="processes[${newIndex}][sustainability]" class="form-select risk-impact" required>
                                <option value="">Please Select</option>
                                <option value="5">5 - Critical</option>
                                <option value="4">4 - Major</option>
                                <option value="3">3 - Moderate</option>
                                <option value="2">2 - Minor</option>
                                <option value="1">1 - Low</option>
                            </select>
                        </div>
                        <div class="col-md">
                            <div class="form-label required">RTO</div>
                            <select name="processes[${newIndex}][rto]" class="form-select risk-impact" required>
                                <option value="">Please Select</option>
                                <option value="5">5 - Critical</option>
                                <option value="4">4 - Major</option>
                                <option value="3">3 - Moderate</option>
                                <option value="2">2 - Minor</option>
                                <option value="1">1 - Low</option>
                            </select>
                        </div>
                        <div class="col-md">
                            <div class="form-label required">RPO</div>
                            <select name="processes[${newIndex}][rpo]" class="form-select risk-impact" required>
                                <option value="">Please Select</option>
                                <option value="5">5 - Critical</option>
                                <option value="4">4 - Major</option>
                                <option value="3">3 - Moderate</option>
                                <option value="2">2 - Minor</option>
                                <option value="1">1 - Low</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Process Score Display -->
                    <div class="score-display">
                        <br />
                        <h3>Process Risk Score: <span id="score-${newIndex}">0</span></h3>
                        <small>Calculated based on risk impact assessments with equal weighting</small>
                    </div>
                </div>
                
                <div class="col-12 text-end mt-3">
                    <button type="button" class="btn btn-sm btn-danger remove-process">
                        <i class="fas fa-trash"></i> Remove Process
                    </button>
                </div>
            `;

            container.appendChild(newRow);
            
            // Initialize Select2 for new selects
            // $(newRow).find('select').select2();
            
            // Add event listeners for risk score calculation
            $(newRow).find('.risk-impact').on('change', calculateRiskScore);
            
            // Show remove buttons on all rows
            document.querySelectorAll('.remove-process').forEach(btn => {
                btn.style.display = 'block';
            });
        });

        // Remove process row
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-process')) {
                const row = e.target.closest('.process-row');
                row.remove();

                // Renumber remaining rows
                const rows = document.querySelectorAll('.process-row');
                if (rows.length === 1) {
                    document.querySelector('.remove-process').style.display = 'none';
                }
                
                // Recalculate scores
                calculateRiskScore();
            }
        });

        // Validate alphabetic input
        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('process-name')) {
                e.target.value = e.target.value.replace(/[^A-Za-z ]/g, '');
            }
        });
        
        // Calculate risk score function
        function calculateRiskScore() {
            $('.process-row').each(function() {
                const index = $(this).data('index');
                let total = 0;
                let count = 0;
                
                // Sum all risk impact values
                $(this).find('.risk-impact').each(function() {
                    total += parseInt($(this).val()) || 0;
                    count++;
                });
                
                // Calculate average
                //const score = count > 0 ? total / count : 0;
                const score = count > 0 ? total  : 0;
                
                // Update score display
                $(`#score-${index}`).text(score.toFixed(2));
            });
        }
        
        // Add event listeners for risk score calculation
        $('.risk-impact').on('change', calculateRiskScore);
        
        // Calculate initial scores
        calculateRiskScore();
        
        // Form submission
        // document.getElementById('DepartmentForm').addEventListener('submit', function(e) {
        //     e.preventDefault();
        //     alert('Form submitted successfully!');
        //     // Here you would typically send the data to your server
        // });
    });
    </script>