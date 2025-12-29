@extends('frontend.layouts.main_master')
@section('content')

<div class="breadcrumb-container">
  <a href="project-listing.php">Dashboard</a> / Settings
</div>
<div class="card overflow-hidden mt-3">
  <div class="card-body p-4">
    <!-- Settings Navigation Tabs -->
    <ul class="nav nav-tabs" id="settingsTabs" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab" aria-controls="general" aria-selected="true">General</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="modules-tab" data-bs-toggle="tab" data-bs-target="#modules" type="button" role="tab" aria-controls="modules" aria-selected="false">Modules</button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" id="services-tab" data-bs-toggle="tab" data-bs-target="#services" type="button" role="tab" aria-controls="services" aria-selected="false">Services</button>
      </li>
      <li class="nav-item" role="presentation" style="display: none;">
        <button class="nav-link" id="roles-tab" data-bs-toggle="tab" data-bs-target="#roles" type="button" role="tab" aria-controls="roles" aria-selected="false">Roles & Permissions</button>
      </li>
      <!-- <li class="nav-item" role="presentation">
          <button class="nav-link" id="resources-tab" data-bs-toggle="tab" data-bs-target="#resources" type="button" role="tab" aria-controls="resources" aria-selected="false">Resources</button>
        </li> -->
    </ul>

    <div class="tab-content mt-4" id="settingsTabContent">
      <!-- General Settings Tab -->
      <div class="tab-pane fade show active" id="general" role="tabpanel" aria-labelledby="general-tab">
        <!-- General settings content remains unchanged -->
        <div class="row g-4">
          <div class="col-12">
            <h5 class="mb-3">General Settings</h5>
            <form>
              <!-- Company Information -->
              <div class="mb-4">
                <h6 class="text-800">Company Information</h6>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label">Company Name</label>
                    <input type="text" class="form-control" placeholder="Enter company name">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Company Email</label>
                    <input type="email" class="form-control" placeholder="Enter company email">
                  </div>
                </div>
              </div>

              <!-- Date & Time Settings -->
              <div class="mb-4">
                <h6 class="text-800">Date & Time Settings</h6>
                <div class="row g-3">
                  <div class="col-md-4">
                    <label class="form-label">Date Format</label>
                    <select class="form-select">
                      <option selected>DD/MM/YYYY</option>
                      <option>MM/DD/YYYY</option>
                      <option>YYYY-MM-DD</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label">Time Format</label>
                    <select class="form-select">
                      <option selected>12-hour</option>
                      <option>24-hour</option>
                    </select>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label">Timezone</label>
                    <select class="form-select">
                      <option selected>UTC</option>
                      <option>Eastern Time (EST)</option>
                      <option>Central Time (CST)</option>
                      <option>Mountain Time (MST)</option>
                      <option>Pacific Time (PST)</option>
                    </select>
                  </div>
                </div>
              </div>

              <!-- Notification Settings -->
              <div class="mb-4">
                <h6 class="text-800">Notification Settings</h6>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label">Notifications & Reminders</label>
                    <select class="form-select">
                      <option selected>Enabled</option>
                      <option>Disabled</option>
                    </select>
                  </div>

                </div>
                <div class="mt-3">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="emailNotifications" checked>
                    <label class="form-check-label" for="emailNotifications">
                      Email Notifications
                    </label>
                  </div>

                </div>
              </div>

              <!-- Currency Settings -->
              <!-- <div class="mb-4">
                  <h6 class="text-800">Currency Settings</h6>
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label class="form-label">Default Currency</label>
                      <select class="form-select">
                        <option selected>USD ($)</option>
                        <option>EUR (€)</option>
                        <option>GBP (£)</option>
                        <option>CAD ($)</option>
                        <option>AUD ($)</option>
                      </select>
                    </div>
                  </div>
                </div> -->

              <!-- Delete Account -->
              <!-- <div class="mb-4">
                  <h6 class="text-800 text-danger">Danger Zone</h6>
                  <div class="card border border-danger">
                    <div class="card-body">
                      <h6 class="text-danger">Delete Account</h6>
                      <p class="text-muted small">Once deleted, your account cannot be recovered.</p>
                      <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete()">Delete My Account</button>
                    </div>
                  </div>
                </div> -->

              <!-- Save Settings Button -->
              <div class="mt-4 text-end">
                <button type="submit" class="btn btn-primary">Save General Settings</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Modules Settings Tab -->
      <div class="tab-pane fade" id="modules" role="tabpanel" aria-labelledby="modules-tab">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="mb-0">Modules</h5>
          <button class="btn btn-primary btn-sm shadow-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#addModuleModal">
            <i class="bi bi-plus-lg me-1"></i> New Module
          </button>
        </div>

        <div class="accordion" id="modulesAccordion">

          @foreach ($groups as $name => $group)
          @php
          $collapseId = str()->slug($name) . '-collapse';
          $headingId = str()->slug($name) . '-heading';
          @endphp

          <div class="accordion-item">
            <h2 class="accordion-header" id="{{ $headingId }}">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#{{ $collapseId }}" aria-expanded="false" aria-controls="{{ $collapseId }}">
                {{ $name }} Settings
              </button>
            </h2>
            <div id="{{ $collapseId }}" class="accordion-collapse collapse" aria-labelledby="{{ $headingId }}">
              <div class="accordion-body">
                <div class="row g-3">
                  <!-- Service Categories Table -->
                  <div class="col-12 mt-4">
                    <div class="card">
                      <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">{{ $name }}</h6>
                        
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                          data-bs-target="#addGroupModal" onclick="
                                        document.querySelector('#addGroupLabel').innerText = 'Add New {{ str()->singular(ucwords(strtolower($name))) }}';
                                        document.querySelector('#addGroupForm').action = '{{ route('settings-modules-group.store', $group) }}';
                                         // ✅ NEW: sirf Sector ke liye Prefix show karo
    const prefixFieldGroup = document.getElementById('prefixFieldGroup');
    if ('{{ $name }}' === 'Sector') {
      prefixFieldGroup.style.display = 'block';
      document.querySelector('#visiblePrefixField').value = '';
    } else {
      prefixFieldGroup.style.display = 'none';
      document.querySelector('#visiblePrefixField').value = '';
    }
  "
>
                                    
                          <i class="fas fa-plus me-1"></i> Add {{ $name }}
                        </button>
                      </div>
                      <div class="card-body p-0">
                        <div class="table-responsive">
                          <table class="table table-hover mb-0">
                            <thead>
                              <tr>
                                <th>Title</th>
                                <th class="text-end">Actions</th>
                              </tr>
                            </thead>
                            <tbody>
                              @forelse($group->dropdownGroupLists as $item)
                              <tr id="taskRow-{{ $item->id }}">
                                <td>{{ $item->name }}
                                    @if($name === 'Sector' && !empty($item->value))
                                      <span class="badge bg-light text-dark ms-2">Prefix: {{ $item->value }}</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                  <a class="btn btn-sm btn-falcon-default editTaskBtn"
                                    href="{{ route('settings-modules-group.update', ['dropdownGroup' => $group, 'dropdownGroupList' => $item]) }}"
                                    data-name="{{ $item->name }}" data-value="{{ $item->value ?? '' }}" data-prefix="{{ $item->value ?? '' }}"   data-group="{{ $name }}" title="Edit" onclick="
                                                        event.preventDefault();
                                                        document.querySelector('#editGroupLabel').innerText = 'Edit {{ str()->singular(ucwords(strtolower($name))) }}';
                                                        document.querySelector('#editGroupForm').action = this.href;
                                                        document.querySelector('#editGroupForm input[name=name]').value = this.dataset.name;
                                                        const statusFieldEdit = document.getElementById('statusFieldEdit');
                                                        if ('{{ $name }}' === 'Field') {
                                                          statusFieldEdit.style.display = 'block';
                                                          setTimeout(() => {
                                                            document.querySelector('#editVisibleValueField').value = this.dataset.value || '';
                                                            document.querySelector('#editHiddenValueField').value = this.dataset.value || '';
                                                          }, 100);
                                                        } else {
                                                          statusFieldEdit.style.display = 'none';
                                                        }
                                                         // ✅ SECTOR: Prefix toggle + value
                                                          const prefixFieldEdit = document.getElementById('prefixFieldEdit');
                                                          if ('{{ $name }}' === 'Sector') {
                                                            prefixFieldEdit.style.display = 'block';
                                                            document.querySelector('#editPrefixInput').value = this.dataset.prefix || '';
                                                          } else {
                                                            prefixFieldEdit.style.display = 'none';
                                                            document.querySelector('#editPrefixInput').value = '';
                                                          }
                                                        new bootstrap.Modal(document.getElementById('editGroupModal')).show();
                                                    ">
                                    <i class="fas fa-edit"></i>
                                  </a>
                                  <form
                                    action="{{ route('settings-modules-group.delete', ['dropdownGroup' => $group, 'dropdownGroupList' => $item]) }}"
                                    method="POST" class="deleteTaskForm d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-falcon-default deleteTaskBtn" title="Delete">
                                      <i class="fas fa-trash"></i>
                                    </button>
                                  </form>
                                </td>
                              </tr>
                              @empty
                              <tr>
                                <td colspan="2" align="center">No Record Found</td>
                              </tr>
                              @endforelse
                            </tbody>
                          </table>
                          <div id="pagination" class="d-flex justify-content-center mt-3 mb-4"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          @endforeach

        </div>
      </div>

      <!-- Services Settings Tab -->
      <div class="tab-pane fade" id="services" role="tabpanel" aria-labelledby="services-tab">
        <div class="accordion" id="servicesAccordion">

          @foreach ($services as $name => $service)
          <div class="accordion-item">
            <h2 class="accordion-header" id="heading-{{ $loop->index }}">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                data-bs-target="#collapse-{{ $loop->index }}" aria-expanded="false" aria-controls="collapse-{{ $loop->index }}">
                {{ $name }} Services Settings
              </button>
            </h2>

            <div id="collapse-{{ $loop->index }}" class="accordion-collapse collapse"
              aria-labelledby="heading-{{ $loop->index }}">
              <div class="accordion-body">
                <div class="card mt-4">
                  <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">{{ $name }} Services</h6>

                    <a href="{{ route('settings-services.store', ['projectServiceTypeEnum' => \App\Enums\ProjectServiceTypeEnum::fromLabel($name)]) }}"
                      class="btn btn-sm btn-primary" onclick="
                             event.preventDefault();
                             document.querySelector('#addGroupLabel').innerText = 'Add New {{ str()->singular(ucwords(strtolower($name))) }}';
                             document.querySelector('#addGroupForm').action = this.href;
                             const statusField = document.getElementById('statusFieldGroup');
                
                             if ('{{ $name }}' === 'Field') {
                               statusField.style.display = 'block';
                             } else {
                               statusField.style.display = 'none';
                             }
                             new bootstrap.Modal(document.getElementById('addGroupModal')).show();
                           ">
                      <i class="fas fa-plus me-1"></i> Add {{ $name }} Service
                    </a>
                  </div>

                  <div class="card-body p-0">
                    <div class="table-responsive">
                      <table class="table table-hover mb-0">
                        <thead>
                          <tr>
                            <th>Title</th>
                            <th class="text-end">Actions</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($service as $item)
                          <tr id="taskRow-{{ $item->id }}">
                            <td>{{ $item->title }}@if($item->type->value == 2 && $item->name) ({{ $item->name }})@endif</td>
                            <td class="text-end">
                              <a class="btn btn-sm btn-falcon-default editTaskBtn"
                                href="{{ route('settings-services.update', ['projectServiceTypeEnum' => \App\Enums\ProjectServiceTypeEnum::fromLabel($name), 'service' => $item]) }}"
                                data-name="{{ $item->title }}" data-value="{{ $item->name ?? '' }}" onclick="
                                           event.preventDefault();
                                           document.querySelector('#editGroupLabel').innerText = 'Edit {{ str()->singular(ucwords(strtolower($name))) }}';
                                           document.querySelector('#editGroupForm').action = this.href;
                                           document.querySelector('#editGroupForm input[name=name]').value = this.dataset.name;
                                           const statusFieldEdit = document.getElementById('statusFieldEdit');
                                           if ('{{ $name }}' === 'Field') {
                                             statusFieldEdit.style.display = 'block';
                                             setTimeout(() => {
                                               document.querySelector('#editVisibleValueField').value = this.dataset.value || '';
                                               document.querySelector('#editHiddenValueField').value = this.dataset.value || '';
                                             }, 100);
                                           } else {
                                             statusFieldEdit.style.display = 'none';
                                           }
                                           new bootstrap.Modal(document.getElementById('editGroupModal')).show();
                                         ">
                                <i class="fas fa-edit"></i>
                              </a>

                              <form
                                action="{{ route('settings-services.delete', ['projectServiceTypeEnum' => \App\Enums\ProjectServiceTypeEnum::fromLabel($name), 'service' => $item]) }}"
                                method="POST" class="deleteTaskForm d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-falcon-default deleteTaskBtn" title="Delete">
                                  <i class="fas fa-trash"></i>
                                </button>
                              </form>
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
          @endforeach


        </div>
      </div>




      <!-- Roles & Permissions Tab -->
      <div class="tab-pane fade" id="roles" role="tabpanel" aria-labelledby="roles-tab">
        <!-- Roles content remains unchanged -->
        <div class="row g-4">
          <div class="col-12">

            <!-- Permission Matrix -->
            <div class="card mb-4">
              <div class="card-header bg-body-tertiary d-flex justify-content-between">
                <h5 class="mb-0">Roles & Permissions</h5>
                <button class="btn btn-primary" role="button" fdprocessedid="qldh7" data-bs-target="#addRole-offcanvas" data-bs-toggle="offcanvas"><i class="fas fa-plus-circle me-2"></i> Add Role</button>

              </div>

              <div class="card-body fs-10">
                <div class="row">
                  <div id="taskTable" data-list='{"valueNames":["title","task manager","location","resources","status"],"page":10,"pagination":true}'>
                    <!-- Search & Filter -->
                    <div class="row g-2 justify-content-between align-items-center mb-3">
                      <!-- Search Bar -->
                      <div class="col-sm-6">
                        <div class="search-wrapper d-flex align-items-center">
                          <span class="search-icon me-2">
                            <i class="fas fa-search"></i>
                          </span>
                          <input type="text" class="custom-search form-control" placeholder="Search Role">
                        </div>
                      </div>
                      <!-- Filter by Date -->
                      <div class="col-sm-6 text-sm-end">
                        <div class="c-contain me-2">
                          <div class="dropdown btn-group">
                            <button class="btn btn-secondary dropdown-toggle" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                              <i class="fas fa-filter"></i> <span class="selected-filter-label"></span>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="filterDropdown">
                              <!-- <li><a class="dropdown-item" href="#">Recent</a></li> -->
                              <li><a class="dropdown-item" href="#">Pendding</a></li>
                              <li><a class="dropdown-item" href="#">Approved</a></li>
                              <li>
                                <hr class="dropdown-divider">
                              </li>
                              <li><a class="dropdown-item reset" href="#">Reset</a></li>
                            </ul>
                          </div>
                        </div>

                      </div>
                    </div>
                    <!-- Table -->
                    <div class="table-responsive scrollbar">
                      <table class="table fs-10 mb-0">
                        <thead class="bg-200">
                          <tr>
                            <th class="text-900 sort" data-sort="expenseNo">ID</th>
                            <th class="text-900 sort" data-sort="date">Role</th>
                            <th class="text-900 sort" data-sort="projectname">Type</th>
                            <th class="text-900 sort" data-sort="category">Default</th>
                            <th class="text-900" style="width: 80px;">Action</th>
                          </tr>
                        </thead>
                        <tbody class="list">
                          <tr>
                            <td class="expenseNo">1</td>
                            <td class="expenseNo">Cashier</td>
                            <td class="date">Admin</td>
                            <td class="projectname">No</td>

                            <td class="align-middle white-space-nowrap py-2 text-end">
                              <div class="dropdown font-sans-serif position-static">
                                <button class="btn btn-link text-600 btn-sm dropdown-toggle btn-reveal" type="button" id="customer-dropdown-10" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false">
                                  <span class="fas fa-ellipsis-h fs-10"></span>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end border py-0" aria-labelledby="customer-dropdown-10">
                                  <div class="py-2">
                                    <a class="dropdown-item " href="#!">Published</a>
                                    <a class="dropdown-item" href="#!" data-bs-target="#editExpense-offcanvas" data-bs-toggle="offcanvas">Edit</a>
                                    <a class="dropdown-item text-danger" href="#!">Delete</a>
                                    <a class="dropdown-item" href="#!" data-bs-target="#permissionsModal" data-bs-toggle="modal">Permission</a>
                                  </div>
                                </div>
                              </div>
                            </td>

                          </tr>
                          <tr>
                            <td class="expenseNo">1</td>
                            <td class="expenseNo">Cashier</td>
                            <td class="date">Admin</td>
                            <td class="projectname">No</td>

                            <td class="align-middle white-space-nowrap py-2 text-end">
                              <div class="dropdown font-sans-serif position-static">
                                <button class="btn btn-link text-600 btn-sm dropdown-toggle btn-reveal" type="button" id="customer-dropdown-10" data-bs-toggle="dropdown" data-boundary="window" aria-haspopup="true" aria-expanded="false">
                                  <span class="fas fa-ellipsis-h fs-10"></span>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end border py-0" aria-labelledby="customer-dropdown-10">
                                  <div class="py-2">
                                    <a class="dropdown-item " href="#!">Published</a>
                                    <a class="dropdown-item" href="#!" data-bs-target="#editExpense-offcanvas" data-bs-toggle="offcanvas">Edit</a>
                                    <a class="dropdown-item text-danger" href="#!">Delete</a>
                                    <a class="dropdown-item" href="#!" data-bs-target="#permissionsModal" data-bs-toggle="modal">Permission</a>
                                  </div>
                                </div>
                              </div>
                            </td>

                          </tr>


                        </tbody>
                      </table>

                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-3">
                      <button class="btn btn-sm btn-falcon-default me-1" type="button" data-list-pagination="prev">
                        <span class="fas fa-chevron-left"></span>
                      </button>
                      <ul class="pagination mb-0"></ul>
                      <button class="btn btn-sm btn-falcon-default ms-1" type="button" data-list-pagination="next">
                        <span class="fas fa-chevron-right"></span>
                      </button>
                    </div>
                  </div>

                </div>
              </div>
              <!-- Add Role Offcanvas -->
              <div class="offcanvas offcanvas-end settings-panel border-0" id="addRole-offcanvas" tabindex="-1"
                aria-labelledby="settings-offcanvas">
                <div class="offcanvas-header settings-panel-header justify-content-between ">
                  <div class="z-1 py-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                      <h5 class="mb-0 me-2">Add Role</h5>
                    </div>
                  </div>
                  <div class="z-1" data-bs-theme="light">
                    <button class="btn-close z-1 mt-0" type="button" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                  </div>
                </div>
                <div class="offcanvas-body scrollbar-overlay px-x1 h-100" id="themeController">
                  <div class="row g-0">
                    <div class="col-lg-12">
                      <div class="card createtaskcard1">
                        <div class="card-body">
                          <form id="addRoleForm">
                            @csrf
                            <div class="mb-3">
                              <label class="form-label">Role Name *</label>
                              <input type="text" class="form-control" name="name" placeholder="e.g., Teacher"
                                required>
                              <div class="invalid-feedback" id="name-error"></div>
                            </div>
                            <div class="mt-4 text-end">
                              <button type="submit" class="btn btn-primary" id="addRoleBtn">
                                <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                                Add Role
                              </button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Edit Role Offcanvas -->
              <div class="offcanvas offcanvas-end settings-panel border-0" id="editRole-offcanvas" tabindex="-1"
                aria-labelledby="settings-offcanvas">
                <div class="offcanvas-header settings-panel-header justify-content-between ">
                  <div class="z-1 py-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                      <h5 class="mb-0 me-2">Edit Role</h5>
                    </div>
                  </div>
                  <div class="z-1" data-bs-theme="light">
                    <button class="btn-close z-1 mt-0" type="button" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                  </div>
                </div>
                <div class="offcanvas-body scrollbar-overlay px-x1 h-100" id="themeController">
                  <div class="row g-0">
                    <div class="col-lg-12">
                      <div class="card createtaskcard1">
                        <div class="card-body">
                          <form id="editRoleForm">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="role_id" id="editRoleId">
                            <div class="mb-3">
                              <label class="form-label">Role Name *</label>
                              <input type="text" class="form-control" name="name" id="editRoleName" required>
                              <div class="invalid-feedback" id="edit-name-error"></div>
                            </div>
                            <div class="mt-4 text-end">
                              <button type="submit" class="btn btn-primary" id="updateRoleBtn">
                                <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                                Update Role
                              </button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>


              <!-- Permissions Modal -->
              <div class="modal fade" id="permissionsModal" tabindex="-1" aria-labelledby="permissionsModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-xl">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="permissionsModalLabel">Update Permissions for <span
                          id="roleNameTitle"></span></h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <form id="permissionsForm">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="name" id="permissionsRoleName">
                        <input type="hidden" name="role_id" id="permissionsRoleId">

                        <div class="card-body p-0">
                          <div class="table-responsive table-striped">
                            <table class="table table-bordered mb-0">
                              <thead class="bg-black">
                                <tr>
                                  <th>Module</th>
                                  <th class="text-center">View</th>
                                  <th class="text-center">Create</th>
                                  <th class="text-center">Edit</th>
                                  <th class="text-center">Delete</th>
                                  <th class="text-center">Manage/Approve</th>
                                </tr>
                              </thead>
                              <tbody id="permissionsTableBody1">
                                <!-- Permissions will be loaded here via AJAX -->
                              </tbody>
                            </table>
                          </div>
                        </div>
                      </form>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                      <button type="button" class="btn btn-primary" id="updatePermissionsBtn">
                        <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                        Update Permissions
                      </button>
                    </div>
                  </div>
                </div>
              </div>





              <!-- Add Permission Offcanvas -->
              <div class="offcanvas offcanvas-end settings-panel border-0" id="addPermission-offcanvas" tabindex="-1"
                aria-labelledby="settings-offcanvas">
                <div class="offcanvas-header settings-panel-header justify-content-between ">
                  <div class="z-1 py-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                      <h5 class="mb-0 me-2">Add Permission</h5>
                    </div>
                  </div>
                  <div class="z-1" data-bs-theme="light">
                    <button class="btn-close z-1 mt-0" type="button" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                  </div>
                </div>
                <div class="offcanvas-body scrollbar-overlay px-x1 h-100" id="themeController">
                  <div class="row g-0">
                    <div class="col-lg-12">
                      <div class="card createtaskcard1">
                        <div class="card-body">
                          <form id="addPermissionForm">
                            @csrf
                            <div class="mb-3">
                              <label class="form-label">Permission Name *</label>
                              <input type="text" class="form-control" name="name" placeholder="e.g., create users"
                                required>
                              <small class="form-text text-muted">Use format: "action resource" (e.g., "create users",
                                "edit posts")</small>
                              <div class="invalid-feedback" id="permission-name-error"></div>
                            </div>
                            <div class="mt-4 text-end">
                              <button type="submit" class="btn btn-primary" id="addPermissionBtn">
                                <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                                Add Permission
                              </button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Edit Permission Offcanvas -->
              <div class="offcanvas offcanvas-end settings-panel border-0" id="editPermission-offcanvas" tabindex="-1"
                aria-labelledby="settings-offcanvas">
                <div class="offcanvas-header settings-panel-header justify-content-between ">
                  <div class="z-1 py-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                      <h5 class="mb-0 me-2">Edit Permission</h5>
                    </div>
                  </div>
                  <div class="z-1" data-bs-theme="light">
                    <button class="btn-close z-1 mt-0" type="button" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                  </div>
                </div>
                <div class="offcanvas-body scrollbar-overlay px-x1 h-100" id="themeController">
                  <div class="row g-0">
                    <div class="col-lg-12">
                      <div class="card createtaskcard1">
                        <div class="card-body">
                          <form id="editPermissionForm">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="permission_id" id="editPermissionId">
                            <div class="mb-3">
                              <label class="form-label">Permission Name *</label>
                              <input type="text" class="form-control" name="name" id="editPermissionName" required>
                              <div class="invalid-feedback" id="edit-permission-name-error"></div>
                            </div>
                            <div class="mt-4 text-end">
                              <button type="submit" class="btn btn-primary" id="updatePermissionBtn">
                                <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                                Update Permission
                              </button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- <div class="card-body p-0">
                  <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                      <thead>
                        <tr>
                          <th>Module</th>
                          <th class="text-center">View</th>
                          <th class="text-center">Create</th>
                          <th class="text-center">Edit</th>
                          <th class="text-center">Delete</th>
                          <th class="text-center">Approve</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>Projects</td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox" checked>
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox" checked>
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox" checked>
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox">
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox" checked>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>Tasks</td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox" checked>
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox" checked>
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox" checked>
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox" checked>
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox" checked>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>Job Scheduling</td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox" checked>
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox" checked>
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox" checked>
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox">
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox" checked>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>Clients</td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox" checked>
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox" checked>
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox">
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox">
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox">
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>Resources</td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox" checked>
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox">
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox">
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox">
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox">
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>Invoices</td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox" checked>
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox" checked>
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox">
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox">
                            </div>
                          </td>
                          <td class="text-center">
                            <div class="form-check d-flex justify-content-center">
                              <input class="form-check-input" type="checkbox" checked>
                            </div>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div> -->
            </div>


          </div>
        </div>
      </div>


    </div>
  </div>
</div>





@endsection('content')


<!-- Add Module Modal -->
<div class="modal fade" id="addModuleModal" tabindex="-1" aria-labelledby="addModuleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="addModuleForm" action="{{ route('settings.add-module') }}">
        <div class="modal-header">
          <h5 class="modal-title" id="addModuleLabel">Add New Module</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          @csrf
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" id="taskTypeName" name="name" placeholder="Enter Here...">
            <span class="error-message text-danger"></span>
          </div>
    
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="saveTaskTypeBtn">Save</button>
        </div>
      </form>

    </div>
  </div>
</div>


<!-- Add Group Modal -->
<div class="modal fade" id="addGroupModal" tabindex="-1" aria-labelledby="addGroupModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="addGroupForm" action="">
        <div class="modal-header">
          <h5 class="modal-title" id="addGroupLabel">Add New </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          @csrf
          <input type="hidden" name="value" id="hiddenValueField" value="">
          <div class="mb-3" id="statusFieldGroup" style="display: none;">
            <label class="form-label">Value</label>
            <select class="form-control" id="visibleValueField">
              <option value="">Select value...</option>
              <option value="Crew & Equipment">Crew & Equipment</option>
              <option value="Drilling & Field Testing">Drilling & Field Testing</option>

            </select>
            <span class="error-message text-danger"></span>
          </div>
          <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" id="taskTypeName" name="name" placeholder="Enter Here...">
            <span class="error-message text-danger"></span>
          </div>
            <div class="mb-3" id="prefixFieldGroup" style="display:none;">
            <label class="form-label">Prefix</label>
            <input type="text" class="form-control" id="visiblePrefixField" name="value" placeholder="e.g., SEC-">
            <span class="error-message text-danger"></span>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="saveTaskTypeBtn">Save</button>
        </div>
      </form>

    </div>
  </div>
</div>

<!-- Edit Group Modal -->
<div class="modal fade" id="editGroupModal" tabindex="-1" aria-labelledby="editGroupModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="" method="POST" id="editGroupForm">
        @csrf
        @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title" id="editGroupLabel">Edit </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="value" id="editHiddenValueField" value="">
          <div class="mb-3" id="statusFieldEdit" style="display: none;">
            <label class="form-label">Value</label>
            <select class="form-control" id="editVisibleValueField">
              <option value="">Select value...</option>
              <option value="Crew & Equipment">Crew & Equipment</option>
              <option value="Drilling & Field Testing">Drilling & Field Testing</option>
            </select>
            <span class="error-message text-danger"></span>
          </div>
          <div class="mb-3">
            <label class="form-label">Task Type Name</label>
            <input type="text" class="form-control" id="editGroupName" name="name">
          </div>
          <div class="mb-3" id="prefixFieldEdit" style="display:none;">
            <label class="form-label">Prefix</label>
            <input type="text" class="form-control" id="editPrefixInput" name="value" placeholder="e.g., SEC-">
            <span class="error-message text-danger" id="error-edit-prefix"></span>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary" id="updateTaskTypeBtn">Save Task</button>
        </div>
      </form>
    </div>
  </div>
</div>


<!-- Add Expense Category Modal -->
<div class="modal fade" id="addExpenseCategoryModal" tabindex="-1" aria-labelledby="addExpenseCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addExpenseCategoryModalLabel">Add Expense Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="addExpenseCategoryForm">
          <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" class="form-control" id="expenseCategoryName" placeholder="e.g. Office Supplies">
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="saveExpenseCategory">Add Category</button>
      </div>
    </div>
  </div>
</div>

<!-- Edit Expense Category Modal -->
<div class="modal fade" id="editExpenseCategoryModal" tabindex="-1" aria-labelledby="editExpenseCategoryModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editExpenseCategoryModalLabel">Edit Expense Category</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="editExpenseCategoryForm">
          <div class="mb-3">
            <label class="form-label">Category Name</label>
            <input type="text" class="form-control" id="editExpenseCategoryName" value="General Expense">
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="updateExpenseCategory">Save Category</button>
      </div>
    </div>
  </div>
</div>
{{-- <?php include '../includes/script.php' ?> --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script>
  $(document).ready(() => {

    $('#addModuleForm').on('submit', function(e) {
      e.preventDefault();
      const formData = new FormData(this);
      const url = this.action;
      // send ajax request;
      $.ajax({
        url: url,
        method: 'POST',
        data: formData,
        processData: false, // required for FormData
        contentType: false, // required for FormData
        success: function(response) {
          $('#addModuleModal').modal('hide');
          Swal.fire(
            'Created!',
            response.message,
            'success',
          ).then(() => window.location.reload());

          if (response.data) {

          }
        },
        error: function(xhr) {
          // ❌ handle validation errors
          console.error('Error:', xhr.responseText);

          if (xhr.status === 422) {
            const errors = xhr.responseJSON.errors;
            let errorMessages = '';
            $.each(errors, function(field, messages) {
              errorMessages += messages.join('<br>') + '<br>';
            });
            $('#addModuleForm .error-message').text(errors.name);
          }
        }
      });
    });


    // Sync visible value field with hidden field
    $('#visibleValueField').on('input', function() {
      $('#hiddenValueField').val($(this).val());
    });

    // Sync edit visible value field with hidden field
    $('#editVisibleValueField').on('input', function() {
      $('#editHiddenValueField').val($(this).val());
    });

    // Add DropdownGroupList
    $('#addGroupForm').on('submit', function(e) {
      e.preventDefault();
      const formData = new FormData(this);
      const url = this.action;
      // send ajax request;
      $.ajax({
        url: url,
        method: 'POST',
        data: formData,
        processData: false, // required for FormData
        contentType: false, // required for FormData
        success: function(response) {
          $('#addGroupModal').modal('hide');
          Swal.fire(
            'Created!',
            response.message,
            'success',
          ).then(() => window.location.reload());

          if (response.data) {

          }
        },
        error: function(xhr) {
          // ❌ handle validation errors
          console.error('Error:', xhr.responseText);

          if (xhr.status === 422) {
            const errors = xhr.responseJSON.errors;
            let errorMessages = '';
            $.each(errors, function(field, messages) {
              errorMessages += messages.join('<br>') + '<br>';
            });
            $('.error-message').text(errors.name);
          }
        }
      });
    });
    //Update DropdownGroupList
    $('#editGroupForm').on('submit', function(e) {
      e.preventDefault();

      const form = $(this);
      const url = form.attr('action');
      const formData = new FormData(this);

      // SweetAlert confirmation
      $.ajax({
        url: url,
        method: 'POST', // Laravel will handle PUT/PATCH via _method field
        data: formData,
        processData: false,
        contentType: false,
        success: function(response) {
          // Close modal
          $('#editGroupModal').modal('hide');

          // Update row text in table (if response has updated data)
          if (response.data) {
            // $(`#taskRow-${response.data.id} td:first`).text(response.data.name ?? response.data.title);
            // $(`#taskRow-${response.data.id} a.editTaskBtn`).attr('data-name', response.data.name ?? response.data.title)
            //  .attr('data-prefix', response.data.value ?? '');;
const rowSel   = `#taskRow-${response.data.id}`;
const $row     = $(rowSel);
const $editBtn = $row.find('a.editTaskBtn');

// fresh data-* set karo
$editBtn
  .attr('data-name',   response.data.name ?? response.data.title)
  .attr('data-prefix', response.data.value ?? '');

// group nikaalo (Sector / Field / etc.)
const group = $editBtn.data('group');

// Title cell ko update karo
if (group === 'Sector') {
  const safeName   = response.data.name ?? response.data.title ?? '';
  const safePrefix = response.data.value ?? '';
  const html = safePrefix
    ? `${safeName} <span class="badge bg-light text-dark ms-2">Prefix: ${safePrefix}</span>`
    : `${safeName}`;
  $(`${rowSel} td:first`).html(html);
} else {
  $(`${rowSel} td:first`).text(response.data.name ?? response.data.title);
}

          }

          Swal.fire(
            'Updated!',
            response.message || 'Item has been updated.',
            'success'
          ).then(() => window.location.reload());
        },
        error: function(xhr) {
          Swal.fire(
            'Error!',
            xhr.responseJSON?.message || 'Something went wrong!',
            'error'
          );
        }
      });
    });
    //Deletion DropdownGroupList
    $('.deleteTaskForm').on('submit', function(e) {
      e.preventDefault();

      const form = $(this);
      const url = form.attr('action');
      const formData = new FormData(this);

      // SweetAlert confirmation
      Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
      }).then((result) => {
        if (result.isConfirmed) {
          $.ajax({
            url: url,
            method: 'POST', // Laravel interprets _method=DELETE
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
              // Remove row from DOM
              form.closest('tr').remove();

              // SweetAlert success
              Swal.fire(
                'Deleted!',
                response.message || 'Item has been deleted.',
                'success'
              ).then(() => window.location.reload());
            },
            error: function(xhr) {
              Swal.fire(
                'Error!',
                xhr.responseJSON?.message || 'Something went wrong!',
                'error'
              );
            }
          });
        }
      });
    });
  });
</script>