<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="page-body">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                <div id="table-default" class="table-responsive">
                    <table class="table table-stripped table-bordered display nowrap" id="Datatable" style="width:100%">
                        <thead>
                            <tr>
                                <!-- <th class="text-center bg-purple">Change ID</th> -->
                                <th class="text-center bg-purple">Change Request (RFC) ID</th>
                                <th class="text-center bg-purple">Change Requester / Owner / Coordinator</th>
                                <th class="text-center bg-purple">Request Date/Time</th>
                                <th class="text-center bg-purple">Change Title</th>
                                <th class="text-center bg-purple">Change Description</th>
                                <th class="text-center bg-purple">Change Category</th>
                                <th class="text-center bg-purple">Change Type</th>
                                <th class="text-center bg-purple">Change Priority</th>
                                <th class="text-center bg-purple">Planned Date/Time</th>
                                <th class="text-center bg-purple">Implementation Date/Time</th>
                                <th class="text-center bg-purple">Change Implementer</th>
                                <th class="text-center bg-purple">Test Cases Status</th>
                                <th class="text-center bg-purple">Change Status</th>
                                <th class="text-center bg-purple">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="table-tbody"></tbody>
                        <!-- <tbody>
                            <tr>
                                <td class="text-center">CHG000123</td>
                                <td class="text-center"><a href="#" data-bs-toggle="modal" data-bs-target="#rfcDetailsModal">RFC001234</a></td>
                                <td>John Doe (Infrastructure Team)</td>
                                <td class="text-center">2025-04-16 12:30 IST</td>
                                <td>Upgrade RAM on Server-ABC-01</td>
                                <td>Email Service, Customer Portal</td>
                                <td class="text-center">Normal</td>
                                <td class="text-center">Medium</td>
                                <td class="text-center">2025-04-23 10:00 IST</td>
                                <td class="text-center"><span class="status-badge status-assessment">Assessment</span></td>
                                <td class="text-center action-buttons">
                                    <button class="btn btn-sm btn-info" data-bs-toggle="tooltip" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">CHG000124</td>
                                <td class="text-center"><a href="#" data-bs-toggle="modal" data-bs-target="#rfcDetailsModal">RFC001235</a></td>
                                <td>Jane Smith (Application Team)</td>
                                <td class="text-center">2025-04-17 09:15 IST</td>
                                <td>Update CRM Software to v4.2</td>
                                <td>CRM System, Customer Database</td>
                                <td class="text-center">Standard</td>
                                <td class="text-center">Low</td>
                                <td class="text-center">2025-04-25 14:00 IST</td>
                                <td class="text-center"><span class="status-badge status-approved">Approved</span></td>
                                <td class="text-center action-buttons">
                                    <button class="btn btn-sm btn-info" data-bs-toggle="tooltip" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-center">CHG000125</td>
                                <td class="text-center"><a href="#" data-bs-toggle="modal" data-bs-target="#rfcDetailsModal">RFC001236</a></td>
                                <td>Robert Brown (Network Team)</td>
                                <td class="text-center">2025-04-18 15:45 IST</td>
                                <td>Firewall Rule Update for New Branch Office</td>
                                <td>Network Security, Internet Access</td>
                                <td class="text-center">Emergency</td>
                                <td class="text-center">High</td>
                                <td class="text-center">2025-04-19 20:00 IST</td>
                                <td class="text-center"><span class="status-badge status-closed">Closed</span></td>
                                <td class="text-center action-buttons">
                                    <button class="btn btn-sm btn-info" data-bs-toggle="tooltip" title="View Details">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody> -->
                    </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Standard Change Modal -->
<div class="modal fade" id="addStandardChangeModal" tabindex="-1" aria-labelledby="addStandardChangeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addStandardChangeModalLabel">Add Standard Change</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="standardChangeForm">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="changeId" class="form-label">Change ID</label>
                            <input type="text" class="form-control" id="changeId" value="Not Applicable" disabled>
                        </div>
                        <div class="col-md-6">
                            <label for="changeType" class="form-label">Change Type</label>
                            <input type="text" class="form-control" id="changeType" value="Standard" disabled>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="changeRequester" class="form-label">Change Requester / Owner / Coordinator *</label>
                            <input type="text" class="form-control" id="changeRequester" required>
                        </div>
                        <div class="col-md-6">
                            <label for="requestDateTime" class="form-label">Request Date/Time *</label>
                            <input type="datetime-local" class="form-control" id="requestDateTime" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="changeTitle" class="form-label">Change Title *</label>
                        <input type="text" class="form-control" id="changeTitle" required>
                    </div>
                    <div class="mb-3">
                        <label for="changeDescription" class="form-label">Change Description *</label>
                        <textarea class="form-control" id="changeDescription" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="servicesAffected" class="form-label">Service(s) Affected *</label>
                        <input type="text" class="form-control" id="servicesAffected" required>
                    </div>
                    <div class="mb-3">
                        <label for="ciAffected" class="form-label">Configuration Item(s) (CI) Affected *</label>
                        <input type="text" class="form-control" id="ciAffected" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="changeCategory" class="form-label">Change Category *</label>
                            <select class="form-select" id="changeCategory" required>
                                <option value="">Select Category</option>
                                <option value="Hardware">Hardware</option>
                                <option value="Software">Software</option>
                                <option value="Network">Network</option>
                                <option value="Application">Application</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="changePriority" class="form-label">Change Priority *</label>
                            <select class="form-select" id="changePriority" required>
                                <option value="">Select Priority</option>
                                <option value="Low">Low</option>
                                <option value="Medium">Medium</option>
                                <option value="High">High</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="plannedImplementation" class="form-label">Planned Implementation Date/Time *</label>
                        <input type="datetime-local" class="form-control" id="plannedImplementation" required>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveStandardChange">Save Change</button>
            </div>
        </div>
    </div>
</div>

<!-- RFC Details Modal -->
<div class="modal fade" id="rfcDetailsModal" tabindex="-1" aria-labelledby="rfcDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="rfcDetailsModalLabel">RFC Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="rfcDetailsContent">Loading...</div>
                <!-- <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <strong>Change Requester:</strong> John Doe (Infrastructure Team)
                        </div>
                        <div class="mb-3">
                            <strong>Request Date/Time:</strong> 2025-04-16 12:30 IST
                        </div>
                        <div class="mb-3">
                            <strong>Change Title:</strong> Upgrade RAM on Server-ABC-01
                        </div>
                        <div class="mb-3">
                            <strong>Change Description:</strong> Upgrade RAM from 32GB to 64GB on the primary database server to improve performance during peak hours.
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <strong>Service(s) Affected:</strong> Email Service, Customer Portal
                        </div>
                        <div class="mb-3">
                            <strong>Configuration Item(s) Affected:</strong> Server-ABC-01, Database-XYZ, Network Switch-Router-05
                        </div>
                        <div class="mb-3">
                            <strong>Change Category:</strong> Hardware
                        </div>
                        <div class="mb-3">
                            <strong>Change Type:</strong> Normal
                        </div>
                        <div class="mb-3">
                            <strong>Change Priority:</strong> Medium
                        </div>
                    </div>
                </div> -->
                <!-- <div class="row mt-3">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <strong>Planned Implementation Date/Time:</strong> 2025-04-23 10:00 IST
                        </div>
                        <div class="mb-3">
                            <strong>Actual Implementation Date/Time:</strong> 2025-04-23 10:15 IST
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <strong>Change Implementer:</strong> Jane Smith
                        </div>
                        <div class="mb-3">
                            <strong>Test Cases Status:</strong> All test cases passed successfully
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <div class="mb-3">
                            <strong>Change Status:</strong> <span class="status-badge status-assessment">Assessment</span>
                        </div>
                        <div class="mb-3">
                            <strong>Closure Date/Time:</strong> Not yet closed
                        </div>
                    </div>
                </div> -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
