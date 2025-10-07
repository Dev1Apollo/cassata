(function($) {
  'use strict';

  if ($(".js-example-basic-single").length) {
    $(".js-example-basic-single").select2();
  }
  if ($(".js-example-basic-multiple").length) {
    $(".js-example-basic-multiple").select2();
  }
})(jQuery);

$('.select2').select2({
	width: "100%",
	placeholder: "Please Select",
});

function refreshselect2(){
	$('.select2').select2({
		width: "100%",
		placeholder: "Please Select",
	});
}