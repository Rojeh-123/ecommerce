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

          <?php if((Auth::user()->account_type == "manager" || Auth::user()->account_type == "admin" ) && Auth::user()->status == "active"){ ?>
            <div class="col-md-6 text-end">
              <button type="button" class="btn btn-primary rounded" data-bs-toggle="modal" data-bs-target="#add_brand">
                Add Brand
              </button>
            </div>
          <?php } ?>

          <div class="col-md-12">
            <div class="page-header-title">
              <h2 class="mb-0">Brands</h2>
            </div>
          </div>

        </div>
      </div>
    </div>
    <!-- [ breadcrumb ] end -->


    <!-- [ Main Content ] start -->
    <div class="row">
      <div class="col-sm-12">
        <div class="ecom-wrapper">

          <div class="container py-4">
              <div class="row g-4">

                  <?php foreach($brands as $brand) { ?>

                  <div class="col-12 col-sm-6 col-md-4 col-lg-3" style="cursor: pointer;" onclick="window.location='<?= route('show.one.brands', $brand->id) ?>'">
                      <div class="card shadow-sm border-0 text-center h-100">

                          <div class="card-body d-flex flex-column justify-content-center align-items-center">

                              <div class="mb-3" 
                                  style="width: 100%; height: 150px; border-radius: 5px; overflow: hidden; border: 2px solid #ccc;">
                                  <img src="<?= asset('storage/' . $brand->logo) ?>" 
                                      alt="<?php echo $brand->name ?>" 
                                      style="width: 100%; height: 100%; object-fit: cover;">
                              </div>

                              <h5><?php echo $brand->name ?></h5>

                              <?php if((Auth::user()->account_type == "manager" || Auth::user()->account_type == "admin") && Auth::user()->status == "active"){ ?>
                                <div class="row">
                                  <div class="col">
                                    <a onclick="event.stopPropagation(); get_brand('{{ $brand->id }}')" class="me-3" style="cursor:pointer;">
                                      <svg xmlns="http://www.w3.org/2000/svg" fill="grey" viewBox="0 0 24 24" class="rounded size-6 edit-button" width="25" height="25">
                                          <path d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-8.4 8.4a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32l8.4-8.4Z" />
                                          <path d="M5.25 5.25a3 3 0 0 0-3 3v10.5a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3V13.5a.75.75 0 0 0-1.5 0v5.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V8.25a1.5 1.5 0 0 1 1.5-1.5h5.25a.75.75 0 0 0 0-1.5H5.25Z" />
                                      </svg>
                                    </a>
                                  </div>
                                    <div class="col">
                                      <form action="{{ route('destroy.brand', $brand->id) }}" method="POST" style="display:inline;" onclick="event.stopPropagation();">
                                        @csrf
                                        <button type="submit" style="background:none;border:none;padding:0;color:inherit;" onclick="return confirm('Are you sure you want to delete this brand and all of it\'s products?')">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="grey" class="rounded size-6 delete-button" width="25" height="25">
                                                <path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z" clip-rule="evenodd" />
                                            </svg>
                                        </button>
                                      </form>
                                    </div>
                                </div>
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



<!-- Add Brand Modal -->
<div class="modal fade" id="add_brand" tabindex="-1" aria-labelledby="add_brand_label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

        <form action="{{route('store.brand')}}" method="post" enctype="multipart/form-data">

            <div class="modal-header">
                <h1 class="modal-title fs-5" id="add_brand_label">Add Brand</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Brand Name</label>
                    <input type="text" class="form-control" name="name" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Brand Logo</label>
                    <input type="file" class="form-control" name="logo"
                    onchange="document.getElementById('logo_preview').src = window.URL.createObjectURL(this.files[0])">

                    <img id="logo_preview"
                         src=""
                         class="mt-2 rounded"
                         style="max-width:100px; display:none;"
                         onload="this.style.display='block'">
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save Brand</button>
            </div>

        </form>

        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="edit_brand" tabindex="-1" aria-labelledby="edit_brand_label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

        <form action="{{route('update.brand')}}" method="post" enctype="multipart/form-data">

            <div class="modal-header">
                <h1 class="modal-title fs-5" id="edit_brand_label">Edit Brand</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                @csrf

                <input type="hidden" id="edit_brand_id" name="brand_id">

                <div class="mb-3">
                    <label for="edit_brand_name" class="form-label">Brand Name</label>
                    <input type="text" class="form-control" id="edit_brand_name" name="name">
                </div>

                <div class="mb-3">
                    <label for="edit_brand_logo" class="form-label">Brand Logo</label>
                    <input type="file"
                           class="form-control"
                           id="edit_brand_logo"
                           name="logo"
                           onchange="document.getElementById('edit_brand_preview').src = window.URL.createObjectURL(this.files[0])">

                    <img id="edit_brand_preview"
                         src=""
                         alt="Preview"
                         class="mt-2 rounded"
                         style="max-width:100px; display:none;"
                         onload="this.style.display='block'">
                </div>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Update Brand</button>
            </div>

        </form>

        </div>
    </div>
</div>


<script>
  function get_brand(brand_id){
    $.ajax({
        url: "{{ url('/brands_edit') }}/" + brand_id,
        method: 'GET',

        success: function(response){

            document.getElementById("edit_brand_name").value = response.name;
            document.getElementById("edit_brand_id").value = response.id;

            var preview = document.getElementById("edit_brand_preview");

            if(response.logo){
                preview.src = "{{ asset('storage') }}/" + response.logo;
                preview.style.display = 'block';
            }else{
                preview.src = '';
                preview.style.display = 'none';
            }

            var editModal = new bootstrap.Modal(document.getElementById('edit_brand'));
            editModal.show();
        }
    });
  }
</script>


</body>
</html>