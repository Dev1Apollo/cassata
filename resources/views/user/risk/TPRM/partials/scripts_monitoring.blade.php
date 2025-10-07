<script type="text/javascript">
    var year = <?php echo $year ?? '' ?>;
    $(function() {
        var table = $('#Datatable').DataTable({
            processing: true,
            serverSide: true,
            "aaSorting": [
                [1, 'desc']
            ],
            ajax: {
                url: "{{ url('user/risk/tprm/tpra/monitoring') }}",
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
                    data: 'tpra_id',
                    name: 'tpra_id'
                },
                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'Approve_date',
                    name: 'Approve_date'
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
        window.location.href = base_url + '/user/risk/tprm/tpra/monitoring/?year=' + year
    })
</script>
<script>
    document.getElementById('type').addEventListener('change', function() {
        const selectedValue = this.value;
        const vendorDiv = document.getElementById('vendor_div');

        if (selectedValue === 'Existing') {
            vendorDiv.style.display = 'block';
        } else if (selectedValue === 'New') {
            window.location.href = '/user/risk/tprm/vendor/create'; // Replace with your actual URL
        } else {
            vendorDiv.style.display = 'none';
        }
    });
</script>
<script>
    const vendorsData = @json($tprmVendors ?? []);
    document.getElementById('vendorSelect').addEventListener('change', function() {
        const selectedId = parseInt(this.value);
        const vendor = vendorsData.find(v => v.id === selectedId);

        if (vendor) {
            document.getElementById('vendorType').innerText = vendor.vendor_category?.vendor_category_name || 'N/A';
            document.getElementById('subtype').innerText = vendor.vendor_subcategory?.vendor_subcategory_name || 'N/A';
            document.getElementById('VendorName').innerText = vendor.vendor_name || 'N/A';
            document.getElementById('VendorWebsite').innerText = vendor.vendor_website || 'N/A';

            document.getElementById('VendorCriticality').innerText = vendor.vendor_criticality || 'N/A';
            document.getElementById('ReviewFrequency').innerText = vendor.review_frequency || 'N/A';
            document.getElementById('NDAStatus').innerText = vendor.NDA_Status || 'N/A';
            document.getElementById('Department').innerText = vendor.name || 'N/A';


            document.getElementById('contactPerson').innerText = vendor.vendor_contact_person || 'N/A';
            document.getElementById('contactDesignation').innerText = vendor.vendor_contact_designation || 'N/A';
            document.getElementById('contactPhone').innerText = vendor.vendor_contact_person_number || 'N/A';
            document.getElementById('contactEmail').innerText = vendor.vendor_email || 'N/A';

            document.getElementById('secondaryContactPerson').innerText = vendor.vendor_alt_contact_person || 'N/A';
            document.getElementById('secondaryContactDesignation').innerText = vendor.vendor_alt_contact_person_designation || 'N/A';
            document.getElementById('secondaryContactPhone').innerText = vendor.vendor_alt_contact_person_number || 'N/A';
            document.getElementById('secondaryContactEmail').innerText = vendor.vendor_alt_contact_person_email || 'N/A';

            document.getElementById('vendorDetails').style.display = 'block';
        } else {
            document.getElementById('vendorDetails').style.display = 'none';
        }
    });
    $("#TPRAForm").submit(function(e) {
        e.preventDefault();
        var formdata = new FormData(this);
        ajaxFormRequest(ajaxUrl, 'POST', formdata);
    });
</script>