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
                <div class="page-header-title d-flex justify-content-between align-items-center">
                  <h2 class="mb-0">Manage Orders</h2>
                  <div>
                      <form action="{{ route('admin.orders.index') }}" method="GET" class="d-flex">
                          <select name="status" class="form-select me-2" style="width: 150px;">
                              <option value="">All Statuses</option>
                              <option value="new" <?= request('status') == 'new' ? 'selected' : '' ?>>New</option>
                              <option value="processing" <?= request('status') == 'processing' ? 'selected' : '' ?>>Processing</option>
                              <option value="shipped" <?= request('status') == 'shipped' ? 'selected' : '' ?>>Shipped</option>
                              <option value="delivered" <?= request('status') == 'delivered' ? 'selected' : '' ?>>Delivered</option>
                              <option value="cancelled" <?= request('status') == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                              <option value="returned" <?= request('status') == 'returned' ? 'selected' : '' ?>>Returned</option>
                          </select>
                          <input type="text" name="search" class="form-control me-2" placeholder="Search orders..." value="{{ request('search') }}">
                          <button type="submit" class="btn btn-primary">Filter</button>
                      </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- [ breadcrumb ] end -->

        <?php if(session('success')){ ?>
            <div class="alert alert-success"><?= session('success') ?></div>
        <?php } ?>

        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($orders as $order){ ?>
                                <tr>
                                    <td><strong><?= $order->order_number ?></strong></td>
                                    <td>
                                        <div><?= $order->user->full_name ?? $order->user->username ?? 'Guest' ?></div>
                                        <div class="small text-muted"><?= $order->user->email ?? '' ?></div>
                                    </td>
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
                                    <td><?= ucfirst($order->payment_method) ?></td>
                                    <td>
                                        <a href="<?= route('admin.orders.show', $order->id) ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> View
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                            <?php if($orders->hasPages()){ ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">No orders found.</td>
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