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
              <button class="btn btn-primary rounded" data-bs-toggle="modal" data-bs-target="#add_price">
                Add Price
              </button>
            </div>
          <?php } ?>

          <div class="col-md-12">
            <div class="page-header-title">
              <h2 class="mb-0">Product Prices</h2>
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

              <?php foreach ($prices as $price) { ?>

              <div class="col-3">
                <div class="card shadow-sm border-0 text-center h-100">

                  <div class="card-body">

                    <?php
                      $total_discount = ($price->price * $price->discount) / 100;
                      $total_price = ($price->price * $price->qnty) - $total_discount;
                    ?>
                    <h4 class="mb-2">Pricing Details:</h4>
                    <ul class="list-unstyled text-left fs-4">
                        <li>Quantity: <span class="text-primary"><?php echo $price->qnty ?> pieces</span></li>
                        <li>Unit Price: <span class="text-primary"><?php echo $price->price ?>$</span></li>
                        <li>Discount: <span class="text-primary"><?php echo $price->discount ?>%</span></li>
                        <li>Total Discount: <span class="text-primary"><?php echo $total_discount ?>$</span></li>
                        <li>Total Price: <span class="text-primary"><?php echo $total_price ?>$</span></li>
                    </ul>

                    <?php if((Auth::user()->account_type == "manager" || Auth::user()->account_type == "admin") && Auth::user()->status == "active"){ ?>
                      <form action="{{ route('destroy.price', $price->id) }}" method="POST"
                        style="display:inline;" onclick="event.stopPropagation();">
                        @csrf
                        <button type="submit" style="background:none;border:none;padding:0;color:inherit;"
                          onclick="return confirm('Are you sure you want to delete this price?')">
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


<!-- Add Price Modal -->
<div class="modal fade" id="add_price" tabindex="-1" aria-labelledby="add_price_label">

  <div class="modal-dialog">
    <div class="modal-content">

      <form action="{{route('store.price')}}" method="post">

        <div class="modal-header">
          <h1 class="modal-title fs-5" id="add_price_label">
            Add Price
          </h1>

          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

        </div>

        <div class="modal-body">

          @csrf

          <input type="hidden" value="<?php echo $product_id ?>" name="pr_id">
          <div class="form-group">
            <label class="form-label">Price</label>
            <input type="number" step="0.01" class="form-control" placeholder="Enter Price" name="price">
          </div>

          <div class="form-group">
            <label class="form-label">Quantity</label>
            <input type="number" class="form-control" placeholder="Enter Needed Quantity" name="quantity">
          </div>

          <div class="form-group">
            <label class="form-label">Discount</label>
            <input type="number" step="0.01" class="form-control" placeholder="Enter Discount Percentage" name="discount">
          </div>

        </div>

        <div class="modal-footer">

          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            Close
          </button>

          <button type="submit" class="btn btn-primary">
            Save Price
          </button>

        </div>

      </form>

    </div>
  </div>
</div>

</body>

</html>