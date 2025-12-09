@extends('frontend.layouts.main_master')
@section('content')

<style>
   .nav-tabs-custom {
      margin-bottom: 15px;
   }
   .nav-tabs-custom .nav-link {
      padding: 13px 70px;
      font-size:16px;
   }
   .nav-tabs-custom .nav-link.active {
      background-color: #976239;
      color: #fff;
      border-radius: 7px;
   }
   .nav-tabs-custom .nav-link:hover {
      background-color: #976239;
      color: #fff;
      border-radius: 7px;
   }
</style>

<div class="content-body">
   <div class="container-fluid py-4">
      <div class="row mb-4">
         <div class="col-12">
            <h4 class="heading mb-1">General Setting</h4>
         </div>
      </div>
      <!-- Tabs Navigation -->
      <ul class="nav nav-tabs nav-tabs-custom bg-white rounded gap-2 p-2" role="tablist">
         <li class="nav-item">
            <a class="nav-link active" data-bs-toggle="tab" href="#discussion-Topics" role="tab">
               General
            </a>
         </li>
         <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#permissions" role="tab">
               Modules
            </a>
         </li>
      </ul>
      <!-- Tab Content -->
      <div class="tab-content">
         <!-- General Settings Tab -->
         <div class="tab-pane fade show active" id="discussion-Topics" role="tabpanel">
            <div class="card shadow mb-4">
               <div class="table-responsive rounded pt-3">
                  <div class="container">
                     <div class="row g-4">
                     <div class="col-12 p-4">
                        <h5 class="mb-3">General Settings</h5>

                        <form>
                           <!-- University Information -->
                           <div class="mb-4">
                              <h6 class="text-800">University Information</h6>
                              <div class="row g-3">
                                 <div class="col-md-6">
                                    <label class="form-label">University Name</label>
                                    <input type="text" class="form-control" placeholder="Enter Your name">
                                 </div>
                                 <div class="col-md-6">
                                    <label class="form-label">University Email</label>
                                    <input type="email" class="form-control" placeholder="Enter Your email">
                                 </div>
                              </div>
                           </div>

                           <!-- Date & Time Settings -->
                           <div class="mb-4">
                              <h6 class="text-800">Date & Time Settings</h6>
                              <div class="row g-3">
                                 <div class="col-md-4">
                                    <label class="form-label">Date Format</label>
                                    <select class="form-control selectpicker">
                                       <option selected>DD/MM/YYYY</option>
                                       <option>MM/DD/YYYY</option>
                                       <option>YYYY-MM-DD</option>
                                    </select>
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label">Time Format</label>
                                    <select class="form-control selectpicker">
                                       <option selected>12-hour</option>
                                       <option>24-hour</option>
                                    </select>
                                 </div>
                                 <div class="col-md-4">
                                    <label class="form-label">Timezone</label>
                                    <select class="form-control selectpicker">
                                       <option selected>UTC</option>
                                       <option>EST</option>
                                       <option>CST</option>
                                       <option>MST</option>
                                       <option>PST</option>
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
                                    <select class="form-control selectpicker">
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

                           <!-- Save Button -->
                           <div class="mt-4 text-end">
                              <button type="submit" class="btn btn-primary">Save General Settings</button>
                           </div>

                        </form>
                     </div>
                  </div>
                  </div>

               </div>
            </div>
         </div>
      </div>
      <!-- Modules Tab -->
      <div class="tab-pane fade" id="permissions" role="tabpanel">
         <div class="card shadow mb-4">
            <div class="container py-4">
               <div class="row">
                  <div class="col-12">
                     <div class="accordion-item">
                        <h2 class="accordion-header" id="projectsHeading">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#projectsCollapse" aria-expanded="true" aria-controls="projectsCollapse">
                           Timetable setting
                        </button>
                        </h2>
                        <div id="projectsCollapse" class="accordion-collapse collapse show" aria-labelledby="projectsHeading">
                        <div class="accordion-body">
                           <form>
                              <div class="row g-3">
                              <div class="col-md-6">
                                 <label class="form-label">University Start Time</label>
                                 <input type="time" class="form-control" id="classTime" required>
                              </div>
                              <div class="col-md-6">
                                 <label class="form-label">University End Time</label>
                                 <input type="time" class="form-control" id="classTime" required>
                              </div>


                              <div class="col-12">
                                 <button type="submit" class="btn btn-primary">Save Timetable Settings</button>
                              </div>
                              </div>
                           </form>
                        </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>

   </div>
</div>
@endsection

