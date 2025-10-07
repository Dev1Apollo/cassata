<script type="text/javascript">
	$("#SoaForm").submit(function(e){
        e.preventDefault();
		var formdata = new FormData(this);
        ajaxFormRequest(ajaxUrl,'POST',formdata);
    });
</script>