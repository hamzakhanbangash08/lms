@extends('frontend.layouts.main_master')
@section('content')
<div class="content-body">
   <!-- row -->
   <div class="container-fluid">
      <div class="row">
         <div class="">
            <div class="d-flex justify-content-between align-items-center mb-4">
               <div>
                  <h4 class="heading mb-0">Department Management</h4>
               </div>
               <div class="d-flex align-items-center">
                  <!-- Filter Toggle -->
                  <button class="btn btn-secondary btn-sm me-2" id="toggleFilters">
                  <i class="fas fa-filter me-1"></i> Filters
                  </button>
                  <!-- Add Department Button -->
                  <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#addDept-offcanvas" aria-controls="addDept-offcanvas">
                  <i class="fas fa-plus me-1"></i> Add Department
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
                        <select id="programFilter" class="form-select form-select-sm">
                           <option value="">All Programs</option>
                           @foreach($programs as $program)
                              <option value="{{ $program->program_title }}">{{ $program->program_title }}</option>
                           @endforeach
                        </select>
                     </div>
                     <!-- Department Filter -->
                     <div class="col-md-4">
                        <label class="form-label small mb-1"><i class="fas fa-building me-1"></i> Department Name</label>
                        <input type="text" id="departmentNameFilter" class="form-control form-control-sm" placeholder="Search by department name...">
                     </div>
                     <!-- Head of Department Filter -->
                     <div class="col-md-4">
                        <label class="form-label small mb-1"><i class="fas fa-user-tie me-1"></i> Head of Department</label>
                        <select id="hodFilter" class="form-select form-select-sm">
                           <option value="">All HODs</option>
                           @foreach($headOfDepartments as $hod)
                              <option value="{{ $hod->name }}">{{ $hod->name }}</option>
                           @endforeach
                        </select>
                     </div>
                  </div>
               </div>
            </div>
         </div>
         <div class="col-xl-12 active-p">
            <div class="card">
               <div class="card-body px-0">
                  <div class="table-responsive active-projects user-tbl dt-filter">
                     <table id="user-tbl" class="table shorting">
                        <thead>
                           <tr>
                              <th>
                                 <div class="form-check custom-checkbox ms-0">
                                    <input type="checkbox" class="form-check-input" id="checkAll" required="">
                                    <label class="form-check-label" for="checkAll"></label>
                                 </div>
                              </th>
                              <th>Department</th>
                              <th>Program</th>
                              <th>Head Of Dept.</th>
                              <!-- <th>Postion</th> -->
                              <th>Mobile</th>
                              <!--                               <th>Start Year</th>
                                 -->                              <!-- <th>Status</th> -->
                              <th>Action</th>
                           </tr>
                        </thead>
                        <tbody id="departmentTableBody">
                           @foreach($departments as $department)
                           <tr>
                              <td>
                                 <div class="form-check custom-checkbox">
                                    <input type="checkbox" class="form-check-input" id="customCheckBox{{ $department->id }}" required="">
                                    <label class="form-check-label" for="customCheckBox{{ $department->id }}"></label>
                                 </div>
                              </td>
                              <td>{{ $department->department_name }}</td>
                              <td>{{ $department->program->program_title ?? 'N/A' }}</td>
                              <td>
                                 <div class="d-flex align-items-center">
                                    @if($department->profile_picture)
                                       <img src="{{ asset($department->profile_picture) }}" class="avatar rounded-circle" alt="">
                                    @else
                                       <img src="../assets/images/contacts/pic2.jpg" class="avatar rounded-circle" alt="">
                                    @endif
                                    <div class="ms-2">
                                       <a href="#" class="text-decoration-none">
                                          <p class="mb-0">{{ $department->headOfDepartment->name ?? 'N/A' }}</p>
                                       </a>
                                       <small class="text-primary">{{ $department->email }}</small>
                                    </div>
                                 </div>
                              </td>
                              <td>{{ $department->mobile }}</td>
                              <td>
                                 <div class="dropdown">
                                    <div class="btn-link" data-bs-toggle="dropdown">
                                       <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                          xmlns="http://www.w3.org/2000/svg">
                                          <path
                                             d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z"
                                             stroke="#737B8B" stroke-width="2" stroke-linecap="round"
                                             stroke-linejoin="round"></path>
                                          <path
                                             d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z"
                                             stroke="#737B8B" stroke-width="2" stroke-linecap="round"
                                             stroke-linejoin="round"></path>
                                          <path
                                             d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z"
                                             stroke="#737B8B" stroke-width="2" stroke-linecap="round"
                                             stroke-linejoin="round"></path>
                                       </svg>
                                    </div>
                                    <div class="dropdown-menu dropdown-menu-right">
                                       <a class="dropdown-item" href="javascript:void(0);" onclick="editDepartment({{ $department->id }})">Edit</a>
                                       <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="deleteDepartment({{ $department->id }})">Delete</a>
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
   </div>
</div>
<div class="offcanvas offcanvas-end " tabindex="-1" id="addDept-offcanvas">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="#gridSystemModal">Add Department</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <div class="container-fluid">
         <form action="{{route('department.store')}}" method='POST' enctype="multipart/form-data">
            @csrf
            <div class="row">
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Program <span class="text-danger">*</span></label>
                 <select class="default-select form-control @error('program_id') is-invalid @enderror" multiple="multiple" id="program" name="program_id[]">
                     @foreach($programs as $program)
                        <option value="{{ $program->id }}">
                              {{ $program->program_title }}
                        </option>
                     @endforeach
                  </select>
                  @error('program_id')
                     <div class="text-danger small mt-1">{{ $message }}</div>
                  @enderror
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Department Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error('department_name') is-invalid @enderror" id="department" name="department_name" placeholder="Enter Department Name" value="{{ old('department_name') }}">
                  @error('department_name')
                     <div class="text-danger small mt-1">{{ $message }}</div>
                  @enderror
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Head of Department<span class="text-danger">*</span></label>
                  <select class="default-select form-control @error('hod_id') is-invalid @enderror" name="hod_id"  id="staffName">
                     <option value="" disabled selected>Please select</option>
                     @foreach($headOfDepartments as $hod)
                        <option value="{{ $hod->id }}" {{ old('hod_id') == $hod->id ? 'selected' : '' }}>{{ $hod->name }}</option>
                     @endforeach
                  </select>
                  @error('hod_id')
                     <div class="text-danger small mt-1">{{ $message }}</div>
                  @enderror
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Profile Picture</label>
                  <input type="file" class="form-control @error('profile_picture') is-invalid @enderror" name="profile_picture" id="profilePic" accept="image/*">
                  <small class="text-muted">Max size: 2MB | JPG, PNG</small>
                  @error('profile_picture')
                     <div class="text-danger small mt-1">{{ $message }}</div>
                  @enderror
               </div>
               <div class="col-xl-6 mb-3">
                  <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                  <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="e.g. example@domain.com" value="{{ old('email') }}">
                  @error('email')
                     <div class="text-danger small mt-1">{{ $message }}</div>
                  @enderror
               </div>
               <!-- <div class="col-xl-6 mb-3">
                  <label for="position" class="form-label">Position <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="position" placeholder="e.g. Professor">
                  </div> -->
               <div class="col-xl-6 mb-3">
                  <label for="mobile" class="form-label">Mobile <span class="text-danger">*</span></label>
                  <input type="text" class="form-control @error('mobile') is-invalid @enderror" id="mobile" name="mobile" placeholder="+92-300-1234567" value="{{ old('mobile') }}">
                  @error('mobile')
                     <div class="text-danger small mt-1">{{ $message }}</div>
                  @enderror
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Status</label>
                  <select class="default-select form-control @error('status') is-invalid @enderror" name="status" id="status">
                     <option value="">Please select</option>
                     <option {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                     <option {{ old('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                     <option {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                  </select>
                  @error('status')
                     <div class="text-danger small mt-1">{{ $message }}</div>
                  @enderror
               </div>
            </div>
            <div class="text-end">
               <button class="btn btn-success me-1">Cancel</button>
               <button type="submit" class="btn btn-primary ms-1">Add Department</button>
            </div>
         </form>
      </div>
   </div>
</div>
<div class="offcanvas offcanvas-end " tabindex="-1" id="editDepartment-offcanvas">
   <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="editCourseLabel">Edit Department</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
   </div>
   <div class="offcanvas-body">
      <div class="container-fluid">
         <form id="editDepartmentForm" action="{{ route('department.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="departmentId" name="department_id">
            <div class="row">
               <!-- Current Picture Preview -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Program <span class="text-danger">*</span></label>
                  <select class="form-control" id="editProgram" name="program_id">
                     <option value="">Please select</option>
                     @foreach($programs as $program)
                        <option value="{{ $program->id }}">{{ $program->program_title }}</option>
                     @endforeach
                  </select>
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Department Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="editDepartmentName" name="department_name" placeholder="Enter Department Name">
               </div>
               <!-- Head of Department -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Head of Department<span class="text-danger">*</span></label>
                  <select class="form-control" id="editStaffName" name="hod_id">
                     <option value="">Please select</option>
                     @foreach($headOfDepartments as $hod)
                        <option value="{{ $hod->id }}">{{ $hod->name }}</option>
                     @endforeach
                  </select>
               </div>
               <!-- Email -->
               <div class="col-xl-6 mb-3">
                  <label for="editEmail" class="form-label">Email <span class="text-danger">*</span></label>
                  <input type="email" class="form-control" id="editEmail" name="email">
               </div>
               <!-- Position -->
               <!-- <div class="col-xl-6 mb-3">
                  <label for="editPosition" class="form-label">Position <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="editPosition" value="Professor">
                  </div> -->
               <!-- Mobile -->
               <div class="col-xl-6 mb-3">
                  <label for="editMobile" class="form-label">Mobile <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="editMobile" name="mobile">
               </div>
               <!-- Status -->
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Status</label>
                  <select class="form-control" id="editStatus" name="status">
                     <option value="">Please select</option>
                     <option value="Active">Active</option>
                     <option value="Pending">Pending</option>
                     <option value="Inactive">Inactive</option>
                  </select>
               </div>
               <div class="col-xl-6 mb-3">
                  <label class="form-label">Profile Picture</label>
                  <div class="mb-2">
                     <img id="currentPicPreview" src="../assets/images/contacts/pic2.jpg" alt="Current Picture"
                        style="max-width: 120px; border-radius: 8px; border: 1px solid #ddd;">
                  </div>
                  <input type="file" class="form-control" id="editProfilePic" name="profile_picture" accept="image/*">
                  <small class="text-muted">Max size: 2MB | JPG, PNG</small>
               </div>
            </div>
            <div class="text-end">
               <button type="button" class="btn btn-success ms-1" data-bs-dismiss="offcanvas">Cancel</button>
               <button type="submit" class="btn btn-primary me-1">Update Department</button>
            </div>
         </form>
      </div>
   </div>
</div>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
    
    // Toggle filters
    $('#toggleFilters').click(function() {
        $('#filterCard').toggle();
    });

    // Filter functionality
    let searchTimeout;
    $('#programFilter, #departmentNameFilter, #hodFilter').on('input change', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            searchDepartments();
        }, 300);
    });

    function searchDepartments() {
        const programFilter = $('#programFilter').val();
        const departmentNameFilter = $('#departmentNameFilter').val();
        const hodFilter = $('#hodFilter').val();
        
        $.ajax({
            url: '{{ route('departments.index') }}',
            method: 'GET',
            data: {
                program: programFilter,
                department_name: departmentNameFilter,
                hod: hodFilter
            },
            success: function(response) {
                updateTable(response.departments);
            },
            error: function(xhr, status, error) {
                console.error('Search failed:', error);
            }
        });
    }

    function updateTable(departments) {
        let tbody = $('#departmentTableBody');
        tbody.empty();
        
        if (departments.length === 0) {
            tbody.append('<tr><td colspan="6" class="text-center">No departments found</td></tr>');
            return;
        }
        
        departments.forEach(function(department) {
            const profilePic = department.profile_picture ? 
                `{{ asset('') }}${department.profile_picture}` : 
                '../assets/images/contacts/pic2.jpg';
            
            tbody.append(`
                <tr>
                    <td>
                        <div class="form-check custom-checkbox">
                            <input type="checkbox" class="form-check-input" id="customCheckBox${department.id}">
                            <label class="form-check-label" for="customCheckBox${department.id}"></label>
                        </div>
                    </td>
                    <td>${department.department_name}</td>
                    <td>${department.program ? department.program.program_title : 'N/A'}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="${profilePic}" class="avatar rounded-circle" alt="">
                            <div class="ms-2">
                                <p class="mb-0">${department.head_of_department ? department.head_of_department.name : 'N/A'}</p>
                                <small class="text-primary">${department.email}</small>
                            </div>
                        </div>
                    </td>
                    <td>${department.mobile}</td>
                    <td>
                        <div class="dropdown">
                            <div class="btn-link" data-bs-toggle="dropdown">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11 12C11 12.5523 11.4477 13 12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M18 12C18 12.5523 18.4477 13 19 13C19.5523 13 20 12.5523 20 12C20 11.4477 19.5523 11 19 11C18.4477 11 18 11.4477 18 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M4 12C4 12.5523 4.44772 13 5 13C5.55228 13 6 12.5523 6 12C6 11.4477 5.55228 11 5 11C4.44772 11 4 11.4477 4 12Z" stroke="#737B8B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </div>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item" href="javascript:void(0);" onclick="editDepartment(${department.id})">Edit</a>
                                <a class="dropdown-item text-danger" href="javascript:void(0);" onclick="deleteDepartment(${department.id})">Delete</a>
                            </div>
                        </div>
                    </td>
                </tr>
            `);
        });
    }
});

function editDepartment(departmentId) {
    fetch('{{ route("department.edit", ":id") }}'.replace(':id', departmentId), {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        const department = data.department;
        console.log('Department data:', department); // Debug log
        
        // Populate form fields
        document.getElementById('departmentId').value = department.id;
        document.getElementById('editDepartmentName').value = department.department_name || '';
        document.getElementById('editEmail').value = department.email || '';
        document.getElementById('editMobile').value = department.mobile || '';
        
        // Set program dropdown
        const programSelect = document.getElementById('editProgram');
        programSelect.value = department.program_id || '';
        
        // Set head of department dropdown
        const hodSelect = document.getElementById('editStaffName');
        hodSelect.value = department.hod_id || '';
        
        // Set status dropdown
        const statusSelect = document.getElementById('editStatus');
        statusSelect.value = department.status || '';
        
        // Set profile picture preview if exists
        if (department.profile_picture) {
            document.getElementById('currentPicPreview').src = '{{ asset("") }}' + department.profile_picture;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire('Error', 'Failed to load department data', 'error');
    });

    // Show the offcanvas
    var offcanvas = new bootstrap.Offcanvas(document.getElementById('editDepartment-offcanvas'));
    offcanvas.show();
}

function deleteDepartment(departmentId) {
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
                url: '{{ route("department.destroy", ":id") }}'.replace(':id', departmentId),
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    Swal.fire(
                        'Deleted!',
                        response.message,
                        'success'
                    ).then(() => {
                        location.reload();
                    });
                },
                error: function(xhr) {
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
</script>
<script>
   // Live preview for new uploaded picture
   document.getElementById('editProfilePic').addEventListener('change', function(event) {
       const file = event.target.files[0];
       if (file) {
           const preview = document.getElementById('currentPicPreview');
           preview.src = URL.createObjectURL(file);
       }
   });
</script>
