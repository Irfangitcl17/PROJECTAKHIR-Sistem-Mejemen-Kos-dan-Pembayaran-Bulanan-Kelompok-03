
@extends('layouts.petugas')

@section('page-title', 'Kelola Akun Petugas')
@section('page-subtitle', 'Kelola akun dan akses petugas operasional KosHaven')

@push('styles')
<style>
    .account-page {
        color: #263b35;
    }

    .account-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .account-heading h2 {
        font-size: 21px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .account-heading p {
        color: #7b8983;
        font-size: 13px;
        margin: 0;
    }

    .account-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: none;
        border-radius: 9px;
        padding: 11px 17px;
        background: #203d38;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .account-btn:hover {
        background: #31574f;
        color: #fff;
        transform: translateY(-1px);
    }

    .account-btn.secondary {
        background: #edf0ed;
        color: #40534b;
    }

    .account-btn.secondary:hover {
        background: #e1e7e2;
    }

    .account-btn.danger {
        background: #fff0ee;
        color: #c34e42;
    }

    .account-btn.danger:hover {
        background: #ffe2de;
    }

    .account-summary {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .summary-card {
        background: #fff;
        border: 1px solid #e9ece7;
        border-radius: 13px;
        padding: 19px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 3px 12px rgba(32, 61, 56, .035);
    }

    .summary-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        background: #edf3ef;
        color: #31574f;
        font-size: 20px;
        flex-shrink: 0;
    }

    .summary-card small {
        display: block;
        color: #839088;
        font-size: 12px;
        margin-bottom: 4px;
    }

    .summary-card strong {
        display: block;
        color: #203d38;
        font-size: 22px;
        font-weight: 700;
    }

    .account-alert {
        border-radius: 10px;
        padding: 12px 15px;
        margin-bottom: 16px;
        font-size: 13px;
    }

    .account-alert.success {
        color: #246b48;
        background: #eaf7ef;
        border: 1px solid #ccebd8;
    }

    .account-alert.error {
        color: #a33d35;
        background: #fff0ee;
        border: 1px solid #f4d1cc;
    }

    .account-alert ul {
        margin: 7px 0 0;
        padding-left: 20px;
    }

    .account-panel {
        background: #fff;
        border: 1px solid #e9ece7;
        border-radius: 13px;
        overflow: hidden;
        box-shadow: 0 3px 12px rgba(32, 61, 56, .035);
    }

    .panel-top {
        padding: 19px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        border-bottom: 1px solid #edf0ec;
    }

    .panel-top h3 {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #263b35;
    }

    .account-search {
        display: flex;
        align-items: center;
        gap: 8px;
        width: min(100%, 330px);
    }

    .account-search input {
        width: 100%;
        border: 1px solid #e0e6e0;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 13px;
        outline: none;
    }

    .account-search input:focus,
    .form-control:focus {
        border-color: #66877a;
        box-shadow: 0 0 0 3px rgba(49, 87, 79, .09);
    }

    .search-button {
        border: none;
        border-radius: 8px;
        padding: 10px 13px;
        color: #fff;
        background: #31574f;
        cursor: pointer;
    }

    .table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .account-table {
        width: 100%;
        min-width: 720px;
        border-collapse: collapse;
    }

    .account-table th {
        background: #f8f9f6;
        color: #78857d;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .45px;
        padding: 14px 18px;
        text-align: left;
        white-space: nowrap;
    }

    .account-table td {
        padding: 15px 18px;
        border-top: 1px solid #f0f2ef;
        color: #46564e;
        font-size: 13px;
        vertical-align: middle;
    }

    .account-table tbody tr:hover {
        background: #fcfdfb;
    }

    .staff-profile {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 180px;
    }

    .staff-avatar {
        width: 37px;
        height: 37px;
        display: grid;
        place-items: center;
        border-radius: 50%;
        background: #e9f0eb;
        color: #31574f;
        font-size: 15px;
        font-weight: 700;
        flex-shrink: 0;
    }

    .staff-name {
        color: #263b35;
        font-weight: 650;
        margin-bottom: 3px;
    }

    .staff-email {
        color: #89948d;
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .master-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border-radius: 20px;
        background: #f8f1df;
        color: #947333;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .regular-badge {
        display: inline-flex;
        padding: 5px 9px;
        border-radius: 20px;
        background: #edf3ef;
        color: #47715d;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .action-group {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .action-btn {
        width: 32px;
        height: 32px;
        display: grid;
        place-items: center;
        border: none;
        border-radius: 7px;
        cursor: pointer;
        font-size: 14px;
    }

    .action-btn.edit {
        background: #edf3f8;
        color: #477394;
    }

    .action-btn.delete {
        background: #fff0ee;
        color: #c34e42;
    }

    .action-btn:disabled {
        opacity: .4;
        cursor: not-allowed;
    }

    .protected-label {
        color: #9a8b68;
        font-size: 11px;
        font-weight: 600;
    }

    .empty-state {
        padding: 45px 20px;
        text-align: center;
        color: #89948d;
    }

    .empty-state i {
        display: block;
        font-size: 35px;
        margin-bottom: 10px;
        color: #bdc9c0;
    }

    .pagination-wrap {
        padding: 16px 20px;
        border-top: 1px solid #edf0ec;
    }

    .pagination-wrap nav {
        display: flex;
        justify-content: flex-end;
    }

    .pagination-wrap p {
        font-size: 12px;
        color: #89948d;
    }

    /* MODAL */
    .account-modal {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 18px;
        background: rgba(18, 34, 29, .55);
        overflow-y: auto;
    }

    .account-modal.show {
        display: flex;
    }

    .modal-card {
        width: 100%;
        max-width: 490px;
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 15px 55px rgba(0, 0, 0, .18);
        margin: auto;
    }

    .modal-header-custom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 19px 22px;
        border-bottom: 1px solid #edf0ec;
    }

    .modal-header-custom h3 {
        margin: 0;
        font-size: 17px;
        font-weight: 700;
        color: #203d38;
    }

    .modal-close {
        border: none;
        background: transparent;
        color: #7e8a82;
        font-size: 23px;
        cursor: pointer;
        line-height: 1;
    }

    .modal-body-custom {
        padding: 21px 22px;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        color: #45564d;
        font-size: 12px;
        font-weight: 650;
        margin-bottom: 7px;
    }

    .form-group label span {
        color: #c34e42;
    }

    .form-control {
        display: block;
        width: 100%;
        border: 1px solid #dfe6df;
        border-radius: 8px;
        padding: 10px 12px;
        color: #35483e;
        font-size: 13px;
        outline: none;
        background: #fff;
    }

    .form-control.is-invalid {
        border-color: #dc7770;
    }

    .invalid-feedback {
        display: block;
        color: #c34e42;
        font-size: 11px;
        margin-top: 5px;
    }

    .form-hint {
        color: #89948d;
        font-size: 11px;
        margin-top: 5px;
    }

    .modal-footer-custom {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        padding: 15px 22px;
        border-top: 1px solid #edf0ec;
    }

    @media (max-width: 700px) {
        .account-summary {
            gap: 10px;
        }

        .summary-card {
            padding: 14px;
        }

        .summary-icon {
            width: 39px;
            height: 39px;
            font-size: 17px;
        }

        .summary-card strong {
            font-size: 19px;
        }

        .panel-top {
            align-items: stretch;
        }

        .account-search {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .account-heading {
            align-items: stretch;
        }

        .account-heading .account-btn {
            width: 100%;
        }

        .account-summary {
            grid-template-columns: 1fr;
        }

        .modal-body-custom {
            padding: 17px;
        }

        .modal-header-custom,
        .modal-footer-custom {
            padding-left: 17px;
            padding-right: 17px;
        }

        .modal-footer-custom .account-btn {
            flex: 1;
        }
    }
</style>
@endpush

@section('content')
<div class="account-page">

    {{-- HEADER --}}
    <div class="account-heading">
        <div>
            <h2>Manajemen Akun Petugas</h2>
            <p>Kelola akun petugas yang memiliki akses ke sistem KosHaven.</p>
        </div>

        <button type="button" class="account-btn" id="openCreateModal">
            <i class="bi bi-person-plus-fill"></i>
            Tambah Petugas
        </button>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="account-alert success">
            <i class="bi bi-check-circle-fill me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="account-alert error">
            <i class="bi bi-exclamation-circle-fill me-1"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="account-alert error">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="account-summary">
        <div class="summary-card">
            <div class="summary-icon">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <small>Total Akun Petugas</small>
                <strong>{{ $totalPetugas }}</strong>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon">
                <i class="bi bi-person-check-fill"></i>
            </div>
            <div>
                <small>Data Ditampilkan</small>
                <strong>{{ $petugas->count() }}</strong>
            </div>
        </div>
    </div>

    {{-- TABEL AKUN --}}
    <div class="account-panel">
        <div class="panel-top">
            <h3>Daftar Akun Petugas</h3>

            <form action="{{ route('petugas.akun.index') }}"
                  method="GET"
                  class="account-search">

                <input type="text"
                       name="search"
                       value="{{ $search ?? request('search') }}"
                       placeholder="Cari nama, email, atau telepon..."
                       aria-label="Cari akun petugas">

                <button type="submit" class="search-button" aria-label="Cari">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>

        <div class="table-wrap">
            <table class="account-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Petugas</th>
                        <th>Nomor Telepon</th>
                        <th>Jenis Akun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($petugas as $index => $staff)
                        <tr>
                            <td>
                                {{ $petugas->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="staff-profile">
                                    <div class="staff-avatar">
                                        {{ strtoupper(substr($staff->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <div class="staff-name">
                                            {{ $staff->name }}
                                        </div>
                                        <div class="staff-email">
                                            {{ $staff->email }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td>
                                {{ $staff->phone ?: '-' }}
                            </td>

                            <td>
                                @if($staff->is_master)
                                    <span class="master-badge">
                                        <i class="bi bi-shield-fill-check"></i>
                                        Petugas Master
                                    </span>
                                @else
                                    <span class="regular-badge">
                                        Petugas
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($staff->is_master || $staff->id === auth()->id())
                                    <span class="protected-label">
                                        <i class="bi bi-shield-lock-fill"></i>
                                        Akun dilindungi
                                    </span>
                                @else
                                    <div class="action-group">
                                        <button type="button"
                                                class="action-btn edit editStaffBtn"
                                                title="Edit akun"
                                                data-id="{{ $staff->id }}"
                                                data-name="{{ $staff->name }}"
                                                data-email="{{ $staff->email }}"
                                                data-phone="{{ $staff->phone }}">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        <form action="{{ route('petugas.akun.destroy', $staff->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus akun petugas {{ addslashes($staff->name) }}?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="action-btn delete"
                                                    title="Hapus akun">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="bi bi-person-x"></i>
                                    <strong>Tidak ada akun petugas</strong>
                                    <div>
                                        Belum ada data yang cocok dengan pencarian.
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($petugas->hasPages())
            <div class="pagination-wrap">
                {{ $petugas->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>

{{-- =========================================================
    MODAL TAMBAH / EDIT PETUGAS
========================================================= --}}
<div class="account-modal"
     id="staffModal"
     aria-hidden="true">

    <div class="modal-card">
        <form action="{{ route('petugas.akun.store') }}"
              method="POST"
              id="staffForm">

            @csrf

            <input type="hidden" name="_method" id="staffMethod" value="POST">
            <input type="hidden" name="petugas_id" id="staffId"
                   value="{{ old('petugas_id') }}">

            <div class="modal-header-custom">
                <h3 id="staffModalTitle">Tambah Akun Petugas</h3>

                <button type="button"
                        class="modal-close"
                        id="closeStaffModal"
                        aria-label="Tutup">
                    &times;
                </button>
            </div>

            <div class="modal-body-custom">

                <div class="form-group">
                    <label for="staffName">
                        Nama Lengkap <span>*</span>
                    </label>

                    <input type="text"
                           id="staffName"
                           name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama lengkap"
                           maxlength="255"
                           required>

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="staffEmail">
                        Email <span>*</span>
                    </label>

                    <input type="email"
                           id="staffEmail"
                           name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}"
                           placeholder="contoh@email.com"
                           maxlength="255"
                           required>

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="staffPhone">Nomor Telepon</label>

                    <input type="tel"
                           id="staffPhone"
                           name="phone"
                           class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone') }}"
                           placeholder="Masukkan nomor telepon"
                           maxlength="20">

                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="staffPassword">
                        Password <span id="passwordRequired">*</span>
                    </label>

                    <input type="password"
                           id="staffPassword"
                           name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Masukkan password"
                           autocomplete="new-password">

                    <div class="form-hint" id="passwordHint">
                        Password wajib diisi untuk akun baru.
                    </div>

                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="staffPasswordConfirmation">
                        Konfirmasi Password <span id="confirmationRequired">*</span>
                    </label>

                    <input type="password"
                           id="staffPasswordConfirmation"
                           name="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi password"
                           autocomplete="new-password">
                </div>

            </div>

            <div class="modal-footer-custom">
                <button type="button"
                        class="account-btn secondary"
                        id="cancelStaffModal">
                    Batal
                </button>

                <button type="submit"
                        class="account-btn"
                        id="staffSubmitBtn">
                    <i class="bi bi-check-lg"></i>
                    Simpan Akun
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('staffModal');
    const form = document.getElementById('staffForm');

    const openCreateBtn = document.getElementById('openCreateModal');
    const closeBtn = document.getElementById('closeStaffModal');
    const cancelBtn = document.getElementById('cancelStaffModal');

    const methodInput = document.getElementById('staffMethod');
    const idInput = document.getElementById('staffId');

    const title = document.getElementById('staffModalTitle');
    const submitBtn = document.getElementById('staffSubmitBtn');

    const nameInput = document.getElementById('staffName');
    const emailInput = document.getElementById('staffEmail');
    const phoneInput = document.getElementById('staffPhone');
    const passwordInput = document.getElementById('staffPassword');
    const confirmationInput = document.getElementById('staffPasswordConfirmation');

    const passwordRequired = document.getElementById('passwordRequired');
    const confirmationRequired = document.getElementById('confirmationRequired');
    const passwordHint = document.getElementById('passwordHint');

    const storeUrl = @json(route('petugas.akun.store'));
    const updateBaseUrl = @json(url('/petugas/akun'));

    function showModal() {
        modal.classList.add('show');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function hideModal() {
        modal.classList.remove('show');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    function clearForm() {
        form.reset();

        idInput.value = '';
        methodInput.value = 'POST';
        form.action = storeUrl;

        nameInput.classList.remove('is-invalid');
        emailInput.classList.remove('is-invalid');
        phoneInput.classList.remove('is-invalid');
        passwordInput.classList.remove('is-invalid');

        title.textContent = 'Tambah Akun Petugas';
        submitBtn.innerHTML = '<i class="bi bi-check-lg"></i> Simpan Akun';

        passwordInput.required = true;
        confirmationInput.required = true;

        passwordRequired.style.display = 'inline';
        confirmationRequired.style.display = 'inline';

        passwordHint.textContent = 'Password wajib diisi untuk akun baru.';
    }

    function openCreateModal() {
        clearForm();
        showModal();
    }

    function openEditModal(button) {
        clearForm();

        const id = button.dataset.id;

        idInput.value = id;
        nameInput.value = button.dataset.name || '';
        emailInput.value = button.dataset.email || '';
        phoneInput.value = button.dataset.phone || '';

        methodInput.value = 'PUT';
        form.action = updateBaseUrl + '/' + encodeURIComponent(id);

        title.textContent = 'Edit Akun Petugas';
        submitBtn.innerHTML = '<i class="bi bi-check-lg"></i> Simpan Perubahan';

        passwordInput.required = false;
        confirmationInput.required = false;

        passwordRequired.style.display = 'none';
        confirmationRequired.style.display = 'none';

        passwordHint.textContent = 'Kosongkan password jika tidak ingin mengubahnya.';

        showModal();
    }

    openCreateBtn.addEventListener('click', openCreateModal);

    closeBtn.addEventListener('click', hideModal);
    cancelBtn.addEventListener('click', hideModal);

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            hideModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.classList.contains('show')) {
            hideModal();
        }
    });

    document.querySelectorAll('.editStaffBtn').forEach(function (button) {
        button.addEventListener('click', function () {
            openEditModal(button);
        });
    });

    // Membuka kembali modal jika validasi Laravel gagal.
    @if($errors->any())
        const oldPetugasId = @json(old('petugas_id'));

        if (oldPetugasId) {
            idInput.value = oldPetugasId;
            methodInput.value = 'PUT';
            form.action = updateBaseUrl + '/' + encodeURIComponent(oldPetugasId);

            title.textContent = 'Edit Akun Petugas';
            submitBtn.innerHTML = '<i class="bi bi-check-lg"></i> Simpan Perubahan';

            passwordInput.required = false;
            confirmationInput.required = false;

            passwordRequired.style.display = 'none';
            confirmationRequired.style.display = 'none';

            passwordHint.textContent = 'Kosongkan password jika tidak ingin mengubahnya.';
        }

        showModal();
    @endif
});
</script>
@endpush
