<?php
  use App\Models\Brands;
  use App\Models\Products;
  use App\Models\Photo;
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
              <div class="col-md-12">
                <?php echo $bread_crumb ?>
              </div>
              <div class="col-md-12">
                <div class="page-header-title">
                  <h2 class="mb-0">Products</h2>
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
              <div class="ecom-content">
                <div class="row">
                  <?php foreach($products as $index => $product){ ?>
                    <div class="col-sm-6 col-xl-4" onclick="window.location='<?= route('products.show_details', $product->id) ?>'">
                      <div class="card product-card">
                        <div class="card-img-top">

                          <?php
                            $photo = Photo::where('pr_id', $product->id)->first();

                            if($photo){
                                echo '<img src="'.asset('storage/' . $photo->photo).'" alt="image" class="img-prod img-fluid" />';
                            }else{
                                echo '<img src="'.asset('storage/products_photos/no_image_available.png').'" alt="image" class="img-prod img-fluid" />';
                            }
                          ?>

                          <div class="card-body position-absolute end-0 top-0">
                              <div class="form-check prod-likes">
                                <input type="checkbox" 
                                      class="form-check-input" 
                                      onclick="event.stopPropagation()" 
                                      onchange="toggle_wishlist(<?= $product->id ?>, this)"
                                      <?php if(Auth::user()->wishlist->pluck('pr_id')->contains($product->id)){ echo 'checked'; } ?> />
                                <i data-feather="heart" class="prod-likes-icon"></i>
                              </div>
                          </div>
                          
                          <?php $is_in_cart = Auth::user()->cart->pluck('pr_id')->contains($product->id); ?>
                          <?php if(!$is_in_cart){ ?>
                            <form id="addCart{{ $product->id }}" action="{{ route('store.cart', $product->id) }}" method="POST">
                                @csrf

                                <div class="btn-prod-cart card-body position-absolute end-0 bottom-0"
                                    onclick="event.stopPropagation(); document.getElementById('addCart{{ $product->id }}').submit();">

                                    <div class="btn btn-warning">
                                        <svg class="pc-icon">
                                            <use xlink:href="#custom-bag"></use>
                                        </svg>
                                    </div>

                                </div>
                            </form>
                          <?php }else{ ?>
                              <form id="remove_cart_{{ $product->id }}" action="{{ route('destroy.cart', $product->id) }}" method="POST">
                                  @csrf

                                  <div class="btn-prod-cart card-body position-absolute end-0 bottom-0"
                                      onclick="event.stopPropagation(); document.getElementById('remove_cart_{{ $product->id }}').submit();">

                                      <div class="btn btn-warning x-delete">
                                          <svg class="pc-icon">
                                              <use xlink:href="#custom-bag"></use>
                                          </svg>
                                      </div>

                                  </div>
                              </form>
                          <?php } ?>
                        </div>
                        <div class="card-body">
                          <p class="prod-content mb-0 text-black"><?php echo $product->name ?>, <?php echo $product->model ?></p>

                          <?php
                            $brand = Brands::with('products')->find($product->brand_id);
                            $colors = Products::with('colors')->find($product->id);
                          ?>
                          <p class="prod-content mb-0 text-muted"><?php echo $brand->name ?></p>
                          <div class="d-flex align-items-center justify-content-between mt-2">
                            <h4 class="mb-0 text-truncate"><b>$<?php echo $product->price ?></b></h4>
                            <div class="prod-color">
                              <?php if($colors){ ?>
                                <?php foreach($colors->colors as $color){ ?>
                                  <span style="background-color: <?php echo $color->color; ?>;"></span>
                                <?php } ?>
                              <?php } ?>
                            </div>
                          </div>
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

    <style>
      .x-delete::after{
        content: "";
        height: 2px;
        width: 45px;
        background-color: #cb0000;
        border-radius: 10px;
        position: absolute;
        left: 27%;
        top: 49%;
        transform: rotate(-45deg);
      }
      .x-delete::before{
        content: "";
        height: 2px;
        width: 45px;
        background-color: #cb0000;
        border-radius: 10px;
        position: absolute;
        left: 27%;
        top: 49%;
        transform: rotate(45deg);
      }
      .ecom-wrapper,
      .ecom-content {
        flex: 1 1 100%;
        max-width: 100%;
      }
      .img-prod {
        width: 100%;
        height: auto;
        display: block;
        object-fit: cover;
      }
      .card-img-wrapper {
        position: relative;
        width: 100%;
        height: 250px;
        overflow: hidden;
      }
      .card-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
      }
    </style>

    <script>
      // scroll-block
      var tc = document.querySelectorAll('.scroll-block');
      for (var t = 0; t < tc.length; t++) {
        new SimpleBar(tc[t]);
      }
    </script>

    <script>
      function toggle_wishlist(product_id, checkbox) {
          let url = checkbox.checked 
              ? "{{ url('/add_to_wishlist') }}/" + product_id 
              : "{{ url('/remove_from_wishlist') }}/" + product_id;

          $.ajax({
              url: url,
              method: 'POST',
              data: {
                  _token: "{{ csrf_token() }}"
              },
              success: function(response) {
                  console.log(checkbox.checked ? 'Added to wishlist' : 'Removed from wishlist');
              },
              error: function() {
                  checkbox.checked = !checkbox.checked;
                  alert('Something went wrong. Please try again.');
              }
          });
      }
    </script>
    <!-- [Page Specific JS] end -->
  </body>
  <!-- [Body] end -->
</html>
