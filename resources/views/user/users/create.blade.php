@extends('user.layouts.layout')
@section('content')
    @include('user.users.partials.form')
@stop 
@section('javascript') 
@parent
<script type="text/javascript">
	var hodHtml = '<div class="mb-3 mt-3"><div><label class="form-check form-check-inline"><input name=is_hod class=form-check-input type=checkbox><span class=form-check-label>HOD</span></label></div><b style=color:red>Note:- Assign the user as the head of department if they hold that position.</b></div>';
	var ajaxUrl = '{{ route("user.users.store") }}';

	$(document).on('change','[name=department_id]',function(){
		var hod = $(this).find(':selected').data('hod');
		if(hod === ''){
			$('#HodSpan').html(hodHtml);
		}else{
			$('#HodSpan').html('');
		}
	})

</script>
@include('user.users.partials.scripts')
@stop