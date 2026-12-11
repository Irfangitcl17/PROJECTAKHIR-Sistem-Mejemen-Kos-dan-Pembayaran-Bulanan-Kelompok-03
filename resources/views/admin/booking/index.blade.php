@extends('layouts.admin')

@section('page-title', 'Booking Kos')
@section('page-subtitle', 'Kelola permohonan booking dan data pemesanan kamar KosHaven')

@section('content')
<div class="admin-booking-page">
<style>
/* =========================================================
   KOSHAVEN - ADMIN BOOKING
   Styling khusus halaman Booking Kos
   Tidak mengubah layout utama layouts.admin
========================================================= */
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap');

.admin-booking-page,
.booking-modal-scope {
    --booking-green: #24483D;
    --booking-green-dark: #18372E;
    --booking-gold: #C69B62;
    --booking-cream: #F5F3EB;
    --booking-text: #24332D;
    --booking-muted: #75817A;
    --booking-border: #E5E9E3;
}

.admin-booking-page {
    width: 100%;
    max-width: 1600px;
    min-width: 0;
    margin: 0 auto;
    padding: 12px 16px 28px;
    color: var(--booking-text);
    overflow-x: hidden;
}

.admin-booking-page *,
.admin-booking-page *::before,
.admin-booking-page *::after,
.booking-modal-scope,
.booking-modal-scope *,
.booking-modal-scope *::before,
.booking-modal-scope *::after {
    box-sizing: border-box;
}

.admin-booking-page button,
.admin-booking-page input,
.admin-booking-page select,
.admin-booking-page textarea,
.booking-modal-scope button,
.booking-modal-scope input,
.booking-modal-scope select,
.booking-modal-scope textarea {
    font: inherit;
}

.admin-booking-page button,
.booking-modal-scope button {
    cursor: pointer;
}

.admin-booking-page a {
    text-decoration: none;
    color: inherit;
}

/* =========================================================
   JUDUL HALAMAN
========================================================= */

.admin-booking-page .page-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding: 8px 8px 0;
    margin-bottom: 30px;
}

.admin-booking-page .page-heading h1 {
    color: #24332D;
    font-size: 30px;
    font-weight: 700;
    line-height: 1.3;
    margin: 0 0 8px;
    letter-spacing: -.4px;
}

.admin-booking-page .page-heading p {
    color: #75817A;
    font-size: 13px;
    line-height: 1.6;
    margin: 0;
}

/* =========================================================
   TOMBOL
========================================================= */

.admin-booking-page .btn,
.booking-modal-scope .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border: 0;
    border-radius: 8px;
    padding: 11px 17px;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
    transition: .2s ease;
}

.admin-booking-page .btn:disabled,
.booking-modal-scope .btn:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.admin-booking-page .btn-primary,
.booking-modal-scope .btn-primary {
    background: linear-gradient(135deg, #C69B62, #9A702F);
    color: #18372E;
    box-shadow: 0 5px 15px rgba(198,155,98,.14);
}

.admin-booking-page .btn-primary:hover,
.booking-modal-scope .btn-primary:hover {
    background: linear-gradient(135deg, #DDBB8B, #C69B62);
    transform: translateY(-1px);
}

.admin-booking-page .btn-outline,
.booking-modal-scope .btn-outline {
    background: #FFFFFF;
    border: 1px solid #DCE3DD;
    color: #24332D;
}

.admin-booking-page .btn-outline:hover,
.booking-modal-scope .btn-outline:hover {
    background: #EDF2EE;
    border-color: #C69B62;
    color: #24483D;
}

.admin-booking-page .btn-danger,
.booking-modal-scope .btn-danger {
    background: #F9EAE8;
    color: #963F39;
    border: 1px solid #F0D5D1;
}

.admin-booking-page .btn-danger:hover,
.booking-modal-scope .btn-danger:hover {
    background: #A34F49;
    color: #FFFFFF;
}

/* =========================================================
   STATISTIK
========================================================= */

.admin-booking-page .stats-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 17px;
    margin-bottom: 27px;
}

.admin-booking-page .stat-card {
    position: relative;
    overflow: hidden;
    background: #FFFFFF;
    padding: 21px;
    border-radius: 13px;
    border: 1px solid #E5E9E3;
    box-shadow: 0 5px 20px rgba(36,72,61,.06);
    transition: transform .25s ease, box-shadow .25s ease;
}

.admin-booking-page .stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 9px 25px rgba(36,72,61,.10);
}

.admin-booking-page .stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
}

.admin-booking-page .stat-card small {
    color: #68766F;
    font-size: 11px;
    font-weight: 600;
}

.admin-booking-page .stat-card h2 {
    color: #24332D;
    font-size: 27px;
    font-weight: 700;
    margin: 0;
    font-variant-numeric: tabular-nums;
}

.admin-booking-page .stat-icon {
    width: 40px;
    height: 40px;
    display: grid;
    place-items: center;
    border-radius: 11px;
    font-size: 18px;
    flex-shrink: 0;
}

.admin-booking-page .stat-icon.total {
    background: #E5EAE7;
    color: #24483D;
}

.admin-booking-page .stat-icon.waiting {
    background: #FFF0D9;
    color: #95651F;
}

.admin-booking-page .stat-icon.approved {
    background: #DCEFE3;
    color: #286B46;
}

.admin-booking-page .stat-icon.rejected {
    background: #F8E1DF;
    color: #A33F3A;
}

/* =========================================================
   KARTU DAFTAR BOOKING
========================================================= */

.admin-booking-page .table-card {
    width: 100%;
    background: #FFFFFF;
    border: 1px solid #E5E9E3;
    border-radius: 13px;
    box-shadow: 0 5px 20px rgba(36,72,61,.06);
    overflow: hidden;
}

.admin-booking-page .table-header {
    padding: 23px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    border-bottom: 1px solid #E5E9E3;
    background: #FFFFFF;
}

.admin-booking-page .table-header h3 {
    color: #24332D;
    font-size: 19px;
    font-weight: 700;
    margin: 0;
}

.admin-booking-page .table-header p {
    color: #75817A;
    font-size: 11px;
    margin: 6px 0 0;
}

/* =========================================================
   PENCARIAN DAN FILTER
========================================================= */

.admin-booking-page .filter-area {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 0;
}

.admin-booking-page .search-box {
    position: relative;
    min-width: 200px;
}

.admin-booking-page .search-box i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #FFFFFF;
    font-size: 13px;
    pointer-events: none;
}

.admin-booking-page .search-box input {
    width: 230px;
    min-height: 41px;
    padding: 10px 12px 10px 35px;
    border: 1px solid #24483D;
    border-radius: 8px;
    outline: none;
    background: #24483D;
    color: #FFFFFF;
    font-size: 11px;
    transition: .2s ease;
}

.admin-booking-page .search-box input::placeholder {
    color: #FFFFFF;
    opacity: .95;
}

.admin-booking-page .search-box input:focus {
    background: #18372E;
    color: #FFFFFF;
    border-color: #C69B62;
    box-shadow: 0 0 0 3px rgba(198,155,98,.15);
}

.admin-booking-page .filter-select {
    min-height: 41px;
    padding: 10px 30px 10px 12px;
    border: 1px solid #24483D;
    border-radius: 8px;
    outline: none;
    background: #24483D;
    color: #FFFFFF;
    font-size: 11px;
    cursor: pointer;
}

.admin-booking-page .filter-select:focus {
    border-color: #C69B62;
    box-shadow: 0 0 0 3px rgba(198,155,98,.12);
}

.admin-booking-page .filter-select option {
    background: #FFFFFF;
    color: #24332D;
}

.admin-booking-page .reset-button {
    border: 0;
    background: transparent;
    color: #956F3D;
    font-size: 11px;
    font-weight: 700;
    padding: 9px;
    white-space: nowrap;
}

.admin-booking-page .reset-button:hover {
    color: #24483D;
}

/* =========================================================
   TABEL
========================================================= */

.admin-booking-page .table-responsive {
    width: 100%;
    overflow-x: auto;
    scrollbar-width: thin;
    scrollbar-color: #C7D1C9 #F4F6F4;
}

.admin-booking-page .table-responsive table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
    background: #FFFFFF;
}

.admin-booking-page .table-responsive thead {
    background: #EDF2EE;
}

.admin-booking-page .table-responsive th {
    padding: 15px 17px;
    text-align: left;
    color: #43574C;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .7px;
    white-space: nowrap;
}

.admin-booking-page .table-responsive td {
    padding: 16px 17px;
    border-top: 1px solid #E9EDE9;
    color: #59675F;
    font-size: 11px;
    vertical-align: middle;
}

.admin-booking-page .table-responsive tbody tr {
    transition: background .2s ease;
}

.admin-booking-page .table-responsive tbody tr:hover {
    background: #F8FAF8;
}

/* Kode booking */
.admin-booking-page .booking-code {
    color: #956F3D;
    font-weight: 700;
    white-space: nowrap;
}

/* Informasi penghuni */
.admin-booking-page .tenant-name {
    display: block;
    color: #24332D;
    font-weight: 700;
    margin-bottom: 4px;
}

.admin-booking-page .tenant-email {
    display: block;
    color: #75817A;
    font-size: 10px;
}

/* Nomor kamar */
.admin-booking-page .room-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 10px;
    border-radius: 6px;
    background: #E9EEEA;
    color: #24332D;
    border: 1px solid #D8E1DA;
    font-size: 11px;
    font-weight: 700;
}

/* =========================================================
   STATUS BOOKING
========================================================= */

.admin-booking-page .status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.admin-booking-page .status-menunggu {
    background: #FFF0D9;
    color: #95651F;
}

.admin-booking-page .status-disetujui {
    background: #DCEFE3;
    color: #286B46;
}

.admin-booking-page .status-ditolak {
    background: #F8E1DF;
    color: #A33F3A;
}

.admin-booking-page .status-dibatalkan {
    background: #E9ECEA;
    color: #59675F;
}

.admin-booking-page .status-selesai {
    background: #E2EBF5;
    color: #365F86;
}

/* =========================================================
   TOMBOL AKSI
========================================================= */

.admin-booking-page .action-buttons {
    display: flex;
    align-items: center;
    gap: 6px;
}

.admin-booking-page .action-buttons form {
    display: inline-flex;
    margin: 0;
}

.admin-booking-page .icon-btn {
    width: 32px;
    height: 32px;
    display: grid;
    place-items: center;
    border: 1px solid #DCE3DD;
    border-radius: 7px;
    background: #F0F3F0;
    color: #24332D;
    font-size: 13px;
    transition: .2s ease;
}

.admin-booking-page .icon-btn i {
    color: #24332D;
}

.admin-booking-page .icon-btn:hover {
    background: #C69B62;
    color: #18372E;
    border-color: #C69B62;
    transform: translateY(-1px);
}

.admin-booking-page .icon-btn:hover i {
    color: #18372E;
}

/* Aksi tolak dan hapus */
.admin-booking-page .icon-btn.danger {
    background: #F9EAE8;
    color: #963F39;
    border-color: #F0D5D1;
}

.admin-booking-page .icon-btn.danger i {
    color: #963F39;
}

.admin-booking-page .icon-btn.danger:hover {
    background: #A34F49;
    color: #FFFFFF;
    border-color: #A34F49;
}

.admin-booking-page .icon-btn.danger:hover i {
    color: #FFFFFF;
}

/* =========================================================
   EMPTY STATE
========================================================= */

.admin-booking-page .empty-state {
    text-align: center;
    padding: 45px 15px;
    color: #75817A;
}

.admin-booking-page .empty-state i {
    display: block;
    font-size: 35px;
    margin-bottom: 12px;
    color: #9AA79E;
}

.admin-booking-page .empty-state strong {
    display: block;
    color: #24332D;
    font-size: 13px;
    margin-bottom: 6px;
}

.admin-booking-page .empty-state p {
    color: #75817A;
    font-size: 11px;
}

/* =========================================================
   FOOTER DAN PAGINATION
========================================================= */

.admin-booking-page .table-footer {
    padding: 16px 20px;
    border-top: 1px solid #E5E9E3;
    background: #FFFFFF;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.admin-booking-page .table-info {
    color: #68766F;
    font-size: 11px;
}

.admin-booking-page .pagination-wrap nav {
    display: flex;
    align-items: center;
    gap: 5px;
}

.admin-booking-page .pagination-wrap nav > div:first-child {
    display: none;
}

.admin-booking-page .pagination-wrap nav > div:last-child > span,
.admin-booking-page .pagination-wrap nav > div:last-child > a {
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.admin-booking-page .pagination-wrap nav span span,
.admin-booking-page .pagination-wrap nav span a,
.admin-booking-page .pagination-wrap nav a {
    font-size: 11px;
}

.admin-booking-page .pagination-wrap nav a,
.admin-booking-page .pagination-wrap nav span[aria-current] span {
    padding: 7px 10px;
    border-radius: 6px;
    border: 1px solid #DCE3DD;
    color: #43574C;
    background: #FFFFFF;
}

.admin-booking-page .pagination-wrap nav a:hover {
    border-color: #C69B62;
    color: #956F3D;
}

.admin-booking-page .pagination-wrap nav span[aria-current] span {
    background: #C69B62;
    color: #18372E;
    border-color: #C69B62;
}

.admin-booking-page .pagination-wrap svg {
    width: 13px;
    height: 13px;
}

/* =========================================================
   MODAL
========================================================= */

.admin-booking-page .modal-overlay,
.booking-modal-scope.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(24,55,46,.78);
    backdrop-filter: blur(5px);
    display: none;
    align-items: center;
    justify-content: center;
    padding: 18px;
    z-index: 2000;
    overflow-y: auto;
}

.admin-booking-page .modal-overlay.show,
.booking-modal-scope.modal-overlay.show {
    display: flex;
}

.admin-booking-page .modal,
.booking-modal-scope .modal {
    background: #FFFFFF;
    border: 1px solid #E5E9E3;
    width: 100%;
    max-width: 550px;
    border-radius: 14px;
    box-shadow: 0 20px 70px rgba(24,55,46,.18);
    overflow: hidden;
    margin: auto;
    animation: bookingModalIn .22s ease;
}

@keyframes bookingModalIn {
    from {
        opacity: 0;
        transform: translateY(10px) scale(.99);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.admin-booking-page .modal-header,
.booking-modal-scope .modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 23px;
    border-bottom: 1px solid #E5E9E3;
    background: #F8FAF7;
}

.admin-booking-page .modal-header h3,
.booking-modal-scope .modal-header h3 {
    color: #24332D;
    font-size: 19px;
    font-weight: 700;
    margin: 0;
}

.admin-booking-page .modal-close,
.booking-modal-scope .modal-close {
    width: 32px;
    height: 32px;
    border: 1px solid #E5E9E3;
    background: #EDF2EE;
    color: #43574C;
    border-radius: 8px;
    font-size: 17px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.admin-booking-page .modal-close:hover,
.booking-modal-scope .modal-close:hover {
    background: #F8E1DF;
    color: #A33F3A;
}

.admin-booking-page .modal-body,
.booking-modal-scope .modal-body {
    padding: 22px 23px;
    max-height: 70vh;
    overflow-y: auto;
}

.admin-booking-page .modal-footer,
.booking-modal-scope .modal-footer {
    padding: 16px 23px;
    display: flex;
    justify-content: flex-end;
    gap: 9px;
    border-top: 1px solid #E5E9E3;
    flex-wrap: wrap;
    background: #F8FAF7;
}

/* =========================================================
   FORM MODAL
========================================================= */

.admin-booking-page .form-group,
.booking-modal-scope .form-group {
    margin-bottom: 16px;
}

.admin-booking-page .form-group label,
.booking-modal-scope .form-group label {
    display: block;
    color: #43574C;
    font-size: 11px;
    font-weight: 700;
    margin-bottom: 7px;
}

.admin-booking-page .form-group label span,
.booking-modal-scope .form-group label span {
    color: #A34F49;
}

.admin-booking-page .form-control,
.booking-modal-scope .form-control {
    width: 100%;
    min-height: 41px;
    border: 1px solid #DCE3DD;
    border-radius: 8px;
    padding: 11px 12px;
    outline: none;
    color: #24332D;
    background: #FFFFFF;
    font-size: 12px;
    transition: .2s ease;
}

.admin-booking-page .form-control::placeholder,
.booking-modal-scope .form-control::placeholder {
    color: #929D95;
}

.admin-booking-page .form-control:focus,
.booking-modal-scope .form-control:focus {
    border-color: #C69B62;
    box-shadow: 0 0 0 3px rgba(198,155,98,.12);
}

.admin-booking-page .form-control:disabled,
.booking-modal-scope .form-control:disabled {
    background: #EDF2EE;
    cursor: not-allowed;
}

.admin-booking-page .form-control[readonly],
.booking-modal-scope .form-control[readonly] {
    color: #68766F;
    background: #F5F7F5;
}

.admin-booking-page .form-control option,
.booking-modal-scope .form-control option {
    background: #FFFFFF;
    color: #24332D;
}

.admin-booking-page textarea.form-control,
.booking-modal-scope textarea.form-control {
    resize: vertical;
    min-height: 85px;
}

.admin-booking-page .form-hint,
.booking-modal-scope .form-hint {
    color: #75817A;
    font-size: 10px;
    margin-top: 6px;
    line-height: 1.5;
}

.admin-booking-page .form-error,
.booking-modal-scope .form-error {
    color: #A34F49;
    font-size: 10px;
    margin-top: 6px;
}

.admin-booking-page .form-row,
.booking-modal-scope .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 13px;
}

/* =========================================================
   DETAIL BOOKING
========================================================= */

.admin-booking-page .detail-section-title,
.booking-modal-scope .detail-section-title {
    color: #956F3D;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    font-weight: 700;
    margin: 18px 0 12px;
    padding-bottom: 9px;
    border-bottom: 1px solid #E5E9E3;
}

.admin-booking-page .detail-section-title:first-child,
.booking-modal-scope .detail-section-title:first-child {
    margin-top: 0;
}

.admin-booking-page .detail-grid,
.booking-modal-scope .detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.admin-booking-page .detail-item small,
.booking-modal-scope .detail-item small {
    display: block;
    color: #75817A;
    font-size: 10px;
    margin-bottom: 5px;
}

.admin-booking-page .detail-item strong,
.booking-modal-scope .detail-item strong {
    display: block;
    color: #24332D;
    font-size: 12px;
    overflow-wrap: anywhere;
}

.admin-booking-page .detail-note,
.booking-modal-scope .detail-note {
    background: #F5F7F5;
    border: 1px solid #E5E9E3;
    border-radius: 8px;
    padding: 12px;
    color: #43574C;
    font-size: 11px;
    line-height: 1.7;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

/* =========================================================
   TOAST
========================================================= */

.admin-booking-page .toast {
    position: fixed;
    right: 25px;
    bottom: 25px;
    background: #FFFFFF;
    border: 1px solid #E5E9E3;
    color: #24332D;
    padding: 14px 19px;
    border-radius: 9px;
    font-size: 12px;
    box-shadow: 0 8px 25px rgba(36,72,61,.12);
    z-index: 3000;
    display: flex;
    align-items: center;
    gap: 10px;
    max-width: calc(100% - 40px);
    opacity: 0;
    visibility: hidden;
    transform: translateY(12px);
    transition: .25s ease;
}

.admin-booking-page .toast.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.admin-booking-page .toast.success i {
    color: #286B46;
}

.admin-booking-page .toast.error i {
    color: #A33F3A;
}

/* =========================================================
   RESPONSIVE TABLET
========================================================= */

@media (max-width: 1100px) {
    .admin-booking-page {
        padding-left: 9px;
        padding-right: 9px;
    }

    .admin-booking-page .stats-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .admin-booking-page .table-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .admin-booking-page .filter-area {
        width: 100%;
        flex-wrap: wrap;
    }

    .admin-booking-page .search-box {
        flex: 1;
        min-width: 180px;
    }

    .admin-booking-page .search-box input {
        width: 100%;
    }
}

/* =========================================================
   RESPONSIVE MOBILE
========================================================= */

@media (max-width: 768px) {
    .admin-booking-page {
        padding: 6px 3px 22px;
    }

    .admin-booking-page .page-heading {
        align-items: flex-start;
        flex-direction: column;
        padding: 5px;
        margin-bottom: 23px;
    }

    .admin-booking-page .page-heading h1 {
        font-size: 25px;
    }

    .admin-booking-page .page-heading .btn {
        width: 100%;
    }

    .admin-booking-page .table-header {
        padding: 18px;
    }

    .admin-booking-page .filter-area {
        align-items: stretch;
    }

    .admin-booking-page .search-box {
        flex-basis: 100%;
    }

    .admin-booking-page .filter-select {
        flex: 1;
        min-width: 0;
    }

    .admin-booking-page .reset-button {
        white-space: nowrap;
    }
}

/* =========================================================
   RESPONSIVE HP KECIL
========================================================= */

@media (max-width: 480px) {
    .admin-booking-page {
        padding: 5px 2px 20px;
    }

    .admin-booking-page .page-heading h1 {
        font-size: 23px;
    }

    .admin-booking-page .stats-grid {
        gap: 10px;
    }

    .admin-booking-page .stat-card {
        padding: 15px;
    }

    .admin-booking-page .stat-card h2 {
        font-size: 22px;
    }

    .admin-booking-page .stat-card small {
        font-size: 10px;
    }

    .admin-booking-page .stat-icon {
        width: 34px;
        height: 34px;
        font-size: 15px;
    }

    .admin-booking-page .form-row,
    .booking-modal-scope .form-row,
    .admin-booking-page .detail-grid,
    .booking-modal-scope .detail-grid {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .admin-booking-page .modal-overlay,
    .booking-modal-scope.modal-overlay {
        padding: 10px;
    }

    .admin-booking-page .modal-header,
    .booking-modal-scope .modal-header,
    .admin-booking-page .modal-body,
    .booking-modal-scope .modal-body,
    .admin-booking-page .modal-footer,
    .booking-modal-scope .modal-footer {
        padding-left: 16px;
        padding-right: 16px;
    }

    .admin-booking-page .modal-footer .btn,
    .booking-modal-scope .modal-footer .btn {
        flex: 1;
    }

    .admin-booking-page .table-footer {
        align-items: flex-start;
        flex-direction: column;
    }

    .admin-booking-page .pagination-wrap {
        max-width: 100%;
        overflow-x: auto;
    }

    .admin-booking-page .toast {
        right: 12px;
        bottom: 12px;
    }
}

@media (max-width: 360px) {
    .admin-booking-page .stats-grid {
        grid-template-columns: 1fr;
    }

    .admin-booking-page .stat-card {
        padding: 17px;
    }
}

/* =========================================================
   AKSESIBILITAS ANIMASI
========================================================= */

@media (prefers-reduced-motion: reduce) {
    .admin-booking-page *,
    .admin-booking-page *::before,
    .admin-booking-page *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
        scroll-behavior: auto !important;
    }
}

</style>
{{-- PAGE HEADING --}}
        <section class="page-heading" data-scroll-reveal>
            <div>
                <h1>Manajemen Booking</h1>
                <p>Kelola permintaan pemesanan kamar KosHaven.</p>
            </div>

            <button type="button" class="btn btn-primary" onclick="openAddModal()">
                <i class="bi bi-plus-lg"></i>
                Tambah Booking
            </button>
        </section>

        {{-- STATISTIK --}}
        <section class="stats-grid" data-scroll-reveal>

            <div class="stat-card" data-motion-card>
                <div class="stat-top">
                    <small>Total Booking</small>
                    <div class="stat-icon total">
                        <i class="bi bi-calendar2-week"></i>
                    </div>
                </div>
                <h2 data-count-to="{{ (int) $totalBooking }}">0</h2>
            </div>

            <div class="stat-card" data-motion-card>
                <div class="stat-top">
                    <small>Menunggu Persetujuan</small>
                    <div class="stat-icon waiting">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </div>
                <h2 data-count-to="{{ (int) $waitingBooking }}">0</h2>
            </div>

            <div class="stat-card" data-motion-card>
                <div class="stat-top">
                    <small>Booking Disetujui</small>
                    <div class="stat-icon approved">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
                <h2 data-count-to="{{ (int) $approvedBooking }}">0</h2>
            </div>

            <div class="stat-card" data-motion-card>
                <div class="stat-top">
                    <small>Booking Ditolak</small>
                    <div class="stat-icon rejected">
                        <i class="bi bi-x-circle"></i>
                    </div>
                </div>
                <h2 data-count-to="{{ (int) $rejectedBooking }}">0</h2>
            </div>

        </section>

        {{-- TABEL BOOKING --}}
        <section class="table-card" data-scroll-reveal>

            <div class="table-header">
                <div>
                    <h3>Daftar Booking</h3>
                    <p>Data pemesanan kamar yang tersimpan dalam sistem.</p>
                </div>

                <form action="{{ route('admin.booking.index') }}"
                      method="GET"
                      class="filter-area"
                      id="filterForm">

                    <div class="search-box">
                        <i class="bi bi-search"></i>
                        <input
                            type="search"
                            name="search"
                            id="searchBooking"
                            placeholder="Cari nama, email, atau kamar..."
                            value="{{ request('search') }}"
                            maxlength="100"
                            autocomplete="off"
                        >
                    </div>

                    <select name="status" id="filterStatus" class="filter-select">
                        <option value="">Semua Status</option>
                        <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu</option>
                        <option value="disetujui" @selected(request('status') === 'disetujui')>Disetujui</option>
                        <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
                        <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>Dibatalkan</option>
                        <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                    </select>

                    <button type="button" class="reset-button" onclick="resetFilters()">
                        Reset
                    </button>
                </form>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Kode Booking</th>
                            <th>Penghuni</th>
                            <th>Kamar</th>
                            <th>Tanggal Booking</th>
                            <th>Tanggal Masuk</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="bookingTableBody">
                        @forelse($bookings as $booking)
                            <tr>
                                <td>
                                    <span class="booking-code">
                                        BKG-{{ $booking->created_at?->format('Y') ?? date('Y') }}-{{ str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="tenant-name">
                                        {{ $booking->user?->name ?? 'Penghuni tidak ditemukan' }}
                                    </span>
                                    <span class="tenant-email">
                                        {{ $booking->user?->email ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="room-badge">
                                        {{ $booking->kamar?->nomor_kamar ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $booking->tanggal_booking
                                        ? \Carbon\Carbon::parse($booking->tanggal_booking)->format('d M Y')
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $booking->tanggal_masuk
                                        ? \Carbon\Carbon::parse($booking->tanggal_masuk)->format('d M Y')
                                        : '-' }}
                                </td>

                                <td>
                                    @php
                                        $statusClass = match($booking->status) {
                                            'menunggu' => 'status-menunggu',
                                            'disetujui' => 'status-disetujui',
                                            'ditolak' => 'status-ditolak',
                                            'dibatalkan' => 'status-dibatalkan',
                                            'selesai' => 'status-selesai',
                                            default => 'status-menunggu',
                                        };

                                        $statusLabel = ucfirst($booking->status);
                                    @endphp

                                    <span class="status {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <td>
                                    <div class="action-buttons">
                                        <button
                                            type="button"
                                            class="icon-btn"
                                            title="Lihat Detail"
                                            aria-label="Lihat detail booking"
                                            onclick="showDetail({{ $booking->id }})">
                                            <i class="bi bi-eye"></i>
                                        </button>

                                        @php
                                        $dpTerverifikasi = $booking->pembayarans->contains(function ($pembayaran) {
                                            return $pembayaran->jenis_pembayaran === 'dp_booking'
                                                && $pembayaran->status === 'disetujui';
                                        });
                                    @endphp

                                    @if($booking->status === 'menunggu')
                                        @if($dpTerverifikasi)
                                            <form action="{{ route('admin.booking.approve', $booking->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Setujui booking ini?')">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="icon-btn"
                                                        title="Setujui Booking"
                                                        aria-label="Setujui booking">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                        @endif

                                        <button
                                            type="button"
                                            class="icon-btn danger"
                                            title="Tolak Booking"
                                            aria-label="Tolak booking"
                                            onclick="openRejectModal({{ $booking->id }}, @js($booking->user?->name ?? 'Penghuni'))">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    @endif

                                        @if(in_array($booking->status, ['menunggu', 'ditolak', 'dibatalkan']))
                                            <form action="{{ route('admin.booking.destroy', $booking->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Hapus data booking ini? Data yang dihapus tidak dapat dikembalikan.')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="icon-btn danger"
                                                        title="Hapus Booking"
                                                        aria-label="Hapus booking">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <strong>Data booking tidak ditemukan</strong>
                                        <p>
                                            @if(request()->hasAny(['search', 'status']))
                                                Coba ubah kata kunci pencarian atau filter status.
                                            @else
                                                Belum ada data booking yang tersimpan.
                                            @endif
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div class="table-info">
                    Menampilkan {{ $bookings->firstItem() ?? 0 }}
                    - {{ $bookings->lastItem() ?? 0 }}
                    dari {{ $bookings->total() }} booking
                </div>

                <div class="pagination-wrap">
                    {{ $bookings->links() }}
                </div>
            </div>
        </section>
    

    {{-- MODAL TAMBAH BOOKING --}}
    <div class="modal-overlay booking-modal-scope" id="addModal" aria-hidden="true">
        <div class="modal">
            <div class="modal-header">
                <h3>Tambah Booking Baru</h3>
                <button type="button" class="modal-close" onclick="closeModal('addModal')" aria-label="Tutup">
                    <i class="bi bi-x"></i>
                </button>
            </div>

            <form action="{{ route('admin.booking.store') }}" method="POST" id="bookingForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="bookingUser">Pilih Penghuni <span>*</span></label>
                        <select name="user_id" id="bookingUser" class="form-control" required>
                            <option value="">-- Pilih akun penghuni --</option>
                            @foreach($penghunis as $penghuni)
                                <option value="{{ $penghuni->id }}"
                                    data-email="{{ $penghuni->email }}"
                                    data-phone="{{ $penghuni->phone }}"
                                    @selected(old('user_id') == $penghuni->id)>
                                    {{ $penghuni->name }} - {{ $penghuni->email }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-hint">Pilih akun penghuni yang sudah terdaftar di KosHaven.</div>
                        @error('user_id')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="bookingEmail">Email Penghuni</label>
                            <input type="email" id="bookingEmail" class="form-control" readonly placeholder="Email penghuni">
                        </div>
                        <div class="form-group">
                            <label for="bookingPhone">Nomor Telepon</label>
                            <input type="text" id="bookingPhone" class="form-control" readonly placeholder="Nomor telepon">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="bookingRoom">Pilih Kamar <span>*</span></label>
                        <select name="kamar_id" id="bookingRoom" class="form-control" required>
                            <option value="">-- Pilih kamar --</option>
                            @foreach($kamars as $kamar)
                                @php
                                    $bookingPending = \App\Models\Booking::where('kamar_id', $kamar->id)
                                        ->where('status', 'menunggu')
                                        ->count();
                                    $sisaKapasitas = $kamar->kapasitas - $kamar->jumlah_penghuni - $bookingPending;
                                    $kamarTersedia = $kamar->status !== 'maintenance' && $sisaKapasitas > 0;
                                @endphp
                                <option value="{{ $kamar->id }}"
                                    data-capacity="{{ $kamar->kapasitas }}"
                                    data-occupied="{{ $kamar->jumlah_penghuni }}"
                                    data-pending="{{ $bookingPending }}"
                                    @disabled(!$kamarTersedia)
                                    @selected(old('kamar_id') == $kamar->id)>
                                    {{ $kamar->nomor_kamar }} - {{ ucfirst($kamar->tipe) }} - Rp{{ number_format($kamar->harga, 0, ',', '.') }}
                                    @if(!$kamarTersedia)
                                        (Tidak tersedia)
                                    @else
                                        (Sisa {{ $sisaKapasitas }} tempat)
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        <div class="form-hint">Kamar penuh dan kamar maintenance tidak dapat dipilih.</div>
                        @error('kamar_id')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="bookingDate">Tanggal Booking <span>*</span></label>
                            <input type="date" name="tanggal_booking" id="bookingDate" class="form-control"
                                value="{{ old('tanggal_booking', now()->format('Y-m-d')) }}"
                                max="{{ now()->format('Y-m-d') }}" required>
                            @error('tanggal_booking')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="bookingMoveDate">Tanggal Masuk <span>*</span></label>
                            <input type="date" name="tanggal_masuk" id="bookingMoveDate" class="form-control"
                                value="{{ old('tanggal_masuk') }}"
                                min="{{ old('tanggal_booking', now()->format('Y-m-d')) }}" required>
                            @error('tanggal_masuk')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="bookingNote">Catatan Tambahan</label>
                        <textarea name="catatan" id="bookingNote" class="form-control" maxlength="500"
                            placeholder="Masukkan catatan jika diperlukan...">{{ old('catatan') }}</textarea>
                        <div class="form-hint">Maksimal 500 karakter.</div>
                        @error('catatan')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeModal('addModal')">Batal</button>
                    <button type="submit" class="btn btn-primary" id="saveBookingButton">
                        <i class="bi bi-check-lg"></i> Simpan Booking
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL DETAIL BOOKING --}}
    <div class="modal-overlay booking-modal-scope" id="detailModal" aria-hidden="true">
        <div class="modal">
            <div class="modal-header">
                <h3>Detail Booking</h3>
                <button type="button" class="modal-close" onclick="closeModal('detailModal')" aria-label="Tutup">
                    <i class="bi bi-x"></i>
                </button>
            </div>
            <div class="modal-body" id="bookingDetailContent">
                <div class="empty-state">
                    <i class="bi bi-hourglass-split"></i>
                    <strong>Memuat data booking...</strong>
                </div>
            </div>
            <div class="modal-footer" id="detailModalActions">
                <button type="button" class="btn btn-outline" onclick="closeModal('detailModal')">Tutup</button>
            </div>
        </div>
    </div>

    {{-- MODAL TOLAK BOOKING --}}
    <div class="modal-overlay booking-modal-scope" id="rejectModal" aria-hidden="true">
        <div class="modal">
            <div class="modal-header">
                <h3>Tolak Booking</h3>
                <button type="button" class="modal-close" onclick="closeModal('rejectModal')" aria-label="Tutup">
                    <i class="bi bi-x"></i>
                </button>
            </div>
            <form method="POST" id="rejectForm">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <p id="rejectDescription" style="font-size:12px;color:var(--booking-muted);margin-bottom:17px;">
                        Masukkan alasan penolakan booking.
                    </p>
                    <div class="form-group">
                        <label for="rejectReason">Alasan Penolakan <span>*</span></label>
                        <textarea name="alasan_penolakan" id="rejectReason" class="form-control"
                            minlength="5" maxlength="1000" required
                            placeholder="Tuliskan alasan penolakan minimal 5 karakter..."></textarea>
                        <div class="form-hint">Minimal 5 dan maksimal 1000 karakter.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeModal('rejectModal')">Batal</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-circle"></i> Tolak Booking
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- TOAST NOTIFIKASI --}}
    <div class="toast" id="toastMessage" role="status" aria-live="polite">
        <i class="bi bi-check-circle-fill" id="toastIcon"></i>
        <span id="toastText"></span>
    </div>

</div>
@endsection

@push('scripts')
<script>

        'use strict';

        const bookingRoutes = {
            show: @json(route('admin.booking.show', ['booking' => '__ID__'])),
            reject: @json(route('admin.booking.reject', ['booking' => '__ID__'])),
            approve: @json(route('admin.booking.approve', ['booking' => '__ID__']))
        };

        let toastTimer = null;
        let lastFocusedElement = null;
        let searchTimer = null;
        let detailRequestController = null;

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

        // UTILITAS
        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function(character) {
                const entities = {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                };

                return entities[character];
            });
        }

        function formatDate(value) {
            if (!value) return '-';

            const date = new Date(value + 'T00:00:00');

            if (Number.isNaN(date.getTime())) return '-';

            return date.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
        }

        function getStatusClass(status) {
            const classes = {
                menunggu: 'status-menunggu',
                disetujui: 'status-disetujui',
                ditolak: 'status-ditolak',
                dibatalkan: 'status-dibatalkan',
                selesai: 'status-selesai'
            };

            return classes[String(status || '').toLowerCase()] || 'status-menunggu';
        }

        function showToast(message, type = 'success') {
            const toast = document.getElementById('toastMessage');
            const text = document.getElementById('toastText');
            const icon = document.getElementById('toastIcon');

            if (!toast || !text || !icon) return;

            text.textContent = message;
            toast.classList.remove('success', 'error');
            toast.classList.add(type);

            icon.className = type === 'error'
                ? 'bi bi-exclamation-circle-fill'
                : 'bi bi-check-circle-fill';

            toast.classList.add('show');

            clearTimeout(toastTimer);

            toastTimer = setTimeout(function() {
                toast.classList.remove('show');
            }, 3500);
        }

        // ANIMASI ANGKA STATISTIK
        function animateBookingCounters() {
            const counters = document.querySelectorAll('[data-count-to]');
            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            counters.forEach(function(counter) {
                const target = Number(counter.dataset.countTo);

                if (!Number.isFinite(target) || target < 0) {
                    counter.textContent = '0';
                    return;
                }

                if (reducedMotion) {
                    counter.textContent = Math.round(target).toLocaleString('id-ID');
                    return;
                }

                const duration = 1100;
                const startTime = performance.now();

                function updateCounter(currentTime) {
                    const progress = Math.min((currentTime - startTime) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    const currentValue = Math.round(target * eased);

                    counter.textContent = currentValue.toLocaleString('id-ID');

                    if (progress < 1) {
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = Math.round(target).toLocaleString('id-ID');
                    }
                }

                requestAnimationFrame(updateCounter);
            });
        }

        // FILTER DAN PENCARIAN
        const searchInput = document.getElementById('searchBooking');
        const filterStatus = document.getElementById('filterStatus');
        const filterForm = document.getElementById('filterForm');

        searchInput?.addEventListener('input', function() {
            clearTimeout(searchTimer);

            searchTimer = setTimeout(function() {
                filterForm.requestSubmit();
            }, 500);
        });

        filterStatus?.addEventListener('change', function() {
            filterForm.requestSubmit();
        });

        function resetFilters() {
            window.location.href = @json(route('admin.booking.index'));
        }

        // MODAL
        function openModal(modalId) {
            const modal = document.getElementById(modalId);

            if (!modal) return;

            lastFocusedElement = document.activeElement;

            modal.classList.add('show');
            modal.setAttribute('aria-hidden', 'false');
            document.body.classList.add('no-scroll');

            const focusTarget = modal.querySelector(
                'input:not([readonly]):not([type="hidden"]), select, textarea, button'
            );

            if (focusTarget) {
                setTimeout(() => focusTarget.focus(), 50);
            }
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);

            if (!modal) return;

            modal.classList.remove('show');
            modal.setAttribute('aria-hidden', 'true');

            if (modalId === 'detailModal' && detailRequestController) {
                detailRequestController.abort();
                detailRequestController = null;
            }

            if (!document.querySelector('.modal-overlay.show')) {
                document.body.classList.remove('no-scroll');
                document.body.style.overflow = '';
                document.documentElement.style.overflow = '';

                if (lastFocusedElement &&
                    typeof lastFocusedElement.focus === 'function') {
                    lastFocusedElement.focus();
                }
            }
        }

        document.querySelectorAll('.modal-overlay').forEach(function(modal) {
            modal.addEventListener('click', function(event) {
                if (event.target === modal) {
                    closeModal(modal.id);
                }
            });
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const opened = document.querySelector('.modal-overlay.show');

                if (opened) {
                    closeModal(opened.id);
                } else {
                    closeSidebar();
                }
            }
        });

        // FORM TAMBAH BOOKING
        const bookingForm = document.getElementById('bookingForm');
        const bookingUser = document.getElementById('bookingUser');
        const bookingDateInput = document.getElementById('bookingDate');
        const bookingMoveDate = document.getElementById('bookingMoveDate');

        function updateTenantInformation() {
            const selected = bookingUser.options[bookingUser.selectedIndex];

            document.getElementById('bookingEmail').value =
                selected?.dataset.email || '';

            document.getElementById('bookingPhone').value =
                selected?.dataset.phone || '';
        }

        bookingUser?.addEventListener('change', updateTenantInformation);

        function getLocalDateString() {
            const now = new Date();
            const year = now.getFullYear();
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const day = String(now.getDate()).padStart(2, '0');

            return `${year}-${month}-${day}`;
        }

        function openAddModal() {
            bookingForm.reset();
            updateTenantInformation();

            const today = getLocalDateString();

            bookingDateInput.value = today;
            bookingDateInput.max = today;
            bookingMoveDate.min = today;

            document.getElementById('saveBookingButton').disabled = false;
            document.getElementById('saveBookingButton').innerHTML =
                '<i class="bi bi-check-lg"></i> Simpan Booking';

            openModal('addModal');
        }

        bookingDateInput?.addEventListener('change', function() {
            bookingMoveDate.min = this.value;

            if (bookingMoveDate.value && bookingMoveDate.value < this.value) {
                bookingMoveDate.value = this.value;
            }
        });

        bookingForm?.addEventListener('submit', function(event) {
            const submitButton = document.getElementById('saveBookingButton');

            if (!bookingForm.checkValidity()) {
                event.preventDefault();
                bookingForm.reportValidity();
                return;
            }

            const selectedRoom = document.getElementById('bookingRoom');
            const bookingDate = bookingDateInput.value;
            const moveDate = bookingMoveDate.value;
            const today = getLocalDateString();

            if (!bookingUser.value) {
                event.preventDefault();
                showToast('Silakan pilih penghuni terlebih dahulu.', 'error');
                bookingUser.focus();
                return;
            }

            if (!selectedRoom.value || selectedRoom.selectedOptions[0]?.disabled) {
                event.preventDefault();
                showToast('Silakan pilih kamar yang masih tersedia.', 'error');
                selectedRoom.focus();
                return;
            }

            if (bookingDate > today) {
                event.preventDefault();
                showToast('Tanggal booking tidak boleh di masa depan.', 'error');
                bookingDateInput.focus();
                return;
            }

            if (moveDate < bookingDate) {
                event.preventDefault();
                showToast('Tanggal masuk tidak boleh sebelum tanggal booking.', 'error');
                bookingMoveDate.focus();
                return;
            }

            if (submitButton.disabled) {
                event.preventDefault();
                return;
            }

            submitButton.disabled = true;
            submitButton.innerHTML =
                '<i class="bi bi-hourglass-split"></i> Menyimpan...';
        });

        // DETAIL BOOKING
        async function showDetail(id) {
            const content = document.getElementById('bookingDetailContent');
            const actions = document.getElementById('detailModalActions');

            if (detailRequestController) {
                detailRequestController.abort();
            }

            detailRequestController = new AbortController();

            content.innerHTML = `
                <div class="empty-state">
                    <i class="bi bi-hourglass-split"></i>
                    <strong>Memuat data booking...</strong>
                </div>
            `;

            actions.innerHTML = `
                <button type="button" class="btn btn-outline"
                    onclick="closeModal('detailModal')">Tutup</button>
            `;

            openModal('detailModal');

            try {
                const url = bookingRoutes.show.replace(
                    '__ID__',
                    encodeURIComponent(id)
                );

                const response = await fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    signal: detailRequestController.signal
                });

                if (!response.ok) {
                    throw new Error('Gagal mengambil detail booking.');
                }

                const result = await response.json();

                if (!result.success || !result.data) {
                    throw new Error('Data booking tidak ditemukan.');
                }

                const item = result.data;
                const status = String(item.status || '').toLowerCase();

                content.innerHTML = `
                    <div class="detail-section-title">Informasi Booking</div>

                    <div class="detail-grid">
                        <div class="detail-item">
                            <small>ID Booking</small>
                            <strong>#${escapeHTML(item.id)}</strong>
                        </div>

                        <div class="detail-item">
                            <small>Status Booking</small>
                            <span class="status ${getStatusClass(status)}">
                                ${escapeHTML(status.charAt(0).toUpperCase() + status.slice(1))}
                            </span>
                        </div>

                        <div class="detail-item">
                            <small>Tanggal Booking</small>
                            <strong>${formatDate(item.tanggal_booking)}</strong>
                        </div>

                        <div class="detail-item">
                            <small>Rencana Tanggal Masuk</small>
                            <strong>${formatDate(item.tanggal_masuk)}</strong>
                        </div>

                        <div class="detail-item">
                            <small>Tanggal Keluar</small>
                            <strong>${formatDate(item.tanggal_keluar)}</strong>
                        </div>
                    </div>

                    <div class="detail-section-title">Informasi Penghuni</div>

                    <div class="detail-grid">
                        <div class="detail-item">
                            <small>Nama Lengkap</small>
                            <strong>${escapeHTML(item.nama_penghuni || '-')}</strong>
                        </div>

                        <div class="detail-item">
                            <small>Email</small>
                            <strong>${escapeHTML(item.email || '-')}</strong>
                        </div>

                        <div class="detail-item">
                            <small>Nomor Telepon</small>
                            <strong>${escapeHTML(item.telepon || '-')}</strong>
                        </div>
                    </div>

                    <div class="detail-section-title">Informasi Kamar</div>

                    <div class="detail-grid">
                        <div class="detail-item">
                            <small>Nomor Kamar</small>
                            <strong>${escapeHTML(item.nomor_kamar || '-')}</strong>
                        </div>

                        <div class="detail-item">
                            <small>Tipe Kamar</small>
                            <strong>${escapeHTML(item.tipe_kamar || '-')}</strong>
                        </div>

                        <div class="detail-item">
                            <small>Harga Kamar</small>
                            <strong>${item.harga_kamar !== null && item.harga_kamar !== undefined
                                ? 'Rp' + Number(item.harga_kamar).toLocaleString('id-ID')
                                : '-'}</strong>
                        </div>
                    </div>

                    <div class="detail-section-title">Catatan</div>

                    <div class="detail-note">
                        ${escapeHTML(item.catatan || 'Tidak ada catatan tambahan.')}
                    </div>

                    ${item.alasan_penolakan ? `
                        <div class="detail-section-title">Alasan Penolakan</div>
                        <div class="detail-note">${escapeHTML(item.alasan_penolakan)}</div>
                    ` : ''}
                `;

                if (status === 'menunggu') {
                    const approveUrl = bookingRoutes.approve.replace(
                        '__ID__',
                        encodeURIComponent(item.id)
                    );

                    actions.innerHTML = `
                        <button type="button" class="btn btn-outline"
                            onclick="closeModal('detailModal')">Tutup</button>

                        <button type="button"
                            class="btn btn-danger"
                            id="detailRejectButton">
                            Tolak
                        </button>

                        <form action="${escapeHTML(approveUrl)}"
                              method="POST"
                              onsubmit="return confirm('Setujui booking ini?')">
                            <input type="hidden" name="_token" value="${escapeHTML(csrfToken)}">
                            <input type="hidden" name="_method" value="PATCH">

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i>
                                Setujui Booking
                            </button>
                        </form>
                    `;

                    // Event listener terpisah agar nama penghuni tidak disisipkan
                    // langsung ke dalam atribut onclick.
                    document.getElementById('detailRejectButton')
                        .addEventListener('click', function() {
                            const tenantName = String(item.nama_penghuni || 'Penghuni');
                            closeModal('detailModal');
                            openRejectModal(item.id, tenantName);
                        });
                } else {
                    actions.innerHTML = `
                        <button type="button" class="btn btn-outline"
                            onclick="closeModal('detailModal')">Tutup</button>
                    `;
                }

            } catch (error) {
                if (error.name === 'AbortError') return;

                console.error(error);

                content.innerHTML = `
                    <div class="empty-state">
                        <i class="bi bi-exclamation-circle"></i>
                        <strong>Gagal memuat detail booking</strong>
                        <p>Silakan coba kembali.</p>
                    </div>
                `;

                showToast('Gagal mengambil detail booking.', 'error');
            }
        }

        // TOLAK BOOKING
        function openRejectModal(id, name) {
            const form = document.getElementById('rejectForm');

            form.action = bookingRoutes.reject.replace(
                '__ID__',
                encodeURIComponent(id)
            );

            document.getElementById('rejectDescription').textContent =
                'Masukkan alasan penolakan untuk booking atas nama ' + String(name || 'Penghuni') + '.';

            document.getElementById('rejectReason').value = '';

            const submitButton = form.querySelector('button[type="submit"]');
            submitButton.disabled = false;
            submitButton.innerHTML = '<i class="bi bi-x-circle"></i> Tolak Booking';

            openModal('rejectModal');
        }

        document.getElementById('rejectForm')?.addEventListener('submit', function(event) {
            const reasonField = document.getElementById('rejectReason');
            const reason = reasonField.value.trim();

            if (reason.length < 5 || reason.length > 1000) {
                event.preventDefault();
                showToast('Alasan penolakan harus 5–1000 karakter.', 'error');
                reasonField.focus();
                return;
            }

            const submitButton = this.querySelector('button[type="submit"]');

            if (submitButton.disabled) {
                event.preventDefault();
                return;
            }

            submitButton.disabled = true;
            submitButton.innerHTML =
                '<i class="bi bi-hourglass-split"></i> Memproses...';
        });

        // SIDEBAR MOBILE
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');

            if (sidebar.classList.contains('open')) {
                closeSidebar();
            } else {
                openSidebar();
            }
        }

        function openSidebar() {
            document.getElementById('sidebar').classList.add('open');
            document.getElementById('sidebarOverlay').classList.add('show');

            document.getElementById('mobileMenuButton')
                .setAttribute('aria-expanded', 'true');

            document.body.classList.add('no-scroll');
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const menuButton = document.getElementById('mobileMenuButton');

            if (sidebar) sidebar.classList.remove('open');
            if (overlay) overlay.classList.remove('show');

            if (menuButton) {
                menuButton.setAttribute('aria-expanded', 'false');
            }

            if (!document.querySelector('.modal-overlay.show')) {
                document.body.classList.remove('no-scroll');
            }
        }

        document.querySelectorAll('.sidebar .menu-link').forEach(function(link) {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    closeSidebar();
                }
            });
        });

        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });

        // TANGGAL HEADER
        function updateDate() {
            const element = document.getElementById('currentDate');

            if (!element) return;

            element.textContent = new Date().toLocaleDateString('id-ID', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
        }

        // NOTIFIKASI LARAVEL
        @if(session('success'))
            showToast(@json(session('success')), 'success');
        @elseif(session('error'))
            showToast(@json(session('error')), 'error');
        @endif

        // INISIALISASI
        document.addEventListener('DOMContentLoaded', function() {
            updateDate();
            updateTenantInformation();
            animateBookingCounters();

            @if($errors->any())
                openModal('addModal');
            @endif
        });
    
</script>
@endpush
