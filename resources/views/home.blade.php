<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Order Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand fw-bold">Cafe Order Management System</span>
        @auth
            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-info text-dark text-uppercase">{{ auth()->user()->role }}</span>
                <span class="text-white small">Logged in as: <strong>{{ auth()->user()->name }}</strong></span>
                <form action="/logout" method="POST" class="m-0">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">Log Out</button>
                </form>
            </div>
        @endauth
    </div>
</nav>

<div class="container pb-5">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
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

    @auth
        {{-- ========================================================= --}}
        {{-- CUSTOMER DASHBOARD                                        --}}
        {{-- ========================================================= --}}
        @if(auth()->user()->role === 'customer')

            {{-- Live Order Notifications --}}
            <div class="card border-info shadow-sm mb-4">
                <div class="card-header bg-info text-dark fw-bold">
                    Order Notifications
                </div>
                <div class="card-body">
                    @forelse($notifications as $note)
                        <div class="alert {{ $note->status === 'Finish' ? 'alert-success' : ($note->status === 'Preparing' ? 'alert-warning' : 'alert-secondary') }} py-2 mb-2">
                            <strong>[{{ $note->updated_at->format('h:i A') }}]</strong> {{ $note->notification_message }}
                        </div>
                    @empty
                        <p class="text-muted mb-0">No notifications yet. Place an order below to get started!</p>
                    @endforelse
                </div>
            </div>

            {{-- Place Order Form --}}
            {{-- create function/button --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white fw-bold">
                    Place a New Food Order
                </div>
                <div class="card-body">
                    <form action="/create-order" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-4">
                            <label class="form-label">Menu Item</label>
                            <input type="text" name="menu_item" class="form-control" placeholder="e.g. Nasi Goreng Kampung / Teh Ais" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="quantity" class="form-control" min="1" value="1" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Order Type</label>
                            <select name="order_type" class="form-select" required>
                                <option value="Dine In">Dine In</option>
                                <option value="Takeaway">Takeaway</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Notes (Optional)</label>
                            <input type="text" name="notes" class="form-control" placeholder="e.g. Less spicy, No ice">
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary">Submit Order</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Customer Orders Table (READ & CANCEL/DELETE --}}
            {{-- read and delete function/button --}}
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-bold">
                    My Orders
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order #</th>
                                <th>Menu Item</th>
                                <th>Qty</th>
                                <th>Type</th>
                                <th>Total Price</th>
                                <th>Status</th>
                                <th>Notes</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td><strong>#{{ $order->id }}</strong></td>
                                    <td>{{ $order->menu_item }}</td>
                                    <td>{{ $order->quantity }}</td>
                                    <td>
                                        <span class="badge {{ $order->order_type === 'Takeaway' ? 'bg-secondary' : 'bg-dark' }}">
                                            {{ $order->order_type }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($order->total_price > 0)
                                            <span class="fw-bold text-success">RM {{ number_format($order->total_price, 2) }}</span>
                                        @else
                                            <span class="text-muted fst-italic">Pending calculation</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($order->status === 'Pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($order->status === 'Preparing')
                                            <span class="badge bg-primary">Preparing</span>
                                        @else
                                            <span class="badge bg-success">Finish</span>
                                        @endif
                                    </td>
                                    <td class="small text-muted">{{ $order->notes ?? '-' }}</td>
                                    <td>
                                        @if($order->status === 'Pending')
                                            <form action="/cancel-order/{{ $order->id }}" method="POST" onsubmit="return confirm('Cancel Order #{{ $order->id }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger">Cancel Order</button>
                                            </form>
                                        @else
                                            <span class="text-muted small">Locked ({{ $order->status }})</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">You have not placed any orders yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        {{-- ========================================================= --}}
        {{-- STAFF DASHBOARD                                           --}}
        {{-- ========================================================= --}}
        @else

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center p-3">
                        <div class="text-muted small">Pending Orders</div>
                        <h3 class="fw-bold text-warning mb-0">{{ $stats['pending'] }}</h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center p-3">
                        <div class="text-muted small">Preparing</div>
                        <h3 class="fw-bold text-primary mb-0">{{ $stats['preparing'] }}</h3>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm text-center p-3">
                        <div class="text-muted small">Finished Orders</div>
                        <h3 class="fw-bold text-success mb-0">{{ $stats['finish'] }}</h3>
                    </div>
                </div>
            </div>



            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white fw-bold">
                    Incoming Customer Orders (Kitchen &amp; Billing Queue)
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Menu Item</th>
                                <th>Qty</th>
                                <th>Type</th>
                                <th>Unit Price</th>
                                <th>Total Price</th>
                                <th>Status</th>
                                <th>Notes</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td><strong>#{{ $order->id }}</strong></td>
                                    <td>{{ $order->customer->name }}</td>
                                    <td>{{ $order->menu_item }}</td>
                                    <td>{{ $order->quantity }}</td>
                                    <td>
                                        <span class="badge {{ $order->order_type === 'Takeaway' ? 'bg-secondary' : 'bg-dark' }}">
                                            {{ $order->order_type }}
                                        </span>
                                    </td>
                                    <td>RM {{ number_format($order->unit_price, 2) }}</td>
                                    <td class="fw-bold text-success">RM {{ number_format($order->total_price, 2) }}</td>
                                    <td>
                                        @if($order->status === 'Pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($order->status === 'Preparing')
                                            <span class="badge bg-primary">Preparing</span>
                                        @else
                                            <span class="badge bg-success">Finish</span>
                                        @endif
                                    </td>
                                    <td class="small text-muted">{{ $order->notes ?? '-' }}</td>
                                    <td>
                                        <a href="/process-order/{{ $order->id }}" class="btn btn-sm btn-primary">
                                            Calculate Price &amp; Status
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted py-4">No customer orders yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        @endif

    @else
        {{-- ========================================================= --}}
        {{-- LOGIN & REGISTRATION                                      --}}
        {{-- ========================================================= --}}
        <div class="row justify-content-center g-4 mt-2">
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-dark text-white fw-bold">Login</div>
                    <div class="card-body">
                        <form action="/login" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input name="loginname" type="text" class="form-control" placeholder="Enter username" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input name="loginpassword" type="password" class="form-control" placeholder="Enter password" required>
                            </div>
                            <button class="btn btn-dark w-100">Log In</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white fw-bold">Register New Account</div>
                    <div class="card-body">
                        <form action="/register" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Register As</label>
                                <select name="role" class="form-select" required>
                                    <option value="customer">Customer</option>
                                    <option value="staff">Cafe Staff</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input name="name" type="text" class="form-control" placeholder="Choose a username" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input name="email" type="email" class="form-control" placeholder="name@example.com" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password (min 6 chars)</label>
                                <input name="password" type="password" class="form-control" placeholder="Create password" required>
                            </div>
                            <button class="btn btn-primary w-100">Register</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endauth

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
