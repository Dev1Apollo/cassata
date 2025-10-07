<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    $(function() {
        var buttonpressed;

        // Capture button value on click
        $('[name=button_action]').click(function() {
            buttonpressed = $(this).val();
        });
        $('#baselineButton').click(function(e) {
            e.preventDefault(); // Prevent default form submission

            // Validate the form
            const form = $('#SoaForm')[0]; // Get the form element
            if (!form.checkValidity()) {
                // If the form is invalid, trigger the browser's validation UI
                form.reportValidity();
                return;
            }

            // If the form is valid, proceed with SweetAlert confirmation
            Swal.fire({
                title: 'Are you sure?',
                text: 'Finalized for the year, not editable and visible to all users.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, finalize it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    buttonpressed = 'Baseline';
                    $('#SoaForm').submit();
                }
            });
        });

        // Submit the form via AJAX
        $('#SoaForm').submit(function(e) {
            e.preventDefault();
            var formdata = new FormData(this);
            formdata.append("action", buttonpressed);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
        });
    });
    /*$("#SoaForm").submit(function(e) {
        e.preventDefault();
        var formdata = new FormData(this);
        ajaxFormRequest(ajaxUrl, 'POST', formdata);
    });*/

    // $(document).on('click', '#addNewSoa', function() {
    //     var clone = $("#SoaTable tr:last").clone().find('textarea').val('').end().find('.selectBox').val('').end().find('.controlType').val('Not Applicable').end().find('.additionalControls').hide().end().find('p').html('').end().find("input[type=date]").val("").end().find('.additionalControl').prop('required', false).end().find('.additionalControlOwner').prop('required', false).end().insertAfter("#SoaTable tr:last");
    //     alert(clone);
    // });
    document.getElementById("addNewSoa").addEventListener("click", function() {
        let tableBody = document.querySelector("#SoaTable tbody");

        let newRow = document.createElement("tr");
        let uniqueId = "control_no_" + Date.now();
        newRow.style.textAlign = "center";
        newRow.innerHTML = `
        <td>
            <select class="form-control" name="control_category_new[]" id="control_category" onChange="getControlNo(this,'${uniqueId}');">
                <option value="">Select</option>
                @foreach($lastControlNoByCategory as $key => $value)
                <option data-control_no="{{ $value }}" value="{{ $key }}">{{ $key }}</option>
                @endforeach
            </select>
        </td>
        <td><input type="text" name="control_no_new[]" id="${uniqueId}" class="form-control" required="" style="font-weight: bold;"></td>
        <td><input type="text" name="control_name_new[]" class="form-control"></td>
        <td><textarea name="control_description_new[]" class="form-control"></textarea></td>
        <td>
            <select class="form-control" name="type_of_control_new[]">
                <option value="">Select</option>
                @foreach($control_types as $type)
                <option value="{{$type['value']}}">{{$type['value']}}</option>
                @endforeach
            </select>
        </td>
        <td>
            <select class="form-control" name="control_confidentiality_new[]">
                <option value="">Select</option>
                @foreach($yesno_array as $yesNo)
                <option value="{{$yesNo}}">{{$yesNo}}</option>
                @endforeach
            </select>
        </td>
        <td>
            <select class="form-control" name="preserve_integrity_new[]">
                <option value="">Select</option>
                @foreach($yesno_array as $yesNo)
                <option value="{{$yesNo}}">{{$yesNo}}</option>
                @endforeach
            </select>
        </td>
        <td>
            <select class="form-control" name="ensure_availability_new[]">
                <option value="">Select</option>
                @foreach($yesno_array as $yesNo)
                <option value="{{$yesNo}}">{{$yesNo}}</option>
                @endforeach
            </select>
        </td>
        <td>
            <select class="form-control" name="applicability_new[]">
                <option value="">Select</option>
                @foreach($yesno_array as $yesNo)
                <option value="{{$yesNo}}">{{$yesNo}}</option>
                @endforeach
            </select>
        </td>
        <td><textarea name="justification_new[]" class="form-control"></textarea></td>
        <td>
            <select class="form-control" name="implementation_status_new[]">
                <option value="">Select</option>
                @foreach($implementation_status as $status)
                <option value="{{$status['value']}}">{{$status['value']}}</option>
                @endforeach
            </select>
        </td>
        <td><textarea name="compensatory_controls_new[]" class="form-control" minlength="30"></textarea>
            <br /><small class="text-muted">Minimum 30 characters required.</small>
        </td>
        <td>
            Policy : <br />
            <select class="form-control select2" name="category_id[]">
                <option value="">Please Select</option>
                @foreach(categories('document') as $category)
                    <option value="{{$category['id']}}" @if(isset($detail) && $detail['policy']==$category['id']) {{ 'selected' }} @endif>{{$category['name']}}</option>
                @endforeach
            </select>
            <br />Document : <br />
            <select class="select2" multiple name="document[{{$detail['id']}}][]" >
                @foreach($documents as $document)
                <option value="{{$document['id']}}">{{$document['document_name']}}</option>
                @endforeach
            </select>
        </td>
    `;
    // <td><input type="text" name="policy_new[]" class="form-control"></td>
    //     <td><input type="text" name="process_new[]" class="form-control"></td>
    //     <td><input type="text" name="procedure_new[]" class="form-control"></td>
    //     <td><input type="text" name="template_new[]" class="form-control"></td>
        //<td><button type="button" class="btn btn-danger btn-sm removeRow">X</button></td>

        tableBody.appendChild(newRow);

        $(newRow).find('.select2').select2({
            placeholder: "Please Select",
            allowClear: true
        });
        
        $(newRow).find('.select2-documents').select2({
            placeholder: "Select Documents",
            allowClear: true
        });
    });

    // Remove row event listener
    // document.addEventListener("click", function(event) {
    //     if (event.target.classList.contains("removeRow")) {
    //         event.target.closest("tr").remove();
    //     }
    // });

    let lastControlNumbers = 0;
    let lastControl = "";

    function getControlNo(selectElement, controlNoId) {
        let selectedOption = selectElement.options[selectElement.selectedIndex];
        let category = selectedOption.value;
        let controlNo = document.getElementById(category).value
        controlNo = (controlNo * 1) + (0.01);
        if (lastControlNumbers > 0) {
            if (lastControl != "") {
                lastControlNumbers = (lastControlNumbers * 1) - (0.01);
                document.getElementById(lastControl).value = lastControlNumbers.toFixed(2);
            }
        }
        lastControl = category;
        lastControlNumbers = controlNo.toFixed(2);
        document.getElementById(controlNoId).value = controlNo.toFixed(2);
        document.getElementById(category).value = controlNo.toFixed(2);
    }

    // $('#add_more_button').on('click', function() {
    //     // Increment the lastControlNo by 0.1 again
    //     lastControlNo += 0.1;

    //     // Set the new incremented value in the control_no input field
    //     $('#control_no').val(lastControlNo.toFixed(2)); // Format to 2 decimal places
    // });

    $(document).ready(function() {
        $('#SoaTable tbody').on('change', 'select[name="applicability[]"]', function() {
            let row = $(this).closest('tr'); // Get the current row
            let justificationField = row.find('textarea[name="justification[]"]');
            if ($(this).val() === 'No') {
                justificationField.prop('required', true);
                justificationField.attr('placeholder', 'Justification is required');
            } else {
                justificationField.prop('required', false);
                justificationField.removeAttr('placeholder');
                justificationField.val(''); // Clear justification if 'Yes' is selected
            }
        });
    });

    $(document).ready(function() {
        $('#SoaTable tbody').on('change', 'select[name="implementation_status[]"]', function() {
            let row = $(this).closest('tr'); // Get the current row
            let compensatoryControlField = row.find('textarea[name="compensatory_controls[]"]');
            if ($(this).val() === 'Planned') {
                compensatoryControlField.prop('required', true);
                compensatoryControlField.attr('placeholder', 'Compensatory Control is required');
            } else {
                compensatoryControlField.prop('required', false);
                compensatoryControlField.removeAttr('placeholder');
                compensatoryControlField.val(''); // Clear justification if 'Yes' is selected
            }
        });
    });
</script>