<div class="modal modal-blur fade" id="modal-report" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">New report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" class="form-control" name="example-text-input" placeholder="Your report name">
                </div>
                <label class="form-label">Report type</label>
                <div class="form-selectgroup-boxes row mb-3">
                    <div class="col-lg-6">
                        <label class="form-selectgroup-item">
                            <input type="radio" name="report-type" value="1" class="form-selectgroup-input" checked>
                            <span class="form-selectgroup-label d-flex align-items-center p-3">
                                <span class="me-3">
                                    <span class="form-selectgroup-check"></span>
                                </span>
                                <span class="form-selectgroup-label-content">
                                    <span class="form-selectgroup-title strong mb-1">Simple</span>
                                    <span class="d-block text-secondary">Provide only basic data needed for the report</span>
                                </span>
                            </span>
                        </label>
                    </div>
                    <div class="col-lg-6">
                        <label class="form-selectgroup-item">
                            <input type="radio" name="report-type" value="1" class="form-selectgroup-input">
                            <span class="form-selectgroup-label d-flex align-items-center p-3">
                                <span class="me-3">
                                    <span class="form-selectgroup-check"></span>
                                </span>
                                <span class="form-selectgroup-label-content">
                                    <span class="form-selectgroup-title strong mb-1">Advanced</span>
                                    <span class="d-block text-secondary">Insert charts and additional advanced analyses to be inserted in the report</span>
                                </span>
                            </span>
                        </label>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-8">
                        <div class="mb-3">
                            <label class="form-label">Report url</label>
                            <div class="input-group input-group-flat">
                                <span class="input-group-text">
                                    https://tabler.io/reports/
                                </span>
                                <input type="text" class="form-control ps-0" value="report-01" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="mb-3">
                            <label class="form-label">Visibility</label>
                            <select class="form-select">
                                <option value="1" selected>Private</option>
                                <option value="2">Public</option>
                                <option value="3">Hidden</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Client name</label>
                            <input type="text" class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <label class="form-label">Reporting period</label>
                            <input type="date" max="9999-12-31" class="form-control">
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div>
                            <label class="form-label">Additional information</label>
                            <textarea class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                    Cancel
                </a>
                <a href="#" class="btn btn-primary ms-auto" data-bs-dismiss="modal">
                    <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                        <path d="M12 5l0 14" />
                        <path d="M5 12l14 0" />
                    </svg>
                    Create new report
                </a>
            </div>
        </div>
    </div>
</div>
@if(!empty($tenant_departments))
<div class="modal modal-blur fade" id="UpdateDeptModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Update Department') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="UpdateUserDeptForm" action="javascript:;" method="post">@csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Department</label>
                        <select class="form-select" name="department_id" required>
                            <option value="">{{ __('Please Select') }}</option>
                            @foreach($tenant_departments as $dept)
                            <option value="{{$dept['id']}}">{{$dept['name']}}</option>
                            @endforeach
                        </select>
                        <b style="color:red;">if department not exists in above list. <a href="{{ route("user.departments.create") }}">Click here</a> to create department</b>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="javascript:;" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                        Close
                    </a>
                    <button type="submit" class="btn btn-primary ms-auto">
                        {{ __('Update') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<div class="modal modal-blur fade" id="helpModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Help : </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label class="form-label">Email Id's</label>
                            {{ __('Support@cassata.cloud') }}, {{ __('info@cassata.cloud') }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <a href="#" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                    Cancel
                </a>
            </div>
        </div>
    </div>
</div>

<div class="modal modal-blur fade" id="ticketModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Generate Ticket') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="GenerateTicketForm" action="javascript:;" enctype="multipart/form-data" method="post">@csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label required">Ticket Id</label>
                        <input class="form-control" readonly placeholder="Enter Ticket Id" name="ticket_id" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Module</label>
                        <select class="form-select" name="module" required>
                            <option value="">{{ __('Please Select') }}</option>
                            @foreach(\App\Models\MenuItem::menu() as $module)
                            @if($module['name'] !="Settings")
                            <option value="{{ $module['id'] }}">{{ $module['name'] }}</option>
                            @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Type</label>
                        <select class="form-select" name="type" required>
                            <option value="">{{ __('Please Select') }}</option>
                            <option value="account">Account Support</option>
                            <option value="technical">Technical Support</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">priority</label>
                        <select class="form-select" name="priority" required>
                            <option value="">{{ __('Please Select') }}</option>
                            <option value="High">High</option>
                            <option value="Medium">Medium</option>
                            <option value="Low">Low</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Expected Time</label>
                        <input class="form-control" readonly placeholder="Enter Expected Time" name="expected_time" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Title</label>
                        <input class="form-control" placeholder="Enter Title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Description</label>
                        <textarea class="form-control" placeholder="Enter Description" name="description" required></textarea>
                    </div>
                    <div class="mb-3">
                        <div class="form-label">Custom File Input</div>
                        <input type="file" class="form-control" id="file" name="file">
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="javascript:;" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                        Close
                    </a>
                    <button type="submit" class="btn btn-primary ms-auto">
                        {{ __('Save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>



<div class="modal modal-blur fade" id="ticketReplyModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Generate Ticket') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="updateTicketLogForm" action="javascript:;" method="post">@csrf
                <div class="modal-body">
                    <div id="TicketDataHere"></div>
                    <input class="form-control" name="iTicketId" id="iTicketId" type="hidden">
                    <div class="mb-3">
                        <label class="form-label required">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="">{{ __('Please Select') }}</option>
                            <option value="Open">Open</option>
                            <option value="In-Progress">In-Progress</option>
                            <option value="Close">Close</option>
                            <option value="Resolved">Resolved</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Reply</label>
                        <textarea class="form-control" placeholder="Enter Reply" name="reply" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <a href="javascript:;" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                        Close
                    </a>
                    <button type="submit" class="btn btn-primary ms-auto">
                        {{ __('Save') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal modal-blur fade" id="ticketShowModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Show Ticket History') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="updateTicketLogForm" action="javascript:;" method="post">@csrf
                <div class="modal-body">
                    <div id="TicketHistoryDataHere"></div>

                </div>
                <div class="modal-footer">
                    <a href="javascript:;" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                        Close
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal modal-blur fade" id="groupShowModel" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('Show Group Data') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="updateTicketLogForm" action="javascript:;" method="post">@csrf
                <div class="modal-body">
                    <div id="GroupHistoryDataHere"></div>

                </div>
                <div class="modal-footer">
                    <a href="javascript:;" class="btn btn-link link-secondary" data-bs-dismiss="modal">
                        Close
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>