<x-app-layout>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white fw-bold">Record New Order</div>
                <div class="card-body">
                    <form action="{{ route('orders.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Select Rice Variety</label>
                            <select name="rice_id" class="form-select" required>
                                <option value="">-- Choose Rice --</option>
                                @foreach($riceItems as $rice)
                                    <option value="{{ $rice->id }}">{{ $rice->name }} (₱{{ $rice->price_per_kg }}/kg)</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Quantity (kg)</label>
                            <input type="number" name="quantity" class="form-control" min="1" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Submit Order</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            {{-- Success/Error Messages --}}
            @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
            @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-warning text-dark fw-bold">Unpaid / Pending Orders</div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Rice</th>
                                <th>Qty</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders->where('status', 'Pending') as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->rice->name }}</td>
                                <td>{{ $order->quantity }}kg</td>
                                <td>
                                    <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                            <option value="Pending" selected>Pending</option>
                                            <option value="Paid">Paid (Deduct Stock)</option>
                                            <option value="Cancelled">Cancelled</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white fw-bold">Completed Transactions</div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Rice</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders->whereIn('status', ['Paid', 'Completed']) as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->rice->name }}</td>
                                <td class="fw-bold">₱{{ number_format($order->total_amount, 2) }}</td>
                                <td>
                                    <span class="badge bg-success">{{ $order->status }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>