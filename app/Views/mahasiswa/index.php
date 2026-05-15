<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2><?= $title ?></h2>
    <hr>

    <div id="alertBox" class="alert d-none"></div>

    <!-- Tombol Tambah -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modalForm" onclick="resetForm()">
        + Tambah Mahasiswa
    </button>

    <!-- Tabel -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Angkatan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="tabelMahasiswa">
            <tr><td colspan="6" class="text-center">Memuat data...</td></tr>
        </tbody>
    </table>
</div>

<!-- Modal Form Tambah/Edit -->
<div class="modal fade" id="modalForm" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle">Tambah Mahasiswa</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="mahasiswaId">
                <div class="mb-3">
                    <label>NIM</label>
                    <input type="text" id="nim" class="form-control" placeholder="Contoh: TI2301001">
                </div>
                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" id="nama" class="form-control" placeholder="Nama lengkap">
                </div>
                <div class="mb-3">
                    <label>Jurusan</label>
                    <select id="jurusan" class="form-control">
                        <option value="">-- Pilih Jurusan --</option>
                        <option value="Teknik Informatika">Teknik Informatika</option>
                        <option value="Sistem Informasi">Sistem Informasi</option>
                        <option value="Manajemen Informatika">Manajemen Informatika</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Angkatan</label>
                    <input type="text" id="angkatan" class="form-control" placeholder="Contoh: 2023">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="simpanData()">Simpan</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Yakin ingin menghapus data ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="btnKonfirmasiHapus">Hapus</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const csrfToken = '<?= csrf_hash() ?>';
    const csrfName  = '<?= csrf_token() ?>';
    let hapusId     = null;

    document.addEventListener('DOMContentLoaded', loadData);

    function loadData() {
        fetch('/mahasiswa/getData')
            .then(res => res.json())
            .then(json => {
                if (json.status === 'success') renderTabel(json.data);
            })
            .catch(err => showAlert('Gagal memuat data', 'danger'));
    }

    function renderTabel(data) {
        const tbody = document.getElementById('tabelMahasiswa');
        if (data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">Belum ada data</td></tr>';
            return;
        }
        tbody.innerHTML = data.map((row, i) => `
            <tr>
                <td>${i + 1}</td>
                <td>${row.nim}</td>
                <td>${row.nama}</td>
                <td>${row.jurusan}</td>
                <td>${row.angkatan}</td>
                <td>
                    <button class="btn btn-warning btn-sm" onclick="editData(${row.id})">Edit</button>
                    <button class="btn btn-danger btn-sm" onclick="hapusData(${row.id})">Hapus</button>
                </td>
            </tr>
        `).join('');
    }

    function simpanData() {
        const id      = document.getElementById('mahasiswaId').value;
        const payload = {
            nim      : document.getElementById('nim').value,
            nama     : document.getElementById('nama').value,
            jurusan  : document.getElementById('jurusan').value,
            angkatan : document.getElementById('angkatan').value,
        };

        if (!payload.nim || !payload.nama || !payload.jurusan || !payload.angkatan) {
            showAlert('Semua field wajib diisi!', 'warning');
            return;
        }

        const url    = id ? `/mahasiswa/update/${id}` : '/mahasiswa/store';
        const method = 'POST';

        fetch(url, {
            method,
            headers: {
                'Content-Type': 'application/json',
                [csrfName]: csrfToken
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(json => {
            if (json.status === 'success') {
                bootstrap.Modal.getInstance(document.getElementById('modalForm')).hide();
                showAlert(json.message, 'success');
                loadData();
            } else {
                showAlert(json.message, 'danger');
            }
        })
        .catch(err => showAlert('Terjadi kesalahan', 'danger'));
    }

    function editData(id) {
        fetch(`/mahasiswa/getById/${id}`)
            .then(res => res.json())
            .then(json => {
                if (json.status === 'success') {
                    const row = json.data;
                    document.getElementById('mahasiswaId').value = row.id;
                    document.getElementById('nim').value         = row.nim;
                    document.getElementById('nama').value        = row.nama;
                    document.getElementById('jurusan').value     = row.jurusan;
                    document.getElementById('angkatan').value    = row.angkatan;
                    document.getElementById('modalTitle').innerText = 'Edit Mahasiswa';
                    new bootstrap.Modal(document.getElementById('modalForm')).show();
                }
            })
            .catch(err => console.error('Error edit:', err));
    }

    function hapusData(id) {
        hapusId = id;
        new bootstrap.Modal(document.getElementById('modalHapus')).show();
    }

    document.getElementById('btnKonfirmasiHapus').addEventListener('click', function () {
        if (!hapusId) return;
        fetch(`/mahasiswa/delete/${hapusId}`, {
            method: 'DELETE',
            headers: { [csrfName]: csrfToken }
        })
        .then(res => res.json())
        .then(json => {
            bootstrap.Modal.getInstance(document.getElementById('modalHapus')).hide();
            if (json.status === 'success') {
                showAlert(json.message, 'success');
                loadData();
            }
            hapusId = null;
        });
    });

    function resetForm() {
        document.getElementById('mahasiswaId').value    = '';
        document.getElementById('nim').value            = '';
        document.getElementById('nama').value           = '';
        document.getElementById('jurusan').value        = '';
        document.getElementById('angkatan').value       = '';
        document.getElementById('modalTitle').innerText = 'Tambah Mahasiswa';
    }

    function showAlert(message, type) {
        const alertBox       = document.getElementById('alertBox');
        alertBox.className   = `alert alert-${type}`;
        alertBox.innerText   = message;
        alertBox.classList.remove('d-none');
        setTimeout(() => alertBox.classList.add('d-none'), 3000);
    }
</script>
</body>
</html>