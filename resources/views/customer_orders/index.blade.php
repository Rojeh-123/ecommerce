@include('sidebar')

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
                  <h2 class="mb-0">My Orders</h2>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- [ breadcrumb ] end -->

        <?php if(session('success')){ ?>
            <div class="alert alert-success"><?= session('success') ?></div>
        <?php } ?>
        <?php if(session('error')){ ?>
            <div class="alert alert-danger"><?= session('error') ?></div>
        <?php } ?>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order #</th>
                                <th>Date Placed</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($orders as $order){ ?>
                                <tr>
                                    <td><strong><?= $order->order_number ?></strong></td>
                                    <td><?= $order->created_at->format('M d, Y h:i A') ?></td>
                                    <td>$<?= number_format($order->total, 2) ?></td>
                                    <td>
                                        <?php
                                            $badgeClass = 'bg-secondary';
                                            if($order->order_status == 'new') $badgeClass = 'bg-primary';
                                            elseif($order->order_status == 'processing') $badgeClass = 'bg-info';
                                            elseif($order->order_status == 'shipped') $badgeClass = 'bg-warning text-dark';
                                            elseif($order->order_status == 'delivered') $badgeClass = 'bg-success';
                                            elseif($order->order_status == 'cancelled') $badgeClass = 'bg-danger';
                                        ?>
                                        <span class="badge <?= $badgeClass ?>"><?= ucfirst($order->order_status) ?></span>
                                    </td>
                                    <td>
                                        <a href="<?= route('customer.orders.show', $order->id) ?>" class="btn btn-sm btn-outline-primary">
                                            View Details
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                            <?php if($orders->isEmpty()){ ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <div class="mb-3"><i class="bi bi-box-seam fs-1"></i></div>
                                        <div>You haven't placed any orders yet.</div>
                                        <a href="<?= route('home') ?>" class="btn btn-primary mt-3">Start Shopping</a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php if($orders->hasPages()){ ?>
                <div class="card-footer border-top">
                    <?= $orders->links() ?>
                </div>
            <?php } ?>
        </div>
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
</body>
</html>
