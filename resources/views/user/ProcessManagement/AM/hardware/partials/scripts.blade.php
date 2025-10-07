<script type="text/javascript">
    $(function() {
        var table = $('#Datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('user.hardware.index') }}", // Make sure route is correct
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'category',
                    name: 'category'
                },
                {
                    data: 'sub_category',
                    name: 'sub_category'
                },
                {
                    data: 'hostname',
                    name: 'hostname'
                },
                {
                    data: 'make',
                    name: 'make'
                },
                {
                    data: 'model',
                    name: 'model'
                },
                {
                    data: 'purchase_date',
                    name: 'purchase_date'
                },
                {
                    data: 'status',
                    name: 'status'
                },

                {
                    data: 'actions',
                    name: 'actions',
                    orderable: false,
                    searchable: false
                }
            ],
            order: [
                [1, 'desc']
            ],
        });
    });

    $("#HardwareForm").submit(function(e) {
        e.preventDefault();
        var formdata = new FormData(this);
        ajaxFormRequest(ajaxUrl, 'POST', formdata);
    });

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    $(document).on('click', '.open-modal', function() {
        console.log('Modal trigger clicked!'); // Debug log
        const hardwareId = this.dataset.hardwareId;
        const modalBody = document.getElementById('dynamic-modal-body');
        const modalElement = document.getElementById('dynamic-modal');

        const modal = new bootstrap.Modal(modalElement);
        // Fetch modal content
        fetch(`/user/process-management/am/hardware/fetchHardwareData/${hardwareId}`, {
                method: 'POST', // or 'POST' if needed
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken, // Add CSRF token to the headers
                },
            }).then(response => response.json())
            .then(data => {
                let content = generateDepartmentsList(data);
                document.getElementById('dynamic-modal-body').innerHTML = content;
                modal.show();
            })
            .catch(error => {
                document.getElementById('dynamic-modal-body').innerHTML = '<p>Error loading data.</p>';
                console.error(error);
            });
    });

    function generateDepartmentsList(data) {
        console.log('Modules Data:', data.category);
        var html = `<table class="table table-vcenter card-table table-bordered">
            
                <tr>
                    <th class="text-center" >Category</th>
                    <td class="text-center">${data.category}</td>
                </tr>            
                <tr>
                    <th class="text-center" >Sub-Category</th>
                    <td class="text-center">${data.sub_category}</td>                
                </tr>
                <tr>
                    <th class="text-center" >Hostname</th>
                    <td class="text-center">${data.hostname}</td> 
                </tr>
                <tr>
                    <th class="text-center" >Serial Number</th>
                    <td class="text-center">${data.serial_number}</td> 
                </tr>
                <tr>
                    <th class="text-center" >Hostname</th>
                    <td class="text-center">${data.hostname}</td> 
                </tr>
                <tr>
                    <th class="text-center" >Status</th>
                    <td class="text-center">${data.status}</td> 
                </tr>
                <tr>
                    <th class="text-center" >Sub-Status</th>
                    <td class="text-center">${data.sub_status}</td> 
                </tr>

                <tr>
                    <th class="text-center" >Sub-Status</th>
                    <td class="text-center">${data.sub_status}</td> 
                </tr>
                <tr>
                    <th class="text-center" >Sub-Status</th>
                    <td class="text-center">${data.sub_status}</td> 
                </tr>
                <tr>
                    <th class="text-center" >Sub-Status</th>
                    <td class="text-center">${data.sub_status}</td> 
                </tr>
                <tr>
                    <th class="text-center" >Sub-Status</th>
                    <td class="text-center">${data.sub_status}</td> 
                </tr>
                
                `;

        // Close the table
        html += `</tbody></table>`;

        return html;
    }
</script>