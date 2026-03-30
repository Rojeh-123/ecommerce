<?php

use Illuminate\Support\Facades\Auth;

$ip = request()->ip();
$data = @file_get_contents("http://ip-api.com/json/{$ip}");
$location = $data ? json_decode($data) : null;

$city = $location->city ?? 'Unknown City';
$region = $location->regionName ?? 'Unknown Region';
$country = $location->country ?? 'Unknown Country';
$full_address = $city . ', ' . $region . ', ' . $country;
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
                    <div class="col-md-6 text-end">
                        <?php if (!(Auth::user()->id == $user->id)) { ?>
                            <?php if ($user->status == 'active') { ?>
                                <form action="{{ route('user.disable', $user->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-danger rounded">
                                        Disable
                                    </button>
                                </form>
                            <?php } else { ?>
                                <form action="{{ route('user.enable', $user->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success rounded">
                                        Activate
                                    </button>
                                </form>
                            <?php } ?>
                        <?php } ?>
                    </div>
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h2 class="mb-0">Account Profile</h2>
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
                <div class="card">
                    <div class="card-body py-0">
                        <ul class="nav nav-tabs profile-tabs gap-5" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="profile-tab-1" data-bs-toggle="tab" href="#profile-1" role="tab"
                                    aria-selected="true">
                                    <i class="ti ti-user me-2"></i>Profile
                                </a>
                            </li>
                            <?php if (Auth::user()->id == $user->id) { ?>
                                <li class="nav-item">
                                    <a class="nav-link" id="profile-tab-2" data-bs-toggle="tab" href="#profile-2" role="tab"
                                        aria-selected="false">
                                        <i class="ti ti-lock me-2"></i>Change Password
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="profile-tab-3" data-bs-toggle="tab" href="#profile-3" role="tab"
                                        aria-selected="fale">
                                        <i class="ti ti-pencil me-2"></i>Edit Profile
                                    </a>
                                </li>
                            <?php } ?>
                            <?php if (!(Auth::user()->id == $user->id) && Auth::user()->account_type == "manager" && Auth::user()->status == "active") { ?>
                                <li class="nav-item">
                                    <a class="nav-link" id="profile-tab-3" data-bs-toggle="tab" href="#profile-3" role="tab"
                                        aria-selected="false">
                                        <i class="ti ti-pencil me-2"></i>Edit Account
                                    </a>
                                </li>
                            <?php } ?>
                            <?php if (Auth::user()->account_type == "customer") { ?>
                                <li class="nav-item">
                                    <a class="nav-link" id="profile-tab-4" data-bs-toggle="tab" href="#profile-4" role="tab"
                                        aria-selected="false">
                                        <i class="bi bi-geo-alt"></i>Addresses
                                    </a>
                                </li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
                <div class="tab-content">
                    <div class="tab-pane show active" id="profile-1" role="tabpanel" aria-labelledby="profile-tab-1">
                        <div class="row">
                            <div class="col-lg-4 col-xxl-3">
                                <div class="card">
                                    <div class="card-body position-relative">
                                        <?php if ($user->status == "active") { ?>
                                            <div class="position-absolute end-0 top-0 p-3">
                                                <span class="badge bg-success">Active</span>
                                            </div>
                                        <?php } else { ?>
                                            <div class="position-absolute end-0 top-0 p-3">
                                                <span class="badge bg-danger">Disabled</span>
                                            </div>
                                        <?php } ?>
                                        <div class="text-center mt-3">
                                            <div class="chat-avtar d-inline-flex mx-auto">
                                                <img class="rounded-circle img-fluid wid-70" src="{{ asset('/storage/' . $user->photo) }}"
                                                    alt="User image">
                                            </div>
                                            <h5 class="mb-0"><?= $user->username ?></h5>
                                            <p class="text-muted text-sm"><?= ucfirst($user->account_type) ?></p>
                                            <hr class="my-3 border border-secondary-subtle">
                                            <div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
                                                <i class="ti ti-mail me-2"></i>
                                                <p class="mb-0"><?= $user->email ?></p>
                                            </div>
                                            <div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
                                                <i class="ti ti-phone me-2"></i>
                                                <p class="mb-0"><?= $user->mobile_number ?></p>
                                            </div>
                                            <div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
                                                <i class="ti ti-map-pin me-2"></i>
                                                <p class="mb-0"><?= $city ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-8 col-xxl-9">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Personal Details</h5>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item px-0 pt-0">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <p class="mb-1 text-muted">Full Name</p>
                                                        <p class="mb-0"><?php echo $user->full_name ?></p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p class="mb-1 text-muted">Father Name</p>
                                                        <p class="mb-0">
                                                            <?php echo implode(' ', array_slice(explode(' ', $user->full_name), 1)) ?>
                                                        </p>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="list-group-item px-0">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <p class="mb-1 text-muted">Phone</p>
                                                        <p class="mb-0"><?php echo $user->mobile_number ?></p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p class="mb-1 text-muted">Country</p>
                                                        <p class="mb-0"><?= $country ?></p>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="list-group-item px-0">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <p class="mb-1 text-muted">Email</p>
                                                        <p class="mb-0"><?= $user->email ?></p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p class="mb-1 text-muted">Birthdate</p>
                                                        <p class="mb-0"><?= date("d F Y", strtotime($user->birthdate)) ?></p>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="list-group-item px-0 pb-0">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <p class="mb-1 text-muted">Address</p>
                                                        <p class="mb-0"><?= $full_address ?></p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p class="mb-1 text-muted">Gender</p>
                                                        <p class="mb-0"><?= $user->gender == 1 ? "Male" : "Female" ?></p>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="profile-2" role="tabpanel" aria-labelledby="profile-tab-2">
                        <div class="card">
                            <form action="{{ route('change.password') }}" method="POST">
                                <div class="card-header">
                                    <h5>Change Password</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            @csrf
                                            <input type="hidden" name="id" value="<?php echo $user->id ?>">
                                            <div class="form-group">
                                                <label class="form-label">Old Password</label>
                                                <input type="password" class="form-control" id="old_password" name="old_password" onkeyup="check_password()">
                                                @error('old_password')
                                                <span class="text-danger fw-bold">{{ $message }}</span>
                                                @enderror
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label">New Password</label>
                                                <input type="password" class="form-control" id="password" name="password" onkeyup="check_password()">
                                            </div>
                                            <div class="form-group">
                                                <label class="form-label">Confirm Password</label>
                                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" onkeyup="check_password()">
                                            </div>
                                            <p id="password_error" class="text-danger fw-bold text-md text-center"></p>
                                        </div>
                                        <div class="col-sm-6">
                                            <h5>New password must contain:</h5>
                                            <ul class="list-group list-group-flush">
                                                <li class="list-group-item">
                                                    <i id="icon-length" class="ti ti-circle-x text-danger f-16 me-2"></i>
                                                    At least 8 characters
                                                </li>
                                                <li class="list-group-item">
                                                    <i id="icon-lower" class="ti ti-circle-x text-danger f-16 me-2"></i>
                                                    At least 1 lower letter (a-z)
                                                </li>
                                                <li class="list-group-item">
                                                    <i id="icon-upper" class="ti ti-circle-x text-danger f-16 me-2"></i>
                                                    At least 1 uppercase letter (A-Z)
                                                </li>
                                                <li class="list-group-item">
                                                    <i id="icon-number" class="ti ti-circle-x text-danger f-16 me-2"></i>
                                                    At least 1 number (0-9)
                                                </li>
                                                <li class="list-group-item">
                                                    <i id="icon-special" class="ti ti-circle-x text-danger f-16 me-2"></i>
                                                    At least 1 special character
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-end btn-page">
                                    <button class="btn btn-outline-secondary" type="reset">Cancel</button>
                                    <button type="submit" class="btn btn-primary" id="change-btn" disabled="true">Update Profile</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="tab-pane" id="profile-3" role="tabpanel" aria-labelledby="profile-tab-3">
                        <div class="card">
                            <form action="{{ route('update.profile') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="id" value="<?= $user->id ?>">

                                <div class="card-header">
                                    <h5>Update Profile</h5>
                                </div>

                                <div class="card-body">

                                    <!-- Name & Email -->
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group mb-3">
                                                <input type="text" class="form-control @error('full_name') is-invalid @enderror" placeholder="Full Name" name="full_name" value="{{ old('full_name', $user->full_name) }}">
                                                @error('full_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-3">
                                                <input type="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" name="email" value="{{ old('email', $user->email) }}">
                                                @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Phone & Username -->
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group mb-3">
                                                <input type="text" class="form-control @error('mobile_number') is-invalid @enderror" placeholder="Phone Number" name="mobile_number" value="{{ old('mobile_number', $user->mobile_number) }}">
                                                @error('mobile_number')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-3">
                                                <input type="text" class="form-control @error('username') is-invalid @enderror" placeholder="Username" name="username" value="{{ old('username', $user->username) }}">
                                                @error('username')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Gender -->
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group mb-3">
                                                <div class="input-group">
                                                    <div class="input-group-text">
                                                        <input class="form-check-input mt-0" type="radio" value="1" id="male" name="gender" {{ old('gender', $user->gender) == '1' ? 'checked' : '' }}>
                                                    </div>
                                                    <label class="form-control text-gray-500" for="male">Male</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group mb-3">
                                                <div class="input-group">
                                                    <div class="input-group-text">
                                                        <input class="form-check-input mt-0" type="radio" value="0" id="female" name="gender" {{ old('gender', $user->gender) == '0' ? 'checked' : '' }}>
                                                    </div>
                                                    <label class="form-control text-gray-500" for="female">Female</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @error('gender')
                                    <div class="text-danger text-center mb-3"><small>{{ $message }}</small></div>
                                    @enderror

                                    <?php if (!(Auth::user()->id == $user->id) && Auth::user()->account_type == "manager" && Auth::user()->status == "active") { ?>
                                        <!-- Birthdate & Account type -->
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="form-group mb-3">
                                                    <input type="date" class="form-control @error('birthdate') is-invalid @enderror" name="birthdate" value="{{ old('birthdate', $user->birthdate) }}">
                                                    @error('birthdate')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="form-group mb-3">
                                                    <select placeholder="Account Type" class="form-control @error('account_type') is-invalid @enderror" name="account_type" id="account_type">
                                                        <option value="customer" <?= $user->account_type == "customer" ? "selected" : "" ?>>Customer</option>
                                                        <option value="admin" <?= $user->account_type == "admin" ? "selected" : "" ?>>Admin</option>
                                                        <option value="manager" <?= $user->account_type == "manager" ? "selected" : "" ?>>Manager</option>
                                                    </select>
                                                    @error('account_type')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    <?php } else { ?>
                                        <div class="form-group mb-3">
                                            <input type="date" class="form-control @error('birthdate') is-invalid @enderror" name="birthdate" value="{{ old('birthdate', $user->birthdate) }}">
                                            @error('birthdate')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    <?php } ?>

                                    <!-- Photo -->
                                    <div class="form-group mb-3">
                                        <input type="file" class="form-control @error('photo') is-invalid @enderror"
                                            name="photo"
                                            onchange="document.getElementById('photo_preview').src = window.URL.createObjectURL(this.files[0]); document.getElementById('photo_preview').style.display='block'">

                                        @error('photo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror

                                        <!-- Preview Image -->
                                        <img id="photo_preview"
                                            src="<?= $user->photo ? asset('storage/' . $user->photo) : '' ?>"
                                            alt="Preview"
                                            class="mt-2 rounded"
                                            style="max-width: 100px; <?= $user->photo ? '' : 'display:none;' ?>">
                                    </div>

                                </div>

                                <div class="card-footer text-end btn-page">
                                    <button class="btn btn-outline-secondary" type="reset">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Update Profile</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="tab-pane" id="profile-4" role="tabpanel" aria-labelledby="profile-tab-4">
                        <?php if(Auth::user()->account_type == "customer"){ ?>
                        <div class="card">
                            <div class="card-header position-relative">
                                <h5>Addresses</h5>
                                <div class="position-absolute end-0 top-0 p-3">
                                    <button type="button" class="btn btn-primary rounded fs-5" data-bs-toggle="modal" data-bs-target="#add_address">
                                        Add Address
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <ul class="list-group list-group-flush">

                                    <li class="list-group-item px-0 pb-0">
                                        <div class="row">
                                            <?php if($addresses->isEmpty()){ ?>
                                                <p class="mb-0 text-muted">No addresses added yet.</p>
                                            <?php }else{ ?>
                                                <?php foreach($addresses as $address){ ?>
                                                    <div class="col-md-4">
                                                        <div class="card mb-2 shadow-sm border position-relative">
                                                            <div class="card-body p-2">

                                                                <!-- Delete Button Top Left -->
                                                                <div class="position-absolute top-0 end-0 p-2">
                                                                    <form action="<?= route('destroy.address', $address->id) ?>" method="POST" 
                                                                        onsubmit="return confirm('Are you sure you want to delete this address?');">
                                                                        @csrf
                                                                        <button type="submit" class="btn btn-danger btn-sm d-flex align-items-center gap-1 rounded">
                                                                            <i class="ti ti-trash"></i> Delete
                                                                        </button>
                                                                    </form>
                                                                </div>
                                                                
                                                                <!-- Address Label -->
                                                                <h6 class="mb-1 fw-bold"><?= $address->address_label ?></h6>

                                                                <!-- Street & Building -->
                                                                <p class="mb-1">
                                                                    <i class="ti ti-map-pin me-1 text-primary"></i>
                                                                    <?= $address->street_name ?>, Building <?= $address->building_no ?>
                                                                </p>

                                                                <!-- Building Name -->
                                                                <p class="mb-1">
                                                                    <i class="ti ti-building me-1 text-success"></i>
                                                                    <?= $address->building_name ?>
                                                                </p>

                                                                <!-- Province & Area -->
                                                                <p class="mb-2">
                                                                    <i class="ti ti-map me-1 text-info"></i>
                                                                    <?= $address->area->name ?? 'N/A' ?>,
                                                                    <?= $address->province->name ?? 'N/A' ?> 
                                                                </p>

                                                                <!-- Location -->
                                                                <p class="mb-1">
                                                                    <i class="ti ti-navigation me-1 text-warning"></i>
                                                                    <?= $address->location ?>
                                                                </p>

                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            <?php } ?>
                                        </div>
                                    </li>

                                </ul>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <!-- [ sample-page ] end -->
        </div>
        <!-- [ Main Content ] end -->
    </div>
</div>
<!-- [ Main Content ] end -->

<!-- Modal -->
<div class="modal fade" id="add_address" tabindex="-1" aria-labelledby="add_address_label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{route('store.address')}}" method="post">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="add_address_label">Add Address</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="address_label" class="form-label">Address Label</label>
                            <input type="text" class="form-control" id="address_label" name="address_label">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="building_name" class="form-label">Building Name</label>
                            <input type="text" class="form-control" id="building_name" name="building_name">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="province" class="form-label">Province</label>
                            <select class="form-select" onchange="get_area(this.value)" id="province" name="province">
                                <option disabled selected>Select Province</option>
                                <?php foreach ($provinces as $province) { ?>
                                    <option value="<?= $province->id ?>"><?= $province->name ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="area" class="form-label">Area</label>
                            <select class="form-select" id="area" name="area">
                                <option disabled selected>Select Area</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="street_name" class="form-label">Street</label>
                            <input type="text" class="form-control" id="street_name" name="street_name">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="building_no" class="form-label">Building No.</label>
                            <input type="text" class="form-control" id="building_no" name="building_no">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="location" class="form-label">Location</label>
                            <textarea class="form-control" id="location" name="location"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Address</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Required Js -->
<script src="{{asset('assets/js/plugins/popper.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/simplebar.min.js')}}"></script>
<script src="{{asset('assets/js/plugins/bootstrap.min.js')}}"></script>
<script src="{{asset('assets/js/fonts/custom-font.js')}}"></script>
<script src="{{asset('assets/js/pcoded.js')}}"></script>
<script src="{{asset('assets/js/plugins/feather.min.js')}}"></script>

<script>
    function check_password() {
        let password = document.getElementById('password').value;
        let confirm = document.getElementById('confirm_password').value;
        let old = document.getElementById('old_password').value;

        let length = password.length >= 8;
        let lower = /[a-z]/.test(password);
        let upper = /[A-Z]/.test(password);
        let number = /[0-9]/.test(password);
        let special = /[^A-Za-z0-9]/.test(password);

        toggleIcon('icon-length', length);
        toggleIcon('icon-lower', lower);
        toggleIcon('icon-upper', upper);
        toggleIcon('icon-number', number);
        toggleIcon('icon-special', special);

        let validPassword = length && lower && upper && number && special;

        let passwordsMatch = password === confirm && confirm.length > 0;

        let checkOld = old.length > 0;

        if (!passwordsMatch && confirm.length > 0) {
            document.getElementById('password_error').innerText = 'Passwords do not match';
        } else {
            document.getElementById('password_error').innerText = '';
        }

        document.getElementById('change-btn').disabled = !(validPassword && passwordsMatch && checkOld);
    }

    function toggleIcon(id, condition) {
        let icon = document.getElementById(id);

        if (condition) {
            icon.classList.remove('ti-circle-x', 'text-danger');
            icon.classList.add('ti-circle-check', 'text-success');
        } else {
            icon.classList.remove('ti-circle-check', 'text-success');
            icon.classList.add('ti-circle-x', 'text-danger');
        }
    }
</script>

<script>
    function get_area(province_id) {
        if (!province_id) {
            $('#area').html('<option selected disabled value="">Select Area</option>');
            return;
        }
        $.ajax({
            type: "GET",
            url: "{{ url('/get_areas_by_province') }}/" + province_id,
            dataType: "json",
            success: function(data) {
                var length = data.length;
                var elements = '<option selected disabled value="">Select Area</option>';
                for (var i = 0; i < length; i++) {
                    elements += "<option value='" + data[i]["id"] + "'>" + data[i]["name"] + "</option>";
                }
                $("#area").html(elements);
            },
            error: function(req, err) {
                console.error("AJAX Error:", err);
                console.error("Response:", req.responseText);
            }
        })
    }
</script>

@include('theme_settings')