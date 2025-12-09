<div class="deznav">
    <div class="deznav-scroll">
        <ul class="metismenu mt-2" id="menu">
            <li class="menu-title">Main Menu(admin)</li>
            <li class='a-background'>
                <a href="{{ route('dashboard.index') }}" class="a-active" href="javascript:void(0);" aria-expanded="false">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M9.13478 20.7733V17.7156C9.13478 16.9351 9.77217 16.3023 10.5584 16.3023H13.4326C13.8102 16.3023 14.1723 16.4512 14.4393 16.7163C14.7063 16.9813 14.8563 17.3408 14.8563 17.7156V20.7733C14.8539 21.0978 14.9821 21.4099 15.2124 21.6402C15.4427 21.8705 15.756 22 16.0829 22H18.0438C18.9596 22.0024 19.8388 21.6428 20.4872 21.0008C21.1356 20.3588 21.5 19.487 21.5 18.5778V9.86686C21.5 9.13246 21.1721 8.43584 20.6046 7.96467L13.934 2.67587C12.7737 1.74856 11.1111 1.7785 9.98539 2.74698L3.46701 7.96467C2.87274 8.42195 2.51755 9.12064 2.5 9.86686V18.5689C2.5 20.4639 4.04738 22 5.95617 22H7.87229C8.55123 22 9.103 21.4562 9.10792 20.7822L9.13478 20.7733Z"
                                fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">Dashboard</span>
                </a>

            </li>
            <!-- user managment -->
            <li class="sadebar-nested-li a-background">
                <a class="has-arrow a-active" href="javascript:void(0);" aria-expanded="false">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z"
                                fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text ">User Management</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('faculty.index') }}">Faculty</a></li>
                    <li><a href="{{ route('studunt.index') }}">Students</a></li>
                    <li><a href="{{ route('administration.index') }}">Administration</a></li>

                </ul>
            </li>
            <!-- user managment -->



            <!-- Class management -->
            <li class="sadebar-nested-li a-background">
                <a class="has-arrow a-active" href="javascript:void(0);" aria-expanded="false">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M20 3H4a2 2 0 0 0-2 2v11h2v-2h16v2h2V5a2 2 0 0 0-2-2ZM4 12V5h16v7H4Zm5 4a3 3 0 1 0 0 6 3 3 0 0 0 0-6Zm0 4a1 1 0 1 1 1-1 1 1 0 0 1-1 1Zm9-2h-3a2 2 0 0 0-2 2v1h2v-1h3v1h2v-1a2 2 0 0 0-2-2Z"
                                fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">Class Management</span>
                </a>
                <ul aria-expanded="false">

                    <!-- Courses -->
                    <li class="sadebar-nested-li a-background">
                        <a href="{{ route('course.index') }}">Courses</a>
                    </li>
                    <li><a href="{{ route('program.index') }}">Programs</a></li>
                    <li><a href="{{ route('batch.index') }}">Batch</a></li>
                    <li><a href="{{ route('departments.index') }}">Departments</a></li>
                    <li><a href="{{ route('semesters.index') }}">Semesters</a></li>
                    <!-- <li><a href="class-schedule-new.php">Class Schedule</a></li> -->
                    <!--                   <li><a href="class1.php">Class Schedule</a></li>
 -->
                    <li><a href="{{ route('online-classes.index') }}">Online Classes</a></li>
                </ul>
            </li>
            <!-- Class management end -->


            <!-- content management -->
            <li class="sadebar-nested-li a-background">
                <a class="has-arrow a-active" href="javascript:void(0);" aria-expanded="false">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 6h16v2H4V6zm0 5h16v2H4v-2zm0 5h10v2H4v-2z" fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">Content Management</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('lecture.index') }}">Lectures</a></li>
                    <li><a href="{{ route('assignments.index') }}">Assignments</a></li>
                </ul>
            </li>
            <!-- content management -->
            <!-- forum discussion -->
            <li class="sadebar-nested-li a-background">
                <a href="{{ route('admin-forum2.index') }}" class="a-active">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Chat bubble icon -->
                            <path d="M4 4h16c1.1 0 2 .9 2 2v10c0 1.1-.9 2-2 2H6l-4 4V6c0-1.1.9-2 2-2z" fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">Forum Discussion</span>
                </a>
            </li>

            <li class="menu-title">Attendance</li>

            <!-- Staff Attendance -->
            <!-- <li class="sadebar-nested-li a-background">
                <a class="a-active" href="staff-attendance.php">
                  <div class="menu-icon">
                    <svg
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11zm-3.5-8.5-4.5 4.5-2.5-2.5 1.4-1.4 1.1 1.1 3.1-3.1 1.4 1.4z"
                        fill="#90959F"
                      />
                    </svg>
                  </div>
                  <span class="nav-text">Staff Attendance</span>
                </a>
              </li> -->

            <!-- Student Attendance -->
            <!-- <li class="sadebar-nested-li a-background">
                <a class="a-active" href="student-attendance.php">
                  <div class="menu-icon">
                    <svg
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11zm-3.5-8.5-4.5 4.5-2.5-2.5 1.4-1.4 1.1 1.1 3.1-3.1 1.4 1.4z"
                        fill="#90959F"
                      />
                    </svg>
                  </div>
                  <span class="nav-text">Student Attendance</span>
                </a>
              </li> -->

            <!--mark staff Attendance -->
            <!--  <li class="sadebar-nested-li a-background">
                <a class="a-active" href="mark-staff-attendance.php">
                  <div class="menu-icon">
                    <svg
                      width="24"
                      height="24"
                      viewBox="0 0 24 24"
                      fill="none"
                      xmlns="http://www.w3.org/2000/svg"
                    >
                      <path
                        d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11zm-3.5-8.5-4.5 4.5-2.5-2.5 1.4-1.4 1.1 1.1 3.1-3.1 1.4 1.4z"
                        fill="#90959F"
                      />
                    </svg>
                  </div>
                  <span class="nav-text">Mark Staff Attendance</span>
                </a>
              </li> -->
            <!--mark Student Attendance -->
            <li class="sadebar-nested-li a-background">
                <a class="a-active" href="{{ route('mark-student-attendance.index') }}">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11zm-3.5-8.5-4.5 4.5-2.5-2.5 1.4-1.4 1.1 1.1 3.1-3.1 1.4 1.4z"
                                fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">Mark Student Attendance</span>
                </a>
            </li>




            <!-- Attendence managment -->
            <li class="menu-title">Grading & Report</li>


            <!-- Result managment -->
            <li class="sadebar-nested-li a-background">
                <a class="a-active" href="{{ route('result-management.index') }}" aria-expanded="false">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 3H6V21H4V3ZM10 10H12V21H10V10ZM16 6H18V21H16V6Z" fill="#90959F" />
                        </svg>
                    </div>

                    <span class="nav-text">Result Management</span>
                </a>
            </li>
            <!-- Result managment -->

            <!-- Report Cards -->
            <li class="sadebar-nested-li a-background">
                <a class="a-active" href="{{ route('result-reports.index') }}">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M6 2C4.89 2 4 2.89 4 4V20C4 21.11 4.89 22 6 22H18C19.11 22 20 21.11 20 20V8L14 2H6Z"
                                fill="#90959F" />
                            <path d="M14 3.5V9H19.5L14 3.5Z" fill="#B0B4BB" />
                            <path d="M8 13H16V15H8V13ZM8 17H14V19H8V17Z" fill="#FFFFFF" />
                        </svg>
                    </div>

                    <span class="nav-text">Result Reports</span>
                </a>
            </li>
            <!-- Report Cards end -->
            <!-- Report Cards -->
            <li class="sadebar-nested-li a-background">
                <a class="a-active" href="{{ route('attendance-reports.index') }}">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M6 2C4.89 2 4 2.89 4 4V20C4 21.11 4.89 22 6 22H18C19.11 22 20 21.11 20 20V8L14 2H6Z"
                                fill="#90959F" />
                            <path d="M14 3.5V9H19.5L14 3.5Z" fill="#B0B4BB" />
                            <path d="M8 13H16V15H8V13ZM8 17H14V19H8V17Z" fill="#FFFFFF" />
                        </svg>
                    </div>

                    <span class="nav-text">Attendance Reports </span>
                </a>
            </li>
            <!-- Report Cards end -->


            <!-- <li class="menu-title">Accounts</li>


              <li class="sadebar-nested-li a-background">
                <a class="a-active" href="javascript:void(0);" aria-expanded="false">
                  <div class="menu-icon">

                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                      xmlns="http://www.w3.org/2000/svg">
                      <path d="M19 2H8a2 2 0 0 0-2 2v17l5-2 5 2 5-2V4a2 2 0 0 0-2-2ZM8 4h11v14.06l-3 .94-5-2-3 2V4Zm2 3h6v2h-6V7Zm0 4h6v2h-6v-2Zm0 4h4v2h-4v-2Z" fill="#90959F"/>
                    </svg>
                  </div>
                  <span class="nav-text">Fee Vouchers</span>
                </a>
              </li>


              <li class="sadebar-nested-li a-background">
                <a class="a-active" href="javascript:void(0);" aria-expanded="false">
                  <div class="menu-icon">

                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                      xmlns="http://www.w3.org/2000/svg">
                      <path d="M20 4H4a2 2 0 0 0-2 2v2h20V6a2 2 0 0 0-2-2Zm2 6H2v8a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-8Zm-4 5h-4v-2h4v2Z" fill="#90959F"/>
                    </svg>
                  </div>
                  <span class="nav-text">Payments</span>
                </a>
              </li>


              <li class="sadebar-nested-li a-background">
                <a class="a-active" href="javascript:void(0);" aria-expanded="false">
                  <div class="menu-icon">

                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                      xmlns="http://www.w3.org/2000/svg">
                      <path d="M3 3v18h18v-2H5V3H3zm4 10h2v5H7v-5zm4-4h2v9h-2v-9zm4-4h2v13h-2V5z" fill="#90959F"/>
                    </svg>
                  </div>
                  <span class="nav-text">Financial Reports</span>
                </a>
              </li>
 -->

            <!-- Finance managment -->
            <!-- <li>
              <a

                href="javascript:void(0);"
                aria-expanded="false"
              >
                <div class="menu-icon">
                  <svg
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M5 9h2v10H5V9Zm6-4h2v14h-2V5Zm6 8h2v6h-2v-6ZM4 20h16v2H4v-2ZM12 1a4 4 0 0 0-1 7.87V10h2V8.87A4 4 0 0 0 12 1Zm0 6a2 2 0 1 1 2-2 2 2 0 0 1-2 2Z"
                      fill="#90959F"
                    />
                  </svg>
                </div>
                <span class="nav-text">Finance</span>
              </a>

            </li> -->
            <!-- Finance managment -->





            <!--  <li class="menu-title">Communication</li>
             <li class="sadebar-nested-li a-background">
              <a
                class="has-arrow a-active"
                href="javascript:void(0);"
                aria-expanded="false"
              >
                <div class="menu-icon">
                  <svg
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"
                      fill="#90959F"
                    />
                  </svg>
                </div>
                <span class="nav-text">Email</span>
              </a>
              <ul aria-expanded="false">
                <li><a href="email-compose.php">Compose</a></li>
                <li><a href="email-inbox.php">Inbox</a></li>
                <li><a href="email-read.php">Read</a></li>
              </ul>
            </li>


            <li class="sadebar-nested-li a-background">
              <a
              class="a-active"
                href="#"
                href="javascript:void(0);"
                aria-expanded="false"
              >
                <div class="menu-icon">
                  <svg
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z" fill="#90959F"/>
                  </svg>
                </div>
                <span class="nav-text">Chats</span>
              </a>

            </li>
            <li class="sadebar-nested-li a-background">
              <a
                class="a-active"
                href="javascript:void(0);"
                aria-expanded="false"
              >
                <div class="menu-icon">
                  <svg
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                        d="M20 2H4C2.9 2 2 2.9 2 4V18L6 14H20C21.1 14 22 13.1 22 12V4C22 2.9 21.1 2 20 2Z"
                        fill="#90959F" />
                  </svg>
                </div>
                <span class="nav-text">Forum Discussion</span>
              </a>
            </li> -->

            <li class="menu-title">Setting</li>


            <!-- setting managment -->
            <li class="sadebar-nested-li a-background">
                <a class="a-active" href="javascript:void(0);" aria-expanded="false">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M19.14,12.94a7.11,7.11,0,0,0,.05-.94,7.11,7.11,0,0,0-.05-.94l2.11-1.65a.48.48,0,0,0,.12-.62l-2-3.46a.48.48,0,0,0-.58-.21l-2.49,1a7.28,7.28,0,0,0-1.63-.94L14,2.5a.47.47,0,0,0-.47-.5H10.47A.47.47,0,0,0,10,2.5L9.49,5.22a7.28,7.28,0,0,0-1.63.94l-2.49-1a.48.48,0,0,0-.58.21l-2,3.46a.48.48,0,0,0,.12.62L4.86,11.06a7.11,7.11,0,0,0,0,1.88L2.75,14.59a.48.48,0,0,0-.12.62l2,3.46a.48.48,0,0,0,.58.21l2.49-1a7.28,7.28,0,0,0,1.63.94L10,21.5a.47.47,0,0,0,.47.5h3.06a.47.47,0,0,0,.47-.5l.51-2.72a7.28,7.28,0,0,0,1.63-.94l2.49,1a.48.48,0,0,0,.58-.21l2-3.46a.48.48,0,0,0-.12-.62Zm-7.14,2.1a3.05,3.05,0,1,1,3.05-3.05A3.05,3.05,0,0,1,12,15Z"
                                fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">settings</span>
                </a>
                <ul aria-expanded="false">
                    <li><a href="{{ route('general-setting.index') }}">General-settings</a></li>
                    <li><a href="{{ route('roles-permissions.index') }}">Roles & Permissions</a></li>
                    <!-- <li><a href="assignments.php">Assignments</a></li> -->
                </ul>
            </li>
            <!-- setting managment -->

            <!-- Announcement managment -->
            <li class="sadebar-nested-li a-background">
                <a class="a-active" href="{{ route('notifications-and-Announcements.index') }}" aria-expanded="false">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M12,2A6,6,0,0,0,6,8V11.59L4.29,13.29A1,1,0,0,0,5,15H19a1,1,0,0,0,.71-1.71L18,11.59V8A6,6,0,0,0,12,2Zm0,20a2,2,0,0,0,2-2H10A2,2,0,0,0,12,22Z"
                                fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">Announcement</span>
                </a>

            </li>
            <!-- Announcement managment -->








        </ul>
        <div class="copyright">
            <p>
                LMS
                <span class="current-year">2025</span> All Rights Reserved
            </p>

        </div>
    </div>
</div>
