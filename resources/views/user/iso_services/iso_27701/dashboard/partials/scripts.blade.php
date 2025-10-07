<script type="text/javascript">
    $("#dashboardform").submit(function(e){
        e.preventDefault();
        var ajaxUrl = '{{ route("user.iso27001.dashboard.formstore") }}';
        var formdata = new FormData(this);
        ajaxFormRequest(ajaxUrl,'POST',formdata);
    });
    
    $("#dashboardpolicyform").submit(function(e){
        e.preventDefault();
        var ajaxUrl = '{{ route("user.iso27001.dashboard.formpolicystore") }}';
        var formdata = new FormData(this);
        ajaxFormRequest(ajaxUrl,'POST',formdata);
    });
    
    $("#proceduresForm").submit(function(e){
        e.preventDefault();
        var ajaxUrl = '{{ route("user.iso27001.dashboardform.ProceduresStore") }}';
        var formdata = new FormData(this);
        ajaxFormRequest(ajaxUrl,'POST',formdata);
    });
    
    $("#OtherDocumentForm").submit(function(e){
        e.preventDefault();
        var ajaxUrl = '{{ route("user.iso27001.dashboardform.OtherDocumentstore") }}';
        var formdata = new FormData(this);
        ajaxFormRequest(ajaxUrl,'POST',formdata);
    });
</script>