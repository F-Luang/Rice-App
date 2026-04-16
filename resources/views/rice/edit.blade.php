<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Rice Product</title>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="#">Rice Market</a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-white font-weight-bold">
                        Edit Rice Variety: {{ $rice->name }}
                    </div>
                    <div class="card-body">
                        <form action="{{ route('rice.update', $rice->id) }}" method="POST">
                            @csrf
                            @method('PUT') <div class="form-group mb-3">
                                <label class="form-label">Rice Name</label>
                                <input type="text" name="name" class="form-control" value="{{ $rice->name }}" required>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">Price/kg</label>
                                <input type="number" step="0.01" name="price_per_kg" class="form-control"
                                    value="{{ $rice->price_per_kg }}" required>
                            </div>

                            <div class="form-group mb-3">
                                <label class="form-label">Stock (kg)</label>
                                <input type="number" name="stock" class="form-control" value="{{ $rice->stock }}"
                                    required>
                            </div>

                            <div class="form-group mb-4">
                                <label class="form-label">Description</label>
                                <input type="text" name="description" class="form-control"
                                    value="{{ $rice->description }}">
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary flex-grow-1">Save Changes</button>
                                <a href="{{ route('rice.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>