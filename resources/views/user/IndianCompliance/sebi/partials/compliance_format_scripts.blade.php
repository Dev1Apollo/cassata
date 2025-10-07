<script>
    $(function() {
        $('#VAPTReportFrom').submit(function(e) {
            e.preventDefault();
            let ajaxUrl = "{{ route('user.indian_compliance.sebiCs.compliance_link_report') }}";
            var formdata = new FormData(this);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
        });
        $('#cyberAuditFrom').submit(function(e) {
            e.preventDefault();
            let ajaxUrl = "{{ route('user.indian_compliance.sebiCs.compliance_link_report') }}";
            var formdata = new FormData(this);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
        });
        $('#RecoveryPlanFrom').submit(function(e) {
            e.preventDefault();
            let ajaxUrl = "{{ route('user.indian_compliance.sebiCs.compliance_link_report') }}";
            var formdata = new FormData(this);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
        });
    });
</script>
<script>
    function openDocumentModal(documentId) {
        const showDocumentRoute = @json(route('user.documents.showDocument', ['id' => '__ID__']));
        const url = showDocumentRoute.replace('__ID__', documentId);
        //const url = `/user/documents/showDocuement/${documentId}`;
        document.getElementById('docViewer').src = url;
        document.getElementById('documentModal').style.display = 'block';
    }

    function closeDocumentModal() {
        document.getElementById('documentModal').style.display = 'none';
        document.getElementById('docViewer').src = ''; // Clear iframe
    }

    // Optional: Close on outside click
    window.onclick = function(event) {
        const modal = document.getElementById('documentModal');
        if (event.target == modal) {
            closeDocumentModal();
        }
    }
</script>