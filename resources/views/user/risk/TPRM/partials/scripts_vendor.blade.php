<script>
    var year = <?php echo $year ?? '' ?>;
    $(function() {
        var table = $('#Datatable').DataTable({
            processing: true,
            serverSide: true,
            "aaSorting": [
                [1, 'desc']
            ],
            //ajax: "{{ url('user/risk/tprm/vendor/list') }}",
            ajax: {
                url: "{{ url('user/risk/tprm/vendor/list') }}",
                type: "GET",
                data: function(d) {
                    d.year = year; // Ensure the correct year is sent
                }
            },
            columns: [{
                    data: 'vendor_id',
                    name: 'vendor_id'
                },
                {
                    data: 'vendor_name',
                    name: 'vendor_name'
                },
                {
                    data: 'vendor_category_id',
                    name: 'vendor_category_id'
                },
                {
                    data: 'vendor_subcategory_id',
                    name: 'vendor_subcategory_id'
                },


                {
                    data: 'vendor_criticality',
                    name: 'vendor_criticality'
                },
                {
                    data: 'NDA_Status',
                    name: 'NDA_Status'
                },
                {
                    data: 'vendor_status',
                    name: 'vendor_status'
                },
                {
                    data: 'actions',
                    name: 'actions',
                    orderable: false,
                    searchable: false
                },
            ]
        });
    });
    $(document).on('change', '[name=past_year]', function() {
        var year = $(this).find(":selected").val();
        window.location.href = base_url + '/user/risk/tprm/vendor/list/?year=' + year
    });
    $(document).ready(function() {

        // document.getElementById('typeOfVendor').addEventListener('change', function() {
        //     const otherVendorDiv = document.getElementById('OtherVendorDiv');
        //     otherVendorDiv.style.display = this.value === 'Others' ? 'block' : 'none';
        //     otherVendorDiv.style.display = this.value === 'Others' ? $('input[name="otherTypeOfVendor"]').attr('required', true) : $('input[name="otherTypeOfVendor"]').removeAttr('required');
        // });

        // document.getElementById('typeOfSubVendor').addEventListener('change', function() {
        //     const otherSubVendorDiv = document.getElementById('OtherSubVendorDiv');
        //     otherSubVendorDiv.style.display = this.value === 'Others' ? 'block' : 'none';
        //     otherSubVendorDiv.style.display = this.value === 'Others' ? $('input[name="otherTypeOfSubVendor"]').attr('required', true) : $('input[name="otherTypeOfSubVendor"]').removeAttr('required');
        // });
        // Type of Vendor
        const typeOfVendor = document.getElementById('typeOfVendor');
        if (typeOfVendor) {
            typeOfVendor.addEventListener('change', function() {
                const otherVendorDiv = document.getElementById('OtherVendorDiv');
                if (this.value === 'Others') {
                    otherVendorDiv.style.display = 'block';
                    $('input[name="otherTypeOfVendor"]').attr('required', true);
                } else {
                    otherVendorDiv.style.display = 'none';
                    $('input[name="otherTypeOfVendor"]').removeAttr('required');
                }
            });
        }

        // Type of Sub Vendor
        const typeOfSubVendor = document.getElementById('typeOfSubVendor');
        if (typeOfSubVendor) {
            typeOfSubVendor.addEventListener('change', function() {
                const otherSubVendorDiv = document.getElementById('OtherSubVendorDiv');
                if (this.value === 'Others') {
                    otherSubVendorDiv.style.display = 'block';
                    $('input[name="otherTypeOfSubVendor"]').attr('required', true);
                } else {
                    otherSubVendorDiv.style.display = 'none';
                    $('input[name="otherTypeOfSubVendor"]').removeAttr('required');
                }
            });
        }
    });

    $("#VendorForm").submit(function(e) {
        const remarks = document.querySelector('textarea[name="remarks"]').value.trim();
        if (remarks.length < 30) {
            e.preventDefault();
            alert('Remarks must be at least 30 characters long.');
        }
        e.preventDefault();
        var formdata = new FormData(this);
        ajaxFormRequest(ajaxUrl, 'POST', formdata);
    });
</script>
<script>
    $(document).ready(function() {
        $('#typeOfVendor').on('change', function() {
            const vendorCategoryId = $(this).val();

            // Show or hide "Other Vendor" field
            if (vendorCategoryId === 'Others') {
                $('#OtherVendorDiv').show();
                $('#typeOfSubVendor').val('Others').trigger('change');
            } else {
                $('#OtherVendorDiv').hide();

                // Optional: make an AJAX call to get subcategories by vendorCategoryId
                $.ajax({
                    url: '/user/risk/tprm/vendor/get-subcategories/' + vendorCategoryId,
                    method: 'GET',
                    success: function(data) {
                        const subVendorSelect = $('#typeOfSubVendor');
                        subVendorSelect.empty().append('<option value="">Select Type Of Sub Vendor</option>');

                        data.forEach(function(sub) {
                            subVendorSelect.append(
                                `<option value="${sub.id}">${sub.vendor_subcategory_name}</option>`
                            );
                        });

                        subVendorSelect.append('<option value="Others">Others</option>');
                    }
                });
            }
        });

        $('#typeOfSubVendor').on('change', function() {
            if ($(this).val() === 'Others') {
                $('#OtherSubVendorDiv').show();
            } else {
                $('#OtherSubVendorDiv').hide();
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        const selects = document.querySelectorAll('.selectBox');

        selects.forEach(select => {
            const applyColor = () => {
                const selectedOption = select.options[select.selectedIndex];
                const color = selectedOption.getAttribute('data-color') || '#fff'; // fallback to white
                select.style.backgroundColor = color;
            };

            // Apply color on load in case of pre-selected value
            applyColor();

            // Apply color on change
            select.addEventListener('change', applyColor);
        });
    });
</script>