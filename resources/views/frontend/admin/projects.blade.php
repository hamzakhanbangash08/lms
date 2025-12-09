@extends('frontend.layouts.main_master')
@section('content')
<body>

    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
		<div>
			<img src="./images/pre.gif" alt="">
		</div>
    </div>
    <!--*******************
        Preloader end
    ********************-->

    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper" class="show">

		<!--**********************************
            Nav header start
        ***********************************-->

        <!--**********************************
            Nav header end
        ***********************************-->

		<!--**********************************
            Chat box start
        ***********************************-->
		<div class="chatbox">
			<div class="chatbox-close"></div>
			<div class="custom-tab-1">

				<ul class="nav nav-tabs">
					<li class="nav-item">
						<a class="nav-link" data-bs-toggle="tab" href="#notes">Notes</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" data-bs-toggle="tab" href="#alerts">Alerts</a>
					</li>
					<li class="nav-item">
						<a class="nav-link active" data-bs-toggle="tab" href="#chat">Chat</a>
					</li>
				</ul>
				<div class="tab-content">
					<div class="tab-pane fade active show" id="chat">
						<div class="card mb-sm-3 mb-md-0 contacts_card dz-chat-user-box">
							<div class="card-header chat-list-header text-center">
								<a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewbox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect fill="#000000" x="4" y="11" width="16" height="2" rx="1"></rect><rect fill="#000000" opacity="1.0" transform="translate(12.000000, 12.000000) rotate(-270.000000) translate(-12.000000, -12.000000) " x="4" y="11" width="16" height="2" rx="1"></rect></g></svg></a>
								<div>
									<h6 class="mb-1">Chat List</h6>
									<p class="mb-0">Show All</p>
								</div>
								<a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewbox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="0" width="24" height="24"></rect><circle fill="#000000" cx="5" cy="12" r="2"></circle><circle fill="#000000" cx="12" cy="12" r="2"></circle><circle fill="#000000" cx="19" cy="12" r="2"></circle></g></svg></a>
							</div>
							<div class="card-body contacts_body p-0 dz-scroll  " id="DZ_W_Contacts_Body">
								<ul class="contacts">
									<li class="name-first-letter">A</li>
									<li class="active dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="./images/avatar/1.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon"></span>
											</div>
											<div class="user_info">
												<span>Archie Parker</span>
												<p>Kalid is online</p>
											</div>
										</div>
									</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="./images/avatar/2.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Alfie Mason</span>
												<p>Taherah left 7 mins ago</p>
											</div>
										</div>
									</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="./images/avatar/3.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon"></span>
											</div>
											<div class="user_info">
												<span>AharlieKane</span>
												<p>Sami is online</p>
											</div>
										</div>
									</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="./images/avatar/4.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Athan Jacoby</span>
												<p>Nargis left 30 mins ago</p>
											</div>
										</div>
									</li>
									<li class="name-first-letter">B</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="./images/avatar/5.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Bashid Samim</span>
												<p>Rashid left 50 mins ago</p>
											</div>
										</div>
									</li>
									<li class="dz- -user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="./images/avatar/1.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon"></span>
											</div>
											<div class="user_info">
												<span>Breddie Ronan</span>
												<p>Kalid is online</p>
											</div>
										</div>
									</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="./images/avatar/2.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Ceorge Carson</span>
												<p>Taherah left 7 mins ago</p>
											</div>
										</div>
									</li>
									<li class="name-first-letter">D</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="./images/avatar/3.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon"></span>
											</div>
											<div class="user_info">
												<span>Darry Parker</span>
												<p>Sami is online</p>
											</div>
										</div>
									</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="./images/avatar/4.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Denry Hunter</span>
												<p>Nargis left 30 mins ago</p>
											</div>
										</div>
									</li>
									<li class="name-first-letter">J</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="./images/avatar/5.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Jack Ronan</span>
												<p>Rashid left 50 mins ago</p>
											</div>
										</div>
									</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="./images/avatar/1.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon"></span>
											</div>
											<div class="user_info">
												<span>Jacob Tucker</span>
												<p>Kalid is online</p>
											</div>
										</div>
									</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="./images/avatar/2.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>James Logan</span>
												<p>Taherah left 7 mins ago</p>
											</div>
										</div>
									</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="./images/avatar/3.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon"></span>
											</div>
											<div class="user_info">
												<span>Joshua Weston</span>
												<p>Sami is online</p>
											</div>
										</div>
									</li>
									<li class="name-first-letter">O</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="./images/avatar/4.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Oliver Acker</span>
												<p>Nargis left 30 mins ago</p>
											</div>
										</div>
									</li>
									<li class="dz-chat-user">
										<div class="d-flex bd-highlight">
											<div class="img_cont">
												<img src="./images/avatar/5.jpg" class="rounded-circle user_img" alt="">
												<span class="online_icon offline"></span>
											</div>
											<div class="user_info">
												<span>Oscar Weston</span>
												<p>Rashid left 50 mins ago</p>
											</div>
										</div>
									</li>
								</ul>
							</div>
						</div>
						<div class="card chat dz-chat-history-box d-none">
							<div class="card-header chat-list-header text-center">
								<a href="javascript:void(0);" class="dz-chat-history-back">
									<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewbox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><polygon points="0 0 24 0 24 24 0 24"></polygon><rect fill="#000000" opacity="0.3" transform="translate(15.000000, 12.000000) scale(-1, 1) rotate(-90.000000) translate(-15.000000, -12.000000) " x="14" y="7" width="2" height="10" rx="1"></rect><path d="M3.7071045,15.7071045 C3.3165802,16.0976288 2.68341522,16.0976288 2.29289093,15.7071045 C1.90236664,15.3165802 1.90236664,14.6834152 2.29289093,14.2928909 L8.29289093,8.29289093 C8.67146987,7.914312 9.28105631,7.90106637 9.67572234,8.26284357 L15.6757223,13.7628436 C16.0828413,14.136036 16.1103443,14.7686034 15.7371519,15.1757223 C15.3639594,15.5828413 14.7313921,15.6103443 14.3242731,15.2371519 L9.03007346,10.3841355 L3.7071045,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(9.000001, 11.999997) scale(-1, -1) rotate(90.000000) translate(-9.000001, -11.999997) "></path></g></svg>
								</a>
								<div>
									<h6 class="mb-1">Chat with Khelesh</h6>
									<p class="mb-0 text-success">Online</p>
								</div>
								<div class="dropdown">
									<a href="javascript:void(0);" data-bs-toggle="dropdown" aria-expanded="false"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewbox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="0" width="24" height="24"></rect><circle fill="#000000" cx="5" cy="12" r="2"></circle><circle fill="#000000" cx="12" cy="12" r="2"></circle><circle fill="#000000" cx="19" cy="12" r="2"></circle></g></svg></a>
									<ul class="dropdown-menu dropdown-menu-end">
										<li class="dropdown-item"><i class="fa fa-user-circle text-primary me-2"></i> View profile</li>
										<li class="dropdown-item"><i class="fa fa-users text-primary me-2"></i> Add to btn-close friends</li>
										<li class="dropdown-item"><i class="fa fa-plus text-primary me-2"></i> Add to group</li>
										<li class="dropdown-item"><i class="fa fa-ban text-primary me-2"></i> Block</li>
									</ul>
								</div>
							</div>
							<div class="card-body msg_card_body dz-scroll" id="DZ_W_Contacts_Body3">
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="./images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										Hi, how are you samim?
										<span class="msg_time">8:40 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-end mb-4">
									<div class="msg_cotainer_send">
										Hi Khalid i am good tnx how about you?
										<span class="msg_time_send">8:55 AM, Today</span>
									</div>
									<div class="img_cont_msg">
								<img src="./images/avatar/2.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="./images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										I am good too, thank you for your chat template
										<span class="msg_time">9:00 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-end mb-4">
									<div class="msg_cotainer_send">
										You are welcome
										<span class="msg_time_send">9:05 AM, Today</span>
									</div>
									<div class="img_cont_msg">
								<img src="./images/avatar/2.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="./images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										I am looking for your next templates
										<span class="msg_time">9:07 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-end mb-4">
									<div class="msg_cotainer_send">
										Ok, thank you have a good day
										<span class="msg_time_send">9:10 AM, Today</span>
									</div>
									<div class="img_cont_msg">
										<img src="./images/avatar/2.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="./images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										Bye, see you
										<span class="msg_time">9:12 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="./images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										Hi, how are you samim?
										<span class="msg_time">8:40 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-end mb-4">
									<div class="msg_cotainer_send">
										Hi Khalid i am good tnx how about you?
										<span class="msg_time_send">8:55 AM, Today</span>
									</div>
									<div class="img_cont_msg">
								<img src="./images/avatar/2.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="./images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										I am good too, thank you for your chat template
										<span class="msg_time">9:00 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-end mb-4">
									<div class="msg_cotainer_send">
										You are welcome
										<span class="msg_time_send">9:05 AM, Today</span>
									</div>
									<div class="img_cont_msg">
								<img src="./images/avatar/2.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="./images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										I am looking for your next templates
										<span class="msg_time">9:07 AM, Today</span>
									</div>
								</div>
								<div class="d-flex justify-content-end mb-4">
									<div class="msg_cotainer_send">
										Ok, thank you have a good day
										<span class="msg_time_send">9:10 AM, Today</span>
									</div>
									<div class="img_cont_msg">
										<img src="./images/avatar/2.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
								</div>
								<div class="d-flex justify-content-start mb-4">
									<div class="img_cont_msg">
										<img src="./images/avatar/1.jpg" class="rounded-circle user_img_msg" alt="">
									</div>
									<div class="msg_cotainer">
										Bye, see you
										<span class="msg_time">9:12 AM, Today</span>
									</div>
								</div>
							</div>
							<div class="card-footer type_msg">
								<div class="input-group">
									<textarea class="form-control" placeholder="Type your message..."></textarea>
									<div class="input-group-append">
										<button type="button" class="btn btn-primary"><i class="fa fa-location-arrow"></i></button>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="tab-pane fade" id="alerts">
						<div class="card mb-sm-3 mb-md-0 contacts_card">
							<div class="card-header chat-list-header text-center">
								<a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewbox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="0" width="24" height="24"></rect><circle fill="#000000" cx="5" cy="12" r="2"></circle><circle fill="#000000" cx="12" cy="12" r="2"></circle><circle fill="#000000" cx="19" cy="12" r="2"></circle></g></svg></a>
								<div>
									<h6 class="mb-1">Notications</h6>
									<p class="mb-0">Show All</p>
								</div>
								<a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewbox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="0" width="24" height="24"></rect><path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="1"></path><path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero"></path></g></svg></a>
							</div>
							<div class="card-body contacts_body p-0 dz-scroll" id="DZ_W_Contacts_Body1">
								<ul class="contacts">
									<li class="name-first-letter">SEVER STATUS</li>
									<li class="active">
										<div class="d-flex bd-highlight">
											<div class="img_cont primary">KK</div>
											<div class="user_info">
												<span>David Nester Birthday</span>
												<p class="text-primary">Today</p>
											</div>
										</div>
									</li>
									<li class="name-first-letter">SOCIAL</li>
									<li>
										<div class="d-flex bd-highlight">
											<div class="img_cont success">RU</div>
											<div class="user_info">
												<span>Perfection Simplified</span>
												<p>Jame Smith commented on your status</p>
											</div>
										</div>
									</li>
									<li class="name-first-letter">SEVER STATUS</li>
									<li>
										<div class="d-flex bd-highlight">
											<div class="img_cont primary">AU</div>
											<div class="user_info">
												<span>AharlieKane</span>
												<p>Sami is online</p>
											</div>
										</div>
									</li>
									<li>
										<div class="d-flex bd-highlight">
											<div class="img_cont info">MO</div>
											<div class="user_info">
												<span>Athan Jacoby</span>
												<p>Nargis left 30 mins ago</p>
											</div>
										</div>
									</li>
								</ul>
							</div>
							<div class="card-footer"></div>
						</div>
					</div>
					<div class="tab-pane fade" id="notes">
						<div class="card mb-sm-3 mb-md-0 note_card">
							<div class="card-header chat-list-header text-center">
								<a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewbox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect fill="#000000" x="4" y="11" width="16" height="2" rx="1"></rect><rect fill="#000000" opacity="1.0" transform="translate(12.000000, 12.000000) rotate(-270.000000) translate(-12.000000, -12.000000) " x="4" y="11" width="16" height="2" rx="1"></rect></g></svg></a>
								<div>
									<h6 class="mb-1">Notes</h6>
									<p class="mb-0">Add New Nots</p>
								</div>
								<a href="javascript:void(0);"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewbox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="0" width="24" height="24"></rect><path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="1"></path><path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero"></path></g></svg></a>
							</div>
							<div class="card-body contacts_body p-0 dz-scroll" id="DZ_W_Contacts_Body2">
								<ul class="contacts">
									<li class="active">
										<div class="d-flex bd-highlight">
											<div class="user_info">
												<span>New order placed..</span>
												<p>10 Aug 2020</p>
											</div>
											<div class="ms-auto">
												<a href="javascript:void(0);" class="btn btn-primary btn-xs sharp me-1"><i class="fas fa-pencil-alt"></i></a>
												<a href="javascript:void(0);" class="btn btn-danger btn-xs sharp"><i class="fa fa-trash"></i></a>
											</div>
										</div>
									</li>
									<li>
										<div class="d-flex bd-highlight">
											<div class="user_info">
												<span>Youtube, a video-sharing website..</span>
												<p>10 Aug 2020</p>
											</div>
											<div class="ms-auto">
												<a href="javascript:void(0);" class="btn btn-primary btn-xs sharp me-1"><i class="fas fa-pencil-alt"></i></a>
												<a href="javascript:void(0);" class="btn btn-danger btn-xs sharp"><i class="fa fa-trash"></i></a>
											</div>
										</div>
									</li>
									<li>
										<div class="d-flex bd-highlight">
											<div class="user_info">
												<span>john just buy your product..</span>
												<p>10 Aug 2020</p>
											</div>
											<div class="ms-auto">
												<a href="javascript:void(0);" class="btn btn-primary btn-xs sharp me-1"><i class="fas fa-pencil-alt"></i></a>
												<a href="javascript:void(0);" class="btn btn-danger btn-xs sharp"><i class="fa fa-trash"></i></a>
											</div>
										</div>
									</li>
									<li>
										<div class="d-flex bd-highlight">
											<div class="user_info">
												<span>Athan Jacoby</span>
												<p>10 Aug 2020</p>
											</div>
											<div class="ms-auto">
												<a href="javascript:void(0);" class="btn btn-primary btn-xs sharp me-1"><i class="fas fa-pencil-alt"></i></a>
												<a href="javascript:void(0);" class="btn btn-danger btn-xs sharp"><i class="fa fa-trash"></i></a>
											</div>
										</div>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!--**********************************
            Chat box End
        ***********************************-->

		<!--**********************************
            Header start
        ***********************************-->

		<!--**********************************
            Sidebar end
        ***********************************-->

		<!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body default-height">
			<div class="container-fluid">
				<div class="card profile-overview profile-overview-wide">
					<div class="card-body d-flex">
						<div class="clearfix">
							<div class="d-inline-block position-relative me-sm-4 me-3 mb-3 mb-lg-0">
								<img src="./images/avatar/pic7.jpg" alt="" class="rounded-4 profile-avatar">
								<span class="fa fa-circle border border-3 border-white text-success position-absolute bottom-0 end-0 rounded-circle"></span>
							</div>
						</div>
						<div class="clearfix d-xl-flex flex-grow-1">
							<div class="clearfix pe-md-5">
								<h3 class="fw-semibold mb-1">Atkinson <img src="./images/blue-tick.png" alt="Blue Tick"></h3>
								<ul class="d-flex flex-wrap fs-6 align-items-center">
									<li class="me-3 d-inline-flex align-items-center"><i class="las la-user me-1 fs-18"></i>Web Designer</li>
									<li class="me-3 d-inline-flex align-items-center"><i class="las la-map-marker me-1 fs-18"></i>420 City Path, AU 123-456</li>
									<li class="me-3 d-inline-flex align-items-center"><i class="las la-envelope me-1 fs-18"></i>info@gmail.com</li>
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
								<div class="clearfix mb-3 text-xl-end">
									<a href="javascript:void(0);" class="btn btn-light text-dark">Follow</a>
									<a href="javascript:void(0);" class="btn btn-primary ms-2">Offer a Deal</a>
								</div>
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
                                    <a href="coursesDetail.php" class="nav-link py-3 border-3 text-black">Courses</a>
                                </li>
                                <li class="nav-item ms-1" role="presentation">
                                    <a href="projects.php" class="nav-link py-3 border-3 text-black active ">Projects</a>
                                </li>
                                <li class="nav-item ms-1" role="presentation">
                                    <a href="campaigns.html" class="nav-link py-3 border-3 text-black">Achievement</a>
                                </li>
                                <li class="nav-item ms-1" role="presentation">
                                    <a href="documents.php" class="nav-link py-3 border-3 text-black ">Documents</a>
                                </li>
                                <li class="nav-item ms-1" role="presentation">
                                    <a href="followers.php" class="nav-link py-3 border-3 text-black">Departments</a>
                                </li>
                                <li class="nav-item ms-1" role="presentation">
                                    <a href="activity.php" class="nav-link py-3 border-3 text-black">Activity</a>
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
								<h5 class="mb-0">My Projects</h5>
								<div class="d-flex align-items-center">
									<a href="javascript:void(0)" class="btn btn-primary btn-sm ms-2">+ New Project</a>
								</div>
							</div>
						</div>
						<div class="col-xl-3 col-sm-6">
							<a href="projects-details.html" class="card">
								<div class="card-body">
									<div class="clearfix d-flex">
										<div class="avatar avatar-md style-1 rounded bg-light d-flex align-items-center justify-content-center me-3">
											<img src="./images/logo/figma.png" class="m-0" alt="">
										</div>
										<div class="clearfix">
											<h6 class="mb-0 fw-semibold">Figma Design</h6>
											<span class="text-muted fs-13">There are many variations</span>
										</div>
									</div>
									<p class="my-3">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
									<div class="clearfix">
										<p class="text-black mb-1 font-w500">Team</p>
										<div class="avatar-list avatar-list-stacked">
											<img src="./images/avatar/avatar8.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar6.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar4.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar2.jpg" class="avatar rounded-circle" alt="">
										</div>
									</div>
									<div class="mt-3">
										<div class="d-flex justify-content-between">
											<span class="fw-medium text-black">Project Complete</span>
											<span class="">60%</span>
										</div>
										<div class="progress mt-2">
											<div class="progress-bar bg-purple" style="width:60%; height:5px; border-radius:4px;" role="progressbar"></div>
										</div>
									</div>
								</div>
								<div class="card-footer d-flex justify-content-between flex-wrap">
									<div class="due-progress mb-0">
										<p class="mb-0 text-black">Due <span class="text-purple">: 2024-06-02</span></p>
									</div>
									<span class="badge badge-sm badge-primary light border-0">In Progress</span>
								</div>
							</a>
						</div>
						<div class="col-xl-3 col-sm-6">
							<a href="projects-details.html" class="card">
								<div class="card-body">
									<div class="clearfix d-flex">
										<div class="avatar avatar-md style-1 rounded bg-light d-flex align-items-center justify-content-center me-3">
											<img src="./images/logo/github.png" class="m-0" alt="">
										</div>
										<div class="clearfix">
											<h6 class="mb-0 fw-semibold">Github Repository</h6>
											<span class="text-muted fs-13">There are many variations</span>
										</div>
									</div>
									<p class="my-3">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
									<div>
										<p class="text-black mb-1 font-w500">Team</p>
										<div class="avatar-list avatar-list-stacked">
											<img src="./images/avatar/avatar1.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar3.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar5.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar7.jpg" class="avatar rounded-circle" alt="">
										</div>
									</div>
									<div class="mt-3">
										<div class="d-flex justify-content-between">
											<span class="fw-medium text-black">Project Complete</span>
											<span class="">69%</span>
										</div>
										<div class="progress mt-2">
											<div class="progress-bar bg-danger" style="width:69%; height:5px; border-radius:4px;" role="progressbar"></div>
										</div>
									</div>
								</div>
								<div class="card-footer d-flex justify-content-between flex-wrap">
									<div class="due-progress mb-0">
										<p class="mb-0 text-black">Due <span class="text-dabger">: 2024-06-02</span></p>
									</div>
									<span class="badge badge-sm badge-danger light border-0">Pending</span>
								</div>
							</a>
						</div>
						<div class="col-xl-3 col-sm-6">
							<a href="projects-details.html" class="card">
								<div class="card-body">
									<div class="clearfix d-flex">
										<div class="avatar avatar-md style-1 rounded bg-light d-flex align-items-center justify-content-center me-3">
											<img src="./images/logo/spotify.png" class="m-0" alt="">
										</div>
										<div class="clearfix">
											<h6 class="mb-0 fw-semibold">Music App</h6>
											<span class="text-muted fs-13">There are many variations</span>
										</div>
									</div>
									<p class="my-3">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
									<div>
										<p class="text-black mb-1 font-w500">Team</p>
										<div class="avatar-list avatar-list-stacked">
											<img src="./images/avatar/avatar8.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar6.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar4.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar2.jpg" class="avatar rounded-circle" alt="">
										</div>
									</div>
									<div class="mt-3">
										<div class="d-flex justify-content-between">
											<span class="fw-medium text-black">Project Complete</span>
											<span class="">75%</span>
										</div>
										<div class="progress mt-2">
											<div class="progress-bar bg-purple" style="width:75%; height:5px; border-radius:4px;" role="progressbar"></div>
										</div>
									</div>
								</div>
								<div class="card-footer d-flex justify-content-between flex-wrap">
									<div class="due-progress mb-0">
										<p class="mb-0 text-black">Due <span class="text-purple">: 2024-06-02</span></p>
									</div>
									<span class="badge badge-sm badge-success light border-0">Complete</span>
								</div>
							</a>
						</div>
						<div class="col-xl-3 col-sm-6">
							<a href="projects-details.html" class="card">
								<div class="card-body">
									<div class="clearfix d-flex">
										<div class="avatar avatar-md style-1 rounded bg-light d-flex align-items-center justify-content-center me-3">
											<img src="./images/logo/twitch.png" class="m-0" alt="">
										</div>
										<div class="clearfix">
											<h6 class="mb-0 fw-semibold">Banking System</h6>
											<span class="text-muted fs-13">There are many variations</span>
										</div>
									</div>
									<p class="my-3">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
									<div>
										<p class="text-black mb-1 font-w500">Team</p>
										<div class="avatar-list avatar-list-stacked">
											<img src="./images/avatar/avatar1.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar3.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar5.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar7.jpg" class="avatar rounded-circle" alt="">
										</div>
									</div>
									<div class="mt-3">
										<div class="d-flex justify-content-between">
											<span class="fw-medium text-black">Project Complete</span>
											<span class="">92%</span>
										</div>
										<div class="progress mt-2">
											<div class="progress-bar bg-danger" style="width:92%; height:5px; border-radius:4px;" role="progressbar"></div>
										</div>
									</div>
								</div>
								<div class="card-footer d-flex justify-content-between flex-wrap">
									<div class="due-progress mb-0">
										<p class="mb-0 text-black">Due <span class="text-dabger">: 2024-06-02</span></p>
									</div>
									<span class="badge badge-sm badge-warning light border-0">Testing</span>
								</div>
							</a>
						</div>
						<div class="col-xl-3 col-sm-6">
							<a href="projects-details.html" class="card">
								<div class="card-body">
									<div class="clearfix d-flex">
										<div class="avatar avatar-md style-1 rounded bg-light d-flex align-items-center justify-content-center me-3">
											<img src="./images/logo/dropbox.png" class="m-0" alt="">
										</div>
										<div class="clearfix">
											<h6 class="mb-0 fw-semibold">Cloud Store</h6>
											<span class="text-muted fs-13">There are many variations</span>
										</div>
									</div>
									<p class="my-3">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
									<div>
										<p class="text-black mb-1 font-w500">Team</p>
										<div class="avatar-list avatar-list-stacked">
											<img src="./images/avatar/avatar8.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar6.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar4.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar2.jpg" class="avatar rounded-circle" alt="">
										</div>
									</div>
									<div class="mt-3">
										<div class="d-flex justify-content-between">
											<span class="fw-medium text-black">Project Complete</span>
											<span class="">68%</span>
										</div>
										<div class="progress mt-2">
											<div class="progress-bar bg-danger" style="width:68%; height:5px; border-radius:4px;" role="progressbar"></div>
										</div>
									</div>
								</div>
								<div class="card-footer d-flex justify-content-between flex-wrap">
									<div class="due-progress mb-0">
										<p class="mb-0 text-black">Due <span class="text-dabger">: 2024-06-02</span></p>
									</div>
									<span class="badge badge-sm badge-danger light border-0">Pending</span>
								</div>
							</a>
						</div>
						<div class="col-xl-3 col-sm-6">
							<a href="projects-details.html" class="card">
								<div class="card-body">
									<div class="clearfix d-flex">
										<div class="avatar avatar-md style-1 rounded bg-light d-flex align-items-center justify-content-center me-3">
											<img src="./images/logo/html.png" class="m-0" alt="">
										</div>
										<div class="clearfix">
											<h6 class="mb-0 fw-semibold">HTML Design</h6>
											<span class="text-muted fs-13">There are many variations</span>
										</div>
									</div>
									<p class="my-3">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
									<div>
										<p class="text-black mb-1 font-w500">Team</p>
										<div class="avatar-list avatar-list-stacked">
											<img src="./images/avatar/avatar1.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar3.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar5.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar7.jpg" class="avatar rounded-circle" alt="">
										</div>
									</div>
									<div class="mt-3">
										<div class="d-flex justify-content-between">
											<span class="fw-medium text-black">Project Complete</span>
											<span class="">68%</span>
										</div>
										<div class="progress mt-2">
											<div class="progress-bar bg-danger" style="width:68%; height:5px; border-radius:4px;" role="progressbar"></div>
										</div>
									</div>
								</div>
								<div class="card-footer d-flex justify-content-between flex-wrap">
									<div class="due-progress mb-0">
										<p class="mb-0 text-black">Due <span class="text-dabger">: 2024-06-02</span></p>
									</div>
									<span class="badge badge-sm badge-success light border-0">Complete</span>
								</div>
							</a>
						</div>
						<div class="col-xl-3 col-sm-6">
							<a href="projects-details.html" class="card">
								<div class="card-body">
									<div class="clearfix d-flex">
										<div class="avatar avatar-md style-1 rounded bg-light d-flex align-items-center justify-content-center me-3">
											<img src="./images/logo/amazon.png" class="m-0" alt="">
										</div>
										<div class="clearfix">
											<h6 class="mb-0 fw-semibold">eCommerce Theme</h6>
											<span class="text-muted fs-13">There are many variations</span>
										</div>
									</div>
									<p class="my-3">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
									<div>
										<p class="text-black mb-1 font-w500">Team</p>
										<div class="avatar-list avatar-list-stacked">
											<img src="./images/avatar/avatar8.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar6.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar4.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar2.jpg" class="avatar rounded-circle" alt="">
										</div>
									</div>
									<div class="mt-3">
										<div class="d-flex justify-content-between">
											<span class="fw-medium text-black">Project Complete</span>
											<span class="">86%</span>
										</div>
										<div class="progress mt-2">
											<div class="progress-bar bg-purple" style="width:86%; height:5px; border-radius:4px;" role="progressbar"></div>
										</div>
									</div>
								</div>
								<div class="card-footer d-flex justify-content-between flex-wrap">
									<div class="due-progress mb-0">
										<p class="mb-0 text-black">Due <span class="text-purple">: 2024-06-02</span></p>
									</div>
									<span class="badge badge-sm badge-warning light border-0">Testing</span>
								</div>
							</a>
						</div>
						<div class="col-xl-3 col-sm-6">
							<a href="projects-details.html" class="card">
								<div class="card-body">
									<div class="clearfix d-flex">
										<div class="avatar avatar-md style-1 rounded bg-light d-flex align-items-center justify-content-center me-3">
											<img src="./images/logo/slack.png" class="m-0" alt="">
										</div>
										<div class="clearfix">
											<h6 class="mb-0 fw-semibold">Music App</h6>
											<span class="text-muted fs-13">There are many variations</span>
										</div>
									</div>
									<p class="my-3">Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
									<div>
										<p class="text-black mb-1 font-w500">Team</p>
										<div class="avatar-list avatar-list-stacked">
											<img src="./images/avatar/avatar1.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar3.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar5.jpg" class="avatar rounded-circle" alt="">
											<img src="./images/avatar/avatar7.jpg" class="avatar rounded-circle" alt="">
										</div>
									</div>
									<div class="mt-3">
										<div class="d-flex justify-content-between">
											<span class="fw-medium text-black">Project Complete</span>
											<span class="">65%</span>
										</div>
										<div class="progress mt-2">
											<div class="progress-bar bg-danger" style="width:65%; height:5px; border-radius:4px;" role="progressbar"></div>
										</div>
									</div>
								</div>
								<div class="card-footer d-flex justify-content-between flex-wrap">
									<div class="due-progress mb-0">
										<p class="mb-0 text-black">Due <span class="text-dabger">: 2024-06-02</span></p>
									</div>
									<span class="badge badge-sm badge-success light border-0">Complete</span>
								</div>
							</a>
						</div>
					</div>
				</div>

			</div>

		</div>

		<!--**********************************
            Footer start

            Footer end
        ***********************************-->

	</div>
    <!--**********************************
        Main wrapper end
    ***********************************-->

<!--**********************************
	Scripts
***********************************-->
<!-- Required vendors -->
@endsection
