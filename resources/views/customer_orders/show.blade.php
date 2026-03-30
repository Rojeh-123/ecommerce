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
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- [ breadcrumb ] end -->
        
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row">
            <div class="col-lg-8">
                <!-- Order Steps Wrapper (Tracking) -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h4 class="h5 mb-0"><i class="bi bi-truck"></i> Order Tracking</h4>
                            @php
                                $badgeClass = 'bg-secondary';
                                if($order->order_status == 'new') $badgeClass = 'bg-primary';
                                elseif($order->order_status == 'processing') $badgeClass = 'bg-info';
                                elseif($order->order_status == 'shipped') $badgeClass = 'bg-warning text-dark';
                                elseif($order->order_status == 'delivered') $badgeClass = 'bg-success';
                                elseif($order->order_status == 'cancelled') $badgeClass = 'bg-danger';
                                elseif($order->order_status == 'returned') $badgeClass = 'bg-danger';
                            @endphp
                            <span class="badge {{ $badgeClass }} p-2">{{ mb_strtoupper($order->order_status) }}</span>
                        </div>
                        
                        @if(Auth::user()->account_type == 'admin' || Auth::user()->account_type == 'manager')
                        <div class="mb-4 p-3 border rounded bg-light">
                            <form action="{{ route('admin.orders.update_status', $order->id) }}" method="POST" class="d-flex align-items-center">
                                @csrf
                                <label class="me-2 fw-bold mb-0">Admin Status Update:</label>
                                <select name="order_status" class="form-select form-select-sm me-2" style="width: auto;">
                                    <option value="new" {{ $order->order_status == 'new' ? 'selected' : '' }}>New</option>
                                    <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="shipped" {{ $order->order_status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    <option value="returned" {{ $order->order_status == 'returned' ? 'selected' : '' }}>Returned</option>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Update</button>
                            </form>
                        </div>
                        @endif

                        <!-- Simple Timeline -->
                        @if(in_array($order->order_status, ['cancelled', 'returned']))
                            <div class="alert alert-danger mb-0">
                                This order was <strong>{{ $order->order_status }}</strong>.
                            </div>
                        @else
                            <div class="progress" style="height: 10px;">
                                @php
                                    $progress = 0;
                                    if($order->order_status == 'new') $progress = 25;
                                    elseif($order->order_status == 'processing') $progress = 50;
                                    elseif($order->order_status == 'shipped') $progress = 75;
                                    elseif($order->order_status == 'delivered') $progress = 100;
                                @endphp
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $progress }}%" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="d-flex justify-content-between mt-2 small text-muted">
                                <span>Placed</span>
                                <span>Processing</span>
                                <span>Shipped</span>
                                <span>Delivered</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h4 class="h5 mb-0">Order Items</h4>
                    </div>
                    <div class="card-body p-0">
                        <table class="table mb-0 border-0">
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
                                            <div class="small text-muted mt-1">
                                                @if($item->color)
                                                    <span class="me-2">Color: <i class="fas fa-circle" style="color:{{ $item->color }};"></i></span>
                                                @endif
                                                @if($item->size)
                                                    <span>Size: <strong>{{ $item->size }}</strong></span>
                                                @endif
                                            </div>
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
            </div>

            <!-- Shipping Summary -->
            <div class="col-lg-4">
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h4 class="h5 mb-0">Delivery Details</h4>
                    </div>
                    <div class="card-body">
                        <h6 class="fw-bold"><i class="bi bi-person"></i> {{ $order->delivery_name }}</h6>
                        <p class="mb-1 text-muted"><i class="bi bi-telephone"></i> {{ $order->delivery_number }}</p>
                        <p class="mb-1 text-muted"><i class="bi bi-geo-alt"></i> Area: {{ $order->area->name ?? $order->area_id }}</p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-white">
                        <h4 class="h5 mb-0">Payment Details</h4>
                    </div>
                    <div class="card-body">
                        <p class="mb-1"><span class="text-muted">Method:</span> <span class="fw-bold">{{ mb_strtoupper($order->payment_method) }}</span></p>
                        <p class="mb-0"><span class="text-muted">Status:</span> 
                            @php
                                $pmtBadge = 'bg-secondary';
                                if($order->payment_status == 'paid') $pmtBadge = 'bg-success';
                                elseif($order->payment_status == 'pending') $pmtBadge = 'bg-warning text-dark';
                                elseif($order->payment_status == 'failed') $pmtBadge = 'bg-danger';
                            @endphp
                            <span class="badge {{ $pmtBadge }}">{{ ucfirst($order->payment_status) }}</span>
                        </p>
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
