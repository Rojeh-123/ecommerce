@include('sidebar')
  <!-- [ Main Content ] start -->
  <div class="pc-container">
    <div class="pc-content">
      <!-- [ breadcrumb ] start -->
      <div class="page-header">
        <div class="page-block">
          <div class="row align-items-center">
            <div class="col-md-12">
              <?php echo $bread_crumb ?>
            </div>
            <div class="col-md-12">
              <div class="page-header-title">
                <h2 class="mb-0">Add New Product</h2>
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
            <div class="card-body">
            <form action="{{route('products.store')}}" method="post" enctype="multipart/form-data">
              @csrf

              <div class="row">

                <div class="col">
                  <div class="form-group">
                    <label class="form-label">Product Name</label>
                    <input type="text" class="form-control" placeholder="Enter Product Name" name="name">
                  </div>
                </div>

                <div class="col">
                  <div class="form-group">
                    <label class="form-label">Product Model</label>
                    <input type="text" class="form-control" placeholder="Enter Product Model" name="model">
                  </div>
                </div>

              </div>

              <div class="row">

                <div class="col">
                  <div class="form-group">
                    <label class="form-label">Product Price</label>
                    <input type="number" step="0.01" class="form-control" placeholder="Enter Product Price" name="price">
                  </div>
                </div>

                <div class="col">
                  <div class="form-group">
                    <label class="form-label">Product Brand</label>
                    <select class="form-control" onchange="get_sub_categories(this.value)" name="brand_id">
                      <option disabled selected value="">Select Brand</option>
                      <?php foreach($brands as $brand) { ?>
                        <option value="<?php echo $brand->id ?>"><?php echo $brand->name ?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>

              </div>

              <div class="row">

                <div class="col">
                  <div class="form-group">
                    <label class="form-label">Main Category</label>
                    <select class="form-control" onchange="get_sub_categories(this.value)" name="main_category_id">
                      <option disabled selected value="">Select Main Category</option>
                      <?php foreach($categories as $category) { ?>
                        <option value="<?php echo $category->id ?>"><?php echo $category->name ?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>

                <div class="col">
                  <div class="form-group">
                    <label class="form-label">Sub Category</label>
                    <select class="form-control" aria-label="Small select example" id="sub_option" name="sub_category_id">
                      <option disabled selected>Select Sub Category</option>
                    </select>
                  </div>
                </div>

              </div>

              <div class="row">
                
                <div class="col">
                  <div class="form-group">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" placeholder="Enter Product Description" name="description"></textarea>
                  </div>
                </div>

                <div class="col mt-5">
                  <div class="form-group">
                      <label class="btn btn-outline-secondary" for="flupld" id="file-name">
                          <i class="ti ti-upload me-2"></i> Upload Datasheet
                      </label>

                      <input type="file" id="flupld" class="d-none" name="datasheet">
                  </div>
                </div>

              </div>

              <div class="row">
                
                <div class="col">
                  <div class="form-group">
                    <label class="form-label">Quantity</label>
                    <input class="form-control" placeholder="Enter Inventory Quantity" type="number" name="qnty">
                  </div>
                </div>

                <div class="col">
                  <div class="text-center btn-page mb-0 mt-4">
                    <button type="submit" class="btn btn-primary">Add new Product</button>
                  </div>
                </div>

              </div>

            </form>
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

<script>
  function get_sub_categories(main_category_id) {
    if (!main_category_id) {
      $('#sub_option').html('<option selected disabled value="">Select Sub Category</option>');
      return;
    }
    $.ajax({
      type: "GET",
      url: "{{ url('/Products/get_sub_categories_by_main_category_id') }}/" + main_category_id,
      dataType: "json",
      success: function(data) {
        var length = data.length;
        var elements = '<option selected disabled value="">Select Sub Category</option>';
        for (var i = 0; i < length; i++) {
          elements += "<option value='" + data[i]["id"] + "'>" + data[i]["name"] + "</option>";
        }
        $("#sub_option").html(elements);
      },
      error: function(req, err) {
        console.error("AJAX Error:", err);
        console.error("Response:", req.responseText);
      }
    })
  }
</script>

<script>
  document.getElementById('flupld').addEventListener('change', function () {
      let fileName = this.files[0]?.name || "No file chosen";
      document.getElementById('file-name').textContent = fileName;
  });
</script>

</body>
<!-- [Body] end -->

</html>
