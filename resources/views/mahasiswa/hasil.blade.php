<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa dari Session</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">Data Mahasiswa (Tersimpan di Session)</h5>
                    </div>
                    <div class="card-body">
                        @if (session('sukses'))
                            <div class="alert alert-success">{{ session('sukses') }}</div>
                        @endif

                        <table class="table table-bordered mb-4">
                            <tr>
                                <th style="width: 35%">Nama Lengkap</th>
                                <td>{{ $nama }}</td>
                            </tr>
                            <tr>
                                <th>NIM</th>
                                <td>{{ $nim }}</td>
                            </tr>
                        </table>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('mahasiswa.form') }}" class="btn btn-secondary">Kembali ke Form</a>
                            <a href="{{ route('mahasiswa.reset') }}" class="btn btn-danger">Hapus Session</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>