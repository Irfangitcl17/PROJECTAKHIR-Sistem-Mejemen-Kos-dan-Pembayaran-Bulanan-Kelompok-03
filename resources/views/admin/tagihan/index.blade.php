<<<<<<< HEAD
﻿<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tagihan - KosHaven</title>
=======
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e

@extends('layouts.admin')

@section('page-title', 'Manajemen Tagihan')
@section('page-subtitle', 'Kelola tagihan dan pantau status pembayaran penghuni KosHaven')

@push('styles')
<style>
    .kh-bill-page {
        --kh-green: #24483D;
        --kh-green-dark: #18372E;
        --kh-green-soft: #527665;
        --kh-green-pale: #EAF1EB;
        --kh-cream: #F5F3EB;
        --kh-white: #FFFFFF;
        --kh-ink: #24332D;
        --kh-muted: #75817A;
        --kh-line: #E5E9E3;
        --kh-gold: #C69B62;
        --kh-red: #B95050;
        --kh-red-bg: #FBECEC;
        --kh-orange: #A87532;
        --kh-orange-bg: #FBF2E5;
        --kh-blue: #47769B;
        --kh-blue-bg: #EAF2F8;
        --kh-purple: #80639D;
        --kh-purple-bg: #F2ECF8;

        color: var(--kh-ink);
        width: 100%;
        min-width: 0;
        font-family: 'DM Sans', sans-serif;
    }

    .kh-bill-page *,
    .kh-bill-page *::before,
    .kh-bill-page *::after {
        box-sizing: border-box;
    }

    .kh-bill-page button,
    .kh-bill-page input,
    .kh-bill-page select,
    .kh-bill-page textarea {
        font: inherit;
    }

    .kh-bill-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 18px;
        margin-bottom: 24px;
    }

    .kh-bill-heading h2 {
        font-size: 18px;
        font-weight: 800;
        color: var(--kh-green-dark);
        margin: 0;
    }

    .kh-bill-heading p {
        color: var(--kh-muted);
        font-size: 12px;
        line-height: 1.6;
        margin: 7px 0 0;
    }

    .kh-bill-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        min-height: 40px;
        padding: 10px 15px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
        transition: .2s ease;
    }

    .kh-bill-btn:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    .kh-bill-btn-primary {
        background: var(--kh-green);
        color: white;
    }

    .kh-bill-btn-primary:hover {
        background: var(--kh-green-dark);
        color: white;
    }

    .kh-bill-btn-light {
        background: white;
        color: var(--kh-ink);
        border-color: var(--kh-line);
    }

    .kh-bill-btn-light:hover {
        background: var(--kh-cream);
    }

    .kh-bill-stats {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 13px;
        margin-bottom: 23px;
    }

    .kh-bill-stat {
        min-width: 0;
        padding: 16px;
        background: white;
        border: 1px solid var(--kh-line);
        border-radius: 13px;
        box-shadow: 0 4px 15px rgba(36,72,61,.045);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .kh-bill-stat:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 19px rgba(36,72,61,.08);
    }

    .kh-bill-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 7px;
        margin-bottom: 13px;
    }

    .kh-bill-stat-label {
        color: var(--kh-muted);
        font-size: 10px;
        font-weight: 700;
        line-height: 1.5;
    }

    .kh-bill-stat-icon {
        width: 33px;
        height: 33px;
        display: grid;
        place-items: center;
        border-radius: 10px;
        flex-shrink: 0;
        font-size: 15px;
    }

    .kh-bill-stat h3 {
        margin: 0;
        color: var(--kh-green-dark);
        font-size: 25px;
        font-weight: 800;
        line-height: 1.2;
        overflow-wrap: anywhere;
    }

    .kh-bill-stat small {
        display: block;
        margin-top: 7px;
        color: var(--kh-muted);
        font-size: 9px;
        line-height: 1.5;
    }

    .kh-stat-total .kh-bill-stat-icon {
        background: var(--kh-green-pale);
        color: var(--kh-green);
    }

    .kh-stat-paid .kh-bill-stat-icon {
        background: #E8F4EC;
        color: #398052;
    }

    .kh-stat-unpaid .kh-bill-stat-icon {
        background: var(--kh-orange-bg);
        color: var(--kh-orange);
    }

    .kh-stat-pending .kh-bill-stat-icon {
        background: var(--kh-blue-bg);
        color: var(--kh-blue);
    }

    .kh-stat-partial .kh-bill-stat-icon {
        background: var(--kh-purple-bg);
        color: var(--kh-purple);
    }

    .kh-stat-late .kh-bill-stat-icon {
        background: var(--kh-red-bg);
        color: var(--kh-red);
    }

    .kh-bill-card {
        background: white;
        border: 1px solid var(--kh-line);
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(36,72,61,.045);
        overflow: hidden;
        min-width: 0;
    }

    .kh-bill-card-header {
        padding: 20px 22px;
        border-bottom: 1px solid var(--kh-line);
    }

    .kh-bill-card-header h3 {
        color: var(--kh-green-dark);
        font-size: 14px;
        font-weight: 800;
        margin: 0;
    }

    .kh-bill-card-header p {
        color: var(--kh-muted);
        font-size: 10px;
        margin: 5px 0 0;
    }

    .kh-bill-filters {
        display: grid;
        grid-template-columns: minmax(180px, 1fr) 180px 160px auto;
        gap: 11px;
        align-items: end;
        padding: 17px 22px;
        border-bottom: 1px solid var(--kh-line);
        background: #FCFDFB;
    }

    .kh-bill-field {
        width: 100%;
        min-width: 0;
    }

    .kh-bill-field label {
        display: block;
        margin-bottom: 7px;
        color: #526259;
        font-size: 10px;
        font-weight: 700;
    }

    .kh-bill-control {
        width: 100%;
        min-height: 41px;
        padding: 9px 11px;
        color: var(--kh-ink);
        background: white;
        border: 1px solid #DDE4DD;
        border-radius: 8px;
        outline: none;
        font-size: 11px;
        transition: border-color .2s, box-shadow .2s;
    }

    .kh-bill-control::placeholder {
        color: #A0AAA2;
    }

    .kh-bill-control:focus {
        border-color: var(--kh-green-soft);
        box-shadow: 0 0 0 3px rgba(82,118,101,.12);
    }

    .kh-bill-control:disabled {
        background: #F0F2EF;
        color: #89938C;
        cursor: not-allowed;
    }

    .kh-bill-control option {
        color: var(--kh-ink);
        background: white;
    }

    .kh-bill-search {
        position: relative;
    }

    .kh-bill-search i {
        position: absolute;
        top: 14px;
        left: 12px;
        color: var(--kh-muted);
        font-size: 12px;
    }

    .kh-bill-search input {
        padding-left: 34px;
    }

    .kh-bill-filter-actions {
        display: flex;
        gap: 7px;
        align-items: center;
    }

    .kh-bill-table-wrap {
        width: 100%;
        overflow-x: auto;
        scrollbar-width: thin;
    }

    .kh-bill-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
    }

    .kh-bill-table th {
        padding: 14px 16px;
        color: #68766D;
        background: #F6F8F5;
        font-size: 9px;
        font-weight: 800;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .5px;
        white-space: nowrap;
    }

    .kh-bill-table td {
        padding: 14px 16px;
        color: #526057;
        border-top: 1px solid #EDF0EB;
        font-size: 10px;
        vertical-align: middle;
    }

    .kh-bill-table tbody tr {
        transition: background .18s ease;
    }

    .kh-bill-table tbody tr:hover {
        background: #FAFCF9;
    }

    .kh-bill-tenant {
        color: var(--kh-green-dark);
        font-size: 11px;
        font-weight: 800;
    }

    .kh-bill-subtext {
        display: block;
        margin-top: 4px;
        color: #89948C;
        font-size: 9px;
    }

    .kh-bill-amount {
        color: var(--kh-green);
        font-weight: 800;
        white-space: nowrap;
    }

    .kh-bill-status {
        display: inline-flex;
        align-items: center;
        padding: 6px 9px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .kh-status-lunas {
        color: #34794A;
        background: #E8F4EC;
    }

    .kh-status-belum {
        color: #A87532;
        background: #FBF2E5;
    }

    .kh-status-menunggu {
        color: #47769B;
        background: #EAF2F8;
    }

    .kh-status-terlambat {
        color: #B95050;
        background: #FBECEC;
    }

    .kh-status-sebagian {
        color: #80639D;
        background: #F2ECF8;
    }

    .kh-bill-actions {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .kh-bill-actions form {
        display: flex;
        margin: 0;
    }

    .kh-bill-icon-btn {
        width: 30px;
        height: 30px;
        display: grid;
        place-items: center;
        border: 1px solid var(--kh-line);
        border-radius: 7px;
        color: var(--kh-green);
        background: white;
        font-size: 13px;
        cursor: pointer;
        transition: .2s ease;
    }

    .kh-bill-icon-btn:hover {
        color: white;
        background: var(--kh-green);
        border-color: var(--kh-green);
    }

    .kh-bill-icon-btn.delete {
        color: var(--kh-red);
        background: var(--kh-red-bg);
        border-color: transparent;
    }

    .kh-bill-icon-btn.delete:hover {
        color: white;
        background: var(--kh-red);
    }

    .kh-bill-empty {
        padding: 45px 20px !important;
        text-align: center;
        color: var(--kh-muted) !important;
    }

    .kh-bill-empty i {
        display: block;
        margin-bottom: 10px;
        color: #AAB5AC;
        font-size: 35px;
    }

    .kh-bill-empty strong {
        display: block;
        color: var(--kh-green-dark);
        font-size: 12px;
    }

    .kh-bill-empty p {
        margin: 5px 0 0;
        font-size: 10px;
    }

    .kh-bill-pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        padding: 16px 22px;
        border-top: 1px solid var(--kh-line);
    }

    .kh-bill-pagination-info {
        color: var(--kh-muted);
        font-size: 10px;
    }

    .kh-bill-pagination nav {
        display: flex;
        gap: 5px;
    }

    .kh-bill-pagination nav a,
    .kh-bill-pagination nav span {
        min-width: 30px;
        min-height: 30px;
        padding: 5px 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--kh-green);
        background: white;
        border: 1px solid var(--kh-line);
        border-radius: 6px;
        font-size: 10px;
        text-decoration: none;
    }

    .kh-bill-pagination nav .active span {
        color: white;
        background: var(--kh-green);
        border-color: var(--kh-green);
    }

    .kh-bill-pagination nav .disabled span {
        opacity: .45;
    }

    /* MODAL */
    .kh-bill-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 3000;
        padding: 20px;
        align-items: center;
        justify-content: center;
        overflow-y: auto;
        background: rgba(15,31,24,.55);
        backdrop-filter: blur(4px);
    }

    .kh-bill-modal-overlay.show {
        display: flex;
    }

    .kh-bill-modal {
        width: 100%;
        max-width: 570px;
        max-height: 90vh;
        max-height: 90dvh;
        overflow-y: auto;
        background: white;
        border: 1px solid var(--kh-line);
        border-radius: 15px;
        box-shadow: 0 20px 70px rgba(0,0,0,.2);
        animation: khBillModalIn .2s ease-out;
    }

    @keyframes khBillModalIn {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .kh-bill-modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 19px 22px;
        border-bottom: 1px solid var(--kh-line);
    }

    .kh-bill-modal-header h3 {
        margin: 0;
        color: var(--kh-green-dark);
        font-size: 19px;
        font-weight: 800;
    }

    .kh-bill-close {
        width: 32px;
        height: 32px;
        display: grid;
        place-items: center;
        border: 1px solid var(--kh-line);
        border-radius: 8px;
        color: var(--kh-muted);
        background: #F7F8F6;
        font-size: 19px;
        cursor: pointer;
    }

    .kh-bill-close:hover {
        color: var(--kh-red);
        background: var(--kh-red-bg);
    }

    .kh-bill-modal-body {
        padding: 22px;
    }

    .kh-bill-form-grid,
    .kh-bill-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
    }

    .kh-bill-full {
        grid-column: 1 / -1;
    }

    .kh-bill-modal textarea.kh-bill-control {
        min-height: 85px;
        resize: vertical;
    }

    .kh-bill-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 9px;
        padding: 16px 22px;
        border-top: 1px solid var(--kh-line);
    }

    .kh-bill-detail-item {
        min-width: 0;
        padding: 13px;
        background: #F7F9F6;
        border: 1px solid var(--kh-line);
        border-radius: 9px;
    }

    .kh-bill-detail-item small {
        display: block;
        margin-bottom: 6px;
        color: var(--kh-muted);
        font-size: 9px;
    }

    .kh-bill-detail-item strong {
        display: block;
        color: var(--kh-green-dark);
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .kh-bill-payment-history {
        color: #526057;
        font-size: 10px;
        line-height: 1.9;
        overflow-wrap: anywhere;
    }

    .kh-bill-required {
        color: var(--kh-red);
    }

    .kh-bill-error {
        margin-top: 5px;
        color: var(--kh-red);
        font-size: 10px;
    }

    .kh-bill-alert {
        padding: 11px 13px;
        margin-bottom: 16px;
        border-radius: 8px;
        font-size: 11px;
    }

    .kh-bill-alert-success {
        color: #34794A;
        background: #E8F4EC;
        border: 1px solid #D4EBDD;
    }

    .kh-bill-alert-error {
        color: #A63D3D;
        background: #FBECEC;
        border: 1px solid #F2DADA;
    }

    @media (max-width: 1400px) {
        .kh-bill-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 1100px) {
        .kh-bill-filters {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .kh-bill-filter-actions {
            align-items: end;
        }
    }

    @media (max-width: 700px) {
        .kh-bill-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .kh-bill-heading .kh-bill-btn {
            width: 100%;
        }

        .kh-bill-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .kh-bill-stat {
            padding: 13px;
        }

        .kh-bill-stat h3 {
            font-size: 21px;
        }

        .kh-bill-filters {
            grid-template-columns: 1fr;
            padding: 15px;
        }

        .kh-bill-filter-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .kh-bill-card-header {
            padding: 17px 15px;
        }

        .kh-bill-pagination {
            align-items: flex-start;
            flex-direction: column;
            padding: 15px;
        }

        .kh-bill-form-grid,
        .kh-bill-detail-grid {
            grid-template-columns: 1fr;
        }

        .kh-bill-full {
            grid-column: auto;
        }

        .kh-bill-modal-overlay {
            padding: 10px;
            align-items: flex-start;
        }

        .kh-bill-modal {
            max-height: 95vh;
            max-height: 95dvh;
            margin: auto 0;
        }

        .kh-bill-modal-body {
            padding: 17px;
        }

        .kh-bill-modal-header,
        .kh-bill-modal-footer {
            padding: 15px 17px;
        }

        .kh-bill-modal-footer .kh-bill-btn {
            flex: 1;
        }
    }

    @media (max-width: 360px) {
        .kh-bill-stats {
            gap: 8px;
        }

        .kh-bill-stat {
            padding: 11px;
        }

        .kh-bill-stat h3 {
            font-size: 19px;
        }

        .kh-bill-stat-label {
            font-size: 9px;
        }
<<<<<<< HEAD

        .stat-total .stat-icon {
            background: var(--primary-light);
            color: var(--primary-dark);
        }

        .stat-paid .stat-icon {
            background: var(--green-bg);
            color: var(--green);
        }

        .stat-unpaid .stat-icon {
            background: var(--orange-bg);
            color: var(--orange);
        }

        .stat-pending .stat-icon {
            background: var(--blue-bg);
            color: var(--blue);
        }

        .stat-partial .stat-icon {
            background: var(--purple-bg);
            color: var(--purple);
        }

        .stat-late .stat-icon {
            background: var(--red-bg);
            color: var(--red);
        }

        /* CONTENT */
        .content-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: var(--shadow);
            overflow: hidden;
            min-width: 0;
        }

        .card-header {
            padding: 21px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            border-bottom: 1px solid var(--border);
        }

        .card-header h2 {
            font-size: 14px;
            color: var(--white);
        }

        .card-header p {
            color: var(--muted);
            font-size: 10px;
            margin-top: 4px;
        }

        /* FILTER */
        .filters {
            padding: 17px 22px;
            display: grid;
            grid-template-columns: minmax(180px, 1fr) 180px 160px auto;
            gap: 11px;
            border-bottom: 1px solid var(--border);
        }

        .field {
            width: 100%;
            min-width: 0;
        }

        .field label {
            display: block;
            color: #C4CBD2;
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .control {
            width: 100%;
            min-height: 41px;
            border: 1px solid rgba(187,196,205,.2);
            border-radius: 8px;
            padding: 9px 11px;
            outline: none;
            color: var(--text);
            background: var(--surface-2);
            font-size: 11px;
            color-scheme: dark;
        }

        .control::placeholder {
            color: var(--muted-dark);
        }

        .control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(198,164,119,.1);
        }

        select.control option {
            background: var(--surface-2);
            color: var(--white);
        }

        .search-wrap {
            position: relative;
        }

        .search-wrap i {
            position: absolute;
            left: 12px;
            top: 13px;
            color: var(--muted);
            font-size: 12px;
        }

        .search-wrap input {
            padding-left: 34px;
        }

        .filter-actions {
            display: flex;
            align-items: flex-end;
            gap: 8px;
        }

        /* TABLE */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
            scrollbar-width: thin;
            scrollbar-color: var(--surface-3) transparent;
        }

        .table-wrap::-webkit-scrollbar {
            height: 6px;
        }

        .table-wrap::-webkit-scrollbar-thumb {
            background: var(--surface-3);
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        th {
            background: #20262D;
            color: var(--muted);
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: .6px;
            text-align: left;
            padding: 14px 17px;
            white-space: nowrap;
        }

        td {
            padding: 15px 17px;
            border-top: 1px solid var(--border);
            font-size: 10px;
            vertical-align: middle;
            color: #D5D9DD;
        }

        tbody tr {
            transition: background .18s ease;
        }

        tbody tr:hover {
            background: rgba(255,255,255,.025);
        }

        .tenant-name {
            font-weight: 700;
            color: var(--white);
            font-size: 11px;
        }

        .sub-text {
            color: var(--muted-dark);
            display: block;
            font-size: 9px;
            margin-top: 4px;
        }

        .amount {
            color: var(--primary-dark);
            font-weight: 800;
            white-space: nowrap;
        }

        .status {
            display: inline-flex;
            align-items: center;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-lunas {
            background: var(--green-bg);
            color: var(--green);
        }

        .status-belum {
            background: var(--orange-bg);
            color: var(--orange);
        }

        .status-menunggu {
            background: var(--blue-bg);
            color: var(--blue);
        }

        .status-terlambat {
            background: var(--red-bg);
            color: var(--red);
        }

        .status-sebagian {
            background: var(--purple-bg);
            color: var(--purple);
        }

        .action-buttons {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .action-buttons form {
            display: flex;
        }

        .icon-btn {
            width: 30px;
            height: 30px;
            border: 1px solid var(--border);
            border-radius: 7px;
            background: var(--surface-2);
            color: var(--primary-dark);
            display: grid;
            place-items: center;
            font-size: 13px;
            transition: background .2s ease, color .2s ease;
        }

        .icon-btn:hover {
            background: var(--surface-3);
        }

        .icon-btn.delete {
            color: var(--red);
            background: var(--red-bg);
            border-color: transparent;
        }

        .icon-btn.delete:hover {
            background: rgba(213,143,143,.23);
        }

        .empty-state {
            padding: 45px 20px;
            text-align: center;
            color: var(--muted);
        }

        .empty-state i {
            font-size: 35px;
            display: block;
            margin-bottom: 10px;
            color: var(--muted-dark);
        }

        .empty-state strong {
            color: var(--white);
            font-size: 12px;
        }

        /* PAGINATION */
        .pagination-wrap {
            padding: 17px 22px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .pagination-info {
            color: var(--muted);
            font-size: 10px;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 5px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            min-width: 30px;
            height: 30px;
            padding: 0 8px;
            border-radius: 6px;
            display: grid;
            place-items: center;
            text-decoration: none;
            font-size: 10px;
            color: var(--text);
            background: var(--surface-2);
        }

        .pagination .active span {
            color: #191D22;
            background: var(--primary);
        }

        .pagination .disabled span {
            opacity: .4;
        }

        .pagination nav {
            display: flex;
            gap: 5px;
            align-items: center;
        }

        /* MODAL */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(5,8,11,.78);
            backdrop-filter: blur(4px);
            z-index: 300;
            padding: 20px;
            align-items: center;
            justify-content: center;
            overflow-y: auto;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal {
            width: 100%;
            max-width: 570px;
            max-height: 90vh;
            max-height: 90dvh;
            overflow-y: auto;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 15px;
            box-shadow: 0 20px 70px rgba(0,0,0,.35);
            animation: modalIn .2s ease-out;
        }

        @keyframes modalIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            padding: 20px 23px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .modal-header h3 {
            font-family: 'Playfair Display', serif;
            color: var(--white);
            font-size: 20px;
        }

        .close-modal {
            border: 1px solid var(--border);
            background: var(--surface-2);
            width: 32px;
            height: 32px;
            border-radius: 8px;
            color: var(--white);
            font-size: 18px;
        }

        .close-modal:hover {
            background: var(--surface-3);
        }

        .modal-body {
            padding: 22px 23px;
        }

        .form-grid,
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-grid .full,
        .detail-item.full {
            grid-column: 1 / -1;
        }

        textarea.control {
            resize: vertical;
            min-height: 85px;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            padding: 16px 23px;
            border-top: 1px solid var(--border);
        }

        .detail-item {
            padding: 13px;
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 9px;
            min-width: 0;
        }

        .detail-item small {
            display: block;
            color: var(--muted);
            font-size: 9px;
            margin-bottom: 6px;
        }

        .detail-item strong {
            font-size: 11px;
            color: var(--white);
            overflow-wrap: anywhere;
        }

        #detailPembayaran {
            color: #D5D9DD;
        }

        .error-text {
            color: var(--red);
            font-size: 10px;
            margin-top: 5px;
        }

        /* MOBILE SIDEBAR OVERLAY */
        .overlay-sidebar {
            display: none;
        }

        /* TABLET DAN LAPTOP KECIL */
        @media (max-width: 1400px) {
            .stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 1200px) {
            .main {
                padding: 27px 25px;
            }

            .filters {
                grid-template-columns: 1fr 1fr;
            }

            .filter-actions {
                align-items: center;
            }
        }

        /* TABLET */
        @media (max-width: 850px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .overlay-sidebar.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.55);
                z-index: 90;
            }

            .main {
                margin-left: 0;
                padding: 23px;
            }

            .menu-toggle {
                display: grid;
                place-items: center;
            }

            .stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        /* MOBILE */
        @media (max-width: 600px) {
            .main {
                padding: 17px 13px;
            }

            .topbar {
                margin-bottom: 23px;
            }

            .page-title {
                font-size: 22px;
            }

            .profile-info {
                display: none;
            }

            .profile-avatar {
                width: 37px;
                height: 37px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
                margin-bottom: 20px;
            }

            .page-heading .btn {
                width: 100%;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
                margin-bottom: 18px;
            }

            .stat-card {
                padding: 13px;
            }

            .stat-card h3 {
                font-size: 21px;
            }

            .stat-label {
                font-size: 9px;
            }

            .stat-icon {
                width: 30px;
                height: 30px;
                font-size: 14px;
            }

            .filters {
                grid-template-columns: 1fr;
                padding: 15px;
            }

            .filter-actions {
                align-items: stretch;
            }

            .filter-actions .btn {
                flex: 1;
            }

            .card-header {
                padding: 17px 15px;
            }

            .pagination-wrap {
                padding: 15px;
                align-items: flex-start;
                flex-direction: column;
            }

            .form-grid,
            .detail-grid {
                grid-template-columns: 1fr;
            }

            .form-grid .full,
            .detail-item.full {
                grid-column: auto;
            }

            .modal-overlay {
                padding: 10px;
                align-items: flex-start;
            }

            .modal {
                max-height: 95vh;
                max-height: 95dvh;
                margin: auto 0;
            }

            .modal-body {
                padding: 17px;
            }

            .modal-header,
            .modal-footer {
                padding: 15px 17px;
            }

            .modal-footer .btn {
                flex: 1;
            }
        }

        @media (max-width: 360px) {
            .main {
                padding-left: 10px;
                padding-right: 10px;
            }

            .page-title {
                font-size: 19px;
            }

            .stats-grid {
                gap: 8px;
            }

            .stat-card {
                padding: 11px;
            }

            .stat-card h3 {
                font-size: 19px;
            }

            .stat-top {
                gap: 5px;
            }

            .stat-label {
                font-size: 8px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
            }
        }

        /* LOGOUT MODAL - SIDEBAR TAGIHAN */
        .sidebar-bottom .kh-logout-component-wrapper {
            width: 100%;
            margin-top: 0;
        }

        .sidebar-bottom .kh-logout-trigger {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            padding: 11px 13px;
            border: 1px solid transparent;
            border-radius: 9px;
            background: transparent;
            color: #B9C0C8;
            text-align: left;
            font-family: 'DM Sans', sans-serif;
            font-size: 11px;
            cursor: pointer;
            transition: background .2s ease, color .2s ease;
        }

        .sidebar-bottom .kh-logout-trigger:hover {
            background: rgba(213,143,143,.1);
            color: var(--red);
        }

        .sidebar-bottom .kh-logout-trigger i {
            font-size: 16px;
            flex-shrink: 0;
        }

    </style>
    <link rel="stylesheet" href="{{ asset('css/koshaven-theme.css') }}">
</head>

<body>
<div class="layout">

    <div class="overlay-sidebar" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <div class="brand-icon"><i class="bi bi-house-heart"></i></div>
            <div>
                <div class="brand-name">KosHaven</div>
                <small>MANAGEMENT SYSTEM</small>
            </div>
=======
    }

    @media (prefers-reduced-motion: reduce) {
        .kh-bill-page *,
        .kh-bill-page *::before,
        .kh-bill-page *::after {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }
    }
</style>
@endpush

@section('content')
<div class="kh-bill-page">

    @if(session('success'))
        <div class="kh-bill-alert kh-bill-alert-success" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="kh-bill-alert kh-bill-alert-error" role="alert">
            <i class="bi bi-exclamation-circle-fill"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="kh-bill-alert kh-bill-alert-error" role="alert">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul style="margin:7px 0 0 17px;padding:0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="kh-bill-heading">
        <div>
            <h2>Daftar Tagihan Penghuni</h2>
            <p>Kelola tagihan dan pantau status pembayaran penghuni KosHaven.</p>
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
        </div>

        <button type="button" class="kh-bill-btn kh-bill-btn-primary" onclick="openCreateModal()">
            <i class="bi bi-plus-lg"></i>
            Tambah Tagihan
        </button>
    </section>

    {{-- STATISTIK TAGIHAN --}}
    <section class="kh-bill-stats">

        <div class="kh-bill-stat kh-stat-total">
            <div class="kh-bill-stat-top">
                <span class="kh-bill-stat-label">Total Tagihan</span>
                <span class="kh-bill-stat-icon"><i class="bi bi-receipt"></i></span>
            </div>
            <h3>{{ $ringkasan['total'] ?? 0 }}</h3>
            <small>Seluruh data tagihan</small>
        </div>

        <div class="kh-bill-stat kh-stat-paid">
            <div class="kh-bill-stat-top">
                <span class="kh-bill-stat-label">Lunas</span>
                <span class="kh-bill-stat-icon"><i class="bi bi-check-circle"></i></span>
            </div>
            <h3>{{ $ringkasan['lunas'] ?? 0 }}</h3>
            <small>Tagihan telah dibayar</small>
        </div>

        <div class="kh-bill-stat kh-stat-unpaid">
            <div class="kh-bill-stat-top">
                <span class="kh-bill-stat-label">Belum Dibayar</span>
                <span class="kh-bill-stat-icon"><i class="bi bi-clock"></i></span>
            </div>
            <h3>{{ $ringkasan['belum_dibayar'] ?? 0 }}</h3>
            <small>Belum ada pembayaran disetujui</small>
        </div>

        <div class="kh-bill-stat kh-stat-pending">
            <div class="kh-bill-stat-top">
                <span class="kh-bill-stat-label">Menunggu Verifikasi</span>
                <span class="kh-bill-stat-icon"><i class="bi bi-hourglass-split"></i></span>
            </div>
            <h3>{{ $ringkasan['menunggu_verifikasi'] ?? 0 }}</h3>
            <small>Pembayaran perlu diperiksa</small>
        </div>

        <div class="kh-bill-stat kh-stat-partial">
            <div class="kh-bill-stat-top">
                <span class="kh-bill-stat-label">Dibayar Sebagian</span>
                <span class="kh-bill-stat-icon"><i class="bi bi-pie-chart"></i></span>
            </div>
            <h3>{{ $ringkasan['dibayar_sebagian'] ?? 0 }}</h3>
            <small>Pembayaran belum mencukupi</small>
        </div>

        <div class="kh-bill-stat kh-stat-late">
            <div class="kh-bill-stat-top">
                <span class="kh-bill-stat-label">Terlambat</span>
                <span class="kh-bill-stat-icon"><i class="bi bi-exclamation-circle"></i></span>
            </div>
            <h3>{{ $ringkasan['terlambat'] ?? 0 }}</h3>
            <small>Melewati tanggal jatuh tempo</small>
        </div>

    </section>

    {{-- TABEL DATA TAGIHAN --}}
    <section class="kh-bill-card">

        <div class="kh-bill-card-header">
            <h3>Data Tagihan</h3>
            <p>Data tagihan yang tersimpan di database.</p>
        </div>

        <form action="{{ route('admin.tagihan.index') }}" method="GET" class="kh-bill-filters">

            <div class="kh-bill-field">
                <label for="search">Cari Tagihan</label>
                <div class="kh-bill-search">
                    <i class="bi bi-search"></i>
                    <input
                        class="kh-bill-control"
                        type="text"
                        id="search"
                        name="q"
                        value="{{ request('q') }}"
                        maxlength="100"
                        placeholder="Nama penghuni atau nomor kamar..."
                    >
                </div>
            </div>

            <div class="kh-bill-field">
                <label for="status">Status</label>
                <select class="kh-bill-control" name="status" id="status">
                    <option value="">Semua Status</option>
                    <option value="lunas" @selected(request('status') === 'lunas')>Lunas</option>
                    <option value="belum_dibayar" @selected(request('status') === 'belum_dibayar')>Belum Dibayar</option>
                    <option value="menunggu_verifikasi" @selected(request('status') === 'menunggu_verifikasi')>Menunggu Verifikasi</option>
                    <option value="dibayar_sebagian" @selected(request('status') === 'dibayar_sebagian')>Dibayar Sebagian</option>
                    <option value="terlambat" @selected(request('status') === 'terlambat')>Terlambat</option>
                </select>
            </div>

            <div class="kh-bill-field">
                <label for="periode">Periode</label>
                <input
                    class="kh-bill-control"
                    type="month"
                    name="periode"
                    id="periode"
                    value="{{ request('periode') }}"
                >
            </div>

            <div class="kh-bill-filter-actions">
                <button type="submit" class="kh-bill-btn kh-bill-btn-primary">
                    <i class="bi bi-funnel"></i> Filter
                </button>

                <a href="{{ route('admin.tagihan.index') }}" class="kh-bill-btn kh-bill-btn-light">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </a>
            </div>

        </form>

        <div class="kh-bill-table-wrap">
            <table class="kh-bill-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Penghuni</th>
                        <th>Kamar</th>
                        <th>Periode</th>
                        <th>Jumlah</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($tagihans as $index => $tagihan)
                    @php
                        $booking = $tagihan->booking;
                        $penghuniNama = $booking?->user?->name ?? 'Penghuni tidak ditemukan';
                        $nomorKamar = $booking?->kamar?->nomor_kamar ?? '-';
                        $statusTampilan = $tagihan->status_tampilan ?? $tagihan->status;

                        $statusLabel = [
                            'lunas' => 'Lunas',
                            'belum_dibayar' => 'Belum Dibayar',
                            'menunggu_verifikasi' => 'Menunggu Verifikasi',
                            'dibayar_sebagian' => 'Dibayar Sebagian',
                            'terlambat' => 'Terlambat',
                        ][$statusTampilan] ?? ucfirst(str_replace('_', ' ', $statusTampilan));

                        $statusClass = [
                            'lunas' => 'kh-status-lunas',
                            'belum_dibayar' => 'kh-status-belum',
                            'menunggu_verifikasi' => 'kh-status-menunggu',
                            'dibayar_sebagian' => 'kh-status-sebagian',
                            'terlambat' => 'kh-status-terlambat',
                        ][$statusTampilan] ?? 'kh-status-belum';

                        $detailData = [
                            'id' => $tagihan->id,
                            'nama' => $penghuniNama,
                            'email' => $booking?->user?->email ?? '-',
                            'kamar' => $nomorKamar,
                            'booking' => $tagihan->booking_id,
                            'periode' => $tagihan->periode,
                            'jumlah' => $tagihan->jumlah,
                            'tanggal_terbit' => $tagihan->tanggal_terbit?->format('Y-m-d'),
                            'tanggal_jatuh_tempo' => $tagihan->tanggal_jatuh_tempo?->format('Y-m-d'),
                            'status' => $tagihan->status,
                            'status_tampilan' => $statusTampilan,
                            'keterangan' => $tagihan->keterangan ?? '-',
                            'pembayaran' => $tagihan->pembayarans->map(function ($p) {
                                return [
                                    'jumlah' => $p->jumlah_bayar,
                                    'metode' => $p->metode,
                                    'tanggal' => $p->tanggal_pembayaran,
                                    'status' => $p->status,
                                ];
                            })->values(),
                        ];
                    @endphp

                    <tr>
                        <td>{{ $tagihans->firstItem() + $index }}</td>

                        <td>
                            <span class="kh-bill-tenant">{{ $penghuniNama }}</span>
                            <span class="kh-bill-subtext">{{ $booking?->user?->email ?? '-' }}</span>
                        </td>

                        <td><strong>{{ $nomorKamar }}</strong></td>

                        <td>{{ $tagihan->periode }}</td>

                        <td class="kh-bill-amount">
                            Rp {{ number_format($tagihan->jumlah, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $tagihan->tanggal_jatuh_tempo?->format('d/m/Y') ?? '-' }}
                        </td>

                        <td>
                            <span class="kh-bill-status {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </td>

                        <td>
                            <div class="kh-bill-actions">
                                <button
                                    type="button"
                                    class="kh-bill-icon-btn"
                                    title="Detail"
                                    aria-label="Lihat detail tagihan"
                                    onclick='openDetailModal(@json($detailData))'
                                >
                                    <i class="bi bi-eye"></i>
                                </button>

                                <button
                                    type="button"
                                    class="kh-bill-icon-btn"
                                    title="Edit"
                                    aria-label="Edit tagihan"
                                    onclick='openEditModal(@json($detailData))'
                                >
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <form
                                    action="{{ route('admin.tagihan.destroy', $tagihan->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus tagihan ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="kh-bill-icon-btn delete"
                                        title="Hapus"
                                        aria-label="Hapus tagihan"
                                    >
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="kh-bill-empty">
                            <i class="bi bi-receipt"></i>
                            <strong>Belum ada data tagihan</strong>
                            <p>Data tagihan yang sesuai dengan pencarian belum ditemukan.</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="kh-bill-pagination">
            <div class="kh-bill-pagination-info">
                Menampilkan {{ $tagihans->firstItem() ?? 0 }}
                - {{ $tagihans->lastItem() ?? 0 }}
                dari {{ $tagihans->total() }} data
            </div>

            @if($tagihans->hasPages())
                <div class="kh-bill-pagination">
                    {{ $tagihans->withQueryString()->links('pagination::simple-bootstrap-5') }}
                </div>
            @endif
        </div>

    </section>
</div>

{{-- MODAL TAMBAH / EDIT TAGIHAN --}}
<div
    class="kh-bill-modal-overlay"
    id="billModal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="billModalTitle"
>
    <div class="kh-bill-modal">

        <div class="kh-bill-modal-header">
            <h3 id="billModalTitle">Tambah Tagihan</h3>
            <button
                type="button"
                class="kh-bill-close"
                onclick="closeBillModal()"
                aria-label="Tutup modal"
            >&times;</button>
        </div>

        <form id="billForm" action="{{ route('admin.tagihan.store') }}" method="POST">
            @csrf
            <input type="hidden" name="_method" id="billMethod" value="POST">

            <div class="kh-bill-modal-body">
                <div class="kh-bill-form-grid">

                    <div class="kh-bill-field kh-bill-full">
                        <label for="bookingSelect">
                            Penghuni dan Kamar <span class="kh-bill-required">*</span>
                        </label>

                        <select class="kh-bill-control" id="bookingSelect" name="booking_id" required>
                            <option value="">Pilih penghuni</option>

                            @foreach($penghuni as $orang)
                                @if($orang->booking_aktif)
                                    <option value="{{ $orang->booking_aktif->id }}">
                                        {{ $orang->name }}
                                        â€” Kamar {{ $orang->booking_aktif->kamar?->nomor_kamar ?? '-' }}
                                    </option>
                                @endif
                            @endforeach
                        </select>

                        <input type="hidden" id="bookingIdHidden" disabled>
                    </div>

                    <div class="kh-bill-field">
                        <label for="periodeInput">
                            Periode <span class="kh-bill-required">*</span>
                        </label>
                        <input
                            class="kh-bill-control"
                            type="month"
                            id="periodeInput"
                            name="periode"
                            required
                        >
                    </div>

                    <div class="kh-bill-field">
                        <label for="jumlahInput">
                            Jumlah Tagihan <span class="kh-bill-required">*</span>
                        </label>
                        <input
                            class="kh-bill-control"
                            type="number"
                            id="jumlahInput"
                            name="jumlah"
                            min="1"
                            max="999999999999"
                            step="1"
                            placeholder="Contoh: 1500000"
                            required
                        >
                    </div>

                    <div class="kh-bill-field">
                        <label for="terbitInput">
                            Tanggal Terbit <span class="kh-bill-required">*</span>
                        </label>
                        <input
                            class="kh-bill-control"
                            type="date"
                            id="terbitInput"
                            name="tanggal_terbit"
                            required
                        >
                    </div>

                    <div class="kh-bill-field">
                        <label for="tempoInput">
                            Tanggal Jatuh Tempo <span class="kh-bill-required">*</span>
                        </label>
                        <input
                            class="kh-bill-control"
                            type="date"
                            id="tempoInput"
                            name="tanggal_jatuh_tempo"
                            required
                        >
                    </div>

                    <div class="kh-bill-field kh-bill-full" id="statusField" style="display:none">
                        <label for="statusInput">Status Tagihan</label>
                        <select class="kh-bill-control" name="status" id="statusInput">
                            <option value="belum_dibayar">Belum Dibayar</option>
                            <option value="lunas">Lunas</option>
                            <option value="menunggu_verifikasi">Menunggu Verifikasi</option>
                            <option value="dibayar_sebagian">Dibayar Sebagian</option>
                            <option value="terlambat">Terlambat</option>
                        </select>
                    </div>

                    <div class="kh-bill-field kh-bill-full">
                        <label for="keteranganInput">Keterangan</label>
                        <textarea
                            class="kh-bill-control"
                            id="keteranganInput"
                            name="keterangan"
                            maxlength="1000"
                            placeholder="Tambahkan keterangan tagihan..."
                        ></textarea>
                    </div>

                </div>
            </div>

            <div class="kh-bill-modal-footer">
                <button type="button" class="kh-bill-btn kh-bill-btn-light" onclick="closeBillModal()">
                    Batal
                </button>

                <button type="submit" class="kh-bill-btn kh-bill-btn-primary" id="saveBillButton">
                    <i class="bi bi-check-lg"></i> Simpan Tagihan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL DETAIL TAGIHAN --}}
<div
    class="kh-bill-modal-overlay"
    id="detailModal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="detailModalTitle"
>
    <div class="kh-bill-modal">

        <div class="kh-bill-modal-header">
            <h3 id="detailModalTitle">Detail Tagihan</h3>
            <button
                type="button"
                class="kh-bill-close"
                onclick="closeDetailModal()"
                aria-label="Tutup modal"
            >&times;</button>
        </div>

        <div class="kh-bill-modal-body">
            <div class="kh-bill-detail-grid">

                <div class="kh-bill-detail-item">
                    <small>Nama Penghuni</small>
                    <strong id="detailNama">-</strong>
                </div>

                <div class="kh-bill-detail-item">
                    <small>Email</small>
                    <strong id="detailEmail">-</strong>
                </div>

                <div class="kh-bill-detail-item">
                    <small>Nomor Kamar</small>
                    <strong id="detailKamar">-</strong>
                </div>

                <div class="kh-bill-detail-item">
                    <small>Periode</small>
                    <strong id="detailPeriode">-</strong>
                </div>

                <div class="kh-bill-detail-item">
                    <small>Jumlah Tagihan</small>
                    <strong id="detailJumlah">-</strong>
                </div>

                <div class="kh-bill-detail-item">
                    <small>Status</small>
                    <strong id="detailStatus">-</strong>
                </div>

                <div class="kh-bill-detail-item">
                    <small>Tanggal Terbit</small>
                    <strong id="detailTerbit">-</strong>
                </div>

                <div class="kh-bill-detail-item">
                    <small>Jatuh Tempo</small>
                    <strong id="detailTempo">-</strong>
                </div>

                <div class="kh-bill-detail-item kh-bill-full">
                    <small>Keterangan</small>
                    <strong id="detailKeterangan">-</strong>
                </div>

                <div class="kh-bill-detail-item kh-bill-full">
                    <small>Riwayat Pembayaran</small>
                    <div id="detailPembayaran" class="kh-bill-payment-history">-</div>
                </div>

            </div>
        </div>

        <div class="kh-bill-modal-footer">
            <button type="button" class="kh-bill-btn kh-bill-btn-primary" onclick="closeDetailModal()">
                Tutup
            </button>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    const billModal = document.getElementById('billModal');
    const detailModal = document.getElementById('detailModal');
    const billForm = document.getElementById('billForm');

    const bookingSelect = document.getElementById('bookingSelect');
    const bookingIdHidden = document.getElementById('bookingIdHidden');

    const storeUrl = @json(route('admin.tagihan.store'));
    const updateBaseUrl = @json(url('/admin/tagihan'));

    const billMethod = document.getElementById('billMethod');
    const billTitle = document.getElementById('billModalTitle');
    const saveBillButton = document.getElementById('saveBillButton');
    const statusField = document.getElementById('statusField');
    const statusInput = document.getElementById('statusInput');

    function lockPageScroll() {
        document.body.style.overflow = 'hidden';
    }

    function unlockPageScroll() {
        const modalOpen =
            billModal.classList.contains('show') ||
            detailModal.classList.contains('show');

        if (!modalOpen) {
            document.body.style.overflow = '';
        }
    }

    function showModal(modal) {
        modal.classList.add('show');
        lockPageScroll();
    }

    function hideModal(modal) {
        modal.classList.remove('show');
        unlockPageScroll();
    }

    function resetBookingField() {
        bookingSelect.disabled = false;
        bookingSelect.name = 'booking_id';
        bookingSelect.value = '';

        bookingIdHidden.disabled = true;
        bookingIdHidden.removeAttribute('name');
        bookingIdHidden.value = '';
    }

    window.openCreateModal = function () {
        billForm.reset();

        billForm.action = storeUrl;
        billMethod.value = 'POST';
        billTitle.textContent = 'Tambah Tagihan';

        saveBillButton.innerHTML =
            '<i class="bi bi-check-lg"></i> Simpan Tagihan';

        resetBookingField();

        statusField.style.display = 'none';
        statusInput.value = 'belum_dibayar';

        showModal(billModal);

        document.getElementById('bookingSelect').focus();
    };

    window.openEditModal = function (data) {
        if (!data || !data.id) {
            alert('Data tagihan tidak valid.');
            return;
        }

        billForm.reset();

        billForm.action =
            updateBaseUrl + '/' + encodeURIComponent(data.id);

        billMethod.value = 'PUT';
        billTitle.textContent = 'Edit Tagihan';

        saveBillButton.innerHTML =
            '<i class="bi bi-check-lg"></i> Simpan Perubahan';

        bookingSelect.disabled = true;
        bookingSelect.removeAttribute('name');
        bookingSelect.value = String(data.booking || '');

        bookingIdHidden.name = 'booking_id';
        bookingIdHidden.value = data.booking || '';
        bookingIdHidden.disabled = false;

        document.getElementById('periodeInput').value = data.periode || '';
        document.getElementById('jumlahInput').value = data.jumlah || '';
        document.getElementById('terbitInput').value = data.tanggal_terbit || '';
        document.getElementById('tempoInput').value =
            data.tanggal_jatuh_tempo || '';

        statusInput.value = data.status || 'belum_dibayar';

        document.getElementById('keteranganInput').value =
            data.keterangan === '-' ? '' : (data.keterangan || '');

        statusField.style.display = 'block';

        showModal(billModal);
    };

    window.closeBillModal = function () {
        hideModal(billModal);
        resetBookingField();
    };

    window.openDetailModal = function (data) {
        if (!data) {
            alert('Data tagihan tidak ditemukan.');
            return;
        }

        document.getElementById('detailNama').textContent = data.nama || '-';
        document.getElementById('detailEmail').textContent = data.email || '-';
        document.getElementById('detailKamar').textContent = data.kamar || '-';
        document.getElementById('detailPeriode').textContent = data.periode || '-';

        document.getElementById('detailJumlah').textContent =
            'Rp ' + Number(data.jumlah || 0).toLocaleString('id-ID');

        const statusLabels = {
            lunas: 'Lunas',
            belum_dibayar: 'Belum Dibayar',
            menunggu_verifikasi: 'Menunggu Verifikasi',
            dibayar_sebagian: 'Dibayar Sebagian',
            terlambat: 'Terlambat'
        };

        const statusValue = data.status_tampilan || data.status || '';

        document.getElementById('detailStatus').textContent =
            statusLabels[statusValue] ||
            statusValue.replaceAll('_', ' ') ||
            '-';

        document.getElementById('detailTerbit').textContent =
            formatDate(data.tanggal_terbit);

        document.getElementById('detailTempo').textContent =
            formatDate(data.tanggal_jatuh_tempo);

        document.getElementById('detailKeterangan').textContent =
            data.keterangan || '-';

        const paymentContainer =
            document.getElementById('detailPembayaran');

        paymentContainer.replaceChildren();

        if (!data.pembayaran || data.pembayaran.length === 0) {
            paymentContainer.textContent =
                'Belum ada riwayat pembayaran.';
        } else {
            data.pembayaran.forEach(function (payment, index) {
                const item = document.createElement('div');

                const tanggal = payment.tanggal
<<<<<<< HEAD
                    ? ' â€” ' + formatDate(String(payment.tanggal).substring(0, 10))
=======
                    ? ' — ' + formatDate(
                        String(payment.tanggal).substring(0, 10)
                    )
>>>>>>> 8d7249d787778751fcbca1077b7b650e11beff3e
                    : '';

                item.textContent =
                    (index + 1) + '. Rp ' +
                    Number(payment.jumlah || 0).toLocaleString('id-ID') +
                    ' â€” ' + (payment.metode || '-') +
                    ' â€” ' + (payment.status || '-') +
                    tanggal;

                paymentContainer.appendChild(item);
            });
        }

        showModal(detailModal);
    };

    window.closeDetailModal = function () {
        hideModal(detailModal);
    };

    function formatDate(value) {
        if (!value) return '-';

        const parts = String(value).split('-');

        if (parts.length !== 3) return value;

        return parts[2] + '/' + parts[1] + '/' + parts[0];
    }

    [billModal, detailModal].forEach(function (modal) {
        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                hideModal(modal);

                if (modal === billModal) {
                    resetBookingField();
                }
            }
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            if (billModal.classList.contains('show')) {
                window.closeBillModal();
            }

            if (detailModal.classList.contains('show')) {
                window.closeDetailModal();
            }
        }
    });

    // Validasi sisi browser sebelum dikirim ke Laravel.
    billForm.addEventListener('submit', function (event) {
        const periode = document.getElementById('periodeInput').value;
        const terbit = document.getElementById('terbitInput').value;
        const tempo = document.getElementById('tempoInput').value;

        const jumlahInput = document.getElementById('jumlahInput');
        const jumlah = Number(jumlahInput.value);

        const isCreate = billMethod.value === 'POST';

        if (!periode || !terbit || !tempo ||
            !Number.isFinite(jumlah) || jumlah <= 0) {
            event.preventDefault();
            alert('Lengkapi semua data wajib dengan benar.');
            return;
        }

        if (!Number.isSafeInteger(jumlah)) {
            event.preventDefault();
            alert('Jumlah tagihan harus berupa angka bulat yang valid.');
            jumlahInput.focus();
            return;
        }

        if (isCreate && !bookingSelect.value) {
            event.preventDefault();
            alert('Silakan pilih penghuni dan kamar terlebih dahulu.');
            bookingSelect.focus();
            return;
        }

        if (tempo < terbit) {
            event.preventDefault();
            alert('Tanggal jatuh tempo tidak boleh sebelum tanggal terbit.');
            return;
        }

        if (
            terbit.substring(0, 7) !== periode ||
            tempo.substring(0, 7) !== periode
        ) {
            event.preventDefault();
            alert(
                'Tanggal terbit dan jatuh tempo harus berada pada periode tagihan yang dipilih.'
            );
            return;
        }

        if (jumlahInput.value.trim() === '') {
            event.preventDefault();
            alert('Jumlah tagihan wajib diisi.');
            jumlahInput.focus();
            return;
        }

        saveBillButton.disabled = true;
        saveBillButton.innerHTML =
            '<i class="bi bi-hourglass-split"></i> Menyimpan...';
    });

})();
</script>
@endpush
