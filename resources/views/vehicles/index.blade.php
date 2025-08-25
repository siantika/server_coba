<!DOCTYPE html>
<html>
<head>
    <title>Data Vehicles</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg rounded-3">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">📋 Data Vehicles</h3>
        </div>
        <div class="card-body">
            <table class="table table-striped table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Ticket Number</th>
                        <th>Service Name</th>
                        <th>Price</th>
                        <th>Registration Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles as $v)
                        <tr>
                            <td>{{ $v->id }}</td>
                            <td>{{ $v->ticket_number }}</td>
                            <td>{{ $v->service_name }}</td>
                            <td>Rp {{ number_format($v->price, 0, ',', '.') }}</td>
                            <td>{{ \Carbon\Carbon::parse($v->registration_date)->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Tidak ada data kendaraan 🚗</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bootstrap JS (opsional untuk interaksi) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
