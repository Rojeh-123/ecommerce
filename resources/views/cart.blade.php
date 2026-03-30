<?php
  use App\Models\Brands;
  use App\Models\Photo;
  use App\Models\Products;
  use App\Models\Cart;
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
                  <h2 class="mb-0">Cart Products</h2>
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
                  <?php foreach($cart_products as $index => $cart_item){ ?>
                    <?php $product = $cart_item->product; ?>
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
                                      {{ Auth::user()->wishlist->pluck('pr_id')->contains($product->id) ? 'checked' : '' }} />
                                <i data-feather="heart" class="prod-likes-icon"></i>
                              </div>
                          </div>
                          <?php $is_in_cart = Auth::user()->cart->pluck('pr_id')->contains($product->id); ?>

                          <?php if($is_in_cart){ ?>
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

                          @if($cart_item->color || $cart_item->size)
                            <div class="small text-muted mt-1">
                              @if($cart_item->color)
                                <span class="me-2">Color: <i class="fas fa-circle" style="color:{{ $cart_item->color }};"></i></span>
                              @endif
                              @if($cart_item->size)
                                <span>Size: <strong>{{ $cart_item->size }}</strong></span>
                              @endif
                            </div>
                          @endif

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


                          <div class="form-group row mt-3 mb-0 text-center" onclick="event.stopPropagation()">
                            <div class="col-12">
                              <div class="btn-group btn-group-sm mb-2 border" role="group">
                                <button type="button" id="decrease" onclick="decreaseValue('number', <?php echo $product->id ?>)" class="btn btn-link-secondary"
                                  ><i class="ti ti-minus"></i
                                ></button>
                                <input
                                  class="wid-50 text-center border-0 m-0 form-control rounded-0 shadow-none"
                                  type="text"
                                  id="number"
                                  value="<?php echo $cart_item->qnty ?>"
                                />
                                <button type="button" id="increase" onclick="increaseValue('number', <?php echo $product->id ?>)" class="btn btn-link-secondary"
                                  ><i class="ti ti-plus"></i
                                ></button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  <?php } ?>

                </div>

                <?php if(count($cart_products) > 0): ?>
                <div class="row mt-4">
                  <div class="col-12 text-end">
                    <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#checkoutModal">
                      Proceed to Checkout
                    </button>
                  </div>
                </div>

                <!-- Checkout Modal -->
                <div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
                  <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="checkoutModalLabel">Checkout Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <form action="{{ route('customer.orders.store') }}" method="POST">
                        @csrf
                        <div class="modal-body text-start">
                          <div class="row">
                            <div class="col-md-6 mb-3">
                              <label class="form-label">Delivery Name</label>
                              <input type="text" name="delivery_name" class="form-control" value="{{ Auth::user()->full_name ?? Auth::user()->username }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                              <label class="form-label">Delivery Number (Phone)</label>
                              <input type="text" name="delivery_number" class="form-control" value="{{ Auth::user()->mobile_number }}" placeholder="Phone Number" required>
                            </div>
                            <div class="col-md-6 mb-3">
                              <label class="form-label">Delivery Area <small class="text-muted">(Required)</small></label>
                              <select name="area_id" class="form-select" required>
                                <?php
                                  $user_addresses = \App\Models\Customer_address::with('area')->where('customer_id', Auth::id())->get();
                                ?>
                                @if($user_addresses->count() > 0)
                                  @foreach($user_addresses as $address)
                                    @if($address->area)
                                      <option value="{{ $address->area_id }}">{{ $address->address_label }} - {{ $address->area->name ?? 'Area ' . $address->area_id }}</option>
                                    @endif
                                  @endforeach
                                @else
                                  <?php $all_areas = \App\Models\Area::all(); ?>
                                  <option value="" disabled selected>Select Area</option>
                                  @foreach($all_areas as $area)
                                    <option value="{{ $area->id }}">{{ $area->name }}</option>
                                  @endforeach
                                @endif
                              </select>
                            </div>
                            <div class="col-md-6 mb-3">
                              <label class="form-label">Payment Method</label>
                              <select name="payment_method" class="form-select" required>
                                <?php $payment_methods = \App\Models\Payment_method::all(); ?>
                                @if($payment_methods->count() > 0)
                                  @foreach($payment_methods as $method)
                                    <option value="{{ strtolower(str_replace(' ', '_', $method->name)) }}">{{ $method->name }}</option>
                                  @endforeach
                                @else
                                  <option value="cash_on_delivery">Cash on Delivery</option>
                                @endif
                              </select>
                            </div>
                            <div class="col-12 mb-3">
                              <label class="form-label">Order Notes (Optional)</label>
                              <textarea name="notes" class="form-control" rows="2" placeholder="Any special requests?"></textarea>
                            </div>
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                          <button type="submit" class="btn btn-primary">Place Order</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
                <?php endif; ?>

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
                location.reload();
              },
              error: function() {
                  checkbox.checked = !checkbox.checked;
                  alert('Something went wrong. Please try again.');
              }
          });
      }
    </script>

    <script>
      // scroll-block
      var tc = document.querySelectorAll('.scroll-block');
      for (var t = 0; t < tc.length; t++) {
        new SimpleBar(tc[t]);
      }
      // quantity start
      function increaseValue(temp, product_id) {
        $.ajax({
            url: "{{ url('/change_qnty') }}/" + product_id + "/increase",
            method: 'Post',
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response){
              var value = parseInt(document.getElementById(temp).value, 10);
              value = isNaN(value) ? 0 : value;
              value++;
              document.getElementById(temp).value = value;
            }
        });
      }

      function decreaseValue(temp, product_id) {
        $.ajax({
            url: "{{ url('/change_qnty') }}/" + product_id + "/decrease",
            method: 'Post',
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response){
              var value = parseInt(document.getElementById(temp).value, 10);
              value = isNaN(value) ? 0 : value;
              value < 1 ? (value = 1) : '';
              value--;
              document.getElementById(temp).value = value;
            }
        });
      }
      // quantity end
    </script>
    <!-- [Page Specific JS] end -->

  </body>
  <!-- [Body] end -->
</html>
