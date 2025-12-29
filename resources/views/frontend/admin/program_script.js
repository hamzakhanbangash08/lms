function editProgram(programId) {
    fetch(`/program/${programId}/edit`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        const program = data.editprogram;
        document.getElementById('programTitleEdit').value = program.program_title || '';
        document.getElementById('programDurationEdit').value = program.duration || '';
        document.getElementById('editProgramForm').setAttribute('data-program-id', programId);
    })
    .catch(error => {
        console.error('Error fetching program data:', error);
        Swal.fire({
            title: 'Error!',
            text: 'Could not load program data.',
            icon: 'error',
            confirmButtonText: 'OK'
        });
    });

    var offcanvas = new bootstrap.Offcanvas(document.getElementById('editProgram-offcanvas'));
    offcanvas.show();
}

function deleteProgram(programId) {
    Swal.fire({
        title: 'Are you sure?',
        text: "This action cannot be undone!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('_method', 'DELETE');
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

            fetch(`/program/${programId}/delete`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: data.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Delete error:', error);
                Swal.fire('Error', 'Delete failed', 'error');
            });
        }
    });
}

$(document).ready(function() {
    // Toggle filter visibility
    $('#toggleFilters').click(function() {
        $('#filterCard').toggle();
    });

    // Live search functionality
    let searchTimeout;
    $('#programFilter, #durationFilter').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            searchPrograms();
        }, 300);
    });

    function searchPrograms() {
        const programFilter = $('#programFilter').val();
        const durationFilter = $('#durationFilter').val();
        
        console.log('Searching with:', { program: programFilter, duration: durationFilter });
        
        $.ajax({
            url: '/program/search',
            method: 'GET',
            data: {
                program: programFilter,
                duration: durationFilter
            },
            success: function(response) {
                console.log('Search response:', response);
                updateTable(response.programs);
            },
            error: function(xhr, status, error) {
                console.error('Search failed:', error);
            }
        });
    }

    function updateTable(programs) {
        let tbody = $('#programTableBody');
        tbody.empty();
        
        if (programs.length === 0) {
            tbody.append('<tr><td colspan="3" class="text-center">No programs found</td></tr>');
            return;
        }
        
        programs.forEach(function(program) {
            tbody.append(`
                <tr>
                    <td>${program.program_title}</td>
                    <td>${program.duration}</td>
                    <td>
                        <div class="dropdown">
                            <div class="btn-link" data-bs-toggle="dropdown">
                                <i class="fas fa-ellipsis-v"></i>
                            </div>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="javascript:void(0);" onclick="editProgram(${program.id})">Edit</a>
                                <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="deleteProgram(${program.id})">Delete</a>
                            </div>
                        </div>
                    </td>
                </tr>
            `);
        });
    }

    // Handle add form submission
    $(document).on('submit', '#addProgramForm', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('/program/store', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Add error:', error);
            Swal.fire('Error', 'Failed to add program', 'error');
        });
    });

    // Handle edit form submission
    $(document).on('submit', '#editProgramForm', function(e) {
        e.preventDefault();
        
        const programId = this.getAttribute('data-program-id');
        if (!programId) {
            console.error('No program ID found');
            return;
        }
        
        const formData = new FormData(this);
        
        fetch(`/program/${programId}/update`, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: data.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Update error:', error);
            Swal.fire('Error', 'Update failed', 'error');
        });
    });
});