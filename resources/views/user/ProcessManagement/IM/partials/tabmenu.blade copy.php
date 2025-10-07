<div class="card-header">
    <ul class="nav nav-tabs card-header-tabs nav-fill" data-bs-toggle="tabs" role="tablist">
        <!-- Identification & Initial Reporting (always enabled) -->
        <li class="nav-item" role="presentation">
            <a href="{{ route('user.process_management.im.create',$incident->id ?? '') }}"
                class="nav-link {{ Route::is('user.process_management.im.create') || Route::is('user.process_management.im.edit')  ? 'active' : '' }}">
                Identification &<br /> Initial Reporting</a>
        </li>

        <!-- Classification & Triage -->
        <li class="nav-item" role="presentation">
            <a href="{{ $incident && $incident->reported_datetime ? route('user.process_management.im.createClassificationTriage',$incident->id ?? '') : 'javascript:void(0);' }}"
                class="nav-link {{ Route::is('user.process_management.im.createClassificationTriage') ? 'active' : '' }} {{ !$incident || !$incident->reported_datetime ? 'disabled' : '' }}"
                @if(!$incident || !$incident->reported_datetime) style="pointer-events: none; opacity: 0.6;color:
                #1a1a1a;" @endif>
                Classification &<br /> Triage</a>
        </li>

        <!-- Response & Containment -->
        <li class="nav-item" role="presentation">
            <a href="{{ $incident && $incident->incident_category ? route('user.process_management.im.createResponseContainment',$incident->id ?? '') : 'javascript:void(0);' }}"
                class="nav-link {{ Route::is('user.process_management.im.createResponseContainment') ? 'active' : '' }} {{ !$incident || !$incident->incident_category ? 'disabled' : '' }}"
                @if(!$incident || !$incident->incident_category) style="pointer-events: none; opacity: 0.6;color:
                #1a1a1a;" @endif>
                Response &<br /> Containment</a>
        </li>

        <!-- Notification & Communication -->
        <li class="nav-item" role="presentation">
            <a href="{{ $incident && $incident->containment_status ? route('user.process_management.im.createNotificationCommunication',$incident->id ?? '') : 'javascript:void(0);' }}"
                class="nav-link {{ Route::is('user.process_management.im.createNotificationCommunication') ? 'active' : '' }} {{ !$incident || !$incident->containment_status ? 'disabled' : '' }}"
                @if(!$incident || !$incident->containment_status) style="pointer-events: none; opacity: 0.6;color:
                #1a1a1a;" @endif>
                Notification &<br /> Communication</a>
        </li>

        <!-- Resolution & Recovery -->
        <li class="nav-item" role="presentation">
            <a href="{{ $incident && $incident->resolution_datetime ? route('user.process_management.im.createResolutionRecovery',$incident->id ?? '') : 'javascript:void(0);' }}"
                class="nav-link {{ Route::is('user.process_management.im.createResolutionRecovery') ? 'active' : '' }} {{ !$incident || !$incident->resolution_datetime ? 'disabled' : '' }}"
                @if(!$incident || !$incident->resolution_datetime) style="pointer-events: none; opacity: 0.6;color:
                #1a1a1a;" @endif>
                Resolution /<br /> Recovery</a>
        </li>

        <!-- Post-Incident Analysis & Improvement -->
        <li class="nav-item" role="presentation">
            <a href="{{ $incident && $incident->rca_status ? route('user.process_management.im.createPostIncidentAnalysisImprovement',$incident->id ?? '') : 'javascript:void(0);' }}"
                class="nav-link {{ Route::is('user.process_management.im.createPostIncidentAnalysisImprovement') ? 'active' : '' }} {{ !$incident || !$incident->rca_status ? 'disabled' : '' }}"
                @if(!$incident || !$incident->rca_status) style="pointer-events: none; opacity: 0.6;color: #1a1a1a;"
                @endif>
                Post-Incident<br />Analysis & Improvement</a>
        </li>

        <!-- Closure -->
        <li class="nav-item" role="presentation">
            <a href="{{ $incident && $incident->closed_by ? route('user.process_management.im.createClosure',$incident->id ?? '') : 'javascript:void(0);' }}"
                class="nav-link {{ Route::is('user.process_management.im.createClosure') ? 'active' : '' }} {{ !$incident || !$incident->closed_by ? 'disabled' : '' }}"
                @if(!$incident || !$incident->closed_by) style="pointer-events: none; opacity: 0.6;color: #1a1a1a;"
                @endif>
                Closure</a>
        </li>
    </ul>
</div>