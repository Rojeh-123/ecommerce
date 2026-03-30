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
                  <button type="button" class="btn btn-primary rounded" data-bs-toggle="modal" data-bs-target="#add_category">
                    Add Category
                  </button>
                </div>
              <?php } ?>
              <div class="col-md-12">
                <div class="page-header-title">
                  <h2 class="mb-0">Sub Categories</h2>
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
                <table class="table table-hover rounded">
                  <thead>
                    <tr>
                      <th scope="col">Photo</th>
                      <th scope="col">Name</th>
                      <?php if(Auth::user()->account_type == 'admin' || Auth::user()->account_type == 'manager') { ?>
                        <th scope="col" class="text-center">Actions</th>
                      <?php } ?>
                    </tr>
                  </thead>
                  <tbody>
                  <?php if($categories->count() > 0){ ?>
                    <?php foreach($categories as $key => $category) { ?>
                    <tr onclick="window.location='<?= route('products.show_by_sub_category', $category->id) ?>'" style="cursor:pointer;">
                        
                        <td>
                            <img src="{{asset('storage/' . $category->photo)}}" alt="category photo" width="100" height="100" class="rounded">
                        </td>

                        <td><?php echo $category->name ?></td>

                        <?php if(Auth::user()->account_type == 'admin' || Auth::user()->account_type == 'manager') { ?>
                          <td class="text-center" onclick="event.stopPropagation();">

                              <a onclick="event.stopPropagation(); get_main_category('{{ $category->id }}')" class="me-3" style="cursor:pointer;">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="grey" viewBox="0 0 24 24" class="rounded size-6 edit-button" width="25" height="25">
                                    <path d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-8.4 8.4a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32l8.4-8.4Z" />
                                    <path d="M5.25 5.25a3 3 0 0 0-3 3v10.5a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3V13.5a.75.75 0 0 0-1.5 0v5.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V8.25a1.5 1.5 0 0 1 1.5-1.5h5.25a.75.75 0 0 0 0-1.5H5.25Z" />
                                </svg>
                              </a>

                              <form action="{{route('sub_category.destroy', $category->id)}}" method="POST" style="display:inline;" onclick="event.stopPropagation();">
                                  @csrf
                                  <button type="submit" style="background:none;border:none;padding:0;color:inherit;" onclick="return confirm('Are you sure you want to delete this category?')">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="grey" class="rounded size-6 delete-button" width="25" height="25">
                                        <path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 0 1 3.878.512.75.75 0 1 1-.256 1.478l-.209-.035-1.005 13.07a3 3 0 0 1-2.991 2.77H8.084a3 3 0 0 1-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 0 1-.256-1.478A48.567 48.567 0 0 1 7.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 0 1 3.369 0c1.603.051 2.815 1.387 2.815 2.951Zm-6.136-1.452a51.196 51.196 0 0 1 3.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 0 0-6 0v-.113c0-.794.609-1.428 1.364-1.452Zm-.355 5.945a.75.75 0 1 0-1.5.058l.347 9a.75.75 0 1 0 1.499-.058l-.346-9Zm5.48.058a.75.75 0 1 0-1.498-.058l-.347 9a.75.75 0 0 0 1.5.058l.345-9Z" clip-rule="evenodd" />
                                    </svg>
                                  </button>
                              </form>

                          </td>
                        <?php } ?>
                    </tr>
                    <?php } ?>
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

    <?php if((Auth::user()->account_type == "manager" || Auth::user()->account_type == "admin") && Auth::user()->status == "active"){ ?>
      <!-- Modal -->
      <div class="modal fade" id="add_category" tabindex="-1" aria-labelledby="add_category_label" aria-hidden="true">
          <div class="modal-dialog">
              <div class="modal-content">
              <form action="{{route('sub_categories.store')}}" method="post" enctype="multipart/form-data">
                  <div class="modal-header">
                      <h1 class="modal-title fs-5" id="add_category_label">Add Category</h1>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                          @csrf
                          <div class="mb-3">
                              <label for="name" class="form-label">Name</label>
                              <input type="text" class="form-control" id="name" name="name">
                          </div>
                          <div class="mb-3">
                            <label for="main_category" class="form-label">Main Category</label>
                            <select class="form-select" aria-label="main category selection" name="main_category" id="main_category">
                              <option disabled selected>Open this select menu</option>
                              <?php foreach($main_categories as $key => $category){ ?>
                                <option value="<?php echo $category->id ?>"><?php echo $category->name ?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <div class="mb-3">
                              <label for="photo" class="form-label">Photo</label>
                              <input type="file" class="form-control" id="photo" name="photo" onchange="document.getElementById('add_preview').src = window.URL.createObjectURL(this.files[0])">
                              <img id="add_preview" src="" alt="Preview" class="mt-2 rounded" style="max-width: 100px; display: none;" onload="this.style.display='block'">
                          </div>
                  </div>
                  <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                      <button type="submit" class="btn btn-primary">Save Category</button>
                  </div>
              </form>
              </div>
          </div>
      </div>

      <!-- Modal -->
      <div class="modal fade" id="edit_category" tabindex="-1" aria-labelledby="edit_category_label" aria-hidden="true">
          <div class="modal-dialog">
              <div class="modal-content">
              <form action="{{route('sub_categories.update')}}" method="post" enctype="multipart/form-data">
                  <div class="modal-header">
                      <h1 class="modal-title fs-5" id="edit_category_label">Edit Category</h1>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                          @csrf

                          <input type="hidden" id="edit_category_id" name="category_id">
                          <div class="mb-3">
                              <label for="edit_name" class="form-label">Name</label>
                              <input type="text" class="form-control" id="edit_name" name="name">
                          </div>
                          <div class="mb-3">
                            <label for="edit_main_category" class="form-label">Main Category</label>
                            <select class="form-select" aria-label="main category selection" name="main_category" id="edit_main_category">
                              <?php foreach($main_categories as $key => $category){ ?>
                                <option value="<?php echo $category->id ?>"><?php echo $category->name ?></option>
                              <?php } ?>
                            </select>
                          </div>
                          <div class="mb-3">
                              <label for="edit_photo" class="form-label">Photo</label>
                              <input type="file" class="form-control" id="edit_photo" name="photo" onchange="document.getElementById('edit_preview').src = window.URL.createObjectURL(this.files[0])">
                              <img id="edit_preview" src="" alt="Preview" class="mt-2 rounded" style="max-width: 100px; display: none;" onload="this.style.display='block'">
                          </div>
                  </div>
                  <div class="modal-footer">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                      <button type="submit" class="btn btn-primary">Update Category</button>
                  </div>
              </form>
              </div>
          </div>
      </div>
    <?php } ?>

    <script>
        function get_main_category(category_id){
            $.ajax({
                url: "{{ url('/sub_category_edit') }}/" + category_id,
                method: 'GET',
                success: function(response) {

                    document.getElementById("edit_name").value = response.name;
                    document.getElementById("edit_category_id").value = response.id;
                    document.getElementById("edit_main_category").value = response.main_category_id;


                    var preview = document.getElementById("edit_preview");

                    if (response.photo) {
                        preview.src = "{{ asset('storage') }}/" + response.photo;
                        preview.style.display = 'block';
                    } else {
                        preview.src = '';
                        preview.style.display = 'none';
                    }

                    var editModal = new bootstrap.Modal(document.getElementById('edit_category'));
                    editModal.show();
                }
            });
        }
    </script>

  </body>
  <!-- [Body] end -->
</html>
