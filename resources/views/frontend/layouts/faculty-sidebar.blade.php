<div class="deznav">
    <div class="deznav-scroll">
        <ul class="metismenu mt-2" id="menu">
            <li class="menu-title">Main Menu</li>
            <li class='a-background'>
                <a href="{{route('faculty-dashboard')}}" class="a-active" aria-expanded="false">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z" fill="#90959F">
                            </path>
                        </svg>
                    </div>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <!-- Lectures -->
            <li class="a-background">
                <a href="{{route('faculty-lecture')}}" class="a-active" aria-expanded="false">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 6h16v2H4V6zm0 5h16v2H4v-2zm0 5h10v2H4v-2z" fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">Lectures</span>
                </a>
            </li>
            <!-- Assignments -->
            <li class="a-background">
                <a href="{{route('faculty-assignments')}}" class="a-active" aria-expanded="false">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 14H6v-2h6v2zm5-4H6v-2h11v2zm0-4H6V7h11v2z"
                                fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">Assignments</span>
                </a>
            </li>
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
                        <a href="{{ route('faculty-manage-courses') }}">Courses</a>
                    </li>
                    <li><a href="{{ route('faculty-online-classes') }}">Online Classes</a></li>
                </ul>
            </li>
            <!-- Class management end -->
            <li class='a-background'>
                <a href="faculty-schedule" class="a-active" aria-expanded="false">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M7 2v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2h-2V2h-2v2H9V2H7zm12 6v12H5V8h14zm-9 3h2v2h-2v-2zm0 4h2v2h-2v-2zm4-4h2v2h-2v-2zm0 4h2v2h-2v-2z"
                                fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">My Schedule</span>
                </a>
            </li>
            <!-- Forum Discusion -->
            <!-- forum discussion -->
            <li class="sadebar-nested-li a-background">
                <a href="{{ route('faculty-forum') }}" class="a-active">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <!-- Chat bubble icon -->
                            <path d="M4 4h16c1.1 0 2 .9 2 2v10c0 1.1-.9 2-2 2H6l-4 4V6c0-1.1.9-2 2-2z" fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">Forum Discussion</span>
                </a>
            </li>

            <!-- end forum Discusion  -->
            <li class="menu-title">Attendance</li>
            <!-- Student Attendance -->
            <li class="sadebar-nested-li a-background">
                <a class="a-active" href="{{ route('faculty-student-attendane') }}" aria-expanded="false">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V9h14v11zm-3.5-8.5-4.5 4.5-2.5-2.5 1.4-1.4 1.1 1.1 3.1-3.1 1.4 1.4z"
                                fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">Mark Attendance</span>
                </a>
            </li>
            <!-- Staff Attendance -->
            <!-- <li class="sadebar-nested-li a-background">
            <a class="a-active" href="my-attendance.php">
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
               <span class="nav-text">My Attendance</span>
            </a>
         </li> -->
            <!-- Attendence managment -->
            <li class="menu-title">Grading & Report</li>
            <!-- Result managment -->
            <li class="sadebar-nested-li a-background">
                <a class="a-active" href="{{ route('faculty-result-management') }}" aria-expanded="false">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 3H6V21H4V3ZM10 10H12V21H10V10ZM16 6H18V21H16V6Z" fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">Result Management</span>
                </a>
            </li>
            <!-- Result managment -->
            <!-- Result reports -->
            <li class="sadebar-nested-li a-background">
                <a class="a-active" href="{{ route('faculty-result-reports') }}" aria-expanded="false">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 3H6V21H4V3ZM10 10H12V21H10V10ZM16 6H18V21H16V6Z" fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">Result Reports</span>
                </a>
            </li>
            <!-- Result reports -->
            <!-- Attendance Report -->
            <li class="sadebar-nested-li a-background">
                <a href="{{ route('faculty-attendance-report') }}" aria-expanded="false">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 4H20V6H4V4ZM4 10H20V12H4V10ZM4 16H14V18H4V16Z" fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">Attendance Reports</span>
                </a>
            </li>
            <!-- Attendance Report -->
            <li class="menu-title">Announcements</li>
            <!-- setting managment -->
            <!-- <li class="sadebar-nested-li a-background">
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
                        d="M19.14,12.94a7.11,7.11,0,0,0,.05-.94,7.11,7.11,0,0,0-.05-.94l2.11-1.65a.48.48,0,0,0,.12-.62l-2-3.46a.48.48,0,0,0-.58-.21l-2.49,1a7.28,7.28,0,0,0-1.63-.94L14,2.5a.47.47,0,0,0-.47-.5H10.47A.47.47,0,0,0,10,2.5L9.49,5.22a7.28,7.28,0,0,0-1.63.94l-2.49-1a.48.48,0,0,0-.58.21l-2,3.46a.48.48,0,0,0,.12.62L4.86,11.06a7.11,7.11,0,0,0,0,1.88L2.75,14.59a.48.48,0,0,0-.12.62l2,3.46a.48.48,0,0,0,.58.21l2.49-1a7.28,7.28,0,0,0,1.63.94L10,21.5a.47.47,0,0,0,.47.5h3.06a.47.47,0,0,0,.47-.5l.51-2.72a7.28,7.28,0,0,0,1.63-.94l2.49,1a.48.48,0,0,0,.58-.21l2-3.46a.48.48,0,0,0-.12-.62Zm-7.14,2.1a3.05,3.05,0,1,1,3.05-3.05A3.05,3.05,0,0,1,12,15Z"
                        fill="#90959F"
                        />
                  </svg>
               </div>
               <span class="nav-text">settings</span>
            </a>
            </li> -->
            <!-- setting managment -->
            <!-- Announcement managment -->
            <li class="sadebar-nested-li a-background">
                <a class="a-active" href="{{ route('faculty-announcements') }}" aria-expanded="false">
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
