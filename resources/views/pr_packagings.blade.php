<?php
  use Illuminate\Support\Facades\Auth;
?>
@include('sidebar')
<!-- [ Main Content ] start -->
<div class="pc-container">
  <div class="pc-content">

    <!-- breadcrumb -->
    <div class="page-header">
      <div class="page-block">
        <div class="row align-items-center">

          <div class="col-md-6">
              <?php echo $bread_crumb ?>
          </div>

          <?php if((Auth::user()->account_type == "manager" || Auth::user()->account_type == "admin") && Auth::user()->status == "active"){ ?>
            <div class="col-md-6 text-end">
              <button class="btn btn-primary rounded" data-bs-toggle="modal" data-bs-target="#add_packaging">
                Add Packaging
              </button>
            </div>
          <?php } ?>

          <div class="col-md-12">
            <div class="page-header-title">
              <h2 class="mb-0">Product Packagings</h2>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="row">
      <div class="col-sm-12">
        <div class="ecom-wrapper">

          <div class="container py-4">
            <div class="row g-4">

              <?php foreach ($packagings as $packaging) { ?>

              <div class="col-sm-12 col-md-6 col-lg-6">
                <div class="card shadow-sm border-0 text-center h-100">

                  <div class="card-body d-flex flex-column justify-content-center align-items-center">

                    <h4 class="mb-2">
                      <?php echo $packaging->name ?>
                    </h4>

                    <div class="border border-2 border-black p-2">
                      <p class="text-muted medium rounded">
                        <?php echo $packaging->details ?>
                      </p>
                    </div>

                    <?php if((Auth::user()->account_type == "manager" || Auth::user()->account_type == "admin") && Auth::user()->status == "active"){ ?>
                      <form action="{{ route('destroy.packaging', $packaging->id) }}" method="POST"
                        style="display:inline;" onclick="event.stopPropagation();">
                        @csrf
                        <button type="submit" style="background:none;border:none;padding:0;color:inherit;"
                          onclick="return confirm('Are you sure you want to delete this packaging?')">
                          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="grey"
                            class="rounded size-6 delete-button" width="25" height="25">
                            <path fill-rule="evenodd"
                              d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z"
                              clip-rule="evenodd" />
                          </svg>
                        </button>
                      </form>
                    <?php } ?>

                  </div>
                </div>
              </div>

              <?php } ?>

            </div>
          </div>

        </div>
      </div>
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

@include('theme_settings')


<!-- Add Packaging Modal -->
<div class="modal fade" id="add_packaging" tabindex="-1" aria-labelledby="add_packaging_label">

  <div class="modal-dialog">
    <div class="modal-content">

      <form action="{{route('store.packaging')}}" method="post">

        <div class="modal-header">
          <h1 class="modal-title fs-5" id="add_packaging_label">
            Add Packaging
          </h1>

          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

        </div>

        <div class="modal-body">

          @csrf

          <input type="hidden" value="<?php echo $product_id ?>" name="pr_id">
          <div class="mb-3">
            <label class="form-label">Packaging Name</label>
            <input type="text" class="form-control" name="name" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Details</label>
            <textarea class="form-control" name="details" rows="3" required></textarea>
          </div>

        </div>

        <div class="modal-footer">

          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            Close
          </button>

          <button type="submit" class="btn btn-primary">
            Save Packaging
          </button>

        </div>

      </form>

    </div>
  </div>
</div>

</body>

</html>