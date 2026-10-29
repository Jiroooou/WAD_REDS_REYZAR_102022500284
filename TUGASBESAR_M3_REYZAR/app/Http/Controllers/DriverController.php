<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Driver;

class DriverController extends Controller
{
   
    public function index()
    {
        $drivers = Driver::all();
        
        $rows = '';
        $no = 1;
        foreach($drivers as $d) {
            $current_no = $no++;
            $badgeColor = $d->status_keaktifan == 'Aktif' ? 'bg-success bg-opacity-10 text-success border border-success' : 'bg-secondary bg-opacity-10 text-secondary border border-secondary';
            
            $rows .= "
                <tr>
                    <td class='text-center text-muted'>{$current_no}</td>
                    <td class='fw-bold text-dark'>{$d->nama_driver}</td>
                    <td><code class='text-primary fw-semibold'>{$d->nomor_sim}</code></td>
                    <td><span class='badge {$badgeColor} px-3 py-2 rounded-pill'>{$d->status_keaktifan}</span></td>
                    <td class='text-secondary'>{$d->kontak}</td>
                    <td class='text-center'>
                        <a href='/drivers/{$d->id}/edit' class='btn btn-sm btn-outline-primary px-3 me-1 fw-semibold'>Edit</a>
                        <form action='/drivers/{$d->id}' method='POST' class='d-inline'>
                            <input type='hidden' name='_method' value='DELETE'>
                            <input type='hidden' name='_token' value='" . csrf_token() . "'>
                            <button type='submit' class='btn btn-sm btn-outline-danger px-3 fw-semibold' onclick='return confirm(\"Yakin ingin menghapus data driver ini?\")'>Hapus</button>
                        </form>
                    </td>
                </tr>
            ";
        }

        if($drivers->isEmpty()) {
            $rows = "<tr><td colspan='6' class='text-center text-muted py-5 fst-italic'>Belum ada data driver tersimpan. Silakan klik tombol '+ Tambah Driver' di atas.</td></tr>";
        }

        return '
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Manajemen Driver - Rental Mobil</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                body { background-color: #f4f7f6; font-family: system-ui, -apple-system, sans-serif; }
                .custom-header { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: white; border-radius: 12px 12px 0 0; }
                .card { border-radius: 12px; border: 1px solid #e2e8f0; }
                .table th { font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.05em; }
            </style>
        </head>
        <body>
            <div class="container py-5" style="max-width: 1000px;">
                <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-4 rounded-4 shadow-sm border">
                    <div>
                        <span class="badge bg-primary bg-opacity-10 text-primary mb-2 px-3 py-1 rounded-pill fw-semibold">Modul Khusus Driver</span>
                        <h2 class="fw-bold text-dark mb-1">Manajemen Driver / Pengemudi</h2>
                        <p class="text-muted mb-0 small">Sistem Pengelolaan Profil, Nomor SIM Aktif, dan Kontak Pengemudi.</p>
                    </div>
                    <a href="/drivers/create" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm">+ Tambah Driver</a>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="custom-header">
                                    <tr>
                                        <th class="text-center py-3" width="60">No</th>
                                        <th class="py-3">Nama Driver</th>
                                        <th class="py-3">Nomor SIM</th>
                                        <th class="py-3">Status Keaktifan</th>
                                        <th class="py-3">Kontak</th>
                                        <th class="text-center py-3" width="180">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ' . $rows . '
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </body>
        </html>
        ';
    }

    
    public function create()
    {
        $csrf = csrf_token();
        return '
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <title>Tambah Driver Baru</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>body { background-color: #f4f7f6; font-family: system-ui, -apple-system, sans-serif; }</style>
        </head>
        <body>
            <div class="container py-5" style="max-width: 600px;">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="fw-bold text-dark mb-1">Tambah Driver Baru</h3>
                        <p class="text-muted small mb-4">Masukkan data pengemudi profesional dengan lengkap.</p>
                        
                        <form action="/drivers" method="POST">
                            <input type="hidden" name="_token" value="' . $csrf . '">
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-secondary small">Nama Driver</label>
                                <input type="text" name="nama_driver" class="form-control form-control-lg fs-6" required placeholder="Contoh: Budi Santoso">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-secondary small">Nomor SIM Aktif</label>
                                <input type="text" name="nomor_sim" class="form-control form-control-lg fs-6" required placeholder="Contoh: SIM-A 12345678">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-secondary small">Status Keaktifan</label>
                                <select name="status_keaktifan" class="form-control form-control-lg fs-6" required>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Non-Aktif">Non-Aktif</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary small">Kontak</label>
                                <input type="text" name="kontak" class="form-control form-control-lg fs-6" required placeholder="Contoh: 081234567890">
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold">Simpan Data</button>
                                <a href="/drivers" class="btn btn-light border px-4 py-2 fw-semibold">Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </body>
        </html>
        ';
    }

   
    public function store(Request $request)
    {
        Driver::create([
            'nama_driver' => $request->nama_driver,
            'nomor_sim' => $request->nomor_sim,
            'status_keaktifan' => $request->status_keaktifan,
            'kontak' => $request->kontak,
        ]);

        return redirect('/drivers');
    }

   
    public function edit($id)
    {
        $driver = Driver::findOrFail($id);
        $csrf = csrf_token();

        return '
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <title>Edit Driver</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>body { background-color: #f4f7f6; font-family: system-ui, -apple-system, sans-serif; }</style>
        </head>
        <body>
            <div class="container py-5" style="max-width: 600px;">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="fw-bold text-dark mb-1">Edit Data Driver</h3>
                        <p class="text-muted small mb-4">Perbarui informasi data pengemudi.</p>

                        <form action="/drivers/' . $driver->id . '" method="POST">
                            <input type="hidden" name="_method" value="PUT">
                            <input type="hidden" name="_token" value="' . $csrf . '">
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-secondary small">Nama Driver</label>
                                <input type="text" name="nama_driver" value="' . $driver->nama_driver . '" class="form-control form-control-lg fs-6" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-secondary small">Nomor SIM Aktif</label>
                                <input type="text" name="nomor_sim" value="' . $driver->nomor_sim . '" class="form-control form-control-lg fs-6" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-secondary small">Status Keaktifan</label>
                                <select name="status_keaktifan" class="form-control form-control-lg fs-6" required>
                                    <option value="Aktif" ' . ($driver->status_keaktifan == 'Aktif' ? 'selected' : '') . '>Aktif</option>
                                    <option value="Non-Aktif" ' . ($driver->status_keaktifan == 'Non-Aktif' ? 'selected' : '') . '>Non-Aktif</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-secondary small">Kontak</label>
                                <input type="text" name="kontak" value="' . $driver->kontak . '" class="form-control form-control-lg fs-6" required>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-success px-4 py-2 fw-semibold">Perbarui Data</button>
                                <a href="/drivers" class="btn btn-light border px-4 py-2 fw-semibold">Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </body>
        </html>
        ';
    }

  
    public function update(Request $request, $id)
    {
        $driver = Driver::findOrFail($id);
        $driver->update([
            'nama_driver' => $request->nama_driver,
            'nomor_sim' => $request->nomor_sim,
            'status_keaktifan' => $request->status_keaktifan,
            'kontak' => $request->kontak,
        ]);

        return redirect('/drivers');
    }

    
    public function destroy($id)
    {
        $driver = Driver::findOrFail($id);
        $driver->delete();

        return redirect('/drivers');
    }
}