@extends('frontend.layouts.main_master')
@section('content')
<div class="content-body">
   <div class="container-fluid py-4">

      <!-- Page Header -->
      <div class="row mb-4">
         <div class="col-12">
            <h2 class="mb-2">Forum Management</h2>
            <p class="text-muted">Configure permissions and moderate flagged content</p>
         </div>
      </div>

        <!-- Statistics Cards -->
      <div class="row mb-4">
         <div class="col-xl-3 col-md-6 mb-3">
            <div class="card  h-100 py-2">
               <div class="card-body">
                  <div class="row no-gutters align-items-center">
                     <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Flagged Posts</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">12</div>
                     </div>
                     <div class="col-auto">
                        <i class="fas fa-flag fa-2x text-gray-300"></i>
                     </div>
                  </div>
               </div>
            </div>
         </div>

         <div class="col-xl-3 col-md-6 mb-3">
            <div class="card  h-100 py-2">
               <div class="card-body">
                  <div class="row no-gutters align-items-center">
                     <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending Review</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">8</div>
                     </div>
                     <div class="col-auto">
                        <i class="fas fa-clock fa-2x text-gray-300"></i>
                     </div>
                  </div>
               </div>
            </div>
         </div>

         <div class="col-xl-3 col-md-6 mb-3">
            <div class="card  h-100 py-2">
               <div class="card-body">
                  <div class="row no-gutters align-items-center">
                     <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Active Users</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">247</div>
                     </div>
                     <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                     </div>
                  </div>
               </div>
            </div>
         </div>

         <div class="col-xl-3 col-md-6 mb-3">
            <div class="card  h-100 py-2">
               <div class="card-body">
                  <div class="row no-gutters align-items-center">
                     <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Posts</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">1,842</div>
                     </div>
                     <div class="col-auto">
                        <i class="fas fa-comments fa-2x text-gray-300"></i>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>

      <!-- Tabs Navigation -->
      <ul class="nav nav-tabs" id="forumTab" role="tablist">
         <li class="nav-item">
            <a class="nav-link active" id="discussion-Topics-tab" data-toggle="tab" href="#discussion-Topics" role="tab">
               <i class="fas fa-user-shield me-1"></i> Discussion Topics
            </a>
         </li>
         <li class="nav-item">
            <a class="nav-link" id="permissions-tab" data-toggle="tab" href="#permissions" role="tab">
               <i class="fas fa-user-shield me-1"></i> Permissions
            </a>
         </li>
         <li class="nav-item">
            <a class="nav-link" id="flagged-tab" data-toggle="tab" href="#flagged" role="tab">
               <i class="fas fa-flag me-2"></i> Flagged Content
            </a>
         </li>
         <li class="nav-item">
            <a class="nav-link" id="settings-tab" data-toggle="tab" href="#settings" role="tab">
               <i class="fas fa-cog me-2"></i> Forum Settings
            </a>
         </li>
      </ul>

      <!-- Tab Content -->
      <div class="tab-content" id="forumTabContent">
         <!--  Discussion Topics Tab -->
         <div class="tab-pane fade show active" id="discussion-Topics" role="tabpanel">
            <div class="card shadow mb-4">
               <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">Discussion Topics</h6>
               </div>
               <div class="table-responsive">
                  <table class="table table-hover mb-0">
                     <thead class="bg-light">
                        <tr>
                           <th style="width: 50%">Topic</th>
                           <th style="width: 15%" class="text-center">Category</th>
                           <th style="width: 10%" class="text-center">Replies</th>
                           <th style="width: 10%" class="text-center">Views</th>
                           <th style="width: 15%" class="text-center">Last Activity</th>
                        </tr>
                     </thead>
                     <tbody>
                        <!-- Topic 1 - Pinned -->
                        <tr class="bg-light-warning">
                           <td>
                              <div class="d-flex align-items-start">
                                 <i class="fas fa-thumbtack text-warning me-2 mt-1"></i>
                                 <div>
                                    <a href="topic-detail.php?id=1" class="font-weight-bold text-dark">
                                       Welcome to the Discussion Forum - Guidelines and Rules
                                    </a>
                                    <br>
                                    <small class="text-muted">
                                       <i class="fas fa-user-circle me-2"></i> Dr. Smith (Faculty) •
                                       <i class="far fa-clock me-2"></i> Posted 2 days ago
                                    </small>
                                 </div>
                              </div>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-info me-2">Announcements</span>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-pill badge-primary me-2">45</span>
                           </td>
                           <td class="text-center">892</td>
                           <td class="text-center">
                              <small>2 hours ago</small><br>
                              <small class="text-muted">by John Doe</small>
                           </td>
                        </tr>

                        <!-- Topic 2 - Hot Discussion -->
                        <tr>
                           <td>
                              <div class="d-flex align-items-start">
                                 <i class="fas fa-fire text-danger me-2 mt-1"></i>
                                 <div>
                                    <a href="topic-detail.php?id=2" class="font-weight-bold text-dark">
                                       Understanding Machine Learning Algorithms
                                    </a>
                                    <br>
                                    <small class="text-muted">
                                       <i class="fas fa-user-circle me-2"></i> Sarah Johnson •
                                       <i class="far fa-clock me-2"></i> Posted 5 hours ago •
                                       <i class="fas fa-heart text-danger me-1"></i> 34 Likes
                                    </small>
                                 </div>
                              </div>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-success">Academic</span>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-pill badge-primary">28</span>
                           </td>
                           <td class="text-center">456</td>
                           <td class="text-center">
                              <small>15 min ago</small><br>
                              <small class="text-muted">by Mike Chen</small>
                           </td>
                        </tr>

                        <!-- Topic 3 -->
                        <tr>
                           <td>
                              <div class="d-flex align-items-start">
                                 <div>
                                    <a href="topic-detail.php?id=3" class="font-weight-bold text-dark">
                                       Need Help: Database Connection Issues in Final Project
                                    </a>
                                    <br>
                                    <small class="text-muted">
                                       <i class="fas fa-user-circle me-2"></i> Alex Rodriguez •
                                       <i class="far fa-clock me-2"></i> Posted 1 day ago
                                    </small>
                                 </div>
                              </div>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-warning">Technical Support</span>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-pill badge-primary">12</span>
                           </td>
                           <td class="text-center">234</td>
                           <td class="text-center">
                              <small>3 hours ago</small><br>
                              <small class="text-muted">by Dr. Lee</small>
                           </td>
                        </tr>

                        <!-- Topic 4 -->
                        <tr>
                           <td>
                              <div class="d-flex align-items-start">
                                 <div>
                                    <a href="topic-detail.php?id=4" class="font-weight-bold text-dark">
                                       Group Project Discussion - Team Formation
                                    </a>
                                    <br>
                                    <small class="text-muted">
                                       <i class="fas fa-user-circle me-2"></i> Prof. Anderson (Faculty) •
                                       <i class="far fa-clock me-2"></i> Posted 3 days ago
                                    </small>
                                 </div>
                              </div>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-primary">Projects</span>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-pill badge-primary">67</span>
                           </td>
                           <td class="text-center">1,203</td>
                           <td class="text-center">
                              <small>1 hour ago</small><br>
                              <small class="text-muted">by Emma Wilson</small>
                           </td>
                        </tr>

                        <!-- Topic 5 - Unanswered -->
                        <tr>
                           <td>
                              <div class="d-flex align-items-start">
                                 <i class="fas fa-question-circle text-secondary me-2 mt-1"></i>
                                 <div>
                                    <a href="topic-detail.php?id=5" class="font-weight-bold text-dark">
                                       Best Practices for RESTful API Design?
                                    </a>
                                    <br>
                                    <small class="text-muted">
                                       <i class="fas fa-user-circle me-2"></i> David Kim •
                                       <i class="far fa-clock me-2"></i> Posted 6 hours ago
                                    </small>
                                 </div>
                              </div>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-secondary">General</span>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-pill badge-secondary">0</span>
                           </td>
                           <td class="text-center">89</td>
                           <td class="text-center">
                              <small class="text-muted">No replies yet</small>
                           </td>
                        </tr>

                        <!-- Topic 6 -->
                        <tr>
                           <td>
                              <div class="d-flex align-items-start">
                                 <div>
                                    <a href="topic-detail.php?id=6" class="font-weight-bold text-dark">
                                       Tips for Effective Code Review Process
                                    </a>
                                    <br>
                                    <small class="text-muted">
                                       <i class="fas fa-user-circle me-2"></i> Lisa Taylor •
                                       <i class="far fa-clock me-2"></i> Posted 2 days ago
                                    </small>
                                 </div>
                              </div>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-secondary">General</span>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-pill badge-primary">18</span>
                           </td>
                           <td class="text-center">345</td>
                           <td class="text-center">
                              <small>5 hours ago</small><br>
                              <small class="text-muted">by Chris Brown</small>
                           </td>
                        </tr>

                        <!-- Topic 7 -->
                        <tr>
                           <td>
                              <div class="d-flex align-items-start">
                                 <div>
                                    <a href="topic-detail.php?id=7" class="font-weight-bold text-dark">
                                       Midterm Exam Preparation Resources
                                    </a>
                                    <br>
                                    <small class="text-muted">
                                       <i class="fas fa-user-circle me-2"></i> Dr. Martinez (Faculty) •
                                       <i class="far fa-clock"></i> Posted 4 days ago
                                    </small>
                                 </div>
                              </div>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-success">Academic</span>
                           </td>
                           <td class="text-center">
                              <span class="badge badge-pill badge-primary">52</span>
                           </td>
                           <td class="text-center">987</td>
                           <td class="text-center">
                              <small>Yesterday</small><br>
                              <small class="text-muted">by Rachel Green</small>
                           </td>
                        </tr>

                     </tbody>
                  </table>
               </div>
            </div>
         </div>
         <!-- Permissions Tab -->
         <div class="tab-pane fade " id="permissions" role="tabpanel">
            <div class="card shadow mb-4">
               <div class="card-header py-3 d-flex justify-content-between align-items-center">
                  <h6 class="m-0 font-weight-bold text-primary">User Role Permissions</h6>
                  <button class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addRoleModal">
                     <i class="fas fa-plus mr-1"></i> Add Role
                  </button>
               </div>
                <div class="card-body px-0">
                    <div class="table-responsive active-projects user-tbl dt-filtertable-responsive">
                        <table class="table ">
                            <thead>
                            <tr>
                                <th>Role</th>
                                <th>Create Post</th>
                                <th>Edit Post</th>
                                <th>Delete Post</th>
                                <th>Comment</th>
                                <th>Moderate</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td><span class="badge badge-danger">Admin</span></td>
                                <td><input type="checkbox" class="form-check-input" checked disabled></td>
                                <td><input type="checkbox" class="form-check-input" checked disabled></td>
                                <td><input type="checkbox" class="form-check-input" checked disabled></td>
                                <td><input type="checkbox" class="form-check-input" checked disabled></td>
                                <td><input type="checkbox" class="form-check-input" checked disabled></td>
                                <td>
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editPermissionModal">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="badge badge-warning">Moderator</span></td>
                                <td><input type="checkbox" class="form-check-input" checked></td>
                                <td><input type="checkbox" class="form-check-input" checked></td>
                                <td><input type="checkbox" class="form-check-input" checked></td>
                                <td><input type="checkbox" class="form-check-input" checked></td>
                                <td><input type="checkbox" class="form-check-input" checked></td>
                                <td>
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editPermissionModal">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="badge badge-success">Member</span></td>
                                <td><input type="checkbox" class="form-check-input" checked></td>
                                <td><input type="checkbox" class="form-check-input" checked></td>
                                <td><input type="checkbox" class="form-check-input"></td>
                                <td><input type="checkbox" class="form-check-input" checked></td>
                                <td><input type="checkbox" class="form-check-input"></td>
                                <td>
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editPermissionModal">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="badge badge-secondary">Guest</span></td>
                                <td><input type="checkbox" class="form-check-input"></td>
                                <td><input type="checkbox" class="form-check-input"></td>
                                <td><input type="checkbox" class="form-check-input"></td>
                                <td><input type="checkbox" class="form-check-input"></td>
                                <td><input type="checkbox" class="form-check-input"></td>
                                <td>
                                    <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editPermissionModal">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
         </div>

         <!-- Flagged Content Tab -->
         <div class="tab-pane fade" id="flagged" role="tabpanel">
            <div class="card shadow mb-4">
               <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">Flagged Posts & Comments</h6>
               </div>
               <div class="card-body">
                  <!-- Filters -->
                  <div class="row mb-3">
                     <div class="col-md-4">
                        <select class="form-control form-control-sm">
                           <option>All Types</option>
                           <option>Spam</option>
                           <option>Inappropriate</option>
                           <option>Harassment</option>
                           <option>Other</option>
                        </select>
                     </div>
                     <div class="col-md-4">
                        <select class="form-control form-control-sm">
                           <option>All Status</option>
                           <option>Pending</option>
                           <option>Reviewed</option>
                           <option>Resolved</option>
                        </select>
                     </div>
                     <div class="col-md-4">
                        <input type="text" class="form-control form-control-sm" placeholder="Search...">
                     </div>
                  </div>

                  <!-- Flagged Items -->
                  <div class="list-group">
                     <!-- Item 1 -->
                     <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                           <h6 class="mb-1">Post: "Check out this amazing offer!"</h6>
                           <small class="text-danger">3 flags</small>
                        </div>
                        <p class="mb-1 text-muted small">Flagged as: Spam | By: JohnDoe123</p>
                        <p class="mb-2">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspicious link included...</p>
                        <small class="text-muted">Posted: 2 hours ago</small>
                        <div class="mt-2">
                           <span class="badge badge-warning">Pending Review</span>
                           <div class="btn-group float-right" role="group">
                              <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#viewDetailModal">
                                 <i class="fas fa-eye"></i> View
                              </button>
                              <button class="btn btn-sm btn-primary">
                                 <i class="fas fa-check"></i> Approve
                              </button>
                              <button class="btn btn-sm btn-danger">
                                 <i class="fas fa-trash"></i> Remove
                              </button>
                              <button class="btn btn-sm btn-warning">
                                 <i class="fas fa-ban"></i> Ban User
                              </button>
                           </div>
                        </div>
                     </div>

                     <!-- Item 2 -->
                     <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                           <h6 class="mb-1">Comment: "This is completely inappropriate..."</h6>
                           <small class="text-danger">5 flags</small>
                        </div>
                        <p class="mb-1 text-muted small">Flagged as: Harassment | By: User456</p>
                        <p class="mb-2">Contains offensive language and personal attacks against another user...</p>
                        <small class="text-muted">Posted: 5 hours ago</small>
                        <div class="mt-2">
                           <span class="badge badge-warning">Pending Review</span>
                           <div class="btn-group float-right" role="group">
                              <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#viewDetailModal">
                                 <i class="fas fa-eye"></i> View
                              </button>
                              <button class="btn btn-sm btn-primary">
                                 <i class="fas fa-check"></i> Approve
                              </button>
                              <button class="btn btn-sm btn-danger">
                                 <i class="fas fa-trash"></i> Remove
                              </button>
                              <button class="btn btn-sm btn-warning">
                                 <i class="fas fa-ban"></i> Ban User
                              </button>
                           </div>
                        </div>
                     </div>

                     <!-- Item 3 -->
                     <div class="list-group-item">
                        <div class="d-flex w-100 justify-content-between">
                           <h6 class="mb-1">Post: "Promoting external services"</h6>
                           <small class="text-danger">2 flags</small>
                        </div>
                        <p class="mb-1 text-muted small">Flagged as: Inappropriate | By: ModeratorX</p>
                        <p class="mb-2">Attempting to promote commercial services without permission...</p>
                        <small class="text-muted">Posted: 1 day ago</small>
                        <div class="mt-2">
                           <span class="badge badge-success">Resolved</span>
                           <div class="btn-group float-right" role="group">
                              <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#viewDetailModal">
                                 <i class="fas fa-eye"></i> View
                              </button>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>

         <!-- Forum Settings Tab -->
         <div class="tab-pane fade" id="settings" role="tabpanel">
            <div class="card shadow mb-4">
               <div class="card-header py-3">
                  <h6 class="m-0 font-weight-bold text-primary">General Forum Settings</h6>
               </div>
               <div class="card-body">
                  <form>
                     <div class="form-group">
                        <label class="font-weight-bold">Auto-Moderation</label>
                        <div class="custom-control custom-switch">
                           <input type="checkbox" class="form-check-input me-3" id="autoMod" checked>
                           <label class="custom-control-label" for="autoMod">Enable automatic content filtering</label>
                        </div>
                     </div>

                     <div class="form-group">
                        <label class="font-weight-bold">Post Approval</label>
                        <div class="custom-control custom-switch">
                           <input type="checkbox" class="form-check-input me-3" id="postApproval">
                           <label class="custom-control-label" for="postApproval">Require admin approval for new posts</label>
                        </div>
                     </div>

                     <div class="form-group">
                        <label class="font-weight-bold">Comment Moderation</label>
                        <div class="custom-control custom-switch">
                           <input type="checkbox" class="form-check-input me-3" id="commentMod" checked>
                           <label class="custom-control-label" for="commentMod">Enable comment moderation queue</label>
                        </div>
                     </div>

                     <div class="form-group">
                        <label for="flagThreshold">Auto-Hide Threshold</label>
                        <input type="number" class="form-control" id="flagThreshold" value="5" placeholder="Number of flags to auto-hide content">
                        <small class="form-text text-muted">Content will be automatically hidden after receiving this many flags</small>
                     </div>

                     <div class="form-group">
                        <label for="bannedWords">Banned Words/Phrases</label>
                        <textarea class="form-control" id="bannedWords" rows="4" placeholder="Enter words or phrases separated by commas"></textarea>
                        <small class="form-text text-muted">Posts containing these words will be automatically flagged</small>
                     </div>

                     <div class="form-group">
                        <label for="spamProtection">Spam Protection Level</label>
                        <select class="form-control" id="spamProtection">
                           <option>Low</option>
                           <option selected>Medium</option>
                           <option>High</option>
                           <option>Maximum</option>
                        </select>
                     </div>

                     <hr>

                     <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Save Settings
                     </button>
                     <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-undo mr-1"></i> Reset
                     </button>
                  </form>
               </div>
            </div>
         </div>

      </div>

   </div>
</div>

<!-- Add Role Modal -->
<div class="modal fade" id="addRoleModal" tabindex="-1" role="dialog">
   <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title">Add New Role</h5>
            <button type="button" class="btn-close" data-dismiss="modal">
            </button>
         </div>
         <div class="modal-body">
            <form>
               <div class="form-group mb-4">
                  <label>Role Name</label>
                  <input type="text" class="form-control" placeholder="Enter role name">
               </div>


               <div class="form-group">
                  <label>Permissions</label>
                  <div class="d-flex justify-content-between">
                     <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="form-check-input me-3" id="perm1">
                        <label class="custom-control-label" for="perm1">Create Post</label>
                     </div>
                     <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="form-check-input me-3" >
                        <label class="custom-control-label" for="perm2">Edit Post</label>
                     </div>
                     <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="form-check-input me-3" >
                        <label class="custom-control-label" for="perm3">Delete Post</label>
                     </div>
                     <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="form-check-input me-3" >
                        <label class="custom-control-label" for="perm4">Comment</label>
                     </div>
                     <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="form-check-input me-3" >
                        <label class="custom-control-label" for="perm5">Moderate</label>
                     </div>
                  </div>

               </div>
            </form>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary">Add Role</button>
         </div>
      </div>
   </div>
</div>

<!-- View Detail Modal -->
<div class="modal fade" id="viewDetailModal" tabindex="-1" role="dialog">
   <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title">Flagged Content Details</h5>
            <button type="button" class="btn-close" data-dismiss="modal">
            </button>
         </div>
         <div class="modal-body">
            <h6 class="font-weight-bold">Post Title:</h6>
            <p>Check out this amazing offer!</p>

            <h6 class="font-weight-bold mt-3">Content:</h6>
            <p class="border p-3 bg-light">Full post content would be displayed here with all the details...</p>

            <h6 class="font-weight-bold mt-3">Flags:</h6>
            <ul>
               <li>User: JohnDoe123 - Reason: Spam - Date: 2 hours ago</li>
               <li>User: Jane456 - Reason: Spam - Date: 2 hours ago</li>
               <li>User: ModUser - Reason: Inappropriate - Date: 1 hour ago</li>
            </ul>

            <h6 class="font-weight-bold mt-3">Author:</h6>
            <p>Username: SpammerUser | Registered: 1 week ago | Total Posts: 15</p>
         </div>
         <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary">Approve</button>
            <button type="button" class="btn btn-danger">Remove</button>
            <button type="button" class="btn btn-warning">Ban User</button>
         </div>
      </div>
   </div>
</div>

 <!-- table modal view -->
  <!-- Edit Permission Modal -->
<div class="modal fade" id="editPermissionModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Role Permissions</h5>
        <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close">
        </button>
      </div>

      <div class="modal-body">
        <form id="editPermissionForm">
          <div class="form-group mb-4">
            <label>Role Name</label>
            <input type="text" class="form-control" id="roleName" readonly>
          </div>

         <div class="d-flex justify-content-between">
            <div class="form-check">
               <input type="checkbox" class="form-check-input" id="createPost">
               <label class="form-check-label" for="createPost">Create Post</label>
            </div>
            <div class="form-check">
               <input type="checkbox" class="form-check-input" id="editPost">
               <label class="form-check-label" for="editPost">Edit Post</label>
            </div>
            <div class="form-check">
               <input type="checkbox" class="form-check-input" id="deletePost">
               <label class="form-check-label" for="deletePost">Delete Post</label>
            </div>
            <div class="form-check">
               <input type="checkbox" class="form-check-input" id="comment">
               <label class="form-check-label" for="comment">Comment</label>
            </div>
            <div class="form-check">
               <input type="checkbox" class="form-check-input" id="moderate">
               <label class="form-check-label" for="moderate">Moderate</label>
            </div>
         </div>
        </form>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary">Save Changes</button>
      </div>
    </div>
  </div>
</div>




@endsection
<script>
 // Tab switching functionality
    document.addEventListener('DOMContentLoaded', function() {
    // Tab click handlers
    const tabLinks = document.querySelectorAll('#forumTab .nav-link');
    const tabPanes = document.querySelectorAll('.tab-pane');

    tabLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();

            // Remove active class from all tabs
            tabLinks.forEach(function(l) {
                l.classList.remove('active');
            });
            tabPanes.forEach(function(p) {
                p.classList.remove('show', 'active');
            });

            // Add active class to clicked tab
            this.classList.add('active');

            // Show corresponding content
            const targetId = this.getAttribute('href');
            const targetPane = document.querySelector(targetId);
            if (targetPane) {
                targetPane.classList.add('show', 'active');
            }
        });
    });

    // Action button handlers
    document.querySelectorAll('.btn-success').forEach(function(btn) {
        if (btn.innerHTML.includes('Approve')) {
            btn.addEventListener('click', function() {
                if (confirm('Are you sure you want to approve this content?')) {
                alert('Content approved successfully!');
                this.closest('.list-group-item').style.opacity = '0.5';
                }
            });
        }
    });

    document.querySelectorAll('.btn-danger').forEach(function(btn) {
        if (btn.innerHTML.includes('Remove')) {
            btn.addEventListener('click', function() {
                if (confirm('Are you sure you want to remove this content?')) {
                alert('Content removed successfully!');
                this.closest('.list-group-item').remove();
                }
            });
        }
    });

    document.querySelectorAll('.btn-warning').forEach(function(btn) {
        if (btn.innerHTML.includes('Ban User')) {
            btn.addEventListener('click', function() {
                if (confirm('Are you sure you want to ban this user?')) {
                alert('User has been banned!');
                this.closest('.list-group-item').style.backgroundColor = '#f8d7da';
                }
            });
        }
    });

    // Permission checkbox handlers
    document.querySelectorAll('input[type="checkbox"]').forEach(function(checkbox) {
        if (!checkbox.disabled) {
            checkbox.addEventListener('change', function() {
                alert('Permission updated successfully!');
            });
        }
    });

    // Add Role Modal functionality
    const addRoleBtn = document.querySelector('[data-target="#addRoleModal"]');
    const addRoleModal = document.getElementById('addRoleModal');
    const addRoleSubmit = addRoleModal ? addRoleModal.querySelector('.btn-primary') : null;

    if (addRoleBtn && addRoleModal) {
        addRoleBtn.addEventListener('click', function() {
            addRoleModal.style.display = 'block';
            addRoleModal.classList.add('show');
            document.body.classList.add('modal-open');

            // Add backdrop
            let backdrop = document.querySelector('.modal-backdrop');
            if (!backdrop) {
                backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                document.body.appendChild(backdrop);
            }
        });
    }

    // Close modal handlers
    document.querySelectorAll('[data-dismiss="modal"]').forEach(function(closeBtn) {
        closeBtn.addEventListener('click', function() {
            const modal = this.closest('.modal');
            if (modal) {
                modal.style.display = 'none';
                modal.classList.remove('show');
                document.body.classList.remove('modal-open');

                const backdrop = document.querySelector('.modal-backdrop');
                if (backdrop) {
                backdrop.remove();
                }
            }
        });
    });

    // Add Role Submit
    if (addRoleSubmit) {
        addRoleSubmit.addEventListener('click', function() {
            const roleName = addRoleModal.querySelector('input[type="text"]').value;
            if (roleName.trim() === '') {
                alert('Please enter a role name!');
                return;
            }

            alert('Role "' + roleName + '" added successfully!');

            // Close modal
            addRoleModal.style.display = 'none';
            addRoleModal.classList.remove('show');
            document.body.classList.remove('modal-open');

            const backdrop = document.querySelector('.modal-backdrop');
            if (backdrop) {
                backdrop.remove();
            }

            // Reset form
            addRoleModal.querySelector('form').reset();
        });
    }

    // View Detail Modal functionality
    document.querySelectorAll('[data-target="#viewDetailModal"]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            const modal = document.getElementById('viewDetailModal');
            if (modal) {
                modal.style.display = 'block';
                modal.classList.add('show');
                document.body.classList.add('modal-open');

                let backdrop = document.querySelector('.modal-backdrop');
                if (!backdrop) {
                backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                document.body.appendChild(backdrop);
                }
            }
        });
    });

    // Settings form submission
    const settingsForm = document.querySelector('#settings form');
    if (settingsForm) {
        settingsForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Settings saved successfully!');
        });
    }
    });
</script>
