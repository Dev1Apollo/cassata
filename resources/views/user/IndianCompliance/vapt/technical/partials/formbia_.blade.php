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
                    <a href="{{ route('user.indian_compliance.technical.biaList',1) }}" class="btn btn-primary d-none d-sm-inline-block">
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
        <form id="vaptForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">
            @csrf
            @if(isset($assets['id']))
            @method('PUT')
            @endif
            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Finding ID</label>
                                    <input type="text" name="finding_id" value="{{ $finding->id ?? '' }}" class="w-full p-2 border rounded bg-gray-100" readonly>
                                </div>

                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Vulnerability Name</label>
                                    <input type="text" name="vulnerability_name" value="{{ $finding->vulnerability_name ?? '' }}" class="w-full p-2 border rounded bg-gray-100" readonly>
                                </div>

                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Asset Affected</label>
                                    <input type="text" name="asset_affected" value="{{ $finding->asset ?? '' }}" class="w-full p-2 border rounded bg-gray-100" readonly>
                                </div>

                                <!-- User Inputs Section -->
                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Business Function Impacted</label>
                                    <textarea name="business_function_impacted" rows="2" class="w-full p-2 border rounded" required></textarea>
                                </div>

                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Operational Impact</label>
                                    <textarea name="operational_impact" rows="2" class="w-full p-2 border rounded" required></textarea>
                                </div>

                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Financial Impact</label>
                                    <input type="text" name="financial_impact" class="w-full p-2 border rounded" placeholder="e.g. 5000 USD, $2000 fine" required>
                                </div>

                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Reputational Impact</label>
                                    <textarea name="reputational_impact" rows="2" class="w-full p-2 border rounded" required></textarea>
                                </div>

                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Regulatory/Compliance Impact</label>
                                    <textarea name="regulatory_impact" rows="2" class="w-full p-2 border rounded" required></textarea>
                                </div>

                                <!-- RTO & RPO -->
                                <div class="grid grid-cols-2 gap-4 col-md-3">
                                    <div>
                                        <label class="block mb-1 font-semibold">Recovery Time Objective (RTO)</label>
                                        <input type="time" name="rto" class="w-full p-2 border rounded" required>
                                    </div>
                                    <div>
                                        <label class="block mb-1 font-semibold">Recovery Point Objective (RPO)</label>
                                        <input type="time" name="rpo" class="w-full p-2 border rounded" required>
                                    </div>
                                </div>

                                <!-- Risk Level -->
                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Risk Level</label>
                                    <select name="risk_level" class="w-full p-2 border rounded" required>
                                        <option value="">-- Select Risk Level --</option>
                                        <option value="Critical">Critical</option>
                                        <option value="High">High</option>
                                        <option value="Medium">Medium</option>
                                        <option value="Low">Low</option>
                                    </select>
                                </div>

                                <!-- Mitigation Priority -->
                                <div class="col-md-3">
                                    <label class="block mb-1 font-semibold">Mitigation Priority</label>
                                    <select name="mitigation_priority" class="w-full p-2 border rounded" required>
                                        <option value="">-- Select Priority --</option>
                                        <option value="Urgent">Urgent</option>
                                        <option value="High">High</option>
                                        <option value="Medium">Medium</option>
                                        <option value="Low">Low</option>
                                    </select>
                                </div>
                            </div>

                        </div>
                        <div class="card-footer bg-transparent mt-auto">
                            <div class="btn-list justify-content-center">
                                <!-- <button type="submit" class="btn btn-primary">
                                    Submit
                                </button> -->
                                <button value="Save" type="submit" class="btn btn-primary">
                                    Save
                                </button>
                                <!-- <button type="submit" name="button_action" id="baselineButton" value="Baseline" class="btn btn-success">
                                    BASELINE
                                </button> -->
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </form>
    </div>
</div>