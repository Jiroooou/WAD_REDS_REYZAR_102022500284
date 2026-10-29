<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Driver / Pengemudi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <span class="badge bg-primary mb-1">Individu C - Studi Kasus</span>
                <h2 class="fw-bold">Manajemen Driver / Pengemudi</h2>
                <p class="text-muted mb-0">Pengelolaan profil driver profesional, nomor SIM aktif, status keaktifan, dan kontak.</p>
            </div>
            <a href="/drivers/create" class="btn btn-dark">+ Tambah Driver</a>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Driver</th>
                            <th>Nomor SIM</th>
                            <th>Status Keaktifan</th>
                            <th>Kontak</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($drivers as $index => $d)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $d->nama_driver }}</td>
                            <td>{{ $d->nomor_sim }}</td>
                            <td><span class="badge bg-success">{{ $d->status_keaktifan }}</span></td>
                            <td>{{ $d->kontak }}</td>
                            <td class="text-center">
                                <a href="/drivers/{{ $d->id }}/edit" class="btn btn-sm btn-warning">Edit</a>
                                <form action="/drivers/{{ $d->id }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data driver. Silakan tambah data baru.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>