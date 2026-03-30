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
                  <div>
                    <h2 class="mb-0">Order #{{ $order->order_number }}</h2>
                    <p class="text-muted mt-2 mb-0">Placed on {{ $order->created_at->format('M d, Y \a\t h:i A') }}</p>
                  </div>
                  <div>
                      <form action="{{ route('admin.orders.update_status', $order->id) }}" method="POST" class="d-flex align-items-center">
                          @csrf
                          <label class="me-2 fw-bold mb-0">Update Status:</label>
                          <select name="order_status" class="form-select me-2" style="width: 200px;">
                              <option value="new" {{ $order->order_status == 'new' ? 'selected' : '' }}>New</option>
                              <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
                              <option value="shipped" {{ $order->order_status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                              <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                              <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                              <option value="returned" {{ $order->order_status == 'returned' ? 'selected' : '' }}>Returned</option>
                          </select>
                          <button type="submit" class="btn btn-primary">Save changes</button>
                      </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- [ breadcrumb ] end -->

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-lg-8">
                <!-- Order Items -->
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h4 class="h5 mb-0">Order Items</h4>
                    </div>
                    <div class="card-body p-0">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Item</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $item->product_name }}</div>
                                        @if($item->color || $item->size)
                                            <div class="small text-muted my-1">
                                                @if($item->color)
                                                    <span class="me-2">Color: <i class="fas fa-circle" style="color:{{ $item->color }};"></i></span>
                                                @endif
                                                @if($item->size)
                                                    <span class="me-2">Size: <strong>{{ $item->size }}</strong></span>
                                                @endif
                                            </div>
                                        @endif
                                        @if($item->product)
                                            <a href="{{ route('products.show_details', $item->product_id) }}" class="small text-decoration-none">View Product</a>
                                        @endif
                                    </td>
                                    <td>${{ number_format($item->unit_price, 2) }}</td>
                                    <td>{{ $item->qty }}</td>
                                    <td class="text-end fw-bold">${{ number_format($item->total_price, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-white text-end">
                        <div class="d-flex justify-content-end">
                            <div class="text-muted me-4">Subtotal</div>
                            <div class="fw-bold" style="width: 100px;">${{ number_format($order->subtotal, 2) }}</div>
                        </div>
                        <div class="d-flex justify-content-end mt-2">
                            <div class="text-muted me-4">Discount</div>
                            <div class="fw-bold text-danger" style="width: 100px;">-${{ number_format($order->discount, 2) }}</div>
                        </div>
                        <div class="d-flex justify-content-end mt-2">
                            <div class="text-muted me-4">Delivery Fee</div>
                            <div class="fw-bold" style="width: 100px;">${{ number_format($order->delivery_fee, 2) }}</div>
                        </div>
                        <hr class="w-25 ms-auto">
                        <div class="d-flex justify-content-end mb-2">
                            <div class="fw-bold fs-5 me-4">Total</div>
                            <div class="fw-bold fs-5 text-primary" style="width: 100px;">${{ number_format($order->total, 2) }}</div>
                        </div>
                    </div>
                </div>

                <!-- Order Status History -->
                <div class="card">
                    <div class="card-header bg-white">
                        <h4 class="h5 mb-0">Status History</h4>
                    </div>
                    <div class="card-body">
                        @if($order->statusHistory->count() > 0)
                            <ul class="list-group list-group-flush">
                                @foreach($order->statusHistory as $history)
                                    <li class="list-group-item px-0">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="badge bg-secondary">{{ $history->old_status }} ➔ {{ $history->new_status }}</span>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($history->created_at)->format('M d, Y h:i A') }}</small>
                                        </div>
                                        <div class="small text-muted">Changed by: {{ $history->updater->username ?? 'System' }}</div>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted mb-0">No status history available.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar Details -->
            <div class="col-lg-4">
                <!-- Customer Details -->
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h4 class="h5 mb-0">Customer Details</h4>
                    </div>
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $order->user->full_name ?? $order->user->username ?? 'Guest' }}</h6>
                        <p class="text-muted mb-1"><i class="bi bi-envelope"></i> {{ $order->user->email ?? 'N/A' }}</p>
                    </div>
                </div>

                <!-- Shipping Details -->
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h4 class="h5 mb-0">Shipping Details</h4>
                    </div>
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $order->delivery_name }}</h6>
                        <p class="mb-1"><i class="bi bi-telephone"></i> {{ $order->delivery_number }}</p>
                        <p class="mb-1 text-muted">Area: {{ $order->area->name ?? $order->area_id }}</p>
                        @if($order->notes)
                            <hr>
                            <h6 class="fw-bold mb-1">Order Notes:</h6>
                            <p class="text-muted small mb-0">{{ $order->notes }}</p>
                        @endif
                    </div>
                </div>

                <!-- Payment Details -->
                <div class="card">
                    <div class="card-header bg-white">
                        <h4 class="h5 mb-0">Payment Details</h4>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Method:</span>
                            <span class="fw-bold">{{ mb_strtoupper($order->payment_method) }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Status:</span>
                            @php
                                $pmtBadge = 'bg-secondary';
                                if($order->payment_status == 'paid') $pmtBadge = 'bg-success';
                                elseif($order->payment_status == 'pending') $pmtBadge = 'bg-warning text-dark';
                                elseif($order->payment_status == 'failed') $pmtBadge = 'bg-danger';
                            @endphp
                            <span class="badge {{ $pmtBadge }}">{{ ucfirst($order->payment_status) }}</span>
                        </div>
                    </div>
                </div>
            </div>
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
