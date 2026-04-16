<x-app-layout>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-primary border-5 rounded-3">
                <div class="card-body">
                    <h6 class="text-muted small text-uppercase fw-bold">Rice Varieties</h6>
                    <p class="h2 mb-0">{{ \App\Models\Rice::count() }} Items</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-success border-5 rounded-3">
                <div class="card-body">
                    <h6 class="text-muted small text-uppercase fw-bold">Total Orders</h6>
                    <p class="h2 mb-0">{{ \App\Models\Order::count() }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-info border-5 rounded-3">
                <div class="card-body">
                    <h6 class="text-muted small text-uppercase fw-bold">Total Revenue</h6>
                    <p class="h2 mb-0">₱{{ number_format(\App\Models\Payment::sum('amount_paid'), 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mt-4 p-4">
        <h4 class="fw-bold">Business Quick Actions</h4>
        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('rice.index') }}" class="btn btn-primary">Add New Rice Variety</a>
            <a href="{{ route('orders.index') }}" class="btn btn-success">Record New Order</a>
        </div>
    </div>
    
</x-app-layout>