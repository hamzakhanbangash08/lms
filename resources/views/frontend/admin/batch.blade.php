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
                     <select class="form-select  select2">
                        <option value="">All Programs</option>
                        <option>Bachelor </option>
                        <option>DAE Mechanical</option>
                        <option>MBA</option>
                     </select>
                  </div>
                  <!-- Department Filter -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-building me-1"></i> Department</label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All Departments</option>
                        <option>Computer Science</option>
                        <option>Electrical</option>
                        <option>Mechanical</option>
                     </select>
                  </div>
                  <!-- Session Filter -->
                  <div class="col-md-4">
                     <label class="form-label small mb-1"><i class="fas fa-calendar me-1"></i> Session</label>
                     <select class="form-select form-select-sm select2">
                        <option value="">All Sessions</option>
                        <option>2020 - 2024</option>
                        <option>2021 - 2025</option>
                        <option>Spring 2024</option>
                     </select>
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
                    <tbody>
                        <tr>
                        <td>BSCS 2021</td>
                        <td>2021 - 2025</td>
                        <td>Bachelor </td>

                        <td>
                            <div class="dropdown">
                            <div class="btn-link" data-bs-toggle="dropdown">
                                <i class="fas fa-ellipsis-v"></i>
                            </div>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editBatch-offcanvas">Edit</a>
                                <a class="dropdown-item text-danger" href="#">Delete</a>
                            </div>
                            </div>
                        </td>
                        </tr>

                        <tr>
                        <td>DAE Mechanical 2022</td>
                        <td>2022 - 2025</td>
                        <td>MS</td>

                        <td>
                            <div class="dropdown">
                            <div class="btn-link" data-bs-toggle="dropdown">
                                <i class="fas fa-ellipsis-v"></i>
                            </div>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editBatch-offcanvas">Edit</a>
                                <a class="dropdown-item text-danger" href="#">Delete</a>
                            </div>
                            </div>
                        </td>
                        </tr>

                        <tr>
                        <td>MBA 2023</td>
                        <td> 2023 - 2025</td>
                        <td>DAE</td>

                        <td>
                            <div class="dropdown">
                            <div class="btn-link" data-bs-toggle="dropdown">
                                <i class="fas fa-ellipsis-v"></i>
                            </div>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editBatch-offcanvas">Edit</a>
                                <a class="dropdown-item text-danger" href="#">Delete</a>
                            </div>
                            </div>
                        </td>
                        </tr>

                        <tr>
                        <td>MSCS 2024</td>
                        <td>2024 - 2026</td>
                        <td>Technical Skill Course</td>

                        <td>
                            <div class="dropdown">
                            <div class="btn-link" data-bs-toggle="dropdown">
                                <i class="fas fa-ellipsis-v"></i>
                            </div>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a class="dropdown-item" href="#" data-bs-toggle="offcanvas" data-bs-target="#editBatch-offcanvas">Edit</a>
                                <a class="dropdown-item text-danger" href="#">Delete</a>
                            </div>
                            </div>
                        </td>
                        </tr>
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
      <form id="addBatchForm">
         <!-- Batch Name -->
         <div class="mb-3">
            <label class="form-label">Batch Name/Code <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="batchName" name="batchName" placeholder="e.g. BSCS-2021">
         </div>
          <!-- Session -->
         <div class="mb-3">
            <label class="form-label">Session/Year <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="batchSession" name="batchSession" placeholder="e.g. 2021 - 2025, Spring 2024">
         </div>
         <!-- Program -->
         <div class="mb-3">
            <label class="form-label">Program <span class="text-danger">*</span></label>
            <select id="batchProgram" name="batchProgram" class="form-select select2">
               <option value="">Select Program</option>
               <option>Bachelor</option>
               <option>MS</option>
               <option>DAE</option>
               <option>Technical Skill Course</option>
            </select>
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
      <form id="editBatchForm">
         <!-- Batch Name -->
         <div class="mb-3">
            <label class="form-label">Batch Name/Code <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="batchNameEdit" name="batchName" placeholder="e.g. BSCS-2021">
         </div>
         <!-- Session -->
         <div class="mb-3">
            <label class="form-label">Session/Year <span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="batchSessionEdit" name="batchSession" placeholder="e.g. 2021 - 2025, Spring 2024">
         </div>
         <!-- Program -->
         <div class="mb-3">
            <label class="form-label">Program <span class="text-danger">*</span></label>
            <select id="batchProgramEdit" name="batchProgram" class="form-select  select2">
               <option value="">Select Program</option>
               <option>	Bachelor</option>
               <option>MS</option>
               <option>DAE</option>
               <option>Technical Skill Course</option>
            </select>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function () {
  // Pehle sab select2 ko initialize kar do
  $('.select2').select2({
    width: '100%'
  });

  // Jab edit batch offcanvas open ho to specifically is select ko re-init karo
  $('#editBatch-offcanvas').on('shown.bs.offcanvas', function () {
    $('#batchProgramEdit').select2({
      dropdownParent: $('#editBatch-offcanvas'), // Important for offcanvas
      width: '100%'
    });
  });
});

</script>

<script>
$(document).ready(function () {
  // Sab select2 ko initialize karo
  $('.select2').select2({
    width: '100%'
  });

  // Edit Batch ke liye
  $('#editBatch-offcanvas').on('shown.bs.offcanvas', function () {
    $('#batchProgramEdit, #batchDepartmentsEdit').select2({
      dropdownParent: $('#editBatch-offcanvas'),
      width: '100%'
    });
  });

  // Add Batch ke liye
  $('#addBatch-offcanvas').on('shown.bs.offcanvas', function () {
    $('#batchProgram, #batchDepartments').select2({
      dropdownParent: $('#addBatch-offcanvas'),
      width: '100%'
    });
  });
});
</script>
<script>
$(document).ready(function () {
  // By default sab select2 initialize
  $('.select2').select2({ width: '100%' });

  // Add Batch Offcanvas open hone ke baad
  $('#addBatch-offcanvas').on('shown.bs.offcanvas', function () {
    $('#batchProgram, #batchDepartment, #batchDepartments').select2({
      dropdownParent: $('#addBatch-offcanvas'),
      width: '100%'
    });
  });

  // Edit Batch Offcanvas open hone ke baad
  $('#editBatch-offcanvas').on('shown.bs.offcanvas', function () {
    $('#batchProgramEdit, #batchDepartmentEdit, #batchDepartmentsEdit').select2({
      dropdownParent: $('#editBatch-offcanvas'),
      width: '100%'
    });
  });
});
</script>
