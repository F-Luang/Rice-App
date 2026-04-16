<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0">Rice Menu</h2>
    </div>

    <div class="rice-container">
        <div class="form-card">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white fw-bold">
                    Add New Rice Product
                </div>
                <div class="card-body">
                    <form action="{{ route('rice.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Rice Name</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Jasmine" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Price/kg</label>
                            <input type="number" step="0.01" name="price_per_kg" class="form-control" placeholder="0.00"
                                required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Stock (kg)</label>
                            <input type="number" name="stock" class="form-control" placeholder="0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Description</label>
                            <input type="text" name="description" class="form-control" placeholder="Optional">
                        </div>
                        <button type="submit" class="btn btn-success w-100 fw-bold">Add Product</button>
                    </form>
                </div>
                <div class="card shadow-sm border-0 mb-4">
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-dark text-white fw-bold">
                        <i class="fas fa-plus-circle me-2"></i>Restock Existing Product
                    </div>
                    <div class="card-body">
                        <form action="{{ route('rice.restock') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Select Rice to Restock</label>
                                <select name="rice_id" class="form-select" required>
                                    <option value="">-- Choose Variety --</option>
                                    @foreach($riceItems as $rice)
                                        <option value="{{ $rice->id }}">
                                            {{ $rice->name }} (Current: {{ $rice->stock }}kg)
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Additional Quantity (kg)</label>
                                <div class="input-group">
                                    <input type="number" name="added_stock" class="form-control" min="1"
                                        placeholder="e.g. 50" required>
                                    <span class="input-group-text">kg</span>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success w-100 fw-bold">Update Stock Levels</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="table-card">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white fw-bold">
                    Current Inventory
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Price/kg</th>
                                <th>Stock</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($riceItems as $item)
                                <tr>
                                    <td class="fw-bold">{{ $item->name }}</td>
                                    <td>₱{{ number_format($item->price_per_kg, 2) }}</td>
                                    <td>{{ $item->stock }} kg</td>
                                    <td class="text-center">
                                        <a href="{{ route('rice.edit', $item->id) }}"
                                            class="btn btn-primary btn-sm">Edit</a>
                                        <form action="{{ route('rice.destroy', $item->id) }}" method="POST"
                                            class="d-inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-secondary btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', (e) => {
                if (!confirm('Are you sure you want to delete this variety?')) e.preventDefault();
            });
        });
    </script>
</x-app-layout>