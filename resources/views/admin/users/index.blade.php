@extends('admin.template')

@section('title', 'Halaman Kelola User')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0 fw-bold">Halaman Kelola User</h5>

            <button type="button" class="btn btn-primary" id="btnAdd">
                Tambah User
            </button>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped w-100" id="tb_user">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th>Role</th>
                        <th style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

    </div>
</div>

{{-- MODAL TAMBAH USER --}}
<div class="modal fade" id="modalAddUser" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="formAddUser">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No. HP</label>
                        <input type="text" name="phone" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="address" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="">Pilih Role</option>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSaveUser">Simpan</button>
                </div>
            </form>

        </div>
    </div>
</div>

{{-- MODAL EDIT USER --}}
<div class="modal fade" id="modalEditUser" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="formEditUser">
                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="edit_id" name="id">

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" id="edit_name" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" id="edit_username" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" id="edit_email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" id="edit_password" name="password" class="form-control">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti password.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">No. HP</label>
                        <input type="text" id="edit_phone" name="phone" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea id="edit_address" name="address" class="form-control" rows="2"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select id="edit_role" name="role" class="form-select" required>
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning" id="btnUpdateUser">Update</button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function () {
    function showSuccess(message) {
        if (typeof toastr !== 'undefined') {
            toastr.success(message);
        } else {
            alert(message);
        }
    }

    function showError(message) {
        if (typeof toastr !== 'undefined') {
            toastr.error(message);
        } else {
            alert(message);
        }
    }

    function showAjaxError(xhr) {
        console.log('Detail error:', xhr.responseJSON || xhr.responseText);

        let message = 'Terjadi kesalahan. Periksa kembali data Anda.';
        if (xhr.responseJSON) {
            if (xhr.responseJSON.errors) {
                message = Object.values(xhr.responseJSON.errors).flat().join('\n');
            } else if (xhr.responseJSON.message) {
                message = xhr.responseJSON.message;
            }
        }
        showError(message);
    }

    let table = $('#tb_user').DataTable({
        processing: true,
        serverSide: false,
        ajax: {
            url: '/api/users',
            type: 'GET',
            dataSrc: 'data',
            cache: false,
            error: function (xhr) {
                console.log('Gagal memuat data:', xhr.responseText);
                showError('Gagal memuat data users.');
            }
        },
        columns: [
            {
                data: null,
                render: function (data, type, row, meta) {
                    return meta.row + 1;
                }
            },
            { data: 'name', defaultContent: '-' },
            { data: 'email', defaultContent: '-' },
            { data: 'phone', defaultContent: '-' },
            { data: 'address', defaultContent: '-' },
            { data: 'role', defaultContent: '-' },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: function (data, type, row) {
                    return `
                        <button type="button" class="btn btn-warning btn-sm btn-edit" data-id="${row.id}">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm btn-delete" data-id="${row.id}">Hapus</button>
                    `;
                }
            }
        ],
        language: {
            emptyTable: 'Belum ada data user',
            processing: 'Memuat data...',
            search: 'Cari:',
            lengthMenu: 'Tampilkan _MENU_ data',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
            paginate: {
                previous: 'Sebelumnya',
                next: 'Berikutnya'
            }
        }
    });

    // TAMBAH USER
    $('#btnAdd').on('click', function () {
        $('#formAddUser')[0].reset();
        bootstrap.Modal.getOrCreateInstance(document.getElementById('modalAddUser')).show();
    });

    $('#formAddUser').on('submit', function (e) {
        e.preventDefault();

        let formData = {};
        $(this).serializeArray().forEach(function (item) {
            formData[item.name] = item.value;
        });

        $('#btnSaveUser').prop('disabled', true).text('Menyimpan...');

        $.ajax({
            url: '/api/users',
            type: 'POST',
            data: formData,
            success: function (response) {
                showSuccess(response.message || 'User berhasil ditambahkan.');
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalAddUser')).hide();
                $('#formAddUser')[0].reset();
                table.ajax.reload(null, false);
            },
            error: function (xhr) {
                showAjaxError(xhr);
            },
            complete: function () {
                $('#btnSaveUser').prop('disabled', false).text('Simpan');
            }
        });
    });

    // AMBIL DATA UNTUK EDIT USER
    $('#tb_user').on('click', '.btn-edit', function () {
        let id = $(this).data('id');

        $.ajax({
            url: '/api/users/' + id,
            type: 'GET',
            success: function (response) {
                let user = response.data;
                $('#edit_id').val(user.id);
                $('#edit_name').val(user.name);
                $('#edit_username').val(user.username || '');
                $('#edit_email').val(user.email);
                $('#edit_phone').val(user.phone || '');
                $('#edit_address').val(user.address || '');
                $('#edit_role').val(user.role || 'user');
                $('#edit_password').val('');
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditUser')).show();
            },
            error: function (xhr) {
                showAjaxError(xhr);
            }
        });
    });

    // SIMPAN PERUBAHAN EDIT USER
    $('#formEditUser').on('submit', function (e) {
        e.preventDefault();

        let id = $('#edit_id').val();
        let formData = {};

        $(this).serializeArray().forEach(function (item) {
            if (item.name === 'password' && item.value === '') {
                return;
            }
            formData[item.name] = item.value;
        });

        $('#btnUpdateUser').prop('disabled', true).text('Memperbarui...');

        $.ajax({
            url: '/api/users/' + id,
            type: 'PUT',
            data: formData,
            success: function (response) {
                showSuccess(response.message || 'User berhasil diperbarui.');
                bootstrap.Modal.getOrCreateInstance(document.getElementById('modalEditUser')).hide();
                $('#formEditUser')[0].reset();
                table.ajax.reload(null, false);
            },
            error: function (xhr) {
                showAjaxError(xhr);
            },
            complete: function () {
                $('#btnUpdateUser').prop('disabled', false).text('Update');
            }
        });
    });

    // HAPUS USER
    $('#tb_user').on('click', '.btn-delete', function () {
        let id = $(this).data('id');

        if (!confirm('Apakah Anda yakin ingin menghapus user ini?')) {
            return;
        }

        $.ajax({
            url: '/api/users/' + id,
            type: 'DELETE',
            success: function (response) {
                showSuccess(response.message || 'User berhasil dihapus.');
                table.ajax.reload(null, false);
            },
            error: function (xhr) {
                showAjaxError(xhr);
            }
        });
    });
});
</script>
@endpush