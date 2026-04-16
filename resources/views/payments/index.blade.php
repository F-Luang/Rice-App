<x-app-layout>
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm border-start border-success border-5">
                <div class="card-body">
                    <h6 class="text-muted small text-uppercase fw-bold">Total Revenue</h6>
                    <p class="h2 mb-0">₱{{ number_format($totalRevenue ?? 0, 2) }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm border-start border-info border-5">
                <div class="card-body">
                    <h6 class="text-muted small text-uppercase fw-bold">Successful Transactions</h6>
                    <p class="h2 mb-0">{{ $totalTransactions ?? 0 }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-dark text-white fw-bold">Payment Transaction History</div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Order ID</th>
                        <th>Amount Paid</th>
                        <th>Method</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>{{ $payment->created_at->format('M d, Y') }}</td>
                            <td>#{{ $payment->order_id }}</td>
                            <td class="text-success fw-bold">₱{{ number_format($payment->amount_paid, 2) }}</td>
                            <td>{{ $payment->payment_method }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">No payments recorded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>