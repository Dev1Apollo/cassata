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
            const form = $('#SebiForm')[0]; // Get the form element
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
                    $('#SebiForm').submit();
                }
            });
        });

        // Submit the form via AJAX
        $('#SebiForm').submit(function(e) {
            e.preventDefault();
            let ajaxUrl = "{{ route('user.indian_compliance.sebiCs.store')  }}";
            var formdata = new FormData(this);
            formdata.append("action", buttonpressed);
            ajaxFormRequest(ajaxUrl, 'POST', formdata);
        });

        $("#SebiGeneralForm").submit(function(e) {
            e.preventDefault();
            let ajaxUrl = "{{ route('user.indian_compliance.sebiCs.generalstore')  }}";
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

    // let currentUrl = ''; // Store the current URL for reuse

    // function loadPopupContent(url) {
    //     currentUrl = url; // Save the URL for reloading
    //     fetchContent(url);
    // }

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

    let currentUrl = ''; // Store the current URL for reuse

    function loadPopupContent(url) {
        currentUrl = url; // Save the URL for reloading
        fetchContent(url, 'modalContent');
    }

    function loadNestedPopupContent(url) {
        fetchContent(url, 'nestedModalContent');
        $('#nestedModal').modal('show');
    }

    function fetchContent(url, targetElementId) {
        fetch(url)
            .then(response => response.text())
            .then(data => {
                document.getElementById(targetElementId).innerHTML = data;
            })
            .catch(error => {
                console.error('Error loading content:', error);
            });
    }

    function reloadPopupContent() {
        if (currentUrl) {
            fetchContent(currentUrl, 'modalContent');
        }
    }

    // Example of how to trigger nested modal from within the main modal content
    function openNestedModal(url) {
        loadNestedPopupContent(url);
    }

    function confirmExit(event) {
        event.preventDefault(); // Prevent default link behavior

        Swal.fire({
            title: "Are you sure?",
            text: "You are moving out of Cassata!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, proceed",
            cancelButtonText: "No, stay here"
        }).then((result) => {
            if (result.isConfirmed) {
                window.open(event.target.href, "_blank"); // Open link in new tab
            }
        });

        return false; // Prevent default action
    }
</script>