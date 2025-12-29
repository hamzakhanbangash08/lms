
@extends('frontend.layouts.main_master')
@section('content')
		
        <div class="content-body default-height">
			<div class="container-fluid">
				<div class="card profile-overview profile-overview-wide">
					<div class="card-body d-flex">
						<div class="clearfix">
							<div class="d-inline-block position-relative me-sm-4 me-3 mb-3 mb-lg-0">
								<img src="../assets/./images/avatar/pic7.jpg" alt="" class="rounded-4 profile-avatar">
								<span class="fa fa-circle border border-3 border-white text-success position-absolute bottom-0 end-0 rounded-circle"></span>
							</div>
						</div>
						<div class="clearfix d-xl-flex flex-grow-1">
							<div class="clearfix pe-md-5">
								<h3 class="fw-semibold mb-1">Dr. Ahsan Raza<img src="../assets/./images/blue-tick.png" alt="Blue Tick"></h3>
								<ul class="d-flex flex-wrap fs-6 align-items-center">
									<li class="me-3 d-inline-flex align-items-center"><i class="las la-user me-1 fs-18"></i>HOD, Computer Science Department</li>
									<li class="me-3 d-inline-flex align-items-center"><i class="las la-map-marker me-1 fs-18"></i>21-B University Road, Islamabad, PK 44000</li>
									<li class="me-3 d-inline-flex align-items-center"><i class="las la-envelope me-1 fs-18"></i>ahsan.raza@eduportal.pk</li>
								</ul>
								<div class="d-md-flex d-none flex-wrap">
									<div class="border outline-dashed rounded p-2 d-flex align-items-center me-3 mt-3">
										<div class="avatar avatar-md style-1 bg-primary-light text-primary rounded d-flex align-items-center justify-content-center">
											<svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M12 1V23" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
												<path d="M17 5H9.5C8.57174 5 7.6815 5.36875 7.02513 6.02513C6.36875 6.6815 6 7.57174 6 8.5C6 9.42826 6.36875 10.3185 7.02513 10.9749C7.6815 11.6313 8.57174 12 9.5 12H14.5C15.4283 12 16.3185 12.3687 16.9749 13.0251C17.6313 13.6815 18 14.5717 18 15.5C18 16.4283 17.6313 17.3185 16.9749 17.9749C16.3185 18.6313 15.4283 19 14.5 19H6" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
											</svg>
										</div>
										<div class="clearfix ms-2">
											<h3 class="mb-0 fw-semibold lh-1">$1,250</h3>
											<span class="fs-14">Total Earnings</span>
										</div>
									</div>
									<div class="border outline-dashed rounded p-2 d-flex align-items-center me-3 mt-3">
										<div class="avatar avatar-md style-1 bg-primary-light text-primary rounded d-flex align-items-center justify-content-center">
											<svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M17 21V19C17 17.9391 16.5786 16.9217 15.8284 16.1716C15.0783 15.4214 14.0609 15 13 15H5C3.93913 15 2.92172 15.4214 2.17157 16.1716C1.42143 16.9217 1 17.9391 1 19V21" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
												<path d="M9 11C11.2091 11 13 9.20914 13 7C13 4.79086 11.2091 3 9 3C6.79086 3 5 4.79086 5 7C5 9.20914 6.79086 11 9 11Z" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
												<path d="M23 21V19C22.9993 18.1137 22.7044 17.2528 22.1614 16.5523C21.6184 15.8519 20.8581 15.3516 20 15.13" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
												<path d="M16 3.13C16.8604 3.35031 17.623 3.85071 18.1676 4.55232C18.7122 5.25392 19.0078 6.11683 19.0078 7.005C19.0078 7.89318 18.7122 8.75608 18.1676 9.45769C17.623 10.1593 16.8604 10.6597 16 10.88" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
											</svg>
										</div>
										<div class="clearfix ms-2">
											<h3 class="mb-0 fw-semibold lh-1">125</h3>
											<span class="fs-14">New Referrals</span>
										</div>
									</div>
									<div class="border outline-dashed rounded p-2 d-flex align-items-center me-3 mt-3">
										<div class="avatar avatar-md style-1 bg-primary-light text-primary rounded d-flex align-items-center justify-content-center">
											<svg width="24" height="24" viewbox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M20 7H4C2.89543 7 2 7.89543 2 9V19C2 20.1046 2.89543 21 4 21H20C21.1046 21 22 20.1046 22 19V9C22 7.89543 21.1046 7 20 7Z" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
												<path d="M16 21V5C16 4.46957 15.7893 3.96086 15.4142 3.58579C15.0391 3.21071 14.5304 3 14 3H10C9.46957 3 8.96086 3.21071 8.58579 3.58579C8.21071 3.96086 8 4.46957 8 5V21" stroke="var(--primary)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
											</svg>
										</div>
										<div class="clearfix ms-2">
											<h3 class="mb-0 fw-semibold lh-1">25</h3>
											<span class="fs-14">New Deals</span>
										</div>
									</div>
								</div>
							</div>
							<div class="clearfix mt-3 mt-xl-0 ms-auto d-flex flex-column col-xl-3">
								<div class="mt-auto d-flex align-items-center">
									<div class="clearfix me-3">
										<span class="fw-medium text-black d-block mb-1">Progress</span>
										<p class="mb-0 d-flex">
											<svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
												<path d="M5.83334 14.1668L14.1667 5.8335" stroke="var(--bs-success)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
												<path d="M5.83334 5.8335H14.1667V14.1668" stroke="var(--bs-success)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
											</svg>
											<span class="text-success me-1">+3.50%</span>
										</p>
									</div>
									<div id="chartProfileProgress"></div>
								</div>
							</div>
						</div>
					</div>
					<div class="card-footer py-0 d-flex flex-wrap justify-content-between align-items-center px-0">
					 <ul class="nav nav-underline nav-underline-primary nav-underline-text-dark nav-underline-gap-x-0" id="tabMyProfileBottom" role="tablist">
						<li class="nav-item ms-1" role="presentation">
						<a
							href="profile-detail.php"
							class="nav-link py-3 border-3 text-black "
							>Courses</a>
						</li>
						<li class="nav-item ms-1" role="presentation">
						<a
							href="schedule.php"
							class="nav-link py-3 border-3 text-black active "
							>Schedule</a>
						</li>
						<li class="nav-item ms-1" role="presentation">
						<a
							href="teacher-result.php"
							class="nav-link py-3 border-3 text-black"
							>Result</a>
						</li>
						<li class="nav-item ms-1" role="presentation">
						<a
							href="assignment.php"
							class="nav-link py-3 border-3 text-black"
							>Assignment </a>
						</li>
						<li class="nav-item ms-1" role="presentation">
						<a
							href="attendance-student.php"
							class="nav-link py-3 border-3 text-black"
							>Attendance </a>
						</li>
						<li class="nav-item ms-1" role="presentation">
						<a
							href="tickets.php"
							class="nav-link py-3 border-3 text-black"
							>Ticket</a>
						</li>
						<li class="nav-item ms-1" role="presentation">
						<a
							href="activity.php"
							class="nav-link py-3 border-3 text-black"
							>Activity</a>
						</li>
						<li class="nav-item ms-1" role="presentation">
						<a
							href="remarks.php"
							class="nav-link py-3 border-3 text-black"
							>Remarks </a>
						</li>
              		</ul>
					<ul class="d-md-flex d-none py-2">
						<li class="px-1">
							<a class="btn btn-light text-dark" href="javascript:void(0);">
								<i class="fa-brands fa-linkedin-in"></i>
							</a>
						</li>
						<li class="px-1">
							<a class="btn btn-light text-dark" href="javascript:void(0);">
								<i class="fa-brands fa-instagram"></i>
							</a>
						</li>
						<li class="px-1">
							<a class="btn btn-light text-dark" href="javascript:void(0);">
								<i class="fa-brands fa-facebook-f"></i>
							</a>
						</li>
						<li class="px-1">
							<a class="btn btn-light text-dark" href="javascript:void(0);">
								<i class="fa-brands fa-telegram"></i>
							</a>
						</li>
						<li class="px-1">
							<a class="btn btn-light text-dark" href="javascript:void(0);">
								<i class="fa-brands fa-youtube"></i>
							</a>
						</li>
					</ul>
					</div>
				</div>
				
				<div class="tab-content" id="tabContentMyProfileBottom">
					<div class="row">
						<div class="col-lg-12">
							<div class="d-flex justify-content-between align-items-center mb-3">
								<h5 class="mb-0">Weekly Schedule</h5>
								<div class="d-flex align-items-center">
									<a  data-bs-toggle="modal"
                        			data-bs-target="#my-scheduleModal" class="btn btn-primary btn-sm ms-2">+ Add Schedule</a>
								</div>
							</div>
						</div>
						<!-- Card 1 -->
                        <div class="col-xl-3 col-sm-6">
							<div class="card overflow-hidden">
							<div class="card-body">
								<div class="p-2">
								<div class="d-flex justify-content-between mb-4">
									<div class="d-flex align-items-center">
										<div class="avatar avatar-md style-1 d-flex align-items-center justify-content-center">
											<span class="text-primary fw-bold" style="font-size: 1.5rem;">M</span>
										</div>
										<h3 class="ms-3 fs-16 text-dark">Monday</h3>
										</div>
								</div>
								<h4 class="fw-semibold pt-1">Advanced Calculus</h4>
								<p><i class="fas fa-code"></i> MATH 301</p>
								<p><i class="fas fa-building"></i> Mathematics</p>
								<p><i class="far fa-clock"></i> 10:00 AM - 11:30 AM</p>
								<p><i class="fas fa-map-marker-alt"></i> Lecture Hall A</p>
								</div>
							</div>
							</div>
						</div>
						<!-- Card 2 -->
                         <div class="col-xl-3 col-sm-6">
							<div class="card overflow-hidden">
							<div class="card-body">
								<div class="p-2">
								<div class="d-flex justify-content-between mb-4">
									<div class="d-flex align-items-center">
									<div class="avatar avatar-md style-1 d-flex align-items-center justify-content-center">
										  <span class="text-primary fw-bold" style="font-size: 1.5rem;">T</span>
									</div>
									<h3 class="ms-3 fs-16 text-dark">Tuesday</h3>
									</div>
								</div>
								<h4 class="fw-semibold pt-1">Computer Programming</h4>
								<p><i class="fas fa-code"></i> CS 101</p>
								<p><i class="fas fa-building"></i> Computer Science</p>
								<p><i class="far fa-clock"></i> 09:00 AM - 10:30 AM</p>
								<p><i class="fas fa-map-marker-alt"></i> Lab 3</p>
								</div>
							</div>
							</div>
						</div>
						<!-- Card 3 -->
                          <div class="col-xl-3 col-sm-6">
							<div class="card overflow-hidden">
							<div class="card-body">
								<div class="p-2">
								<div class="d-flex justify-content-between mb-4">
									<div class="d-flex align-items-center">
									<div class="avatar avatar-md style-1 d-flex align-items-center justify-content-center">
										<span class="text-primary fw-bold" style="font-size: 1.5rem;">W</span>
									</div>
									<h3 class="ms-3 fs-16 text-dark">Wednesday</h3>
									</div>
								</div>
								<h4 class="fw-semibold pt-1">Statistics</h4>
								<p><i class="fas fa-code"></i> STAT 202</p>
								<p><i class="fas fa-building"></i> Statistics</p>
								<p><i class="far fa-clock"></i> 11:00 AM - 12:30 PM</p>
								<p><i class="fas fa-map-marker-alt"></i> Room 110</p>
								</div>
							</div>
							</div>
						</div>

						 <!-- Card 4 -->
                       <div class="col-xl-3 col-sm-6">
							<div class="card overflow-hidden">
							<div class="card-body">
								<div class="p-2">
								<div class="d-flex justify-content-between mb-4">
									<div class="d-flex align-items-center">
									<div class="avatar avatar-md style-1 d-flex align-items-center justify-content-center">
										<span class="text-primary fw-bold" style="font-size: 1.5rem;">T</span>
									</div>
									<h3 class="ms-3 fs-16 text-dark">Thursday</h3>
									</div>
								</div>
								<h4 class="fw-semibold pt-1">Physics I</h4>
								<p><i class="fas fa-code"></i> PHY 101</p>
								<p><i class="fas fa-building"></i> Physics</p>
								<p><i class="far fa-clock"></i> 02:00 PM - 03:30 PM</p>
								<p><i class="fas fa-map-marker-alt"></i> Physics Lab</p>
								</div>
							</div>
							</div>
						</div>

						<!-- Card 5 -->
                        <div class="col-xl-3 col-sm-6">
							<div class="card overflow-hidden">
								<div class="card-body">
								<div class="p-2">
									<div class="d-flex justify-content-between mb-4">
									<div class="d-flex align-items-center">
										<div class="avatar avatar-md style-1 d-flex align-items-center justify-content-center">
										 <span class="text-primary fw-bold" style="font-size: 1.5rem;">F</span>
										</div>
										<h3 class="ms-3 fs-16 text-dark">Friday</h3>
									</div>
									</div>
									<h4 class="fw-semibold pt-1">Organic Chemistry</h4>
									<p><i class="fas fa-code"></i> CHEM 210</p>
									<p><i class="fas fa-building"></i> Chemistry</p>
									<p><i class="far fa-clock"></i> 08:30 AM - 10:00 AM</p>
									<p><i class="fas fa-map-marker-alt"></i> Chem Lab 2</p>
								</div>
								</div>
							</div>
						</div>
                       
					</div>
				</div>
			</div>
		</div>
		
	

		<!-- modal  -->
		 <div class="modal fade none-border" id="my-scheduleModal">
          <div class="modal-dialog modal-lg">
              <div class="modal-content">
                  <div class="modal-header">
                      <h4 class="modal-title"><strong>Create Schedule</strong></h4>
                  </div>
                  <div class="modal-body">
                    <form>
                      <div class="row">
						<!-- day -->
                        <div class="col-md-6">
                            <label class="form-label mb-3">Select Day</label>
                            <select class="form-control form-white default-select" data-placeholder="Select Day">
                                <option selected disabled>Select Day</option>
                                <option>Monday</option>
								<option>Tuesday</option>
								<option>Wednesday</option>
								<option>Thursday</option>
								<option>Friday</option>
								<option>Saturday</option>
								<option>Sunday</option>
                            </select>
                        </div>
						<!-- Select Department -->
                        <div class="col-md-6">
                          <label class="form-label mb-3">Select Department</label>
                          <select class="form-control form-white default-select mb-3" data-placeholder="Select Department">
                            <option selected disabled>Select Department</option>
							<option>Computer Science</option>
							<option>Mathematics</option>
							<option>Statistics</option>
							<option>Information Technology</option>
							<option>Software Engineering</option>
							<option>Data Science</option>
                          </select>
                        </div>
						<!-- Select Course Code -->
                        <div class="col-md-6">
                          <label class="form-label mb-3">Select Course Code</label>
                          <select class="form-control form-white default-select mb-3" data-placeholder="Select Course Code">
                           <option selected disabled>Select Course Code</option>
							<option>MATH 301</option>
							<option>CS 201</option>
							<option>PHY 101</option>
							<option>STAT 202</option>
							<option>ENG 105</option>
                          </select>
                        </div>
                        <!-- Select subject -->
                        <div class="col-md-6">
                            <label class="form-label mb-3">Select subject</label>
                            <select class="form-control form-white default-select" data-placeholder="Select subject">
                                <option selected disabled>Select Subject</option>
								<option>Data Structures</option>
								<option>Algorithms</option>
								<option>Operating Systems</option>
								<option>Database Systems</option>
								<option>Computer Networks</option>
								<option>Software Engineering</option>
								<option>Web Development</option>
                            </select>
                        </div>
						<!-- Class Time -->
                        <div class="col-md-6">
						   <label for="timeRange" class="form-label mb-3" >Class Time</label>
						   <input type="text" class="form-control mb-3" id="timeRange" placeholder="e.g. 10:00 AM - 11:30 AM">
                        </div>
						<!--Select Lecture Hall -->
                        <div class="col-md-6">
                          <label class="form-label mb-3">Select Lecture Hall</label>
                          <select class="form-control form-white default-select mb-3" data-placeholder="Select Lecture Hall">
                             <option selected disabled>Select Lecture Hall</option>
							<option>Lecture Hall A</option>
							<option>Lecture Hall B</option>
							<option>Lecture Hall C</option>
							<option>Lecture Hall D</option>
							<option>Lecture Hall E</option>
                          </select>
                        </div>
                         
                      </div>
                    </form>
                  </div>
                  <div class="modal-footer">
                      <button type="button" class="btn btn-danger light waves-effect" data-bs-dismiss="modal">Close</button>
                      <button type="button" class="btn btn-primary waves-effect waves-light save-category" data-bs-toggle="modal">Save</button>
                  </div>
              </div>
          </div>
      	</div>
       @endsection