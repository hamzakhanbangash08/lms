@extends('frontend.layouts.main_master')
@section('content')
<div class="content-body">
   <div class="container-fluid">
      <!-- Header -->
      <div class="">
         <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="heading mb-0">Program Management</h4>
            <div class="d-flex align-items-center">
               <!-- Toggle Filters -->
               <button class="btn btn-secondary btn-sm me-2" id="toggleFilters">
               <i class="fas fa-filter me-1"></i> Filters
               </button>
               <!-- Add Semester Button -->
               <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#addProgram-offcanvas" aria-controls="addProgram-offcanvas">
               <i class="fas fa-plus me-1"></i> Add Program
               </button>
            </div>
         </div>
         <!-- Filter Card (hidden by default) -->
         <div class="card mb-3" id="filterCard" style="display:none;">
            <div class="card-body">
               <div class="row g-3">
                  <!-- Program Filter -->
                  <div class="col-md-6">
                     <label class="form-label small mb-1"><i class="fas fa-graduation-cap me-1"></i> Program</label>
                     <input type="text" class="form-control form-control-sm" id="programFilter" placeholder="Search by program title...">
                  </div>
                  <!-- Duration Filter -->
                  <div class="col-md-6">
                     <label class="form-label small mb-1"><i class="fas fa-layer-group me-1"></i> Duration</label>
                     <input type="text" class="form-control form-control-sm" id="durationFilter" placeholder="Search by duration...">
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- Program Table -->
      <div class="card">
         <div class="card-body px-0">
            <div class="table-responsive active-projects user-tbl dt-filter">
               <table class="table">
                  <thead>
                     <tr>
                        <th>Program Type</th>
                        <th>Duration</th>
                        <th>Action</th>
                     </tr>
                  </thead>
                  <tbody id="programTableBody">
                     @foreach($programs as $program)
                     <tr>
                        <td>{{ $program->program_title }}</td>
                        <td>{{ $program->duration }}</td>
                        <td>
                           <div class="dropdown">
                              <div class="btn-link" data-bs-toggle="dropdown">
                                 <i class="fas fa-ellipsis-v"></i>
                              </div>
                              <div class="dropdown-menu dropdown-menu-end">
                                 <a class="dropdown-item" href="javascript:void(0);" onclick="editProgram({{ $program->id }})">Edit</a>
                                 <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="deleteProgram({{ $program->id }})">Delete</a>
                              </div>
                           </div>
                        </td>
                     </tr>
                     @endforeach
                  </tbody>
               </table>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- Add Program Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="addProgram-offcanvas">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title">Add Program</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
   </div>
   <div class="offcanvas-body">
      <form id="addProgramForm" action="{{ route('program.store') }}" method="POST">
         @csrf
         <!-- Program Title -->
         <div class="mb-3">
            <label class="form-label">Program Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('program_title') is-invalid @enderror" id="programTitle" name="program_title" value="{{ old('program_title') }}" placeholder="Enter Program Title">
            @error('program_title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>
         <!-- Duration -->
         <div class="mb-3">
            <label class="form-label">Duration <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('duration') is-invalid @enderror" id="programDuration" name="duration" value="{{ old('duration') }}" placeholder="e.g. 4 Years, 6 Months">
            @error('duration')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>
         <!-- Save -->
         <div class="text-end">
            <button type="submit" class="btn btn-primary">Save Program</button>
         </div>
      </form>
   </div>
</div>
<!-- Edit Program Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="editProgram-offcanvas">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title">Edit Program</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
   </div>
   <div class="offcanvas-body">
      <form id="editProgramForm" method="POST" action="#">
         @csrf
         <!-- Program Title -->
         <div class="mb-3">
            <label class="form-label">Program Title <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="programTitleEdit" name="program_title" placeholder="Enter Program Title">
         </div>
         <!-- Duration -->
         <div class="mb-3">
            <label class="form-label">Duration <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="programDurationEdit" name="duration" placeholder="e.g. 4 Years, 6 Months">
         </div>
         <!-- Save -->
         <div class="text-end">
            <button type="submit" class="btn btn-primary">Update Program</button>
         </div>
      </form>
   </div>
</div>
@endsection

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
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
            formData.append('_token', '{{ csrf_token() }}');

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
        
        fetch('{{ route("program.store") }}', {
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
</script>