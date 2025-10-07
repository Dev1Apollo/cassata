var base_url = window.location.origin;
$(document).ready(function () {
    $.ajaxSetup({
        headers:
        {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $('.select-all').click(function () {
        let $select2 = $(this).siblings('.select2')
        $select2.find('option').prop('selected', 'selected')
        $select2.trigger('change')
    });

    $('.deselect-all').click(function () {
        let $select2 = $(this).siblings('.select2')
        $select2.find('option').prop('selected', '')
        $select2.trigger('change')
    });

    $(document).on('click', '.deleteTableRow', function () {
        if (!confirm('Are you sure?')) {
            return false;
        } else {
            $(this).parent().find('form').submit();

        }
    });

});

function ajaxFormRequest(url, requestType, formdata) {
    $.ajax({
        url: url,
        type: requestType,
        data: formdata,
        processData: false,
        contentType: false,
        beforeSend: function () {
            $('.loading').show();
        },
        success: function (resp) {
            if (resp.status) {
                if (resp.data.url != null) {
                    window.location.href = resp.data.url;
                } else {
                    $('#' + resp.data.screen_id).html(resp.data.screen);
                }
            } else {
                alert(resp.message);
                //showToast('error', resp.message);
            }
        },
        error: function (error) {
            ajaxError(error);
            $('.loading').hide();
        },
        complete: function () {
            $('.loading').hide();
        }
    });
}

// function showToast(type, message) {
//     // Use Toastr, SweetAlert, or a simple alert
//     if (type === 'error') {
//         toastr.error(message); // or use alert(message)
//     } else {
//         toastr.success(message);
//     }
// }

// function ajaxError(error) {
//     $.each(error.responseJSON.errors, function (key, value) {
//         var name = $("input[name='" + key + "']");
//         if (name.length == 0) {
//             name = $("select[name='" + key + "']");
//             if (name.length == 0) {
//                 name = $("select[name='" + key + "[]']");
//                 if (name.length == 0) {
//                     name = $("textarea[name='" + key + "']");
//                 }
//             }
//         }
//         if (key.indexOf(".") != -1) {
//             var arr = key.split(".");
//             name = $("input[name='" + arr[0] + "[]']:eq(" + arr[1] + ")");
//         }
//         key = key.split('.').join('-');
//         var error_html = '<h4 class="text-center address-error text-danger pt-3 error-triggered ' + key + '">' + value[0] + '</h4>';
//         console.log(name);
//         name.after(error_html);
//         setTimeout(function () {
//             $('.' + key).css({
//                 display: 'none'
//             });
//             $('.' + key).remove();
//         }, 8000);
//     });

//     // Ensure .error-triggered exists before scrolling
//     var errorElement = $('.error-triggered').first();
//     if (errorElement.length > 0) {
//         $('html, body').animate({
//             scrollTop: errorElement.offset().top - 200
//         }, 1000);
//     }
// }

function ajaxError(error) {
    $.each(error.responseJSON.errors, function (key, value) {
        var name = $("input[name='" + key + "']");
        if (name.length === 0) {
            name = $("select[name='" + key + "']");
            if (name.length === 0) {
                name = $("select[name='" + key + "[]']");
                if (name.length === 0) {
                    name = $("textarea[name='" + key + "']");
                }
            }
        }

        // Handle dot notation for array-style inputs
        if (key.indexOf(".") !== -1) {
            var arr = key.split(".");
            name = $("input[name='" + arr[0] + "[]']:eq(" + arr[1] + ")");
        }

        key = key.split('.').join('-');
        var error_html = '<h4 class="text-center address-error text-danger pt-3 error-triggered ' + key + '">' + value[0] + '</h4>';

        // ✅ If it's a Select2, show error after the visible container
        if (name.hasClass('select2-hidden-accessible')) {
            name.next('.select2-container').after(error_html);
        } else {
            name.after(error_html);
        }

        // Auto-remove after 8 seconds
        setTimeout(function () {
            $('.' + key).fadeOut(300, function () {
                $(this).remove();
            });
        }, 8000);
    });

    // ✅ Scroll to the first error
    var errorElement = $('.error-triggered').first();
    if (errorElement.length > 0) {
        $('html, body').animate({
            scrollTop: errorElement.offset().top - 200
        }, 1000);
    }
}


// function ajaxError(error){
//     $.each(error.responseJSON.errors, function (key, value) {
//         var name = $("input[name='"+key+"']");
//         if(name.length ==0){
//             var name = $("select[name='"+key+"']");
//             if(name.length ==0){
//                 var name = $("select[name='"+key+"[]']");
//                 if(name.length ==0){
//                     var name = $("textarea[name='"+key+"']");
//                 }
//             }
//         }
//         if(key.indexOf(".") != -1){
//             var arr = key.split(".");
//             name = $("input[name='"+arr[0]+"[]']:eq("+arr[1]+")");
//         }
//         var key = key.split('.').join('-');
//         var error_html = '<h4 class="text-center address-error  text-danger pt-3 error-triggered '+key+'">'+value[0]+'</h4>';
//         console.log(name);
//         name.after(error_html);
//         setTimeout(function () {
//             $('.'+key).css({
//                 'display': 'none'
//             });
//         $('.'+key).remove();
//         }, 8000);
//     }); 
//     $('html,body').animate({
//         scrollTop: $('.error-triggered').first().stop().offset().top - 200
//     }, 1000);
// }


$(document).on('mousedown', '.MultipleSelect option', function (e) {
    e.preventDefault();
    var originalScrollTop = $(this).parent().scrollTop();
    console.log(originalScrollTop);
    $(this).prop('selected', $(this).prop('selected') ? false : true);
    var self = this;
    $(this).parent().focus();
    setTimeout(function () {
        $(self).parent().scrollTop(originalScrollTop);
    }, 0);
    return false;
});

$(document).on('click', '.menuClick', function () {
    var niceName = $(this).data('nice_name');
    var name = $(this).attr('title');
    $(this).find('.nav-link-title').text(name);
    $('.items li').each(function (i) {
        var liNiceName = $(this).find('a').data('nice_name');
        var liName = $(this).find('a').attr('title');
        if (liName != name) {
            $(this).find('a').find('.nav-link-title').text(liNiceName);
        }
    });
})