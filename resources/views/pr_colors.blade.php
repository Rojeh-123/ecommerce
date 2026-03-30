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
              <?php if((Auth::user()->account_type == "manager" || Auth::user()->account_type == "admin") && Auth::user()->status == "active"){ ?>
                <div class="col-md-6 text-end">
                  <button type="button" class="btn btn-primary rounded" data-bs-toggle="modal" data-bs-target="#add_color">
                    Add Color
                  </button>
                </div>
              <?php } ?>
              <div class="col-md-12">
                <div class="page-header-title">
                  <h2 class="mb-0">Product Colors</h2>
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
                <div class="container py-4">
                    <div class="row g-4">
                        <?php foreach($colors as $color) { ?>
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                            <div class="card shadow-sm border-0 text-center h-100">
                                <div class="card-body d-flex flex-column justify-content-center align-items-center">

                                    <div class="mb-3" 
                                        style="width: 100%; height: 150px; border-radius: 5px; background-color: <?php echo $color->color ?>; border: 2px solid #ccc;">
                                    </div>

                                    <?php if((Auth::user()->account_type == "manager" || Auth::user()->account_type == "admin") && Auth::user()->status == "active"){ ?>
                                      <form action="{{route('destroy.color', $color->id)}}" method="POST" style="display:inline;" onclick="event.stopPropagation();">
                                          @csrf
                                          <button type="submit" style="background:none;border:none;padding:0;color:inherit;" onclick="return confirm('Are you sure you want to delete this color?')">
                                              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="grey" class="rounded size-6 delete-button" width="25" height="25">
                                                  <path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z" clip-rule="evenodd" />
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

@include('theme_settings')

    <!-- [Page Specific JS] start -->
    <script>
      // scroll-block
      var tc = document.querySelectorAll('.scroll-block');
      for (var t = 0; t < tc.length; t++) {
        new SimpleBar(tc[t]);
      }
    </script>
    <!-- [Page Specific JS] end -->

    <!-- Modal -->
    <div class="modal fade" id="add_color" tabindex="-1" aria-labelledby="add_color_label" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <form action="{{route('store.color')}}" method="post">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="add_color_label">Add Color</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                        @csrf
                        <input type="hidden" value="<?php echo $product_id ?>" name="pr_id">
                        <div class="mb-3">
                            <label for="color" class="form-label">Color</label>
                            <input type="color" class="form-control form-control-color w-100" id="color" value="#563d7c" title="Choose your color" name="color">
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Color</button>
                </div>
            </form>
            </div>
        </div>
    </div>

  </body>
  <!-- [Body] end -->
</html>
