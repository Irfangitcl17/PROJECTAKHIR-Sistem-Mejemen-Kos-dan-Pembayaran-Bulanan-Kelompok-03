@extends('layouts.petugas')

@section('page-title', 'Tagihan Bulanan')
@section('page-subtitle', 'Pantau tagihan dan status pembayaran seluruh penghuni kos.')

@push('styles')
<style>
:root {
    --kh-green: #214B3E;
    --kh-green-dark: #17392F;
    --kh-green-light: #527565;
    --kh-green-pale: #EAF0E9;
    --kh-cream: #F5F3EB;
    --kh-cream-dark: #EEECE2;
    --kh-white: #FFFFFF;
    --kh-gold: #C8A36B;
    --kh-gold-light: #F4EBDD;
    --kh-text: #263A31;
    --kh-muted: #7C887F;
    --kh-border: #E5E8DF;
    --kh-red: #B85C52;
    --kh-red-pale: #F8ECE9;
    --kh-blue: #527D75;
    --kh-shadow: 0 8px 25px rgba(31, 65, 51, .07);
}

.tagihan-feedback {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    margin-bottom: 18px;
    padding: 13px 16px;
    border: 1px solid transparent;
    border-radius: 10px;
    font-size: 12px;
    line-height: 1.55;
}
.tagihan-feedback.success { color: #285B43; background: #EAF4EC; border-color: #CFE4D3; }
.tagihan-feedback.warning { color: #80622D; background: #FBF5E8; border-color: #EAD9B5; }
.tagihan-feedback.error { color: #934A43; background: #F9ECEA; border-color: #EBD0CC; }

.tagihan-page {
    width: 100%;
    max-width: 1600px;
    margin: 0 auto;
    padding: 28px 30px 35px;
    color: var(--kh-text);
    font-family: 'DM Sans', sans-serif;
}

.tagihan-page,
.tagihan-page * {
    box-sizing: border-box;
}

.tagihan-page button,
.tagihan-page input,
.tagihan-page select {
    font: inherit;
}

.tagihan-page button { cursor: pointer; }

.tagihan-page button:focus-visible,
.tagihan-page a:focus-visible,
.tagihan-page input:focus-visible,
.tagihan-page select:focus-visible {
    outline: 2px solid var(--kh-gold);
    outline-offset: 3px;
}

/* TANGGAL */
.tagihan-topbar-date {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 14px;
    background: var(--kh-white);
    border: 1px solid var(--kh-border);
    border-radius: 9px;
    color: var(--kh-green);
    font-size: 11px;
    white-space: nowrap;
}
.tagihan-topbar-date i { color: var(--kh-gold); }

/* STATISTIK */
.tagihan-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 17px;
    margin-bottom: 24px;
}
.tagihan-stat-card {
    min-width: 0;
    padding: 20px 21px;
    background: var(--kh-white);
    border: 1px solid var(--kh-border);
    border-radius: 13px;
    box-shadow: var(--kh-shadow);
    transition: transform .2s ease, box-shadow .2s ease;
}
.tagihan-stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 28px rgba(31, 65, 51, .10);
}
.tagihan-stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 18px;
}
.tagihan-stat-label {
    color: var(--kh-muted);
    font-size: 11px;
    font-weight: 600;
}
.tagihan-stat-icon {
    width: 39px;
    height: 39px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 10px;
    font-size: 17px;
}
.tagihan-icon-blue { background: var(--kh-green-pale); color: var(--kh-green); }
.tagihan-icon-green { background: #E8F0E8; color: #527565; }
.tagihan-icon-orange { background: var(--kh-gold-light); color: #A47D46; }
.tagihan-icon-red { background: var(--kh-red-pale); color: var(--kh-red); }
.tagihan-stat-number {
    color: var(--kh-green-dark);
    font-size: 27px;
    font-weight: 700;
    line-height: 1.2;
    font-variant-numeric: tabular-nums;
}
.tagihan-stat-description {
    margin-top: 7px;
    color: var(--kh-muted);
    font-size: 10px;
}

/* KARTU DAFTAR TAGIHAN */
.tagihan-content-card {
    overflow: hidden;
    background: var(--kh-white);
    border: 1px solid var(--kh-border);
    border-radius: 14px;
    box-shadow: var(--kh-shadow);
}
.tagihan-card-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding: 22px 24px;
    background: var(--kh-white);
    border-bottom: 1px solid var(--kh-border);
}
.tagihan-card-heading h3 {
    margin: 0;
    color: var(--kh-green-dark);
    font-size: 15px;
    font-weight: 700;
}
.tagihan-card-heading h3 i {
    margin-right: 7px;
    color: var(--kh-gold);
}
.tagihan-card-heading p {
    margin: 6px 0 0;
    color: var(--kh-muted);
    font-size: 11px;
    line-height: 1.6;
}

/* FILTER */
.tagihan-filter-area {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 11px;
    padding: 19px 24px;
    background: var(--kh-white);
}
.tagihan-search-box {
    position: relative;
    flex: 1;
    min-width: 190px;
}
.tagihan-search-box > i {
    position: absolute;
    top: 50%;
    left: 13px;
    transform: translateY(-50%);
    color: var(--kh-green-light);
    pointer-events: none;
}
.tagihan-search-box input {
    width: 100%;
    min-height: 40px;
    padding: 10px 13px 10px 38px;
    background: #FCFCFA;
    border: 1px solid var(--kh-border);
    border-radius: 8px;
    outline: none;
    color: var(--kh-text);
    font-size: 11px;
    transition: border-color .2s, box-shadow .2s;
}
.tagihan-search-box input::placeholder { color: #A0A79F; }
.tagihan-search-box input:focus,
.tagihan-filter-select:focus {
    border-color: var(--kh-green-light);
    box-shadow: 0 0 0 3px rgba(82, 117, 101, .09);
}
.tagihan-filter-select {
    min-width: 145px;
    min-height: 40px;
    padding: 9px 13px;
    background: #FCFCFA;
    border: 1px solid var(--kh-border);
    border-radius: 8px;
    outline: none;
    color: var(--kh-text);
    font-size: 11px;
    cursor: pointer;
}
.tagihan-filter-select option {
    background: var(--kh-white);
    color: var(--kh-text);
}

/* TABEL */
.tagihan-table-wrap {
    width: 100%;
    overflow-x: auto;
    scrollbar-width: thin;
    scrollbar-color: var(--kh-green-light) var(--kh-green-pale);
}
.tagihan-table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
}
.tagihan-table th {
    padding: 14px 18px;
    background: var(--kh-green-pale);
    color: var(--kh-green-dark);
    text-align: left;
    font-size: 9px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .65px;
    white-space: nowrap;
}
.tagihan-table td {
    padding: 15px 18px;
    border-top: 1px solid var(--kh-border);
    color: var(--kh-text);
    font-size: 11px;
    white-space: nowrap;
}
.tagihan-table tbody tr {
    background: var(--kh-white);
    transition: background .2s ease;
}
.tagihan-table tbody tr:hover { background: #F8F8F2; }

/* IDENTITAS PENGHUNI */
.tagihan-person {
    display: flex;
    align-items: center;
    gap: 10px;
}
.tagihan-person-avatar {
    width: 35px;
    height: 35px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    border-radius: 50%;
    background: var(--kh-green-pale);
    color: var(--kh-green);
    font-size: 10px;
    font-weight: 700;
}
.tagihan-person strong {
    display: block;
    color: var(--kh-green-dark);
    font-size: 11px;
    font-weight: 700;
}
.tagihan-person small {
    display: block;
    margin-top: 4px;
    color: var(--kh-muted);
    font-size: 9px;
}
.tagihan-amount {
    color: var(--kh-green);
    font-weight: 700;
}

/* STATUS */
.tagihan-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
}
.tagihan-status::before {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
    content: '';
}
.tagihan-status.paid { background: #EAF1E9; color: #527565; }
.tagihan-status.unpaid { background: var(--kh-gold-light); color: #A47D46; }
.tagihan-status.late { background: var(--kh-red-pale); color: var(--kh-red); }
.tagihan-status.pending { background: #EAF0F5; color: #527D91; }
.tagihan-status.partial { background: #F3EFE3; color: #92743D; }

/* TOMBOL DETAIL */
.tagihan-action-btn {
    padding: 8px 12px;
    background: var(--kh-green-pale);
    border: 1px solid #DCE6DA;
    border-radius: 7px;
    color: var(--kh-green);
    font-size: 10px;
    font-weight: 600;
    transition: .2s ease;
}
.tagihan-action-btn:hover {
    background: var(--kh-green);
    border-color: var(--kh-green);
    color: var(--kh-white);
}
.tagihan-action-btn i { margin-right: 3px; }

/* AKSI DETAIL DAN PENGINGAT */
.tagihan-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 7px;
    min-width: 170px;
}
.tagihan-reminder-form { margin: 0; }
.tagihan-reminder-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 8px 10px;
    border: 1px solid #D9C49F;
    border-radius: 7px;
    background: #FBF6EA;
    color: #8A6A35;
    font-size: 10px;
    font-weight: 700;
    line-height: 1.2;
    transition: .2s ease;
    white-space: nowrap;
}
.tagihan-reminder-btn:hover:not(:disabled) {
    background: #C8A36B;
    border-color: #C8A36B;
    color: #fff;
}
.tagihan-reminder-btn:disabled {
    opacity: .45;
    cursor: not-allowed;
}

/* DATA KOSONG */
.tagihan-empty-state {
    padding: 38px 20px;
    color: var(--kh-muted);
    text-align: center;
    font-size: 12px;
}
.tagihan-empty-state[hidden] { display: none !important; }
.tagihan-empty-state i {
    color: var(--kh-gold);
    font-size: 27px;
}

/* PAGINATION */
.tagihan-pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    padding: 16px 24px;
    background: var(--kh-white);
    border-top: 1px solid var(--kh-border);
    color: var(--kh-muted);
    font-size: 10px;
}

/* INFORMASI HAK AKSES */
.tagihan-info-box {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-top: 19px;
    padding: 16px 18px;
    background: var(--kh-cream);
    border: 1px solid #E9E5D8;
    border-left: 3px solid var(--kh-gold);
    border-radius: 10px;
    color: var(--kh-text);
    font-size: 10px;
    line-height: 1.8;
}
.tagihan-info-box > i {
    flex-shrink: 0;
    margin-top: 1px;
    color: var(--kh-green);
    font-size: 17px;
}
.tagihan-info-box strong {
    color: var(--kh-green-dark);
    font-size: 11px;
}

/* MODAL DETAIL TAGIHAN */
.tagihan-modal {
    position: fixed;
    inset: 0;
    z-index: 99999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 24px;
    background: rgba(24, 55, 46, .48);
    backdrop-filter: blur(5px);
}
.tagihan-modal.show {
    display: flex;
}
.tagihan-modal-box {
    width: 100%;
    max-width: 720px;
    max-height: 86vh;
    overflow-y: auto;
    overscroll-behavior: contain;
    padding: 28px 30px;
    background: rgba(242, 245, 243, .94);
    border: 1px solid rgba(255, 255, 255, .65);
    border-radius: 22px;
    box-shadow: 0 24px 60px rgba(15, 37, 27, .22);
    animation: tagihanModalIn .2s ease;
}
@keyframes tagihanModalIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
.tagihan-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 22px;
    padding-bottom: 0;
    border-bottom: 0;
}
.tagihan-modal-header h3 {
    margin: 0;
    color: var(--kh-green-dark);
    font-family: 'Manrope', sans-serif;
    font-size: 20px;
    font-weight: 800;
}
.tagihan-close-modal {
    width: 34px;
    height: 34px;
    display: grid;
    place-items: center;
    flex-shrink: 0;
    background: transparent;
    border: 0;
    border-radius: 10px;
    color: var(--kh-muted);
    font-size: 20px;
    cursor: pointer;
    transition: .15s ease;
}
.tagihan-close-modal:hover {
    background: rgba(31, 45, 39, .08);
    color: var(--kh-green-dark);
}

/* GRID 2 KOLOM KARTU PUTIH SEPERTI DETAIL BOOKING */
#tagihanDetailContent,
.tagihan-detail-list,
.tagihan-modal-body {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
}
.tagihan-detail-row {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    justify-content: center;
    gap: 6px;
    padding: 16px 18px;
    background: #FFFFFF;
    border: 1px solid rgba(229, 233, 227, .85);
    border-radius: 14px;
    box-shadow: 0 2px 8px rgba(24, 55, 46, .03);
}
.tagihan-detail-row:last-child {
    grid-column: 1 / -1;
}
.tagihan-detail-row span {
    color: var(--kh-muted);
    font-size: 11px;
    font-weight: 600;
}
.tagihan-detail-row strong {
    color: var(--kh-green-dark);
    font-size: 14px;
    font-weight: 800;
    text-align: left;
    overflow-wrap: anywhere;
}
.tagihan-detail-row.total-row strong {
    color: var(--kh-green);
    font-size: 15px;
}
.tagihan-detail-row.remaining-row strong {
    color: var(--kh-red);
}
.tagihan-modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 22px;
    padding-top: 16px;
    border-top: 1px solid rgba(31, 45, 39, .08);
}
.tagihan-secondary-btn {
    padding: 10px 18px;
    background: var(--kh-green);
    border: 1px solid var(--kh-green);
    border-radius: 10px;
    color: var(--kh-white);
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s;
}
.tagihan-secondary-btn:hover {
    background: var(--kh-green-dark);
    border-color: var(--kh-green-dark);
}

/* MODAL KONFIRMASI PENGINGAT */
.reminder-modal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 3200;
    padding: 20px;
    align-items: center;
    justify-content: center;
    overflow-y: auto;
    background: rgba(15, 31, 24, .55);
    backdrop-filter: blur(4px);
}
.reminder-modal.show {
    display: flex;
}
.reminder-modal-box {
    width: 100%;
    max-width: 460px;
    max-height: 90dvh;
    overflow-y: auto;
    padding: 22px 24px;
    background: #FFFFFF;
    border: 1px solid rgba(229, 233, 227, .9);
    border-radius: 18px;
    box-shadow: 0 24px 64px rgba(15, 31, 24, .22);
    text-align: center;
}
.reminder-modal-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 14px;
}
.reminder-brand {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .06em;
    color: var(--kh-green);
}
.reminder-close {
    width: 32px;
    height: 32px;
    display: grid;
    place-items: center;
    background: transparent;
    border: 1px solid rgba(31, 45, 39, .12);
    border-radius: 9px;
    color: var(--kh-muted);
    font-size: 18px;
    line-height: 1;
    cursor: pointer;
    transition: .15s ease;
}
.reminder-close:hover {
    background: rgba(31, 45, 39, .08);
    color: var(--kh-green-dark);
}
.reminder-modal-icon {
    width: 54px;
    height: 54px;
    margin: 0 auto 12px;
    display: grid;
    place-items: center;
    border-radius: 16px;
    background: rgba(185, 150, 96, .16);
    color: #9A7238;
    font-size: 24px;
}
.reminder-modal-title {
    margin: 0 0 6px;
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 20px;
    font-weight: 700;
    color: var(--kh-green-dark);
}
.reminder-modal-description {
    margin: 0 0 16px;
    font-size: 12.5px;
    color: var(--kh-muted);
    line-height: 1.55;
}
.reminder-detail-card {
    text-align: left;
    padding: 14px 16px;
    margin-bottom: 12px;
    background: #FAF9F5;
    border: 1px solid rgba(229, 233, 227, .95);
    border-radius: 12px;
}
.reminder-detail-heading {
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 10px;
    font-size: 10.5px;
    font-weight: 800;
    letter-spacing: .06em;
    color: var(--kh-green);
}
.reminder-info-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 6px 0;
    border-bottom: 1px dashed rgba(31, 45, 39, .1);
    font-size: 12.5px;
}
.reminder-info-row:last-child {
    border-bottom: 0;
    padding-bottom: 0;
}
.reminder-info-row span {
    color: var(--kh-muted);
}
.reminder-info-row strong {
    color: var(--kh-green-dark);
    font-weight: 700;
}
.reminder-info-row.balance-row strong {
    color: #B42318;
    font-size: 13.5px;
}
.reminder-note {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    text-align: left;
    padding: 10px 12px;
    margin-bottom: 18px;
    background: rgba(32, 61, 53, .06);
    border: 1px solid rgba(32, 61, 53, .14);
    border-radius: 10px;
    font-size: 11.5px;
    color: var(--kh-text);
    line-height: 1.45;
}
.reminder-note i {
    color: var(--kh-green);
    margin-top: 1px;
    flex-shrink: 0;
}
.reminder-modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}
.reminder-cancel-btn,
.reminder-confirm-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 10px 16px;
    border-radius: 10px;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    transition: .18s ease;
}
.reminder-cancel-btn {
    background: #FFFFFF;
    border: 1px solid rgba(31, 45, 39, .18);
    color: var(--kh-text);
}
.reminder-cancel-btn:hover {
    background: #F4F5F2;
}
.reminder-confirm-btn {
    background: var(--kh-green);
    border: 1px solid var(--kh-green);
    color: #FFFFFF;
}
.reminder-confirm-btn:hover:not(:disabled) {
    background: var(--kh-green-dark);
    border-color: var(--kh-green-dark);
}
.reminder-confirm-btn:disabled {
    opacity: .6;
    cursor: not-allowed;
}

@media (max-width: 640px) {
    #tagihanDetailContent,
    .tagihan-detail-list,
    .tagihan-modal-body {
        grid-template-columns: 1fr;
    }
    .tagihan-detail-row:last-child {
        grid-column: auto;
    }
}

/* TOAST */
.tagihan-toast {
    position: fixed;
    right: 24px;
    bottom: 24px;
    z-index: 1200;
    display: none;
    max-width: calc(100% - 40px);
    padding: 13px 18px;
    background: var(--kh-green-dark);
    border: 1px solid var(--kh-green-light);
    border-left: 3px solid var(--kh-gold);
    border-radius: 8px;
    box-shadow: var(--kh-shadow);
    color: var(--kh-white);
    font-size: 11px;
}

/* RESPONSIVE TABLET */
@media (max-width: 1150px) {
    .tagihan-page { padding: 25px 23px 30px; }
    .tagihan-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}

/* RESPONSIVE MOBILE */
@media (max-width: 760px) {
    .tagihan-page { padding: 20px 15px 28px; }
    .tagihan-card-heading { align-items: flex-start; padding: 18px; }
    .tagihan-filter-area { padding: 16px; }
    .tagihan-search-box { flex-basis: 100%; min-width: 100%; }
    .tagihan-filter-select { flex: 1; min-width: 0; }
    .tagihan-pagination { padding: 15px; }
    .tagihan-info-box { padding: 14px; }
    .tagihan-actions { min-width: 0; }
}

/* RESPONSIVE HP KECIL */
@media (max-width: 450px) {
    .tagihan-page { padding: 16px 12px 24px; }
    .tagihan-stats { gap: 10px; }
    .tagihan-stat-card { padding: 14px; }
    .tagihan-stat-number { font-size: 23px; }
    .tagihan-stat-label { font-size: 10px; }
    .tagihan-stat-description { font-size: 9px; line-height: 1.5; }
    .tagihan-stat-icon { width: 34px; height: 34px; font-size: 15px; }
    .tagihan-card-heading h3 { font-size: 14px; }
    .tagihan-card-heading p { font-size: 10px; }
    .tagihan-modal-box { padding: 19px; }
    .tagihan-detail-row { font-size: 10px; }
    .tagihan-toast { right: 15px; bottom: 15px; }
    .tagihan-topbar-date { display: none; }

    .reminder-modal { padding: 12px; }
    .reminder-modal-box { padding: 21px 17px; border-radius: 15px; }
    .reminder-modal-title { font-size: 22px; }
    .reminder-modal-description { font-size: 10px; }
    .reminder-detail-card { padding: 13px; }
    .reminder-info-row { font-size: 10px; }
    .reminder-modal-actions { flex-direction: column-reverse; }
    .reminder-cancel-btn,
    .reminder-confirm-btn { width: 100%; min-height: 44px; }
}

@media (prefers-reduced-motion: reduce) {
    .tagihan-page *,
    .tagihan-page *::before,
    .tagihan-page *::after,
    .reminder-modal,
    .reminder-modal-box {
        scroll-behavior: auto !important;
        transition: none !important;
        animation: none !important;
    }
}
</style>
@endpush

@section('content')
<div class="tagihan-page">

    @if (session('success'))
        <div class="tagihan-feedback success" role="status">
            <i class="bi bi-check-circle-fill"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session('warning'))
        <div class="tagihan-feedback warning" role="status">
            <i class="bi bi-exclamation-circle-fill"></i>
            <span>{{ session('warning') }}</span>
        </div>
    @endif
    @if (session('error'))
        <div class="tagihan-feedback error" role="alert">
            <i class="bi bi-x-circle-fill"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- STATISTIK TAGIHAN --}}
    <section class="tagihan-stats">
        <div class="tagihan-stat-card">
            <div class="tagihan-stat-top">
                <span class="tagihan-stat-label">Total Tagihan</span>
                <div class="tagihan-stat-icon tagihan-icon-blue"><i class="bi bi-receipt"></i></div>
            </div>
            <div class="tagihan-stat-number" id="totalBills">0</div>
            <div class="tagihan-stat-description">Seluruh tagihan tercatat</div>
        </div>

        <div class="tagihan-stat-card">
            <div class="tagihan-stat-top">
                <span class="tagihan-stat-label">Sudah Dibayar</span>
                <div class="tagihan-stat-icon tagihan-icon-green"><i class="bi bi-check-circle"></i></div>
            </div>
            <div class="tagihan-stat-number" id="paidBills">0</div>
            <div class="tagihan-stat-description">Tagihan yang sudah lunas</div>
        </div>

        <div class="tagihan-stat-card">
            <div class="tagihan-stat-top">
                <span class="tagihan-stat-label">Belum Lunas</span>
                <div class="tagihan-stat-icon tagihan-icon-orange"><i class="bi bi-clock-history"></i></div>
            </div>
            <div class="tagihan-stat-number" id="unpaidBills">0</div>
            <div class="tagihan-stat-description">Termasuk pembayaran sebagian dan menunggu verifikasi</div>
        </div>

        <div class="tagihan-stat-card">
            <div class="tagihan-stat-top">
                <span class="tagihan-stat-label">Terlambat</span>
                <div class="tagihan-stat-icon tagihan-icon-red"><i class="bi bi-exclamation-circle"></i></div>
            </div>
            <div class="tagihan-stat-number" id="lateBills">0</div>
            <div class="tagihan-stat-description">Melewati masa tenggang pembayaran</div>
        </div>
    </section>

    {{-- DAFTAR TAGIHAN --}}
    <section class="tagihan-content-card">
        <div class="tagihan-card-heading">
            <div>
                <h3><i class="bi bi-receipt"></i> Daftar Tagihan Penghuni</h3>
                <p>Informasi tagihan bulanan seluruh penghuni kos.</p>
            </div>
        </div>

        {{-- FILTER DAN PENCARIAN --}}
        <div class="tagihan-filter-area">
            <div class="tagihan-search-box">
                <i class="bi bi-search"></i>
                <input
                    type="search"
                    id="searchInput"
                    placeholder="Cari nama atau nomor kamar..."
                    aria-label="Cari tagihan"
                    autocomplete="off"
                >
            </div>

            <select class="tagihan-filter-select" id="statusFilter" aria-label="Filter status">
                <option value="all">Semua Status</option>
                <option value="Lunas">Lunas</option>
                <option value="Menunggu Verifikasi">Menunggu Verifikasi</option>
                <option value="Dibayar Sebagian">Dibayar Sebagian</option>
                <option value="Belum Dibayar">Belum Dibayar</option>
                <option value="Terlambat">Terlambat</option>
            </select>

            <select class="tagihan-filter-select" id="monthFilter" aria-label="Filter bulan">
                <option value="all">Semua Bulan</option>
            </select>
        </div>

        {{-- TABEL TAGIHAN --}}
        <div class="tagihan-table-wrap">
            <table class="tagihan-table">
                <thead>
                    <tr>
                        <th>Penghuni</th>
                        <th>Kamar</th>
                        <th>Periode</th>
                        <th>Nominal</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="billTable"></tbody>
            </table>

            <div class="tagihan-empty-state" id="emptyState" hidden>
                <i class="bi bi-search"></i>
                <p style="margin-top:8px">Data tagihan tidak ditemukan.</p>
            </div>
        </div>

        <div class="tagihan-pagination">
            <span id="resultCount">Memuat data tagihan...</span>
            <span>Data Tagihan KosHaven</span>
        </div>
    </section>

    {{-- INFORMASI HAK AKSES --}}
    <div class="tagihan-info-box">
        <i class="bi bi-info-circle-fill"></i>
        <div>
            <strong>Informasi Hak Akses Petugas</strong><br>
            Halaman ini digunakan untuk memantau tagihan penghuni. Pembuatan tagihan, pengaturan nominal, dan penghapusan tagihan dilakukan oleh Owner. Konfirmasi pembayaran dilakukan melalui menu Pembayaran.
        </div>
    </div>
</div>

{{-- MODAL DETAIL TAGIHAN --}}
<div
    class="tagihan-modal"
    id="detailModal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="detailTitle"
    aria-hidden="true"
>
    <div class="tagihan-modal-box">
        <div class="tagihan-modal-header">
            <h3 id="detailTitle">Detail Tagihan</h3>
            <button
                class="tagihan-close-modal"
                type="button"
                data-close-modal
                aria-label="Tutup"
            >&times;</button>
        </div>

        <div id="detailContent"></div>

        <div class="tagihan-modal-actions">
            <button class="tagihan-secondary-btn" type="button" data-close-modal>
                Tutup
            </button>
        </div>
    </div>
</div>

{{-- MODAL KONFIRMASI PENGINGAT --}}
<div
    class="reminder-modal"
    id="reminderModal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="reminderModalTitle"
    aria-describedby="reminderModalDescription"
    aria-hidden="true"
>
    <div class="reminder-modal-box">
        <div class="reminder-modal-top">
            <div class="reminder-brand">
                <i class="bi bi-house-heart-fill"></i>
                KOSHAVEN · KONFIRMASI
            </div>

            <button
                type="button"
                class="reminder-close"
                id="closeReminderModal"
                aria-label="Tutup popup"
            >&times;</button>
        </div>

        <div class="reminder-modal-icon">
            <i class="bi bi-bell-fill"></i>
        </div>

        <h3 class="reminder-modal-title" id="reminderModalTitle">
            Kirim Pengingat?
        </h3>

        <p class="reminder-modal-description" id="reminderModalDescription">
            Kamu akan mengirim notifikasi pengingat pembayaran kepada penghuni berikut.
        </p>

        <div class="reminder-detail-card">
            <div class="reminder-detail-heading">
                <i class="bi bi-person-lines-fill"></i>
                INFORMASI PENGHUNI
            </div>

            <div class="reminder-info-row">
                <span>Nama penghuni</span>
                <strong id="reminderTenantName">-</strong>
            </div>

            <div class="reminder-info-row">
                <span>Nomor kamar</span>
                <strong id="reminderRoom">-</strong>
            </div>

            <div class="reminder-info-row">
                <span>Periode tagihan</span>
                <strong id="reminderPeriod">-</strong>
            </div>

            <div class="reminder-info-row balance-row">
                <span>Sisa tagihan</span>
                <strong id="reminderBalance">Rp0</strong>
            </div>
        </div>

        <div class="reminder-note">
            <i class="bi bi-info-circle-fill"></i>
            <span>Notifikasi pengingat akan dikirim ke akun penghuni yang bersangkutan.</span>
        </div>

        <div class="reminder-modal-actions">
            <button
                type="button"
                class="reminder-cancel-btn"
                id="cancelReminder"
            >
                Batal
            </button>

            <button
                type="button"
                class="reminder-confirm-btn"
                id="confirmReminder"
            >
                <i class="bi bi-send-fill"></i>
                Ya, Kirim Pengingat
            </button>
        </div>
    </div>
</div>

{{-- TOAST --}}
<div class="tagihan-toast" id="toast" role="status" aria-live="polite"></div>
@endsection
@push('scripts')
<script>
'use strict';

/*
|--------------------------------------------------------------------------
| DATA DARI DATABASE
|--------------------------------------------------------------------------
*/

const bills = @js($bills ?? []);
const reminderUrlTemplate = @js(route('petugas.tagihan.pengingat', ['tagihan' => '__TAGIHAN__']));
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

/*
|--------------------------------------------------------------------------
| ELEMEN HALAMAN
|--------------------------------------------------------------------------
*/

const elements = {
    totalBills: document.getElementById('totalBills'),
    paidBills: document.getElementById('paidBills'),
    unpaidBills: document.getElementById('unpaidBills'),
    lateBills: document.getElementById('lateBills'),

    searchInput: document.getElementById('searchInput'),
    statusFilter: document.getElementById('statusFilter'),
    monthFilter: document.getElementById('monthFilter'),

    billTable: document.getElementById('billTable'),
    emptyState: document.getElementById('emptyState'),
    resultCount: document.getElementById('resultCount'),

    detailModal: document.getElementById('detailModal'),
    detailContent: document.getElementById('detailContent'),

    reminderModal: document.getElementById('reminderModal'),
    reminderTenantName: document.getElementById('reminderTenantName'),
    reminderRoom: document.getElementById('reminderRoom'),
    reminderPeriod: document.getElementById('reminderPeriod'),
    reminderBalance: document.getElementById('reminderBalance'),
    confirmReminder: document.getElementById('confirmReminder'),

    toast: document.getElementById('toast')
};

/*
|--------------------------------------------------------------------------
| FORMAT RUPIAH
|--------------------------------------------------------------------------
*/

function formatCurrency(amount) {
    const numericAmount = Number(amount);

    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0
    }).format(
        Number.isFinite(numericAmount) ? numericAmount : 0
    );
}

/*
|--------------------------------------------------------------------------
| FORMAT TANGGAL
|--------------------------------------------------------------------------
*/

function isValidDate(value) {
    if (
        typeof value !== 'string' ||
        !/^\d{4}-\d{2}-\d{2}$/.test(value)
    ) {
        return false;
    }

    const date = new Date(value + 'T00:00:00');

    return (
        !Number.isNaN(date.getTime()) &&
        date.toISOString().slice(0, 10) === value
    );
}

function formatDate(value) {
    if (!isValidDate(value)) {
        return '-';
    }

    const date = new Date(value + 'T00:00:00');

    return new Intl.DateTimeFormat('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    }).format(date);
}

/*
|--------------------------------------------------------------------------
| FORMAT STATUS
|--------------------------------------------------------------------------
*/

function getStatus(bill) {
    const allowedStatuses = [
        'Lunas',
        'Menunggu Verifikasi',
        'Dibayar Sebagian',
        'Belum Dibayar',
        'Terlambat'
    ];

    const status = String(bill.status ?? '');

    return allowedStatuses.includes(status)
        ? status
        : 'Belum Dibayar';
}

function statusClass(status) {
    const classes = {
        'Lunas': 'paid',
        'Menunggu Verifikasi': 'pending',
        'Dibayar Sebagian': 'partial',
        'Belum Dibayar': 'unpaid',
        'Terlambat': 'late'
    };

    return classes[status] ?? 'unpaid';
}

/*
|--------------------------------------------------------------------------
| INISIAL NAMA PENGHUNI
|--------------------------------------------------------------------------
*/

function getInitials(name) {
    return String(name ?? '-')
        .trim()
        .split(/\s+/)
        .filter(Boolean)
        .map(part => part.charAt(0))
        .slice(0, 2)
        .join('')
        .toUpperCase() || '-';
}

/*
|--------------------------------------------------------------------------
| STATISTIK TAGIHAN
|--------------------------------------------------------------------------
*/

function updateStats() {
    const statuses = bills.map(getStatus);

    const total = bills.length;

    const paid = statuses.filter(
        status => status === 'Lunas'
    ).length;

    const late = statuses.filter(
        status => status === 'Terlambat'
    ).length;

    const unpaid = total - paid - late;

    elements.totalBills.textContent = total;
    elements.paidBills.textContent = paid;
    elements.unpaidBills.textContent = unpaid;
    elements.lateBills.textContent = late;
}

/*
|--------------------------------------------------------------------------
| FILTER BULAN
|--------------------------------------------------------------------------
*/

function renderMonthOptions() {
    const previousValue = elements.monthFilter.value;

    const months = [
        ...new Set(
            bills
                .map(bill => bill.month)
                .filter(month =>
                    typeof month === 'string' &&
                    /^\d{4}-(0[1-9]|1[0-2])$/.test(month)
                )
        )
    ].sort().reverse();

    elements.monthFilter.innerHTML = '';

    const allOption = document.createElement('option');
    allOption.value = 'all';
    allOption.textContent = 'Semua Bulan';

    elements.monthFilter.appendChild(allOption);

    months.forEach(month => {
        const option = document.createElement('option');

        option.value = month;

        const date = new Date(month + '-01T00:00:00');

        option.textContent = new Intl.DateTimeFormat('id-ID', {
            month: 'long',
            year: 'numeric'
        }).format(date);

        elements.monthFilter.appendChild(option);
    });

    if (months.includes(previousValue)) {
        elements.monthFilter.value = previousValue;
    }
}

/*
|--------------------------------------------------------------------------
| BUAT ELEMEN TABEL
|--------------------------------------------------------------------------
*/

function createCell(content) {
    const td = document.createElement('td');

    td.textContent = content ?? '-';

    return td;
}

function createPersonCell(bill) {
    const td = document.createElement('td');

    const wrapper = document.createElement('div');
    wrapper.className = 'tagihan-person';

    const avatar = document.createElement('div');
    avatar.className = 'tagihan-person-avatar';
    avatar.textContent = getInitials(bill.name);

    const identity = document.createElement('div');

    const name = document.createElement('strong');
    name.textContent = bill.name || 'Penghuni';

    const code = document.createElement('small');
    code.textContent = bill.kode || (
        'TG-' + String(bill.id).padStart(3, '0')
    );

    identity.append(name, code);
    wrapper.append(avatar, identity);
    td.appendChild(wrapper);

    return td;
}

function createAmountCell(bill) {
    const td = document.createElement('td');

    const amount = document.createElement('span');
    amount.className = 'tagihan-amount';
    amount.textContent = formatCurrency(bill.amount);

    td.appendChild(amount);

    return td;
}

function createStatusCell(status) {
    const td = document.createElement('td');

    const badge = document.createElement('span');
    badge.className = 'tagihan-status ' + statusClass(status);
    badge.textContent = status;

    td.appendChild(badge);

    return td;
}

/*
|--------------------------------------------------------------------------
| AKSI DETAIL DAN PENGINGAT
|--------------------------------------------------------------------------
|
| Tombol Pengingat sekarang membuka custom modal KosHaven.
| Form baru dikirim setelah Petugas menekan tombol konfirmasi.
|
*/

let pendingReminderForm = null;
let pendingReminderBill = null;
let previousReminderFocus = null;

function createActionCell(bill) {
    const td = document.createElement('td');

    const actions = document.createElement('div');
    actions.className = 'tagihan-actions';

    // Tombol Detail
    const detailButton = document.createElement('button');
    detailButton.className = 'tagihan-action-btn';
    detailButton.type = 'button';
    detailButton.textContent = 'Detail';
    detailButton.dataset.billId = String(bill.id);
    detailButton.setAttribute('aria-label', 'Lihat detail tagihan');

    const detailIcon = document.createElement('i');
    detailIcon.className = 'bi bi-eye';
    detailIcon.setAttribute('aria-hidden', 'true');

    detailButton.prepend(detailIcon);

    detailButton.addEventListener('click', () => {
        showDetail(bill.id);
    });

    // Form Pengingat
    const reminderForm = document.createElement('form');
    reminderForm.className = 'tagihan-reminder-form';
    reminderForm.method = 'POST';
    reminderForm.action = reminderUrlTemplate.replace(
        '__TAGIHAN__',
        encodeURIComponent(String(bill.id))
    );

    const csrf = document.createElement('input');
    csrf.type = 'hidden';
    csrf.name = '_token';
    csrf.value = csrfToken;

    reminderForm.appendChild(csrf);

    const reminderButton = document.createElement('button');
    reminderButton.className = 'tagihan-reminder-btn';
    reminderButton.type = 'submit';

    const normalizedStatus = String(bill.status ?? '').toLowerCase();

    reminderButton.disabled =
        ['lunas', 'menunggu verifikasi', 'dibatalkan'].includes(normalizedStatus) ||
        Number(bill.sisa) <= 0;

    reminderButton.title = reminderButton.disabled
        ? 'Pengingat tidak tersedia untuk tagihan ini'
        : 'Kirim notifikasi pengingat kepada penghuni';

    const reminderIcon = document.createElement('i');
    reminderIcon.className = 'bi bi-bell';
    reminderIcon.setAttribute('aria-hidden', 'true');

    reminderButton.append(
        reminderIcon,
        document.createTextNode(' Pengingat')
    );

    /*
     * Mencegah form langsung terkirim.
     * Form baru dikirim setelah konfirmasi pada custom modal.
     */
    reminderForm.addEventListener('submit', event => {
        event.preventDefault();

        if (reminderButton.disabled) {
            return;
        }

        openReminderModal(bill, reminderForm);
    });

    reminderForm.appendChild(reminderButton);

    actions.append(detailButton, reminderForm);
    td.appendChild(actions);

    return td;
}

/*
|--------------------------------------------------------------------------
| FILTER DAN PENCARIAN
|--------------------------------------------------------------------------
*/

function getFilteredBills() {
    const keyword = elements.searchInput.value
        .trim()
        .toLowerCase();

    const statusFilter = elements.statusFilter.value;
    const monthFilter = elements.monthFilter.value;

    return bills.filter(bill => {
        const name = String(bill.name ?? '').toLowerCase();
        const room = String(bill.room ?? '').toLowerCase();
        const code = String(bill.kode ?? '').toLowerCase();
        const id = String(bill.id ?? '');

        const matchesKeyword =
            name.includes(keyword) ||
            room.includes(keyword) ||
            code.includes(keyword) ||
            id.includes(keyword);

        const matchesStatus =
            statusFilter === 'all' ||
            getStatus(bill) === statusFilter;

        const matchesMonth =
            monthFilter === 'all' ||
            bill.month === monthFilter;

        return (
            matchesKeyword &&
            matchesStatus &&
            matchesMonth
        );
    });
}

/*
|--------------------------------------------------------------------------
| RENDER TABEL TAGIHAN
|--------------------------------------------------------------------------
*/

function renderBills() {
    const filteredBills = getFilteredBills();

    elements.billTable.innerHTML = '';

    filteredBills.forEach(bill => {
        const row = document.createElement('tr');

        const status = getStatus(bill);

        row.append(
            createPersonCell(bill),
            createCell(bill.room || '-'),
            createCell(bill.period || '-'),
            createAmountCell(bill),
            createCell(formatDate(bill.dueDate)),
            createStatusCell(status),
            createActionCell(bill)
        );

        elements.billTable.appendChild(row);
    });

    elements.emptyState.hidden = filteredBills.length !== 0;

    elements.resultCount.textContent =
        `Menampilkan ${filteredBills.length} dari ${bills.length} tagihan`;

    updateStats();
}

/*
|--------------------------------------------------------------------------
| DETAIL TAGIHAN
|--------------------------------------------------------------------------
*/

function addDetailRow(label, value, className = '') {
    const row = document.createElement('div');

    row.className = 'tagihan-detail-row ' + className;

    const left = document.createElement('span');
    left.textContent = label;

    const right = document.createElement('strong');
    right.textContent = value;

    row.append(left, right);

    elements.detailContent.appendChild(row);
}

function showDetail(id) {
    const bill = bills.find(item =>
        String(item.id) === String(id)
    );

    if (!bill) {
        showToast('Data tagihan tidak ditemukan.');
        return;
    }

    const status = getStatus(bill);

    elements.detailContent.innerHTML = '';

    addDetailRow('Nomor Invoice', bill.kode || '-');
    addDetailRow('Nama Penghuni', bill.name || 'Penghuni');
    addDetailRow('Nomor Kamar', bill.room || '-');
    addDetailRow('Periode Tagihan', bill.period || '-');

    addDetailRow(
        'Nominal Tagihan Awal',
        formatCurrency(bill.jumlahPokok)
    );

    addDetailRow(
        'Denda Keterlambatan',
        formatCurrency(bill.denda)
    );

    addDetailRow(
        'Total Tagihan',
        formatCurrency(bill.amount),
        'total-row'
    );

    addDetailRow(
        'Total Pembayaran Diterima',
        formatCurrency(bill.terbayar)
    );

    addDetailRow(
        'Sisa Pembayaran',
        formatCurrency(bill.sisa),
        'remaining-row'
    );

    addDetailRow(
        'Tanggal Jatuh Tempo',
        formatDate(bill.dueDate)
    );

    addDetailRow(
        'Status Pembayaran',
        status
    );

    openModal();

    const closeButton = elements.detailModal.querySelector(
        '[data-close-modal]'
    );

    if (closeButton) {
        closeButton.focus();
    }
}

/*
|--------------------------------------------------------------------------
| MODAL DETAIL TAGIHAN
|--------------------------------------------------------------------------
*/

let previousFocusedElement = null;

function openModal() {
    previousFocusedElement = document.activeElement;

    if (elements.detailModal) {
        if (elements.detailModal.parentElement !== document.body) {
            document.body.appendChild(elements.detailModal);
        }
        elements.detailModal.classList.add('show');
        elements.detailModal.setAttribute('aria-hidden', 'false');
    }

    document.body.style.overflow = 'hidden';
}

function closeModal() {
    elements.detailModal.classList.remove('show');
    elements.detailModal.setAttribute('aria-hidden', 'true');

    document.body.style.overflow = '';

    if (
        previousFocusedElement &&
        typeof previousFocusedElement.focus === 'function'
    ) {
        previousFocusedElement.focus();
    }
}

document.querySelectorAll('[data-close-modal]').forEach(button => {
    button.addEventListener('click', closeModal);
});

elements.detailModal.addEventListener('click', event => {
    if (event.target === elements.detailModal) {
        closeModal();
    }
});

/*
|--------------------------------------------------------------------------
| MODAL KONFIRMASI PENGINGAT KOSHAVEN
|--------------------------------------------------------------------------
*/

function openReminderModal(bill, form) {
    if (!bill || !form) {
        showToast('Data pengingat tidak valid.');
        return;
    }

    pendingReminderBill = bill;
    pendingReminderForm = form;
    previousReminderFocus = document.activeElement;

    // Isi informasi penghuni pada popup.
    elements.reminderTenantName.textContent =
        bill.name || 'Penghuni';

    elements.reminderRoom.textContent =
        bill.room || '-';

    elements.reminderPeriod.textContent =
        bill.period || '-';

    elements.reminderBalance.textContent =
        formatCurrency(bill.sisa);

    // Kembalikan tombol konfirmasi ke kondisi awal.
    elements.confirmReminder.disabled = false;
    elements.confirmReminder.innerHTML =
        '<i class="bi bi-send-fill"></i> Ya, Kirim Pengingat';

    // Pastikan popup berada langsung di document.body agar tidak terpotong layout.
    if (elements.reminderModal.parentNode !== document.body) {
        document.body.appendChild(elements.reminderModal);
    }

    // Tampilkan popup.
    elements.reminderModal.classList.add('show');
    elements.reminderModal.setAttribute('aria-hidden', 'false');

    document.body.style.overflow = 'hidden';

    // Fokuskan tombol konfirmasi.
    elements.confirmReminder.focus();
}

function closeReminderModal() {
    elements.reminderModal.classList.remove('show');
    elements.reminderModal.setAttribute('aria-hidden', 'true');

    pendingReminderForm = null;
    pendingReminderBill = null;

    document.body.style.overflow = '';

    if (
        previousReminderFocus &&
        typeof previousReminderFocus.focus === 'function'
    ) {
        previousReminderFocus.focus();
    }
}

/*
|--------------------------------------------------------------------------
| TOMBOL BATAL DAN TUTUP POPUP
|--------------------------------------------------------------------------
*/

document.getElementById('cancelReminder').addEventListener(
    'click',
    closeReminderModal
);

document.getElementById('closeReminderModal').addEventListener(
    'click',
    closeReminderModal
);

/*
|--------------------------------------------------------------------------
| KLIK AREA DI LUAR POPUP
|--------------------------------------------------------------------------
*/

elements.reminderModal.addEventListener('click', event => {
    if (event.target === elements.reminderModal) {
        closeReminderModal();
    }
});

/*
|--------------------------------------------------------------------------
| KONFIRMASI KIRIM PENGINGAT
|--------------------------------------------------------------------------
|
| Form dikirim hanya setelah Petugas menekan tombol
| "Ya, Kirim Pengingat".
|
*/

elements.confirmReminder.addEventListener('click', () => {
    if (!pendingReminderForm || !pendingReminderBill) {
        closeReminderModal();
        showToast('Data pengingat tidak ditemukan.');
        return;
    }

    const formToSubmit = pendingReminderForm;

    // Cegah klik berulang saat proses pengiriman dan buka kembali scroll body.
    elements.confirmReminder.disabled = true;
    elements.confirmReminder.innerHTML =
        '<i class="bi bi-arrow-repeat"></i> Mengirim Pengingat...';
    document.body.style.overflow = '';

    /*
     * Gunakan submit() asli agar event submit tidak
     * memanggil ulang handler pembuka modal.
     */
    HTMLFormElement.prototype.submit.call(formToSubmit);
});

/*
|--------------------------------------------------------------------------
| TOMBOL ESCAPE
|--------------------------------------------------------------------------
*/

document.addEventListener('keydown', event => {
    if (
        event.key === 'Escape' &&
        elements.reminderModal.classList.contains('show')
    ) {
        closeReminderModal();
        return;
    }

    if (
        event.key === 'Escape' &&
        elements.detailModal.classList.contains('show')
    ) {
        closeModal();
    }
});

/*
|--------------------------------------------------------------------------
| TOAST
|--------------------------------------------------------------------------
*/

let toastTimeout = null;

function showToast(message) {
    elements.toast.textContent = message;
    elements.toast.style.display = 'block';

    if (toastTimeout) {
        clearTimeout(toastTimeout);
    }

    toastTimeout = setTimeout(() => {
        elements.toast.style.display = 'none';
    }, 2800);
}

/*
|--------------------------------------------------------------------------
| EVENT FILTER DAN PENCARIAN
|--------------------------------------------------------------------------
*/

elements.searchInput.addEventListener('input', renderBills);
elements.statusFilter.addEventListener('change', renderBills);
elements.monthFilter.addEventListener('change', renderBills);

/*
|--------------------------------------------------------------------------
| TANGGAL HARI INI
|--------------------------------------------------------------------------
*/

const currentDateElement = document.getElementById('currentDate');

if (currentDateElement) {
    currentDateElement.textContent =
        new Intl.DateTimeFormat('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        }).format(new Date());
}

/*
|--------------------------------------------------------------------------
| INISIALISASI HALAMAN
|--------------------------------------------------------------------------
*/

renderMonthOptions();
renderBills();

</script>
@endpush
