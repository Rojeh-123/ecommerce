<!DOCTYPE html>
<html lang="en">
<!-- [Head] start -->

<head>
  <title>Register | Able Pro Dashboard Template</title>
  <!-- [Meta] -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="Able Pro is trending dashboard template made using Bootstrap 5 design framework. Able Pro is available in Bootstrap, React, CodeIgniter, Angular,  and .net Technologies.">
  <meta name="keywords" content="Bootstrap admin template, Dashboard UI Kit, Dashboard Template, Backend Panel, react dashboard, angular dashboard">
  <meta name="author" content="Phoenixcoded">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- [Favicon] icon -->
  <link rel="icon" href="{{asset('assets/images/favicon.svg')}}" type="image/x-icon">
 <!-- [Font] Family -->
<link rel="stylesheet" href="{{asset('assets/fonts/inter/inter.css')}}" id="main-font-link" />
<!-- [Tabler Icons] https://tablericons.com -->
<link rel="stylesheet" href="{{asset('assets/fonts/tabler-icons.min.css')}}" />
<!-- [Feather Icons] https://feathericons.com -->
<link rel="stylesheet" href="{{asset('assets/fonts/feather.css')}}" />
<!-- [Font Awesome Icons] https://fontawesome.com/icons -->
<link rel="stylesheet" href="{{asset('assets/fonts/fontawesome.css')}}" />
<!-- [Material Icons] https://fonts.google.com/icons -->
<link rel="stylesheet" href="{{asset('assets/fonts/material.css')}}" />
<!-- [Template CSS Files] -->
<link rel="stylesheet" href="{{asset('assets/css/style.css')}}" id="main-style-link" />
<link rel="stylesheet" href="{{asset('assets/css/style-preset.css')}}" />


</head>
<!-- [Head] end -->
<!-- [Body] Start -->

<body data-pc-preset="preset-1" data-pc-sidebar-caption="true" data-pc-direction="ltr" data-pc-theme_contrast="" data-pc-theme="light">
  <!-- [ Pre-loader ] start -->
  <div class="loader-bg">
    <div class="loader-track">
      <div class="loader-fill"></div>
    </div>
  </div>
  <!-- [ Pre-loader ] End -->

  <div class="auth-main">
    <div class="auth-wrapper v2">
      <div class="auth-sidecontent">
        <img src="{{asset('assets/images/authentication/img-auth-sideimg.jpg')}}" alt="images"
          class="img-fluid img-auth-side">
      </div>
      <div class="auth-form">
        <div class="card my-5">
          <div class="card-body">
            <div class="text-center mb-4">
              <img src="{{asset('assets/images/logo-dark.svg')}}" alt="img">
            </div>
            <form action="{{ route('register.store') }}" method="POST" enctype="multipart/form-data">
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
                    <input type="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" name="password" oninput="validate_register()">
                    @error('password')
                      <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                  </div>
                </div>
                <div class="col-6">
                  <div class="form-group mb-3">
                    <input type="password" id="confirm_password" class="form-control" placeholder="Confirm Password" name="confirm_password" oninput="validate_register()">
                  </div>
                </div>
              </div>
              <p id="password_error" class="text-danger fw-semi-bold mb-2"></p>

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

              <div class="form-group mb-3">
                <input type="date" class="form-control @error('birthdate') is-invalid @enderror" placeholder="Birthdate" name="birthdate" value="{{ old('birthdate') }}">
                @error('birthdate')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="form-group mb-3">
                <input type="file" class="form-control @error('photo') is-invalid @enderror" placeholder="Profile Photo" name="photo">
                @error('photo')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="d-flex mt-1 justify-content-between">
                <div class="form-check">
                  <input class="form-check-input input-primary" type="checkbox" id="terms_and_conditions_checkbox" onchange="check_register()">
                  <label class="form-check-label text-muted" data-bs-toggle="modal" data-bs-target="#terms_and_conditions">I agree to all the Terms & Condition</label>
                </div>
              </div>
              <p id="terms_error" class="text-danger fw-semi-bold mb-2"></p>

              <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary" id="register_btn" disabled>Register</button>
              </div>
              <div class="d-flex justify-content-between align-items-end mt-4">
                <h6 class="f-w-500 mb-0">Already have an Account?</h6>    
                <a href="{{route('login')}}" class="link-primary">Login</a>
              </div>
            </form>
          </div>
        </div>
      </div>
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


  <script>
    function validate_register() {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm_password').value;
        const termsChecked = document.getElementById('terms_and_conditions_checkbox').checked;

        let isValid = true;

        // Password error
        if (password.length === 0 || confirmPassword.length === 0) {
            document.getElementById('password_error').innerText = 'Please fill both password fields';
            isValid = false;

        } else if (password !== confirmPassword) {
            document.getElementById('password_error').innerText = 'Passwords do not match';
            isValid = false;

        } else {
            document.getElementById('password_error').innerText = '';
        }

        // Terms error
        if (!termsChecked) {
            document.getElementById('terms_error').innerText = 'You must accept Terms & Conditions';
            isValid = false;
        } else {
            document.getElementById('terms_error').innerText = '';
        }

        // Button state
        document.getElementById('register_btn').disabled = !isValid;
    }
  </script>

  @include('theme_settings')

  <!-- Modal -->
  <div class="modal fade" id="terms_and_conditions" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="terms_and_conditionsLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="terms_and_conditionsLabel">Terms & Conditions</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <?= $terms->text ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" data-bs-dismiss="modal" onclick="agree()">Agree</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    function agree(){
      document.getElementById('terms_and_conditions_checkbox').checked = true;
      check_register();
    }
  </script>

</body>
<!-- [Body] end -->

</html>
