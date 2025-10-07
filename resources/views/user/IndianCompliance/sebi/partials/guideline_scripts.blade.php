<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    // $(function() {
    //     var table = $('#Datatable').DataTable({
    //         processing: true,
    //         serverSide: true,
    //         "bSort": false,
    //         ajax: "{{ url('user/indian-compliance/sebi-cs/guideline') }}",
    //         columns: [{
    //                 data: 'DT_RowIndex',
    //                 name: 'DT_RowIndex'
    //             },
    //             {
    //                 data: 'CyberResilienceGoal',
    //                 name: 'CyberResilienceGoal'
    //             },
    //             {
    //                 data: 'CybersecurityFunction',
    //                 name: 'CybersecurityFunction'
    //             },
    //             {
    //                 data: 'ControlNumber',
    //                 name: 'ControlNumber'
    //             },
    //             {
    //                 data: 'Provision',
    //                 name: 'Provision',
    //                 // render: function(data, type, row) {
    //                 //     return `      ${row.Provision}                                   `;
    //                 // }
    //             },
    //             {
    //                 data: 'Objective',
    //                 name: 'Objective',
    //             },
    //             {
    //                 data: 'StandardCode',
    //                 name: 'StandardCode',
    //             },
    //             {
    //                 data: 'StandardName',
    //                 name: 'StandardName',
    //             },
    //             {
    //                 data: 'applicability',
    //                 name: 'applicability',
    //             },
    //             {
    //                 data: 'status',
    //                 name: 'status',
    //             },
    //             {
    //                 data: 'remarks',
    //                 name: 'remarks',
    //             },
    //         ]
    //     });
    // });
    $(function() {
        var buttonpressed;

        // Capture button value on click
        $('[name=button_action]').click(function() {
            buttonpressed = $(this).val();
        });
        $('#baselineButton').click(function(e) {
            e.preventDefault(); // Prevent default form submission

            // Validate the form
            const form = $('#sebiGuidelineForm')[0]; // Get the form element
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
                    $('#sebiGuidelineForm').submit();
                }
            });
        });

        // Submit the form via AJAX
        $('#sebiGuidelineForm').submit(function(e) {
            e.preventDefault();
            let ajaxUrl = "{{ route('user.indian_compliance.sebiCs.guidelineStore')  }}";
            var formdata = new FormData(this);
            formdata.append("action", buttonpressed);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
        });
    });


    $(document).on('click', '.ownerNotesSummary', function() {
        var modalId = $(this).data('modal_id');
        var myModal = new bootstrap.Modal(document.getElementById(modalId))
        myModal.show();
    });
    $(document).on('click', '.SpecificationNotesSummary', function() {
        var modalId = $(this).data('modal_id');
        var myModal = new bootstrap.Modal(document.getElementById(modalId))
        myModal.show();
    });

    $(document).on('click', '.noteInfo', function() {
        var modalId = $(this).data('modal_id');
        var myModal = new bootstrap.Modal(document.getElementById(modalId))
        myModal.show();
    });

    $(document).on('change', '[name=past_year]', function() {
        var year = $(this).find(":selected").val();
        window.location.href = base_url + '/user/ksa-compliance/csf/?year=' + year
    })

    function openPopup(url) {
        // Fetch content from the URL
        fetch(url)
            .then(response => response.text())
            .then(data => {
                document.getElementById('popupContent').innerHTML = data;
                document.getElementById('popupModal').style.display = 'block';
            })
            .catch(error => {
                console.error('Error fetching popup content:', error);
            });
    }

    function closePopup() {
        document.getElementById('popupModal').style.display = 'none';
        document.getElementById('popupContent').innerHTML = '';
    }

    let currentUrl = ''; // Store the current URL for reuse

    function loadPopupContent(url) {
        currentUrl = url; // Save the URL for reloading
        fetchContent(url);
    }

    function reloadPopupContent() {
        if (currentUrl) {
            fetchContent(currentUrl); // Reload content using the saved URL
        }
    }

    function fetchContent(url) {
        // Use AJAX to fetch the content and load it into the modal
        document.getElementById('modalContent').innerHTML = 'Loading...'; // Show a loading message
        fetch(url)
            .then(response => response.text())
            .then(html => {
                document.getElementById('modalContent').innerHTML = html;
            })
            .catch(error => {
                document.getElementById('modalContent').innerHTML = '<p>Error loading content.</p>';
                console.error('Error fetching content:', error);
            });
    }
</script>