<div class="deznav">
    <div class="deznav-scroll">
        <ul class="metismenu mt-2" id="menu">
            <li class="menu-title">Main Menu</li>
            <li class='a-background'>
                <a href="{{ route('student.show') }}" class="a-active" href="javascript:void(0);" aria-expanded="false">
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

            <!-- <li class="menu-title">Attendance</li> -->

            <!-- Lecture-->
            <li class="sadebar-nested-li a-background">
                <a class="a-active" href="{{ route('lecture.show') }}">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M18 2H6c-1.1 0-2 .9-2 2v16c0 1.1.9 2 2 2h12v-2H6V4h12v16h2V4c0-1.1-.9-2-2-2zm-7 5H8v2h3V7zm0 4H8v2h3v-2zm0 4H8v2h3v-2zm7-8h-5v2h5V7zm0 4h-5v2h5v-2zm0 4h-5v2h5v-2z"
                                fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">Lectures</span>
                </a>
            </li>

            <!-- Assignment -->
            <li class="sadebar-nested-li a-background">
                <a class="a-active" href="{{ route('assignment.show') }}">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M14 2H6c-1.1 0-2 .9-2 2v16c0
                            1.1.9 2 2 2h12c1.1 0 2-.9
                            2-2V8l-6-6zm0 2.5L18.5 9H14V4.5zM8
                            12h8v2H8v-2zm0 4h8v2H8v-2z" fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">Assignment</span>
                </a>
            </li>



            <!-- <li class="menu-title">Grading & Report</li> -->


            <!-- Result managment -->
            <li class="sadebar-nested-li a-background">
                <a class="a-active" href="{{ route('course.show') }}" aria-expanded="false">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M4 6V4c0-1.1.9-2 2-2h12c1.1 0 2 .9 2 2v2H4zm0 2h16v10c0 1.1-.9 2-2 2H6c-1.1 0-2-.9-2-2V8zm4 3v2h8v-2H8z"
                                fill="#90959F" />
                        </svg>
                    </div>

                    <span class="nav-text">Courses</span>
                </a>
            </li>


            <!-- Schedule -->
            <li class="sadebar-nested-li a-background">
                <a class="a-active" href="{{ route('schedule.show') }}">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.1 0-2 .9-2
                        2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9
                        2-2V6c0-1.1-.9-2-2-2zm0
                        16H5V9h14v11zm0-13H5V6h14v1z" fill="#90959F" />
                        </svg>
                    </div>

                    <span class="nav-text">Schedule</span>
                </a>
            </li>

            <!-- forum discussion -->
            <li class="sadebar-nested-li a-background">
                <a href="{{ route('discussion.show') }}" class="a-active">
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



            <!-- My attendance -->
            <li class="sadebar-nested-li a-background">
                <a class="a-active" href="{{ route('attendence.show') }}" aria-expanded="false">
                    <div class="menu-icon">
                        <!-- Receipt / Voucher icon -->
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-9 14l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"
                                fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">My attendance</span>
                </a>
            </li>
            <!-- Reports -->
            <li class="sadebar-nested-li a-background">
                <a class="a-active" href="{{ route('report.show') }}">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.1 0-2 .9-2
                        2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9
                        2-2V6c0-1.1-.9-2-2-2zm0
                        16H5V9h14v11zm0-13H5V6h14v1z" fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">Reports</span>
                </a>
            </li>


            <!-- Accounts -->
            <!-- <li class="sadebar-nested-li a-background">
                <a class="a-active" href="account.php" aria-expanded="false">
                  <div class="menu-icon">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                      xmlns="http://www.w3.org/2000/svg">
                      <path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z" fill="#90959F"/>
                    </svg>
                  </div>
                  <span class="nav-text">Accounts</span>
                </a>
              </li> -->

            <!-- Results -->
            <li class="sadebar-nested-li a-background">
                <a class="a-active" href="{{ route('result.show') }}" aria-expanded="false">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 15l-5-5 1.41-1.41L11 14.17l7.59-7.59L20 8l-9 9z"
                                fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">Results</span>
                </a>
            </li>
            <!-- Announcements -->
            <li class="sadebar-nested-li a-background">
                <a class="a-active" href="{{ route('announcement.show') }}" aria-expanded="false">
                    <div class="menu-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 4H20V6H4V4ZM4 10H16V12H4V10ZM4 16H12V18H4V16Z" fill="#90959F" />
                        </svg>
                    </div>
                    <span class="nav-text">Announcements</span>
                </a>
            </li>
        </ul>
        <div class="copyright">
            <p>
                LMS
                <span class="current-year">2025</span> All Rights Reserved
            </p>

        </div>
    </div>
</div>
