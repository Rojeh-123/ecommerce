<?php
  use Illuminate\Support\Facades\Auth;
  use App\Models\User;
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
                  <h2 class="mb-0">Product Details</h2>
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
                <div class="row">

                <!-- images section -->
                  <div class="col-md-6">
                    <div class="sticky-md-top product-sticky">
                      <div id="carouselExampleCaptions" class="carousel slide ecomm-prod-slider" data-bs-ride="carousel">
                        <div class="carousel-inner bg-light rounded position-relative">

                          <!-- whishlist heart -->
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

                          <!-- carousel images -->
                          @if(count($photos) > 0)
                              @foreach($photos as $index => $photo)
                                  <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                    <img src="{{ asset('storage/' . $photo->photo) }}" class="d-block w-100" alt="Product images" />
                                  </div>
                              @endforeach
                          @else
                              <div class="carousel-item active">
                                <img src="{{ asset('storage/products_photos/no_image_available.png') }}" class="d-block w-100" alt="Product images" />
                              </div>
                          @endif
                                                </div>

                        <!-- small images / indicators -->
                        <ol class="carousel-indicators position-relative product-carousel-indicators my-sm-3 mx-0">
                          @if(count($photos) > 0)
                              @foreach($photos as $index => $photo)
                                  <li data-bs-target="#carouselExampleCaptions" data-bs-slide-to="{{ $index }}" class="w-25 h-auto {{ $loop->first ? 'active' : '' }}">
                                    <img src="{{ asset('storage/' . $photo->photo) }}" class="d-block wid-50 rounded" alt="Product images" />
                                  </li>
                              @endforeach
                          @else
                              <li data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="w-25 h-auto active">
                                <img src="{{ asset('storage/products_photos/no_image_available.png') }}" class="d-block wid-50 rounded" alt="Product images" />
                              </li>
                          @endif
                        </ol>

                      </div>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <?php if($product->qnty > 5){ ?>
                      <span class="badge bg-success f-14">In stock</span>
                    <?php }elseif($product->qnty == 0 || $product->qnty == null){ ?>
                      <span class="badge bg-danger f-14">Out Of stock</span>
                    <?php }else{ ?>
                      <span class="badge bg-warning f-14"><?php echo $product->qnty ?> Left</span>
                    <?php } ?>

                    <h5 class="my-3"><?php echo $product->model ?></h5>
                    <?php
                      $rating = round($avg_rating * 2) / 2;
                    ?>

                    <div class="star f-18 mb-3">
                        <?php for($i = 1; $i <= 5; $i++){ ?>
                            <?php if($rating >= $i){ ?>
                                <i class="fas fa-star text-warning"></i>
                            <?php }elseif($rating + 0.5 == $i){ ?>
                                <i class="fas fa-star-half-alt text-warning"></i>
                            <?php }else{ ?>
                                <i class="far fa-star text-muted"></i>
                            <?php } ?>
                        <?php } ?>
                        <span class="text-sm text-muted"><?php echo number_format($avg_rating, 1) ?></span>
                    </div>

                    <h5 class="mt-4 mb-3">Offer</h5>

                    <!-- offers and prices section -->
                    <div class="offer-check-block">
                      <?php foreach($prices as $index => $price){ ?>
                        <div class="offer-check border rounded p-3 mb-3 shadow-sm">
                          <div class="form-check d-flex align-items-start">
                            <input 
                              type="radio" 
                              name="price_option" 
                              class="form-check-input me-3" 
                              id="priceOption<?php echo $index ?>" 
                              <?php echo $index === 0 ? 'checked' : '' ?>
                            />
                            <label class="form-check-label flex-grow-1" for="priceOption<?php echo $index ?>">
                              <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="h6 mb-0"><?php echo htmlspecialchars($price->name ?? 'Offer') ?></span>
                                <?php if($price->discount > 0){ ?>
                                  <span class="badge bg-success"><?php echo $price->discount ?>% OFF</span>
                                <?php } ?>
                              </div>
                              <div class="text-muted mb-1">
                                Buy <?php echo htmlspecialchars($price->qnty ?? 'N/A') ?> units
                              </div>
                              <div class="h6 mb-0 text-primary">
                                <?php echo number_format($price->price, 2) ?>$
                              </div>
                            </label>
                          </div>
                        </div>
                      <?php } ?>
                    </div>

                    <h5 class="mt-4 mb-3 f-w-500">About this item</h5>
                    <ul>
                      <pre class="text-lg"><?php echo $product->description ?></pre>
                    </ul>

                    <!-- colors section -->
                    <div class="form-group row">
                      <label class="col-form-label col-lg-3 col-sm-12">Colors <span class="text-danger">*</span></label>
                      <div class="col-lg-6 col-md-12 col-sm-12 d-flex align-items-center">
                        <?php foreach($colors as $index => $color){ ?>
                          <div class="form-check form-check-inline color-checkbox mb-0">
                            <input class="form-check-input" type="radio" value="<?php echo $color->color ?>" name="product_color" <?php if($index == 0){ echo "checked";} ?> />
                            <i class="fas fa-circle" style="color:<?php echo $color->color ?>;"></i>
                          </div>
                        <?php } ?>
                      </div>
                    </div>

                    <!-- sizes section -->
                    <div class="form-group row align-items-center">
                      <label class="col-form-label col-lg-3 col-sm-12">
                        <span class="d-block">Size</span>
                      </label>
                      <div class="col-lg-9 col-md-12 col-sm-12">
                        <div class="row g-2">
                          <?php foreach($sizes as $index => $size){ ?>
                            <div class="col-auto">
                              <input type="radio" class="btn-check" id="<?php echo "size" . $index ?>" name="product_size" value="<?php echo $size->size ?>" <?php if($index == 0){ echo "checked";} ?> />
                              <label class="btn btn-sm btn-light-primary" for="<?php echo "size" . $index ?>"><?php echo $size->size ?></label>
                            </div>
                          <?php } ?>
                        </div>
                      </div>
                    </div>

                    <div class="form-group row">
                      <label class="col-form-label col-lg-3 col-sm-12">Quantity <span class="text-danger">*</span></label>
                      <div class="col-lg-6 col-md-12 col-sm-12">
                        <div class="btn-group btn-group-sm mb-2 border" role="group">
                          <button type="button" id="decrease" onclick="decreaseValue('number')" class="btn btn-link-secondary"
                            ><i class="ti ti-minus"></i
                          ></button>
                          <input
                            class="wid-50 text-center border-0 m-0 form-control rounded-0 shadow-none"
                            type="text"
                            id="number"
                            value="0"
                          />
                          <button type="button" id="increase" onclick="increaseValue('number')" class="btn btn-link-secondary"
                            ><i class="ti ti-plus"></i
                          ></button>
                        </div>
                      </div>
                    </div>

                    <h3 class="mb-4">
                      <b>$<?php echo $product->price ?></span>
                    </h3>

                    <?php $is_in_cart = Auth::user()->cart->pluck('pr_id')->contains($product->id); ?>

                    <div class="row">
                      <div class="col-6">
                        <div class="d-grid">
                          <button type="button" class="btn btn-primary w-100">Buy Now</button>
                        </div>
                      </div>

                      <div class="col-6">
                        <div class="d-grid">

                          <?php if(!$is_in_cart){ ?>
                            <form id="addCartBtn{{ $product->id }}" 
                                  action="{{ route('store.cart', $product->id) }}" 
                                  method="POST"
                                  class="w-100">
                              @csrf
                              <button type="button"
                                      class="btn btn-outline-secondary w-100"
                                      onclick="submitCartForm({{ $product->id }})">
                                Add to cart
                              </button>
                            </form>
                          <?php }else{ ?>
                            <form id="removeCartBtn{{ $product->id }}" 
                                  action="{{ route('destroy.cart', $product->id) }}" 
                                  method="POST"
                                  class="w-100">
                              @csrf
                              <button type="button"
                                      class="btn btn-outline-danger w-100"
                                      onclick="document.getElementById('removeCartBtn{{ $product->id }}').submit();">
                                Remove from cart
                              </button>
                            </form>
                          <?php } ?>

                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <?php if((Auth::user()->account_type == "manager" || Auth::user()->account_type == "admin") && Auth::user()->status == "active"){ ?>
                <div class="container-fluid mb-3">
                  <div class="row">
                    <div class="col">
                      <button type="button" class="btn btn-primary rounded w-100" data-bs-toggle="modal" data-bs-target="#edit_modal">
                        Edit
                      </button>
                    </div>

                    <div class="col">
                      <button type="button" class="btn btn-primary rounded w-100" onclick="window.location='<?= route('show.photos', $product->id) ?>'">
                        Photos
                      </button>
                    </div>

                    <div class="col">
                      <button type="button" class="btn btn-primary rounded w-100" onclick="window.location='<?= route('show.colors', $product->id) ?>'">
                        Colors
                      </button>
                    </div>

                    <div class="col">
                      <button type="button" class="btn btn-primary rounded w-100" onclick="window.location='<?= route('show.sizes', $product->id) ?>'">
                        sizes
                      </button>
                    </div>

                    <div class="col">
                      <button type="button" class="btn btn-primary rounded w-100" onclick="window.location='<?= route('show.packagings', $product->id) ?>'">
                        Packaging
                      </button>
                    </div>

                    <div class="col">
                      <button type="button" class="btn btn-primary rounded w-100" onclick="window.location='<?= route('show.prices', $product->id) ?>'">
                        Prices
                      </button>
                    </div>

                    <div class="col">
                      <form action="{{ route('product.destroy', $product->id) }}" method="POST"
                        onsubmit="return confirm('Do you really want to delete this product permanently?')">
                        @csrf
                        <button type="submit" class="btn btn-danger rounded w-100">
                            Delete
                        </button>
                      </form>
                    </div>
                  </div>
                </div>
              <?php } ?>
            </div>
            <div class="card">
              <div class="card-header pb-0">
                <ul class="nav nav-tabs profile-tabs mb-0" id="myTab" role="tablist">
                  <li class="nav-item">
                    <a
                      class="nav-link fs-5 active"
                      id="ecomtab-tab-1"
                      data-bs-toggle="tab"
                      href="#ecomtab-1"
                      role="tab"
                      aria-controls="ecomtab-1"
                      aria-selected="true"
                      >Specifications
                    </a>
                  </li>
                  <li class="nav-item">
                    <a
                      class="nav-link fs-5"
                      id="ecomtab-tab-2"
                      data-bs-toggle="tab"
                      href="#ecomtab-2"
                      role="tab"
                      aria-controls="ecomtab-2"
                      aria-selected="true"
                      >Packaging
                    </a>
                  </li>
                  <li class="nav-item">
                    <a
                      class="nav-link fs-5"
                      id="ecomtab-tab-3"
                      data-bs-toggle="tab"
                      href="#ecomtab-3"
                      role="tab"
                      aria-controls="ecomtab-3"
                      aria-selected="true"
                      >Reviews<span class="badge bg-light-primary rounded-pill px-2 ms-2"><?= $total_count ?></span>
                    </a>
                  </li>
                </ul>
              </div>
              <div class="card-body">
                <div class="tab-content">
                  <div class="tab-pane active" id="ecomtab-1" role="tabpanel" aria-labelledby="ecomtab-tab-1">
                    <div class="row">
                        <h5>Product Details & Specifications:</h5>
                        <hr class="my-3" />
                      <div class="col-md-6">
                        <div class="table-responsive">
                          <table class="table">
                            <tbody>
                              <tr>
                                <td class="text-muted py-1">Name :</td>
                                <td class="py-1"><?= $product->name ?></td>
                              </tr>
                              <tr>
                                <td class="text-muted py-1">Model :</td>
                                <td class="py-1"><?= $product->model ?></td>
                              </tr>
                              <tr>
                                <td class="text-muted py-1">Main Category :</td>
                                <td class="py-1"><?= $main_category->name ?></td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="table-responsive">
                          <table class="table">
                            <tbody>
                              <tr>
                                <td class="text-muted py-1">Brand :</td>
                                <td class="py-1"><?= $brand->name ?></td>
                              </tr>
                              <tr>
                                <td class="text-muted py-1">Price :</td>
                                <td class="py-1">$<?= $product->price ?></td>
                              </tr>
                              <tr>
                                <td class="text-muted py-1">Sub Category :</td>
                                <td class="py-1"><?= $sub_category->name ?></td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="tab-pane" id="ecomtab-2" role="tabpanel" aria-labelledby="ecomtab-tab-2">
                    <?php foreach($packagings as $index => $packaging){ ?>
                      <div class="card">
                        <div class="card-body">
                          <div class="media align-items-start">
                            <div class="media-body ms-3">
                              <h6 class="mb-1"><?= $packaging->name ?> :</h6>
                              <hr/>
                              <p class="mb-0 text-muted mt-1">
                                <?= $packaging->details ?>
                              </p>
                            </div>
                          </div>
                        </div>
                      </div>
                    <?php } ?>
                  </div>
                  <div class="tab-pane" id="ecomtab-3" role="tabpanel" aria-labelledby="ecomtab-tab-3">
                    <div class="card">
                        <div class="card-body">

                            <div class="row">

                                <!-- LEFT SIDE -->
                                <div class="col-lg-6 d-flex flex-column">

                                    <!-- Rating Summary -->
                                    <div class="card flex-fill mb-3">
                                        <div class="card-body d-flex flex-column justify-content-center">

                                            <h2 class="mb-3">
                                                <b><?= number_format($avg_rating, 1) ?><small class="text-muted f-18">/5</small></b>
                                            </h2>

                                            <p class="mb-2 text-muted">Based on <?= $total_count ?> reviews</p>

                                            <div class="star f-20">
                                                <?php for($i = 1; $i <= 5; $i++){ ?>
                                                    <?php if($rating >= $i){ ?>
                                                        <i class="fas fa-star text-warning"></i>
                                                    <?php }elseif($rating + 0.5 == $i){ ?>
                                                        <i class="fas fa-star-half-alt text-warning"></i>
                                                    <?php }else{ ?>
                                                        <i class="far fa-star text-muted"></i>
                                                    <?php } ?>
                                                <?php } ?>
                                            </div>

                                        </div>
                                    </div>

                                    <!-- Progress Bars -->
                                    <div class="card flex-fill">
                                        <div class="card-body d-flex flex-column justify-content-center">

                                          <?php foreach($stars_count as $star => $count){ 
                                              $percent = $total_count > 0 ? ($count / $total_count) * 100 : 0;
                                          ?>
                                              <div class="row align-items-center my-2">
                                                  <div class="col">
                                                      <div class="progress" style="height: 4px">
                                                          <div class="progress-bar bg-warning" style="width: <?= $percent ?>%"></div>
                                                      </div>
                                                  </div>
                                                  <div class="col-auto">
                                                      <p class="mb-0 text-muted"><?= $star ?> Stars (<?= $count ?>)</p>
                                                  </div>
                                              </div>
                                          <?php } ?>

                                        </div>
                                    </div>

                                </div>

                                <!-- RIGHT SIDE -->
                                <div class="col-lg-6">
                                    <div class="card h-100">
                                        <div class="card-body d-flex flex-column justify-content-center">

                                          <form id="rateForm" action="{{ route('store.rate') }}" method="POST">
                                              @csrf

                                              <input type="hidden" name="pr_id" value="<?= $product->id ?>">
                                              <input type="hidden" name="status" value="1">

                                              <h5 class="mb-3">Add Your Review</h5>

                                              <h2 class="mb-3">
                                                  <b id="rate_value">0</b>
                                                  <small class="text-muted f-18">/5</small>
                                              </h2>

                                              <div class="star mb-3 f-20">
                                                  <i class="far fa-star text-warning star-item" data-value="1"></i>
                                                  <i class="far fa-star text-warning star-item" data-value="2"></i>
                                                  <i class="far fa-star text-warning star-item" data-value="3"></i>
                                                  <i class="far fa-star text-warning star-item" data-value="4"></i>
                                                  <i class="far fa-star text-warning star-item" data-value="5"></i>
                                              </div>

                                              <input type="hidden" name="rate" id="rate_input" required>

                                              <div class="mb-3">
                                                  <textarea name="comment" class="form-control" placeholder="Write your review..." rows="3"></textarea>
                                              </div>

                                              <button type="submit" class="btn btn-primary w-100" id="submitBtn">
                                                  Submit Review
                                              </button>

                                              <!-- رسالة -->
                                              <div id="responseMsg" class="mt-2"></div>
                                          </form>

                                        </div>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                    
                    <?php foreach($rates as $index => $rate){ ?>
                      <?php
                        $Customer = User::with('rate')->where('id', $rate->customer_id)->first();
                      ?>
                      <div class="card">
                        <div class="card-body">
                          <div class="media align-items-start">
                            <div class="chat-avtar">
                              <img class="img-radius img-fluid wid-40" src="<?= asset('storage/'. $Customer->photo) ?>" alt="User image" />
                            </div>
                            <div class="media-body ms-3">
                              <h6 class="mb-1"><?= $Customer->username ?></h6>
                              <p class="text-muted text-sm mb-1"><?= $rate->updated_at->diffForHumans() ?></p>
                              <div class="star">
                                <?php for($i = 1; $i <= 5; $i++){ ?>
                                    <?php if($rate->rate >= $i){ ?>
                                        <i class="fas fa-star text-warning"></i>
                                    <?php }elseif($rate->rate + 0.5 == $i){ ?>
                                        <i class="fas fa-star-half-alt text-warning"></i>
                                    <?php }else{ ?>
                                        <i class="far fa-star text-muted"></i>
                                    <?php } ?>
                                <?php } ?>
                              </div>
                              <p class="mb-0 text-muted mt-1">
                                <?= $rate->comment ?>
                              </p>
                            </div>
                          </div>
                        </div>
                      </div>
                    <?php } ?>

                    <div class="text-center mt-3">
                      <?= $rates->links('pagination::bootstrap-5') ?>
                    </div>

                  </div>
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

    <!-- Modal -->
    <div class="modal fade" id="edit_modal" tabindex="-1" aria-labelledby="edit_modal_label" aria-hidden="true">
      <div class="modal-dialog">
        <form action="{{route('products.update')}}" enctype="multipart/form-data" method="post">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="edit_modal_label">Edit Product</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              @csrf
              <input type="hidden" value="<?php echo $product->id ?>" name="id">

              <div class="row">

                <div class="col">
                  <div class="form-group">
                    <label class="form-label">Product Name</label>
                    <input type="text" class="form-control" placeholder="Enter Product Name" value="<?php echo $product->name ?>" name="name">
                  </div>
                </div>

                <div class="col">
                  <div class="form-group">
                    <label class="form-label">Product Model</label>
                    <input type="text" class="form-control" placeholder="Enter Product Model" value="<?php echo $product->model ?>" name="model">
                  </div>
                </div>

              </div>

              <div class="row">

                <div class="col">
                  <div class="form-group">
                    <label class="form-label">Product Price</label>
                    <input type="number" step="0.01" class="form-control" placeholder="Enter Product Price" value="<?php echo $product->price ?>" name="price">
                  </div>
                </div>

                <div class="col">
                  <div class="form-group">
                    <label class="form-label">Product Brand</label>
                    <select class="form-control" onchange="get_sub_categories(this.value)" name="brand_id">
                      <option disabled selected value="">Select Brand</option>
                      <?php foreach($brands as $brand) { ?>
                        <option value="<?php echo $brand->id ?>" <?php if($brand->id == $product->brand_id){ echo "selected"; } ?> ><?php echo $brand->name ?></option>
                      <?php } ?>
                    </select>
                  </div>
                </div>

              </div>

              <div class="row">

                <div class="col">
                  <div class="form-group">
                    <label class="form-label">Main Category</label>
                    <select class="form-control" id="main_category" onchange="get_sub_categories(this.value)" name="main_category_id">
                      <option disabled selected value="">Select Main Category</option>
                      <?php foreach($categories as $category) { ?>
                        <option value="<?php echo $category->id ?>" <?php if($category->id == $product->main_category_id){ echo "selected"; } ?> ><?php echo $category->name ?></option>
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
                    <textarea class="form-control" placeholder="Enter Product Description" rows="1" name="description"><?php echo $product->description ?></textarea>
                  </div>
                </div>
                
                <div class="col">
                  <div class="form-group">
                    <label class="form-label">Quantity</label>
                    <input class="form-control" placeholder="Enter Inventory Quantity" value="<?php echo $product->qnty ?>" type="number" name="qnty">
                  </div>
                </div>

              </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
              <div class="form-group mt-3">
                  <label class="btn btn-outline-secondary" for="flupld" id="file-name">
                      <i class="ti ti-upload me-2"></i> Upload Datasheet
                  </label>

                  <input type="file" id="flupld" class="d-none" name="datasheet">
              </div>
              <div>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save changes</button>
              </div>
            </div>
          </div>
        </form>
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

    <!-- [Page Specific JS] start -->

    <script>
        const stars = document.querySelectorAll('.star-item');
        const rateInput = document.getElementById('rate_input');
        const rateValue = document.getElementById('rate_value');

        stars.forEach((star, index) => {
            star.addEventListener('click', function () {
                let value = this.getAttribute('data-value');

                rateInput.value = value;
                rateValue.innerText = value;

                stars.forEach(s => {
                    s.classList.remove('fas');
                    s.classList.add('far');
                });

                for (let i = 0; i < value; i++) {
                    stars[i].classList.remove('far');
                    stars[i].classList.add('fas');
                }
            });
        });


        document.getElementById('rateForm').addEventListener('submit', function(e) {
            e.preventDefault();

            let form = this;
            let formData = new FormData(form);
            let btn = document.getElementById('submitBtn');
            let msg = document.getElementById('responseMsg');

            if (!formData.get('rate')) {
                msg.innerHTML = '<div class="text-danger">Please select a rating</div>';
                return;
            }

            btn.disabled = true;
            btn.innerText = 'Submitting...';

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                btn.disabled = false;
                btn.innerText = 'Submit Review';

                if (data.success) {
                    msg.innerHTML = '<div class="text-success">' + data.message + '</div>';

                    form.reset();
                    rateValue.innerText = '0';
                    stars.forEach(s => {
                        s.classList.remove('fas');
                        s.classList.add('far');
                    });

                    setTimeout(() => {
                        location.reload();
                    }, 1000);

                } else {
                    msg.innerHTML = '<div class="text-danger">' + data.message + '</div>';
                }
            })
            .catch(err => {
                btn.disabled = false;
                btn.innerText = 'Submit Review';
                msg.innerHTML = '<div class="text-danger">Something went wrong</div>';
            });
        });
    </script>

    <script>
      var tc = document.querySelectorAll('.scroll-block');
      for (var t = 0; t < tc.length; t++) {
        new SimpleBar(tc[t]);
      }
      function increaseValue(temp) {
        var value = parseInt(document.getElementById(temp).value, 10);
        value = isNaN(value) ? 0 : value;
        value++;
        document.getElementById(temp).value = value;
      }

      function decreaseValue(temp) {
        var value = parseInt(document.getElementById(temp).value, 10);
        value = isNaN(value) ? 0 : value;
        value < 1 ? (value = 1) : '';
        value--;
        document.getElementById(temp).value = value;
      }

      function submitCartForm(productId) {
          let color = document.querySelector('input[name="product_color"]:checked');
          let size = document.querySelector('input[name="product_size"]:checked');
          let qnty = document.getElementById('number').value;

          let form = document.getElementById('addCartBtn' + productId);
          
          if (!document.getElementById('hidden_color_id')) {
              form.innerHTML += '<input type="hidden" name="color" id="hidden_color_id">';
          }
          if (!document.getElementById('hidden_size_id')) {
              form.innerHTML += '<input type="hidden" name="size" id="hidden_size_id">';
          }
          if (!document.getElementById('hidden_quantity')) {
              form.innerHTML += '<input type="hidden" name="quantity" id="hidden_quantity">';
          }

          document.getElementById('hidden_color_id').value = color ? color.value : '';
          document.getElementById('hidden_size_id').value = size ? size.value : '';
          document.getElementById('hidden_quantity').value = qnty > 0 ? qnty : 1;

          form.submit();
      }
    </script>

    <script>
      function get_sub_categories(main_category_id) {
        if (!main_category_id) {
          $('#sub_option').html('<option selected disabled value="">Select Sub Category</option>');
          return;
        }

        var selectedSubId = "<?php echo $product->sub_category_id ?? ''; ?>";

        $.ajax({
          type: "GET",
          url: "{{ url('/Products/get_sub_categories_by_main_category_id') }}/" + main_category_id,
          dataType: "json",
          success: function(data) {
            var length = data.length;
            var elements = '<option selected disabled value="">Select Sub Category</option>';

            for (var i = 0; i < length; i++) {
              var selected = data[i]["id"] == selectedSubId ? "selected" : "";
              elements += "<option value='" + data[i]["id"] + "' " + selected + ">" + data[i]["name"] + "</option>";
            }

            $("#sub_option").html(elements);
          },
          error: function(req, err) {
            console.error("AJAX Error:", err);
            console.error("Response:", req.responseText);
          }
        });
      }

      $(document).ready(function() {
        var mainCategory = $('#main_category').val();
        if(mainCategory){
          get_sub_categories(mainCategory);
        }
      });
    </script>

    <script>
      document.getElementById('flupld').addEventListener('change', function () {
          let fileName = this.files[0]?.name || "No file chosen";
          document.getElementById('file-name').textContent = fileName;
      });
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
