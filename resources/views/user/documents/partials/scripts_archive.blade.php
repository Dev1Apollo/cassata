<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    $(function() {
        var table = $('#Datatable').DataTable({
            processing: true,
            serverSide: true,
            "aaSorting": [
                [1, 'desc']
            ],
            ajax: "{{ url('user/documents/archive-list/list') }}",
            columns: [
                // {
                //     data: 'DT_RowIndex',
                //     name: 'DT_RowIndex',
                //     orderable: false,
                //     searchable: false,
                //     sortable: false
                // },
                {
                    data: 'document_id',
                    name: 'document_id'
                },
                {
                    data: 'upload_date',
                    name: 'upload_date',
                    render: function(data, type, row) {
                        if (!data) return '';
                        const date = new Date(data);
                        const day = String(date.getDate()).padStart(2, '0');
                        const month = String(date.getMonth() + 1).padStart(2, '0'); // Months are zero-based
                        const year = date.getFullYear();
                        return `${day}-${month}-${year}`;
                    }
                },
                {
                    data: 'document_name',
                    name: 'document_name'
                },
                {
                    data: 'version',
                    name: 'version'
                },
                {
                    data: 'current_status',
                    name: 'current_status'
                },
                {
                    data: 'effective_on',
                    name: 'effective_on',
                    orderable: false
                },
                {
                    data: 'deletion_notes',
                    name: 'deletion_notes'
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

    $(document).on('click', '.unarchive-document', function(e) {
        e.preventDefault();
        let url = $(this).attr('href');

        Swal.fire({
            title: 'Are you sure?',
            text: "This document will be restored from archive!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, restored it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
            }
        });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize modal
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
    const deleteForm = document.getElementById('deleteForm');
    const deleteNoteTextarea = document.getElementById('deleteNoteTextarea');
    const deleteNoteInput = document.getElementById('deleteNoteInput');
    
    // Track current delete URL
    let currentDeleteUrl = '';
    
    // Open modal when delete button is clicked
    document.addEventListener('click', function(e) {
        if (e.target.closest('.deleteTableRow')) {
            e.preventDefault();
            const button = e.target.closest('.deleteTableRow');
            currentDeleteUrl = button.getAttribute('data-url');
            deleteForm.setAttribute('action', currentDeleteUrl);
            deleteModal.show();
        }
    });
    
    // Handle confirm delete button
    document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
        const notes = deleteNoteTextarea.value.trim();

        if (notes.length < 30) {
            Swal.fire({
                icon: 'warning',
                title: 'Note too short',
                text: 'Please enter at least 30 characters as a reason for deletion.',
            });
            return;
        }

        deleteNoteInput.value = notes;
        
        // Show SweetAlert confirmation
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e3342f',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // Submit the form
                deleteForm.submit();
            }
        });
    });
    
    // Reset modal when closed
    deleteModal._element.addEventListener('hidden.bs.modal', function() {
        deleteNoteTextarea.value = '';
        deleteNoteInput.value = '';
        currentDeleteUrl = '';
    });
});

// document.addEventListener('DOMContentLoaded', function () {
//     const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
//     const deleteForm = document.getElementById('deleteForm');
//     const deleteNoteTextarea = document.getElementById('deleteNoteTextarea');
//     const deleteNoteInput = document.getElementById('deleteNoteInput');
//     const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

//     // Button click to trigger SweetAlert with validation
//     confirmDeleteBtn.addEventListener('click', function () {
//         const note = deleteNoteTextarea.value.trim();

//         if (note.length < 30) {
//             Swal.fire({
//                 icon: 'warning',
//                 title: 'Reason too short',
//                 text: 'Please enter at least 30 characters as a reason for deletion.'
//             });
//             return;
//         }

//         // Set value in hidden input so it gets submitted
//         deleteNoteInput.value = note;

//         // SweetAlert confirmation
//         Swal.fire({
//             title: 'Are you sure?',
//             text: 'This action cannot be undone.',
//             icon: 'warning',
//             showCancelButton: true,
//             confirmButtonColor: '#d33',
//             cancelButtonColor: '#6c757d',
//             confirmButtonText: 'Yes, delete it!'
//         }).then((result) => {
//             if (result.isConfirmed) {
//                 deleteForm.submit();
//             }
//         });
//     });
// });

</script>