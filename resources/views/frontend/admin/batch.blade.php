
@extends('frontend.layouts.main_master')
@section('content')
<div class="content-body">
   <div class="container-fluid">
      <!-- Header -->
      <div class="">
         <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="heading mb-0">Batch Management</h4>
            <div class="d-flex align-items-center">
               <!-- Toggle Filters -->
               <button class="btn btn-secondary btn-sm me-2" id="toggleFilters">
               <i class="fas fa-filter me-1"></i> Filters
               </button>
               <!-- Add Batch Button -->
               <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#addBatch-offcanvas" aria-controls="addBatch-offcanvas">
               <i class="fas fa-plus me-1"></i> Add Batch
               </button>
            </div>
         </div>
         <!-- Filter Card (hidden by default) -->
         <div class="card mb-3" id="filterCard" style="display:none;">
            <div class="card-body">
               <div class="row g-3">
                  <!-- Program Filter -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-graduation-cap me-1"></i> Program</label>
                     <select id="programFilter" class="form-select select2">
                        <option value="">All Programs</option>
                        @foreach($programs as $program)
                           <option value="{{ $program->program_title }}">{{ $program->program_title }}</option>
                        @endforeach
                     </select>
                  </div>
                  <!-- Batch Name Filter -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-tag me-1"></i> Batch Name</label>
                     <input type="text" id="batchNameFilter" class="form-control form-control-sm" placeholder="Search by batch name...">
                  </div>
                  <!-- Session Filter -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-calendar me-1"></i> Session</label>
                     <input type="text" id="sessionFilter" class="form-control form-control-sm" placeholder="Search by session...">
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- Batch Table -->
      <div class="card">
         <div class="card-body px-0">
            <div class="table-responsive active-projects user-tbl dt-filter">
               <table class="table">
                    <thead>
                        <tr>
                        <th>Batch Name</th>
                        <th>Session</th>
                        <th>Program</th>
                        <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="batchTableBody">
                        @foreach($batches as $batch)
                        <tr>
                            <td>{{ $batch->batch_name }}</td>
                            <td>{{ $batch->session_year }}</td>
                            <td>{{ $batch->program->program_title }}</td>
                            <td>
                                <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item" href="javascript:void(0)" onclick="editBatch({{ $batch->id }})">Edit</a>
                                        <a class="dropdown-item text-danger" href="javascript:void(0)" onclick="deleteBatch({{ $batch->id }})">Delete</a>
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

<!-- Add Batch Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="addBatch-offcanvas">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title">Add Batch</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
   </div>
   <div class="offcanvas-body">
      <form id="addBatchForm" action="{{ route('batch.store') }}" method="POST">
         @csrf
         <!-- Batch Name -->
         <div class="mb-3">
            <label class="form-label">Batch Name/Code <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('batchName') is-invalid @enderror" id="batch_name" name="batchName" placeholder="e.g. BSCS-2021" value="{{ old('batchName') }}">
            @error('batchName')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>
          <!-- Session -->
         <div class="mb-3">
            <label class="form-label">Session/Year <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('session_year') is-invalid @enderror" id="batchSession" name="session_year" placeholder="e.g. 2021 - 2025, Spring 2024" value="{{ old('session_year') }}">
            @error('session_year')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>
         <!-- Program -->
         <div class="mb-3">
            <label class="form-label">Program <span class="text-danger">*</span></label>
            <select id="batchProgram" name="program_id" class="form-select select2 @error('program_id') is-invalid @enderror">
               <option value="">Select Program</option>
               @foreach($programs as $program)
                  <option value="{{ $program->id }}" {{ old('program_id') == $program->id ? 'selected' : '' }}>{{ $program->program_title }}</option>
               @endforeach
            </select>
            @error('program_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>


         <!-- Associated Departments -->

         <!-- Save -->
         <div class="text-end">
            <button type="submit" class="btn btn-primary">Save Batch</button>
         </div>
      </form>
   </div>
</div>

<!-- Edit Batch Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="editBatch-offcanvas">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title">Edit Batch</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
   </div>
   <div class="offcanvas-body">
      <form id="editBatchForm" method="POST" action="{{ route('batch.store') }}">
         @csrf
         <input type="hidden" id="batchIdEdit" name="batch_id">
         <!-- Batch Name -->
         <div class="mb-3">
            <label class="form-label">Batch Name/Code <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('batchName') is-invalid @enderror" id="batchNameEdit" name="batchName" placeholder="e.g. BSCS-2021" value="{{ old('batchName') }}">
            @error('batchName')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>
         <!-- Session -->
         <div class="mb-3">
            <label class="form-label">Session/Year <span class="text-danger">*</span></label>
            <input type="text" class="form-control @error('session_year') is-invalid @enderror" id="batchSessionEdit" name="session_year" placeholder="e.g. 2021 - 2025, Spring 2024" value="{{ old('session_year') }}">
            @error('session_year')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>
         <!-- Program -->
         <div class="mb-3">
            <label class="form-label">Program <span class="text-danger">*</span></label>
            <select id="batchProgramEdit" name="program_id" class="form-select select2 @error('program_id') is-invalid @enderror">
               <option value="">Select Program</option>
               @foreach($programs as $program)
                  <option value="{{ $program->id }}" {{ old('program_id') == $program->id ? 'selected' : '' }}>{{ $program->program_title }}</option>
               @endforeach
            </select>
            @error('program_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
         </div>


         <!-- Associated Departments -->
         <!-- Save -->
         <div class="text-end">
            <button type="submit" class="btn btn-primary">Update Batch</button>
         </div>
      </form>
   </div>
</div>

@endsection

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    @if(session('success'))
        Swal.fire({
            title: 'Success!',
            text: '{{ session('success') }}',
            icon: 'success',
            timer: 3000,
            showConfirmButton: false
        });
    @endif
    // Initialize select2 for filter dropdowns
    $('.select2').select2({
        width: '100%'
    });
    
    // Initialize select2 when Add Batch offcanvas is shown
    $('#addBatch-offcanvas').on('shown.bs.offcanvas', function () {
        $('#batchProgram').select2({
            dropdownParent: $('#addBatch-offcanvas'),
            width: '100%'
        });
    });
    
    // Initialize select2 when Edit Batch offcanvas is shown
    $('#editBatch-offcanvas').on('shown.bs.offcanvas', function () {
        $('#batchProgramEdit').select2({
            dropdownParent: $('#editBatch-offcanvas'),
            width: '100%'
        });
    });
    
    // Toggle filters
    $('#toggleFilters').click(function() {
        $('#filterCard').toggle();
    });

    // Filter functionality
    let searchTimeout;
    $('#programFilter, #batchNameFilter, #sessionFilter').on('input change', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            searchBatches();
        }, 300);
    });

    function searchBatches() {
        const programFilter = $('#programFilter').val();
        const batchNameFilter = $('#batchNameFilter').val();
        const sessionFilter = $('#sessionFilter').val();
        
        $.ajax({
            url: '{{ route('batch.index') }}',
            method: 'GET',
            data: {
                program: programFilter,
                batch_name: batchNameFilter,
                session: sessionFilter
            },
            success: function(response) {
                updateTable(response.batches);
            },
            error: function(xhr, status, error) {
                console.error('Search failed:', error);
            }
        });
    }

    function updateTable(batches) {
        let tbody = $('#batchTableBody');
        tbody.empty();
        
        if (batches.length === 0) {
            tbody.append('<tr><td colspan="4" class="text-center">No batches found</td></tr>');
            return;
        }
        
        batches.forEach(function(batch) {
            tbody.append(`
                <tr>
                    <td>${batch.batch_name}</td>
                    <td>${batch.session_year}</td>
                    <td>${batch.program.program_title}</td>
                    <td>
                        <div class="dropdown">
                            <div class="btn-link" data-bs-toggle="dropdown">
                                <i class="fas fa-ellipsis-v"></i>
                            </div>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="javascript:void(0)" onclick="editBatch(${batch.id})">Edit</a>
                                <a class="dropdown-item text-danger" href="javascript:void(0)" onclick="deleteBatch(${batch.id})">Delete</a>
                            </div>
                        </div>
                    </td>
                </tr>
            `);
        });
    }
});

function deleteBatch(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: '{{ route('batch.destroy', 'PLACEHOLDER') }}'.replace('PLACEHOLDER', id),
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    Swal.fire(
                        'Deleted!',
                        'Batch has been deleted.',
                        'success'
                    ).then(() => {
                        location.reload();
                    });
                },
                error: function() {
                    Swal.fire(
                        'Error!',
                        'Something went wrong.',
                        'error'
                    );
                }
            });
        }
    });
}

function editBatch(batchId) {
    fetch(`/batch/${batchId}/edit`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        const batch = data.batch;
        document.getElementById('batchNameEdit').value = batch.batch_name || '';
        document.getElementById('batchSessionEdit').value = batch.session_year || '';
        document.getElementById('batchIdEdit').value = batchId;
        $('#batchProgramEdit').val(batch.program_id).trigger('change');
    });

    var offcanvas = new bootstrap.Offcanvas(document.getElementById('editBatch-offcanvas'));
    offcanvas.show();
}

// Handle edit form submission
$('#editBatchForm').on('submit', function(e) {
    e.preventDefault();
    
    const batchId = document.getElementById('batchIdEdit').value;
    const formData = new FormData();
    formData.append('_token', '{{ csrf_token() }}');
    formData.append('batch_id', batchId);
    formData.append('batchName', document.getElementById('batchNameEdit').value);
    formData.append('session_year', document.getElementById('batchSessionEdit').value);
    formData.append('program_id', document.getElementById('batchProgramEdit').value);
    
    fetch('{{ route('batch.store') }}', {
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
                timer: 1500,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        }
    })
    .catch(error => {
        Swal.fire('Error', 'Update failed', 'error');
    });
});

</script>
