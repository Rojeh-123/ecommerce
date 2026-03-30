<?php
  use Illuminate\Support\Facades\Auth;
?>
@include('sidebar')
    <!-- [ Main Content ] start -->
    <div class="pc-container">
      <div class="pc-content">
        <!-- [ breadcrumb ] start -->
        <div class="page-header">
          <div class="page-block">
            <div class="row align-items-center">
              <div class="col-md-6">
                <?php echo $bread_crumb ?>
              </div>
              <?php if((Auth::user()->account_type == "manager") && Auth::user()->status == "active"){ ?>
                <div class="col-md-6 text-end">
                  <button type="button" class="btn btn-primary rounded" data-bs-toggle="modal" data-bs-target="#add_user">
                    Add User
                  </button>
                </div>
              <?php } ?>
              <div class="col-md-12">
                <div class="page-header-title">
                  <h2 class="mb-0">Users</h2>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- [ breadcrumb ] end -->

        <!-- [ Main Content ] start -->
        <div class="row">
          <!-- [ sample-page ] start -->
          <div class="col-sm-12">
            <div class="ecom-wrapper">
              <table class="table table-hover align-middle text-center">

                <thead class="table-light">
                  <tr>
                    <th>Photo</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Username</th>
                    <th>Account Type</th>
                    <th>Birthdate</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>

                <tbody>

                  <?php foreach($users as $user){ ?>
                  <tr onclick="window.location='<?= route('user.profile', $user->id) ?>'">

                    <!-- Photo -->
                    <td>
                      <img src="{{ asset('storage/'.$user->photo) }}"
                          class="rounded-circle"
                          width="50" height="50">
                    </td>

                    <!-- Name -->
                    <td><?php echo $user->full_name ?></td>

                    <!-- Email -->
                    <td><?php echo $user->email ?></td>

                    <!-- Mobile -->
                    <td><?php echo $user->mobile_number ?></td>

                    <!-- Username -->
                    <td><?php echo $user->username ?></td>

                    <!-- Account Type -->
                    <td>
                      <span class="badge bg-info">
                        <?php echo ucfirst($user->account_type) ?>
                      </span>
                    </td>

                    <!-- Birthdate -->
                    <td><?php echo $user->birthdate ?></td>

                    <!-- Status -->
                    <td>
                      <?php if($user->status == 'active'){ ?>
                        <span class="badge bg-success">Active</span>
                      <?php } else { ?>
                        <span class="badge bg-danger">Disabled</span>
                      <?php } ?>
                    </td>

                    <!-- Action -->
                    <td>
                      <?php if(!(Auth::user()->id == $user->id)){ ?>
                        <?php if($user->status == 'active'){ ?>
                          <form action="{{ route('user.disable', $user->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger rounded">
                              Disable
                            </button>
                          </form>
                        <?php } else { ?>
                          <form action="{{ route('user.enable', $user->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success rounded">
                              Activate
                            </button>
                          </form>
                        <?php } ?>
                      <?php } ?>
                    </td>

                  </tr>
                  <?php } ?>

                </tbody>

              </table>
            </div>
          </div>
          <!-- [ sample-page ] end -->
        </div>
        <!-- [ Main Content ] end -->
      </div>
    </div>
    <!-- [ Main Content ] end -->
 <!-- Required Js -->
<script src="{{asset('assets/js/plugins/popper.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/simplebar.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/bootstrap.min.js')}}"></script>
<script src="{{asset('assets/js/fonts/custom-font.js')}}"></script>
<script src="{{asset('assets/js/pcoded.js')}}"></script>
<script src="{{asset('assets/js/plugins/feather.min.js')}}"></script>

    <?php if((Auth::user()->account_type == "manager") && Auth::user()->status == "active"){ ?>
      <!-- Modal -->
      <div class="modal fade" id="add_user" tabindex="-1" aria-labelledby="add_user_label" aria-hidden="true">
          <div class="modal-dialog">
              <div class="modal-content">
              <form action="{{route('store.user')}}" method="post" enctype="multipart/form-data">
                  <div class="modal-header">
                      <h1 class="modal-title fs-5" id="add_user_label">Add User</h1>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    @csrf
                    <div class="row">
                      <div class="col-6">
                        <div class="form-group mb-3">
                          <input type="text" class="form-control @error('full_name') is-invalid @enderror" placeholder="Full Name" name="full_name" value="{{ old('full_name') }}">
                          @error('full_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                          @enderror
                        </div>
                      </div>
                      <div class="col-6">
                        <div class="form-group mb-3">
                          <input type="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" name="email" value="{{ old('email') }}">
                          @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                          @enderror
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-6">
                        <div class="form-group mb-3">
                          <input type="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" name="password">
                          @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                          @enderror
                        </div>
                      </div>
                      <div class="col-6">
                        <div class="form-group mb-3">
                          <input type="password" id="confirm_password" class="form-control" placeholder="Confirm Password" name="confirm_password" onchange="check_password()">
                        </div>
                      </div>
                    </div>
                    <p id="password_error" class="text-danger fw-bold text-md text-center"></p>

                    <div class="row">
                      <div class="col-6">
                        <div class="form-group mb-3">
                          <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" placeholder="Phone Number" name="mobile_number" value="{{ old('mobile_number') }}">
                          @error('mobile_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                          @enderror
                        </div>
                      </div>
                      <div class="col-6">
                        <div class="form-group mb-3">
                          <input type="text" class="form-control @error('username') is-invalid @enderror" placeholder="Username" name="username" value="{{ old('username') }}">
                          @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                          @enderror
                        </div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-6">
                        <div class="form-group mb-3">
                          <div class="input-group">
                            <div class="input-group-text">
                              <input class="form-check-input mt-0" type="radio" value="1" id="male" name="gender" {{ old('gender') == '1' ? 'checked' : '' }}>
                            </div>
                            <label class="form-control text-gray-500" for="male">Male</label>
                          </div>
                        </div>
                      </div>
                      <div class="col-6">
                        <div class="form-group mb-3">
                          <div class="input-group">
                            <div class="input-group-text">
                              <input class="form-check-input mt-0" type="radio" value="0" id="female" name="gender" {{ old('gender') == '0' ? 'checked' : '' }}>
                            </div>
                            <label class="form-control text-gray-500" for="female">Female</label>
                          </div>
                        </div>
                      </div>
                    </div>
                    @error('gender')
                      <div class="text-danger text-center mb-3"><small>{{ $message }}</small></div>
                    @enderror

                    <div class="row">
                      <div class="col-6">
                        <div class="form-group mb-3">
                          <input type="date" class="form-control @error('birthdate') is-invalid @enderror" placeholder="Birthdate" name="birthdate" value="{{ old('birthdate') }}">
                          @error('birthdate')
                            <div class="invalid-feedback">{{ $message }}</div>
                          @enderror
                        </div>
                      </div>
                      <div class="col-6">
                        <div class="form-group mb-3">
                          <select placeholder="Account Type" class="form-control @error('account_type') is-invalid @enderror" name="account_type" id="account_type">
                            <option disabled selected>Select Account Type</option>
                            <option value="customer">Customer</option>
                            <option value="admin">Admin</option>
                            <option value="manager">Manager</option>
                          </select>
                          @error('account_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                          @enderror
                        </div>
                      </div>
                    </div>


                    <div class="form-group mb-3">
                      <input type="file" class="form-control @error('photo') is-invalid @enderror" placeholder="Profile Photo" name="photo">
                      @error('photo')
                        <div class="invalid-feedback">{{ $message }}</div>
                      @enderror
                    </div>
                  </div>
                  <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                      <button type="submit" class="btn btn-primary" id="save-btn" disabled="true">Save User</button>
                  </div>
              </form>
              </div>
          </div>
      </div>
    <?php } ?>

@include('theme_settings')

    <!-- [Page Specific JS] start -->
    <script>
      // scroll-block
      var tc = document.querySelectorAll('.scroll-block');
      for (var t = 0; t < tc.length; t++) {
        new SimpleBar(tc[t]);
      }
    </script>

    <script>
      function check_password(){
        if(document.getElementById('password').value != document.getElementById('confirm_password').value){
          document.getElementById('password_error').innerText = 'Passwords do not match';
          document.getElementById('save-btn').disabled = true;
        }else{
          document.getElementById('password_error').innerText = '';
          document.getElementById('save-btn').disabled = false;
        }
      }
    </script>
    <!-- [Page Specific JS] end -->

  </body>
  <!-- [Body] end -->
</html>
