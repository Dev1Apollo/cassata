<script type="text/javascript">
document.addEventListener("DOMContentLoaded", function() {
    let options = {
        selector: '.tinymce',
        height: 300,
        plugins: 'image code | lists',
        toolbar: 'undo redo | link image | code | numlist bullist',
        file_picker_types: 'image',
        automatic_uploads: true,
        file_picker_types: 'image',
        branding: false,
        statusbar: false,
        file_picker_callback: (cb, value, meta) => {
            const input = document.createElement('input');
            input.setAttribute('type', 'file');
            input.setAttribute('accept', 'image/*');
            input.addEventListener('change', (e) => {
                const file = e.target.files[0];
                const reader = new FileReader();
                reader.addEventListener('load', () => {
                    const id = 'blobid' + (new Date()).getTime();
                    const blobCache = tinymce.activeEditor.editorUpload.blobCache;
                    const base64 = reader.result.split(',')[1];
                    const blobInfo = blobCache.create(id, file, base64);
                    blobCache.add(blobInfo);
                    cb(blobInfo.blobUri(), {
                        title: file.name
                    });
                });
                reader.readAsDataURL(file);
            });
            input.click();
        }
    }
    if (localStorage.getItem("tablerTheme") === 'dark') {
        options.skin = 'oxide-dark';
        options.content_css = 'dark';
    }
    tinyMCE.init(options);
})
if (typeof dataTableUrl !== 'undefined') {
    var year = <?php echo $year ?? date('Y') ?>;
    console.log(year);
    let dtOverrideGlobals = {
        processing: true,
        serverSide: true,
        "scrollX": true,
        "dom": 'lrtip',
        "aaSorting": [
            [2, 'desc']
        ],
        //ajax: dataTableUrl,
        ajax: {
            url: dataTableUrl,
            type: "GET",
            data: function(d) {
                d.year = year; // Ensure the correct year is sent
                d.month = $('#month-filter').val(); // Add month filter
            }
        },
        "columnDefs": [{
            "className": "dt-center",
            "targets": "_all"
        }],
        columns: [
            // {
            //     data: 'DT_RowIndex',
            //     name: 'DT_RowIndex',
            //     orderable: false,
            //     searchable: false,
            //     sortable: false
            // },
            {
                data: 'internal_audit_report_id',
                name: 'internal_audit_report_id'
            },
            {
                data: 'background',
                name: 'background',
                createdCell: function(td, cellData, rowData, row, col) {
                    $(td).addClass('background-wrap');
                }
            },
            {
                data: 'created_at',
                name: 'created_at',

            },
            {
                data: 'actions',
                name: 'actions',
                orderable: false,
                searchable: false
            },
        ],
        autoWidth: false,
        orderCellsTop: true,
    };
    let table = $('#Datatable').DataTable(dtOverrideGlobals);
    $('#month-filter').on('change', function() {
        table.ajax.reload();
    });
    let visibleColumnsIndexes = null;
    $(document).on('#Datatable thead input', '.search', function() {
        let strict = $(this).attr('strict') || false
        let value = strict && this.value ? "^" + this.value + "$" : this.value
        let index = $(this).parent().index()
        if (visibleColumnsIndexes !== null) {
            index = visibleColumnsIndexes[index]
        }

        table
            .column(index)
            .search(value, strict)
            .draw()
    });
    table.on('column-visibility.dt', function(e, settings, column, state) {
        visibleColumnsIndexes = []
        table.columns(":visible").every(function(colIdx) {
            visibleColumnsIndexes.push(colIdx);
        });
    });
}

$(document).on('change', '.checkDept', function() {
    var deptId = $(this).val();
    var deptName = $(this).next('label').text();
    if ($(this).prop('checked') == true) {
        var action = "checked";
    } else {
        var action = "unchecked";
    }
    if (action == "checked") {
        var row = '<tr id="DeptRow-' + deptId + '"><td><input type="hidden" name="department_ids[]" value=' +
            deptId + '>  ' + deptName +
            '</td><td><textarea class="form-control" placeholder="Enter Details..." rows="2" name="project[]"></textarea></td> <td><input type="date" max="9999-12-31" class="form-control" name="audit_date[]"/></td> <td> <input type="time" class="form-control" name="from_audit_time[]" /> to <input type="time" class="form-control" name="to_audit_time[]"/> </td> <td><textarea class="form-control" rows="2" name="auditor_remarks[]" placeholder="Enter Details..."></textarea></td> <td> <select class="form-control" name="status[]"><option value="Select">Select</option> <option value="Scheduled">Scheduled</option> <option value="In-Progress">In-Progress</option> <option value="To Be Decided">To Be Decided</option> <option value="Completed">Completed</option> </select> </td></tr>';
        $('#auditTable tr:last').after(row);
    } else {
        $('#DeptRow-' + deptId).remove();
        $('#departmentOwnership option[value=' + deptId + ']').remove();
    }
    var yourArray = [];
    $(".checkDept:checked").each(function() {
        var optionExists = ($('#departmentOwnership option[value=' + $(this).val() + ']').length > 0);
        if (!optionExists) {
            $('#departmentOwnership').append($('<option>', {
                value: $(this).val(),
                text: $(this).next('label').text()
            }));
        }
    });

})

// $(document).on('click', '#addNewAuditControl', function() {
//     var clone = $("#ObservationTable tr:last").clone().find('input').val('').find('.control-name_show').text('').end().insertAfter("#ObservationTable tr:last");
// })

/*$(document).on('click', '#addNewAuditControl', function() {
    var clone = $("#ObservationTable tr:last").clone();
    clone.find('input').val('');
    clone.find('.control-name_show').text('');
    clone.find('.control-description_new').text('');
    clone.insertAfter("#ObservationTable tr:last");
});*/

$(document).on('click', '#addNewAuditControl', function() {
    var clone = $("#ObservationTable tr:last").clone();
    clone.find('input').val('');
    clone.find('textarea').val('');
    clone.find('select').val('');
    clone.find('.control-name_show').text('');
    clone.find('.control-description_new').text('');
    clone.insertAfter("#ObservationTable tr:last");
});

$(document).on('click', '.remove-row', function() {
    // Only remove if there's more than one row (keep at least one row)
    if ($("#ObservationTable tbody tr").length > 1) {
        $(this).closest('tr').remove();
    } else {
        alert("You need to keep at least one row.");
    }
});

// $("#InternalAuditForm").submit(function(e) {
//     e.preventDefault();
//     if ($('.tinymce').length) {
//         tinyMCE.triggerSave();
//     }
//     var buttonpressed;

//     // Capture button value on click
//     $('[name=button_action]').click(function() {
//         buttonpressed = $(this).val();
//     });
//     var formdata = new FormData(this);
//     formdata.append("action", buttonpressed);
//     ajaxFormRequest(ajaxUrl, 'POST', formdata);
// });

$(document).ready(function() {
    let buttonPressed = "";

    // Track which submit button was clicked
    $('[name=button_action]').click(function() {
        buttonPressed = $(this).val();
    });

    $('#InternalAuditForm').submit(function(e) {
        e.preventDefault();

        // Check if "Send for Review/Approval" was clicked
        if (buttonPressed === 'sendForReviewBtn') {
            const reviewer = $('#reviewer').val();
            if (!reviewer) {
                alert('Please select a Reviewer/Approver before sending for review.');
                $('#reviewer').focus();
                return false;
            }
        }

        if ($('.tinymce').length) {
            tinyMCE.triggerSave();
        }

        const formdata = new FormData(this);
        formdata.append("action", buttonPressed);

        ajaxFormRequest(ajaxUrl, 'POST', formdata);
    });
});

// $(document).on('click', '#addNewAuditClosure', function() {
//     var clone = $("#Observation_Table tr:last").clone().find('input').val('').end().insertAfter("#Observation_Table tr:last");
// })

// $(document).on('click', '#addNewAuditClosure', function() {
//     var lastRow = $("#Observation_Table .observation-row:last"); // Select the last row inside #Observation_Table

//     if (lastRow.length === 0) {
//         console.error("No row found to clone!");
//         return;
//     }

//     var clone = lastRow.clone(); // Clone the last row

//     // Clear input values
//     clone.find('input').val('');
//     clone.find('textarea').val('');
//     clone.find('select').val('');

//     // Reset dropdowns to "Please Select"
//     clone.find('select option:selected').prop('selected', false);
//     //clone.find('select').prepend('<option value="" selected>Please Select</option>');

//     // Clear displayed text for span elements
//     clone.find('.closure-name-new').text('');
//     clone.find('.closure-description-new').text('');
//     clone.find('.closure_end_description_new').text('');

//     // Append the cloned row
//     $("#Observation_Table").append(clone);
// });

/* document.getElementById('addNewAuditClosure').addEventListener('click', function() {
    const observationTable = document.getElementById('Observation_Table');
    const newRow = observationTable.querySelector('.observation-row').cloneNode(true);
    observationTable.appendChild(newRow);

    // Clear all dropdowns and inputs in the new row
    newRow.querySelectorAll('select').forEach(select => (select.selectedIndex = 0));
    newRow.querySelectorAll('input[type="text"], textarea').forEach(input => (input.value = ''));
    newRow.querySelectorAll(
        '.closure-name-new, .closure-description-new, .closure_end_description_new, .child-clause-container-new,.child-clause-select-new,.details-container-new,.closure-details-new'
    ).forEach(span => (span.textContent = ''));

    // Clear displayed text in spans
    // === Ensure .details-container-new has both label and span ===
    let detailsContainerNew = newRow.querySelector('.details-container-new');
    if (detailsContainerNew) {
        detailsContainerNew.innerHTML = `
            <label class="form-label">Clause Details</label>
            <span class="closure-details-new"></span>
        `;
        detailsContainerNew.style.display = 'none'; // Hide by default
    }

    // === Ensure .child-clause-container-new has both label and span ===
    let childClauseContainerNew = newRow.querySelector('.child-clause-container-new');
    if (childClauseContainerNew) {
        childClauseContainerNew.innerHTML = `
            <label class="form-label">Child Clause Number</label>
            <span class="child-clause-select-new"></span>
        `;
        childClauseContainerNew.style.display = 'none'; // Hide by default
    }

    // Clear displayed text in spans
    newRow.querySelectorAll(
            '.closure-name-new, .closure-description-new, .closure_end_description_new, .child-clause-select-new, .closure-details-new'
        )
        .forEach(span => {
            span.innerHTML = ''; // Ensuring it's cleared properly
        });

    // Reset visibility for hidden containers
    newRow.querySelectorAll('.child-clause-container-new, .details-container-new').forEach(container => {
        container.style.display = 'none';
    });


    // Reattach event listeners
    newRow.querySelector('.clause-select').addEventListener('change', function() {
        updateClosureDetails(this);
    });

    newRow.querySelector('.sub-closure-select').addEventListener('change', function() {
        updateSubClosureDetails(this);
    });

    newRow.querySelector('.details-select').addEventListener('change', function() {
        setDetails(this);
    });
}); */

document.getElementById('addNewAuditClosure').addEventListener('click', function() {
    const observationTable = document.getElementById('Observation_Table');
    if (!observationTable) {
        console.error("Observation table not found");
        return;
    }

    const observationRow = observationTable.querySelector('.observation-row');
    if (!observationRow) {
        console.error("Observation row not found");
        return;
    }

    // Find all existing rows
    const allRows = observationRow.querySelectorAll('.row');

    // Use the last row if exists, otherwise use the template row
    const rowToClone = allRows.length > 0 ?
        allRows[allRows.length - 1] :
        observationRow.querySelector('.row-template');

    if (!rowToClone) {
        console.error("No row found to clone");
        return;
    }

    const newRow = rowToClone.cloneNode(true);

    // Clear all inputs
    newRow.querySelectorAll('select').forEach(select => {
        select.selectedIndex = 0;
        // Reset any select2 instances if you're using them
        if (select.classList.contains('select2-hidden-accessible')) {
            $(select).val(null).trigger('change');
        }
    });

    newRow.querySelectorAll('input[type="text"], textarea').forEach(input => input.value = '');
    newRow.querySelectorAll(
            '.closure-name-new, .closure-description-new, .closure_end_description_new, .child-clause-select-new, .closure-details-new'
        )
        .forEach(span => span.textContent = '');

    // Reset visibility
    newRow.querySelectorAll(
            '.child-clause-container, .details-container, .child-clause-container-new, .details-container-new')
        .forEach(el => el.style.display = 'none');

    // Add the new row
    observationRow.appendChild(newRow);
    observationRow.appendChild(document.createElement('br'));
    observationRow.appendChild(document.createElement('hr'));

    // Reinitialize any plugins for the new row
    if (typeof $ !== 'undefined') {
        $(newRow).find('select').select2(); // If using select2
    }

    // Reattach event listeners
    newRow.querySelector('.clause-select')?.addEventListener('change', function() {
        updateClosureDetails(this);
    });
    newRow.querySelector('.sub-closure-select')?.addEventListener('change', function() {
        updateSubClosureDetails(this);
    });
    newRow.querySelector('.child-clause-select')?.addEventListener('change', function() {
        updateChildClosureDetails(this);
    });
    newRow.querySelector('.details-select')?.addEventListener('change', function() {
        setDetails(this);
    });
});

// Remove row functionality
document.addEventListener('click', function(e) {
    if (e.target.closest('.remove-clause-row')) {
        const row = e.target.closest('.row');
        const allRows = document.querySelectorAll('#Observation_Table .observation-row .row');

        if (allRows.length <= 1) {
            alert('You need to keep at least one row.');
            return;
        }

        // Remove the row and its associated BR and HR
        const nextBr = row.nextElementSibling;
        const nextHr = nextBr?.nextElementSibling;

        row.remove();
        if (nextBr && nextBr.tagName === 'BR') nextBr.remove();
        if (nextHr && nextHr.tagName === 'HR') nextHr.remove();
    }
});

// document.getElementById('addNewAuditClosure').addEventListener('click', function() {
//     const observationTable = document.getElementById('Observation_Table');
//     const newRow = observationTable.querySelector('.observation-row').cloneNode(true);

//     // Append the new row to the table
//     observationTable.appendChild(newRow);

//     // Reset dropdowns
//     newRow.querySelectorAll('select').forEach(select => {
//         select.selectedIndex = 0;
//         select.innerHTML = '<option value="">Please Select</option>'; // Clear options
//     });

//     // Reset input fields
//     newRow.querySelectorAll('input[type="text"], textarea').forEach(input => {
//         input.value = '';
//     });

//     // Clear displayed text in spans
//     newRow.querySelectorAll('.closure-name-new, .closure-description-new, .closure_end_description_new, .child-clause-container-new, .child-clause-select-new, .details-container-new, .closure-details-new')
//         .forEach(span => {
//             span.textContent = '';
//         });

//     // Reattach event listeners
//     newRow.querySelector('.clause-select').addEventListener('change', function() {
//         updateClosureDetails(this);
//     });

//     newRow.querySelector('.sub-closure-select').addEventListener('change', function() {
//         updateSubClosureDetails(this);
//     });

//     newRow.querySelector('.details-select').addEventListener('change', function() {
//         setDetails(this);
//     });
// });


function toggleSection(sectionId, checkbox) {
    var section = document.getElementById(sectionId);
    section.style.display = checkbox.checked ? 'block' : 'none';
}
</script>
<script>
var isoClosures = @json($iso_closures['closures'] ?? []);

function updateClosureDetails(selectElement) {
    const selectedOption = selectElement.options[selectElement.selectedIndex];
    const closureId = selectedOption.getAttribute('data-id');
    const subClosures = isoClosures.filter(closure => closure.parent_id == closureId);
    const row = selectElement.closest('.row');
    if (row) {
        const subClosureDropdown = row.querySelector('.sub-closure-select');
        if (subClosureDropdown) {
            subClosureDropdown.innerHTML = '<option value="">Please Select</option>';
            subClosures.forEach(subClosure => {
                const option = document.createElement("option");
                option.value = subClosure.closure_name;
                option.textContent = subClosure.closure_name;
                option.setAttribute("data-id", subClosure.id);
                subClosureDropdown.appendChild(option);
            });
        }
        row.querySelector('.child-clause-container').style.display = 'none';
        row.querySelector('.details-container').style.display = 'none';
        row.querySelector('.child-clause-container-new').style.display = 'none';
    }
}

function updateSubClosureDetails(selectElement) {
    const selectedOption = selectElement.options[selectElement.selectedIndex];
    const subClosureId = selectedOption.getAttribute('data-id');
    var selectedClosure = isoClosures.find(closure => closure.id == subClosureId);
    const row = selectElement.closest('.row');

    if (row && selectedClosure) {
        var closureNameInput = row.querySelector('.closure-name');
        var closureNameDisplay = row.querySelector('.closure-name-new');
        if (closureNameInput) {
            closureNameInput.value = selectedClosure.closure_name;
            closureNameDisplay.innerHTML = selectedClosure.closure_name;
        }
        var closureDescriptionInput = row.querySelector('.closure-description');
        var closureDescriptionDisplay = row.querySelector('.closure-description-new');
        if (closureDescriptionInput) {
            var closure_description = stripHtml(selectedClosure.closure_description) || "";
            closureDescriptionInput.value = closure_description;
            closureDescriptionDisplay.innerHTML = closure_description;
        }
        var closureEndDescriptionInput = row.querySelector('.closure_end_description');
        var closureEndDescriptionDisplay = row.querySelector('.closure_end_description_new');
        if (closureEndDescriptionInput) {
            var closure_end_description = stripHtml(selectedClosure.closure_end_description) || "";
            closureEndDescriptionInput.value = closure_end_description;
            closureEndDescriptionDisplay.innerHTML = closure_end_description;
        }
    }
    const childClosures = isoClosures.filter(closure => closure.parent_id == subClosureId);
    if (row) {
        const childClauseContainer = row.querySelector('.child-clause-container');
        const detailsContainer = row.querySelector('.details-container');
        const detailsContainerNew = row.querySelector('.details-container-new');
        if (childClosures.length > 0) {
            childClauseContainer.style.display = 'block';
            const childClauseDropdown = row.querySelector('.child-clause-select');
            childClauseDropdown.innerHTML = '<option value="">Please Select</option>';
            childClosures.forEach(childClosure => {
                const option = document.createElement("option");
                option.value = stripHtml(childClosure.closure_name);
                option.textContent = stripHtml(childClosure.closure_name);
                option.setAttribute("data-id", childClosure.id);
                childClauseDropdown.appendChild(option);
            });

            detailsContainer.style.display = 'none';
            detailsContainerNew.style.display = 'none';
        } else {
            const selectedSubClosure = isoClosures.find(closure => closure.id == subClosureId);
            if (selectedSubClosure) {
                if (selectedSubClosure.details.length > 0) {
                    childClauseContainer.style.display = 'none';
                    detailsContainer.style.display = 'block';
                    detailsContainerNew.style.display = 'block';
                    const detailsDropdown = row.querySelector('.details-select');
                    const detailsDropdownNew = row.querySelector('closure-details-new');
                    detailsDropdown.innerHTML = '<option value="">Please Select</option>';
                    selectedSubClosure.details.forEach(detail => {
                        const option = document.createElement("option");
                        option.value = stripHtml(detail.iso_closure);
                        option.textContent = stripHtml(detail.iso_closure);
                        detailsDropdown.appendChild(option);
                    });
                }
            }
        }
    }
}

function setDetails(selectElement) {
    var detailsSelect = $(selectElement).val(); // Get selected value
    const row = $(selectElement).closest('.row'); // Find the closest row
    const detailsDropdownNew = row.find('.closure-details-new'); // Select the target element
    row.find('.details-container-new').show();

    if (detailsDropdownNew.length) {
        detailsDropdownNew.html(stripHtml(detailsSelect)); // Update the HTML
    }
}

$(".child-clause-select").on("change", function() {
    var detailsSelect = $(this).val(); // Get selected value
    const row = $(this).closest('.row'); // Find the closest row
    const detailsDropdownNew = row.find('.child-clause-select-new'); // Select the target element
    row.find('.child-clause-container-new').show();
    if (detailsDropdownNew.length) {
        detailsDropdownNew.html(stripHtml(detailsSelect)); // Update the HTML
    }
});

function updateChildClosureDetails(selectElement) {
    const selectedOption = selectElement.options[selectElement.selectedIndex];
    const childClosureId = selectedOption.getAttribute('data-id');
    // Find the closest row container
    const row = selectElement.closest('.row');
    if (row) {
        const detailsContainer = row.querySelector('.details-container');
        const detailsDropdown = row.querySelector('.details-select');
        // Filter details based on selected child clause
        const selectedChildClosure = isoClosures.find(closure => closure.id == childClosureId);
        if (selectedChildClosure && selectedChildClosure.details) {

            var closureNameInput = row.querySelector('.closure-name');
            var closureNameDisplay = row.querySelector('.closure-name-new');
            if (closureNameInput) {
                closureNameInput.value = selectedChildClosure.closure_name;
                closureNameDisplay.innerHTML = selectedChildClosure.closure_name;
            }

            //     // Update Clause Description
            var closureDescriptionInput = row.querySelector('.closure-description');
            var closureDescriptionDisplay = row.querySelector('.closure-description-new');
            if (closureDescriptionInput) {
                var closure_description = stripHtml(selectedChildClosure.closure_description) || "";
                closureDescriptionInput.value = closure_description;
                closureDescriptionDisplay.innerHTML = closure_description;
            }

            var closureEndDescriptionInput = row.querySelector('.closure_end_description');
            var closureEndDescriptionDisplay = row.querySelector('.closure_end_description_new');
            if (closureEndDescriptionInput) {
                var closure_end_description = stripHtml(selectedChildClosure.closure_end_description) || "";
                closureEndDescriptionInput.value = closure_end_description;
                closureEndDescriptionDisplay.innerHTML = closure_end_description;
            }

            detailsContainer.style.display = 'block';
            detailsDropdown.innerHTML = '<option value="">Please Select</option>';
            selectedChildClosure.details.forEach(detail => {
                const option = document.createElement("option");
                option.value = stripHtml(detail.iso_closure);
                option.textContent = stripHtml(detail.iso_closure);
                detailsDropdown.appendChild(option);
            });
        } else {
            detailsContainer.style.display = 'none';
        }
    }
}

function stripHtml(html) {
    var tempDiv = document.createElement("div");
    tempDiv.innerHTML = html;
    return tempDiv.textContent || tempDiv.innerText || "";
}

var audit_controls = @json($audit_controls ?? []);

/* function updateSoaClosureDetails(selectElement) {
    var selectedOption = selectElement.options[selectElement.selectedIndex];

    var closureId = selectedOption.getAttribute('data-id');
    //console.log(closureId);
    var subclosures = audit_controls.filter(function(control) {
        return control.id == closureId;
    });
    // Ensure we have a match
    if (subclosures.length > 0) {
        var controlData = subclosures[0]; // Get the first match

        var row = selectElement.closest('tr');
        if (row) {
            // Update the input field for Control Name
            var controlNameInput = row.querySelector('.control-name');
            var controlNameDisplay = row.querySelector('.control-name_show');
            if (controlNameInput) {
                controlNameInput.value = controlData.control_name;
                if (controlNameDisplay) {
                    controlNameDisplay.innerHTML = controlData.control_name;
                }
                controlNameInput.readOnly = true; // Set to read-only
            }

            // Update the textarea for Control Description
            var controlDescriptionInput = row.querySelector('.control-description');
            var controlDescriptionDisplay = row.querySelector('.control-description_new');
            if (controlDescriptionInput) {
                controlDescriptionInput.value = controlData.control_description || ""; // Handle null values
                if (controlDescriptionDisplay) {
                    controlDescriptionDisplay.innerHTML = controlData.control_description;
                }
                controlDescriptionInput.readOnly = true; // Set to read-only
            }
        }
    }
} */
function updateSoaClosureDetails(selectElement) {
    var selectedOption = selectElement.options[selectElement.selectedIndex];
    var closureId = selectedOption.getAttribute('data-id');
    var subclosures = audit_controls.filter(function(control) {
        return control.id == closureId;
    });

    if (subclosures.length > 0) {
        var controlData = subclosures[0];
        var row = selectElement.closest('tr');
        if (row) {
            var controlNameInput = row.querySelector('.control-name');
            var controlNameDisplay = row.querySelector('.control-name_show');
            if (controlNameInput) {
                controlNameInput.value = controlData.control_name;
                if (controlNameDisplay) {
                    controlNameDisplay.innerHTML = controlData.control_name;
                }
                controlNameInput.readOnly = true;
            }

            var controlDescriptionInput = row.querySelector('.control-description');
            var controlDescriptionDisplay = row.querySelector('.control-description_new');
            if (controlDescriptionInput) {
                controlDescriptionInput.value = controlData.control_description || "";
                if (controlDescriptionDisplay) {
                    controlDescriptionDisplay.innerHTML = controlData.control_description;
                }
                controlDescriptionInput.readOnly = true;
            }
        }
    }
}

document.addEventListener("DOMContentLoaded", function() {
    var auditClauses = @json($audit_clauses ?? []);
    var auditControls = @json($auditControls ?? []);

    // Get checkbox elements
    var closureCheckbox = document.getElementById("Closure");
    var controlCheckbox = document.getElementById("Control");

    // Get section elements
    var closureSection = document.getElementById("closureSection");
    var controlSection = document.getElementById("controlSection");

    // If auditClauses is not empty, check the checkbox and show the section
    if (Array.isArray(auditClauses) && auditClauses.length > 0) {
        closureCheckbox.checked = true;
        closureSection.style.display = "block";
    }
    // If auditControls is not empty, check the checkbox and show the section
    if (Array.isArray(auditControls) && auditControls.length > 0) {
        controlCheckbox.checked = true;
        controlSection.style.display = "block";
    }
});
document.addEventListener('DOMContentLoaded', function() {
    const selects = document.querySelectorAll('.ratingColorSelect');

    selects.forEach(select => {
        const applyColor = () => {
            const selectedOption = select.options[select.selectedIndex];
            const color = selectedOption.getAttribute('data-color') || '#ffffff';
            select.style.backgroundColor = color;

            // Adjust text color for contrast
            const hexToLuminance = hex => {
                const c = hex.replace('#', '');
                const r = parseInt(c.substring(0, 2), 16) / 255;
                const g = parseInt(c.substring(2, 4), 16) / 255;
                const b = parseInt(c.substring(4, 6), 16) / 255;
                return 0.2126 * r + 0.7152 * g + 0.0722 * b;
            };

            const luminance = hexToLuminance(color);
            select.style.color = luminance < 0.5 ? '#ffffff' : '#000000';
        };

        applyColor(); // Run on page load
        select.addEventListener('change', applyColor); // Run on change
    });
});
</script>