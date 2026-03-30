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
              <button type="button" class="btn btn-primary rounded" data-bs-toggle="modal" data-bs-target="#add_area">
                Add Area
              </button>
            </div>
          <?php } ?>
          <div class="col-md-12">
            <div class="page-header-title">
              <h2 class="mb-0">Areas</h2>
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
                  <?php foreach($areas as $area) { ?>
                  <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                      <div class="card shadow-sm border-0 text-center h-100">
                            <div class="position-absolute start-0 bottom-0 p-3">
                              <button 
                                id="delivery_cost_btn" 
                                class="btn btn-primary rounded text-white fw-5 px-2 py-0 delivery-btn"
                                data-bs-toggle="modal" 
                                data-bs-target="#delivery_cost"
                                data-area="<?= $area->name ?>"
                                data-area_id="<?= $area->id ?>"
                                data-cost="<?= $area->delivery_cost?->delivery_cost ?>"
                                data-estimated_days="<?= $area->delivery_cost?->estimated_days ?>"
                                data-is_active="<?= $area->delivery_cost?->is_active ?>"
                              >
                                Delivery
                              </button>
                            </div>
                            <?php if($area->status == "active"){ ?>
                              <div class="position-absolute end-0 bottom-0 p-3">
                                  <form action="{{ route('area.disable', $area->id) }}" method="POST">
                                      @csrf
                                      <button type="submit" class="badge bg-success border-0 text-white" title="Disable">
                                          Active
                                      </button>
                                  </form>
                              </div>
                            <?php }else{ ?>
                              <div class="position-absolute end-0 bottom-0 p-3">
                                  <form action="{{ route('area.enable', $area->id) }}" method="POST">
                                      @csrf
                                      <button type="submit" class="badge bg-danger border-0 text-white" title="Enable">
                                          Disabled
                                      </button>
                                  </form>
                              </div>
                            <?php } ?>
                          <div class="card-body d-flex flex-column justify-content-center align-items-center">

                              <h5 class="mb-3"><?php echo $area->name ?></h5>

                              <?php if((Auth::user()->account_type == "manager" || Auth::user()->account_type == "admin") && Auth::user()->status == "active"){ ?>
                                <form action="{{ route('destroy.area', $area->id) }}" method="POST" style="display:inline;" onclick="event.stopPropagation();">
                                    @csrf
                                    <button type="submit" style="background:none;border:none;padding:0;color:inherit;" onclick="return confirm('Are you sure you want to delete this area?')">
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

<!-- Modal -->
<div class="modal fade" id="add_area" tabindex="-1" aria-labelledby="add_area_label" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <form action="{{route('store.area')}}" method="post">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="add_area_label">Add Area</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              @csrf
              <input type="hidden" name="province_id" value="<?= $province_id ?>">
              <div class="mb-3">
                  <label for="name" class="form-label">Area Name</label>
                  <input type="text" class="form-control" id="name" name="name" required>
              </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save Area</button>
            </div>
        </form>
        </div>
    </div>
</div>

<div class="modal fade" id="delivery_cost" tabindex="-1" aria-labelledby="delivery_cost_label" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="<?= route('delivery_cost.update') ?>" method="POST">
        @csrf
        <input type="hidden" name="area_id" id="area_id">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="delivery_cost_label">Delivery Cost</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="mb-2">
              <label for="delivery_input" class="form-label">Cost ($)</label>
              <input 
                type="number" 
                id="delivery_input" 
                class="form-control" 
                min="0" 
                step="0.01" 
                placeholder="Enter delivery cost"
                name="delivery_cost"
              >
            </div>
            <div class="mb-2">
              <label for="estimated_days_input" class="form-label">Estimated Days</label>
              <input 
                type="number" 
                id="estimated_days_input" 
                class="form-control" 
                min="1" 
                step="1"
                name="estimated_days"
              >
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="is_active_input" name="is_active">
              <label class="form-check-label" for="is_active_input">
                Active
              </label>
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="submit" id="save_delivery" class="btn btn-primary">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>


<script>
  $(document).ready(function() {
    let currentButton = null;

    $('.delivery-btn').on('click', function() {
      currentButton = $(this);
      const area_id = $(this).data('area_id');
      const area = $(this).data('area');
      const cost = $(this).data('cost');
      const estimated_days = $(this).data('estimated_days');
      const is_active = $(this).data('is_active');
      
      $('#area_id').val(area_id);
      $('#delivery_cost_label').text(`Delivery Cost - ${area}`);
      $('#delivery_input').val(cost);
      $('#estimated_days_input').val(estimated_days);
      $('#is_active_input').prop('checked', is_active == 1);
    });
  });
</script>