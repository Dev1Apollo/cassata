@if(request('year'))
<?php $year = request('year'); ?>
@endif
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th,
    td {
        border: 1px solid #cccccc;
        padding: 12px;
        text-align: left;
        vertical-align: top;
    }

    th {
        background-color: #f2f2f2;
    }

    .note {
        color: #d2691e;
        font-style: italic;
    }

    a {
        color: #1a73e8;
        text-decoration: italic;
    }

    h2 {
        margin-bottom: 0;
    }
</style>
<div class="page-body">
    <div class="container-fluid">
        <form id="SebiBasicForm" method="POST" action="javascript:;" autocomplete="off" enctype="multipart/form-data">@csrf
            <input type="hidden" name="id" value="{{ $SebiBasicFrom['id'] ?? '' }}" />
            <input type="hidden" name="year" value="{{ $year ?? '' }}" />

            <div class="card">
                <div class="row g-0">
                    <div class="col-12 col-md-12 d-flex flex-column">
                        <div class="card-body">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Annexure</th>
                                        <th>Description</th>
                                        <th>Links</th>
                                        <th>Note</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><strong>Annexure-A:</strong><br>VAPT Report Format</td>
                                        <td>
                                            <strong>REPORTING FORMAT FOR MARKET ENTITIES TO SUBMIT THEIR COMPLIANCE AND FINDINGS OF VAPT</strong><br>
                                            The VAPT scope, periodicity and compliance has been defined in standard DE.CM.S5 and the corresponding guidelines. Refer to 'Part I - Standards'.
                                        </td>
                                        <td>
                                            <a href="https://www.sebi.gov.in/legal/circulars/aug-2024/cybersecurity-and-cyber-resilience-framework-cscrf-for-sebi-regulated-entities-res-_85964.html" target="_blank">
                                                SEBI | Cybersecurity and Cyber Resilience Framework (CSCRF) for SEBI Regulated Entities (REs)
                                            </a>
                                        </td>
                                        <td class="note">
                                            SEBI may be periodically updating reporting format & requirements. It's strongly recommended to visit SEBI website for most curret Report Format.
                                        </td>
                                        <td>
                                            <div style="display: block ruby;">
                                                <a href="{{ asset('assets/report_format/vapt_report.docx') }}" title="Download Report Format">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-download">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                                        <path d="M7 11l5 5l5 -5" />
                                                        <path d="M12 4l0 12" />
                                                    </svg>
                                                </a>
                                                <a href="#" title="Link Report" data-bs-toggle="modal" data-bs-target="#VAPTReportModal">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-link">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M9 15l6 -6" />
                                                        <path d="M11 6l.463 -.536a5 5 0 0 1 7.071 7.072l-.534 .464" />
                                                        <path d="M13 18l-.397 .534a5.068 5.068 0 0 1 -7.127 0a4.972 4.972 0 0 1 0 -7.071l.524 -.463" />
                                                    </svg>
                                                </a>
                                                <?php
                                                if (!empty($sebiCsFormats)) {
                                                    $filtered = array_filter($sebiCsFormats, function ($item) {
                                                        return in_array($item['type'], ['Technical', 'Non Technical']);
                                                    });

                                                    $technical = !empty($filtered) ? array_values($filtered)[0] : [];
                                                    // $technical['document_id'];
                                                    if (isset($technical['document_id'])) {
                                                ?>
                                                        <a href="#" data-bs-toggle="modal" data-bs-target="#ViewModal" onclick="openDocumentModal({{  $technical['document_id'] }})" title="View Document">
                                                            <svg xmlns=" http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-eye">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                                <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                                            </svg>
                                                        </a>
                                                <?php }
                                                } ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Annexure-B:</strong><br>Cyber Audit Report Format</td>
                                        <td>
                                            <strong>CYBER AUDIT REPORT FORMAT FOR COMPLIANCE SUBMISSION</strong><br>
                                            The Cyber Audit scope, methodology etc. has been defined in multiple standards; PR.IP: S14 & DE.CM: S5 and others. Refer to 'Part I - Standards'.
                                        </td>
                                        <td>
                                            <a href="https://www.sebi.gov.in/legal/circulars/aug-2024/cybersecurity-and-cyber-resilience-framework-cscrf-for-sebi-regulated-entities-res-_85964.html" target="_blank">
                                                SEBI | Cybersecurity and Cyber Resilience Framework (CSCRF) for SEBI Regulated Entities (REs)
                                            </a>
                                        </td>
                                        <td class="note">
                                            SEBI may be periodically updating reporting format & requirements. It's strongly recommended to visit SEBI website for most curret Report Format.
                                        </td>
                                        <td>
                                            <div style="display: block ruby;">
                                                <a href="{{ asset('assets/report_format/audit_report.docx') }}" title="Download Report Format">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-download">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                                        <path d="M7 11l5 5l5 -5" />
                                                        <path d="M12 4l0 12" />
                                                    </svg>
                                                </a>
                                                <a href="#" title="Link Report" data-bs-toggle="modal" data-bs-target="#cyberAuditModal">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-link">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M9 15l6 -6" />
                                                        <path d="M11 6l.463 -.536a5 5 0 0 1 7.071 7.072l-.534 .464" />
                                                        <path d="M13 18l-.397 .534a5.068 5.068 0 0 1 -7.127 0a4.972 4.972 0 0 1 0 -7.071l.524 -.463" />
                                                    </svg>
                                                </a>
                                                <?php
                                                if (!empty($sebiCsFormats)) {
                                                    $filtered = array_filter($sebiCsFormats, function ($item) {
                                                        return in_array($item['type'], ['Audit Report']);
                                                    });

                                                    $audit = !empty($filtered) ? array_values($filtered)[0] : [];
                                                    // $technical['document_id'];
                                                    if (isset($audit['document_id'])) {
                                                ?>
                                                        <a href="#" data-bs-toggle="modal" data-bs-target="#ViewModal" onclick="openDocumentModal({{  $audit['document_id'] }})" title="View Document">
                                                            <svg xmlns=" http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-eye">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                                <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                                            </svg>
                                                        </a>
                                                <?php }
                                                } ?>
                                            </div>

                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Annexure-C:</strong><br>Recovery Plan Template</td>
                                        <td>
                                            <strong>RECOVERY PLAN TEMPLATE FOR REs</strong><br>
                                            The Recovery Plan guidance has beed defined in RS.MA: S3 and other standards. Refer to 'Part I - Standards'.
                                        </td>
                                        <td>
                                            <a href="https://www.sebi.gov.in/legal/circulars/aug-2024/cybersecurity-and-cyber-resilience-framework-cscrf-for-sebi-regulated-entities-res-_85964.html" target="_blank">
                                                SEBI | Cybersecurity and Cyber Resilience Framework (CSCRF) for SEBI Regulated Entities (REs)
                                            </a>
                                        </td>
                                        <td class="note">
                                            SEBI may be periodically updating reporting format & requirements. It's strongly recommended to visit SEBI website for most curret Report Format.
                                        </td>
                                        <td>
                                            <div style="display: block ruby;">
                                                <a href="{{ asset('assets/report_format/recovery.docx') }}" title="Download Report Format">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-download">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2" />
                                                        <path d="M7 11l5 5l5 -5" />
                                                        <path d="M12 4l0 12" />
                                                    </svg>
                                                </a>
                                                <a href="#" title="Link Report" data-bs-toggle="modal" data-bs-target="#recoveryModal">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-link">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                        <path d="M9 15l6 -6" />
                                                        <path d="M11 6l.463 -.536a5 5 0 0 1 7.071 7.072l-.534 .464" />
                                                        <path d="M13 18l-.397 .534a5.068 5.068 0 0 1 -7.127 0a4.972 4.972 0 0 1 0 -7.071l.524 -.463" />
                                                    </svg>
                                                </a>
                                                <?php
                                                if (!empty($sebiCsFormats)) {
                                                    $filtered = array_filter($sebiCsFormats, function ($item) {
                                                        return in_array($item['type'], ['Procedure']);
                                                    });

                                                    $Procedure = !empty($filtered) ? array_values($filtered)[0] : [];
                                                    // $technical['document_id'];
                                                    if (isset($Procedure['document_id'])) {
                                                ?>
                                                        <a href="#" data-bs-toggle="modal" data-bs-target="#ViewModal" onclick="openDocumentModal({{  $Procedure['document_id'] }})" title="View Document">
                                                            <svg xmlns=" http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-eye">
                                                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                                                <path d="M10 12a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" />
                                                                <path d="M21 12c-2.4 4 -5.4 6 -9 6c-3.6 0 -6.6 -2 -9 -6c2.4 -4 5.4 -6 9 -6c3.6 0 6.6 2 9 6" />
                                                            </svg>
                                                        </a>
                                                <?php }
                                                } ?>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                    </div>

                </div>
            </div>

        </form>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="VAPTReportModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Link VAPT Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="VAPTReportFrom" action="javascript:;" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="year" value="{{ $year ?? '' }}" />
                <div class="modal-body">
                    <div class="row g-3 mt-1">
                        <div class="col-md">
                            <label class="form-label required">Type</label>
                            <select name="type" class="form-control" placeholder="Enter SEBI Category">
                                <option value="">Select Type</option>
                                <option value="Technical">Technical</option>
                                <option value="Non Technical">Non Technical</option>
                            </select>
                        </div>
                        <div class="col-md">

                            <label class="form-label required">Document</label>
                            <select name="document_id" class="form-control" placeholder="Enter SEBI Category">
                                <option value="">Select Document</option>
                                @foreach ($documents as $document)
                                <option value="{{ $document['id'] }}">{{ $document['document_name'] }}</option>
                                @endforeach

                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="cyberAuditModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Link Cyber Audit Report </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="cyberAuditFrom" action="javascript:;" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="year" value="{{ $year ?? '' }}" />
                <div class="modal-body">
                    <div class="row g-3 mt-1">
                        <div class="col-md">
                            <label class="form-label required">Type</label>
                            <select name="type" class="form-control" placeholder="Enter SEBI Category">
                                <option value="">Select Type</option>
                                <option value="Audit Report">Audit Report</option>
                            </select>
                        </div>
                        <div class="col-md">

                            <label class="form-label required">Document</label>
                            <select name="document_id" class="form-control" placeholder="Enter SEBI Category">
                                <option value="">Select Document</option>
                                @foreach ($documents as $document)
                                <option value="{{ $document['id'] }}">{{ $document['document_name'] }}</option>
                                @endforeach

                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="recoveryModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Link Recovery Plan Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="RecoveryPlanFrom" action="javascript:;" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="year" value="{{ $year ?? '' }}" />
                <div class="modal-body">
                    <div class="row g-3 mt-1">
                        <div class="col-md">
                            <label class="form-label required">Type</label>
                            <select name="type" class="form-control" placeholder="Enter SEBI Category">
                                <option value="">Select Type</option>
                                <option value="Procedure">Procedure</option>
                            </select>
                        </div>
                        <div class="col-md">

                            <label class="form-label required">Document</label>
                            <select name="document_id" class="form-control" placeholder="Enter SEBI Category">
                                <option value="">Select Document</option>
                                @foreach ($documents as $document)
                                <option value="{{ $document['id'] }}">{{ $document['document_name'] }}</option>
                                @endforeach

                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="ViewModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">View Document</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <iframe id="docViewer" src="" style="width: 100%;height: 60vh;"></iframe>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<!-- <div id="documentModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeDocumentModal()">&times;</span>
        <iframe id="docViewer" src=""></iframe>
    </div>
</div> -->