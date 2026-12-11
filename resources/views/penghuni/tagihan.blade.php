@extends('layouts.penghuni')

@section('page-title', 'Tagihan Bulanan')
@section('page-subtitle', 'Pantau tagihan dan lanjutkan pembayaran')

@push('styles')
<style>

        :root {
            --primary: #C69B62;
            --primary-light: #D9B77A;
            --primary-soft: rgba(198,155,98,.13);
            --background: #F5F3EB;
            --surface: #FFFFFF;
            --surface-2: #EAF1EB;
            --surface-3: #E2E9E2;
            --text: #24332D;
            --muted: #75817A;
            --muted-dark: #8A958D;
            --border: rgba(36,72,61,.12);
            --silver: #66756C;
            --danger: #D58F8F;
            --green: #527665;
            --yellow: #D9B77F;
            --blue: #9BB5D1;
            --shadow: 0 12px 34px rgba(28,55,44,.10);
            --sidebar-width: 255px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: var(--background);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
        }

        button, input, select {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            padding: 27px 18px 20px;
            background: #24483D;
            border-right: 1px solid var(--border);
            transition: transform .3s ease;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 0 11px 24px;
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }

        .brand-icon {
            width: 41px;
            height: 41px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            color: var(--primary-light);
            background: var(--primary-soft);
            border: 1px solid rgba(198,164,119,.2);
            font-size: 20px;
            flex-shrink: 0;
        }

        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-light);
            letter-spacing: -.5px;
        }

        .brand-subtitle {
            display: block;
            font-family: 'DM Sans', sans-serif;
            font-size: 8px;
            font-weight: 600;
            letter-spacing: 1.25px;
            color: var(--muted-dark);
            margin-top: 4px;
        }

        .nav-label {
            padding: 25px 13px 12px;
            color: var(--muted-dark);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            flex-shrink: 0;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
            flex-shrink: 0;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            border-radius: 8px;
            color: #AEB7C0;
            font-size: 12px;
            font-weight: 500;
            border-left: 3px solid transparent;
            transition: background .2s ease, color .2s ease, border-color .2s ease;
        }

        .nav-link i {
            width: 19px;
            font-size: 17px;
            text-align: center;
            flex-shrink: 0;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--primary-light);
            background: rgba(198,164,119,.12);
            border-left-color: var(--primary);
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid var(--border);
            flex-shrink: 0;
        }

        .profile-mini {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 11px 8px;
            min-width: 0;
        }

        .avatar {
            width: 39px;
            height: 39px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            color: #F5F3EB;
            background: linear-gradient(135deg, #D9B77A, #A98B62);
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
        }

        .profile-mini > div:last-child {
            min-width: 0;
        }

        .profile-mini strong {
            display: block;
            overflow: hidden;
            color: var(--text);
            font-size: 11px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .profile-mini span {
            color: var(--muted-dark);
            font-size: 10px;
        }

        .logout-component-wrapper {
            width: 100%;
            margin-top: 3px;
        }

        .logout-component-wrapper .kh-logout-trigger {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            padding: 12px 14px;
            color: #AEB7C0;
            background: transparent;
            border: 1px solid transparent;
            border-radius: 8px;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 500;
            text-align: left;
            transition: background-color .15s ease, color .15s ease;
        }

        .logout-component-wrapper .kh-logout-trigger:hover {
            color: var(--danger);
            background: rgba(213,143,143,.1);
            border-color: rgba(213,143,143,.12);
        }

        .logout-component-wrapper .kh-logout-trigger i,
        .logout-component-wrapper .kh-logout-trigger svg {
            width: 17px;
            height: 17px;
            font-size: 17px;
            flex-shrink: 0;
        }

        .main {
            min-height: 100vh;
            margin-left: var(--sidebar-width);
        }

        .topbar {
            height: 76px;
            position: sticky;
            top: 0;
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 38px;
            background: rgba(25,29,34,.91);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(15px);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .page-context small {
            display: block;
            margin-bottom: 3px;
            color: var(--muted-dark);
            font-size: 11px;
        }

        .page-context strong {
            font-size: 14px;
            font-weight: 600;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .topbar-date {
            color: var(--muted);
            font-size: 12px;
        }

        .mobile-menu {
            display: none;
            width: 38px;
            height: 38px;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            border-radius: 9px;
            color: var(--text);
            background: var(--surface);
            font-size: 19px;
        }

        .content {
            width: 100%;
            max-width: 1500px;
            padding: 35px 38px 50px;
            margin: 0 auto;
        }

        .page-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 27px;
        }

        .eyebrow {
            margin-bottom: 9px;
            color: var(--primary);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .page-heading h1 {
            margin-bottom: 8px;
            font-family: 'Playfair Display', serif;
            font-size: clamp(27px, 3vw, 35px);
            font-weight: 600;
            letter-spacing: -.6px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        .heading-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border: 1px solid rgba(198,164,119,.23);
            border-radius: 14px;
            color: var(--primary);
            background: var(--primary-soft);
            font-size: 21px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 25px;
        }

        .summary-card {
            position: relative;
            overflow: hidden;
            padding: 21px 22px;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface);
            box-shadow: var(--shadow);
        }

        .summary-card::after {
            width: 95px;
            height: 95px;
            position: absolute;
            right: -28px;
            bottom: -39px;
            border: 1px solid rgba(198,164,119,.12);
            border-radius: 50%;
            content: "";
        }

        .summary-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 17px;
        }

        .summary-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 500;
        }

        .summary-icon {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 9px;
            color: var(--primary);
            background: var(--primary-soft);
            font-size: 16px;
        }

        .summary-value {
            margin-bottom: 5px;
            font-size: clamp(19px, 2vw, 25px);
            font-weight: 700;
            letter-spacing: -.5px;
        }

        .summary-note {
            color: var(--muted-dark);
            font-size: 11px;
        }

        .notice {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 16px 18px;
            margin-bottom: 25px;
            border: 1px solid rgba(155,181,209,.18);
            border-radius: 11px;
            background: rgba(155,181,209,.07);
        }

        .notice i {
            margin-top: 1px;
            color: var(--blue);
            font-size: 18px;
        }

        .notice strong {
            display: block;
            margin-bottom: 4px;
            color: var(--text);
            font-size: 12px;
        }

        .notice p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        .panel {
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 13px;
            background: var(--surface);
            box-shadow: var(--shadow);
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 21px 23px;
            border-bottom: 1px solid var(--border);
        }

        .panel-title {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            font-weight: 600;
        }

        .panel-subtitle {
            margin-top: 5px;
            color: var(--muted-dark);
            font-size: 11px;
        }

        .filter-area {
            display: grid;
            grid-template-columns: minmax(190px, 1.5fr) minmax(145px, .8fr) minmax(145px, .8fr);
            gap: 11px;
            padding: 17px 23px;
            border-bottom: 1px solid var(--border);
        }

        .search-box {
            position: relative;
        }

        .search-box i {
            position: absolute;
            top: 50%;
            left: 13px;
            color: var(--muted-dark);
            transform: translateY(-50%);
        }

        .form-control {
            width: 100%;
            height: 41px;
            padding: 0 13px;
            outline: none;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            background: var(--surface-2);
            font-size: 12px;
            transition: border .2s ease;
        }

        .search-box .form-control {
            padding-left: 37px;
        }

        .form-control:focus {
            border-color: rgba(198,164,119,.65);
        }

        .form-control::placeholder {
            color: var(--muted-dark);
        }

        select.form-control {
            color-scheme: dark;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .bill-table {
            width: 100%;
            min-width: 690px;
            border-collapse: collapse;
        }

        .bill-table th {
            padding: 14px 18px;
            color: var(--muted-dark);
            background: rgba(255,255,255,.018);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .7px;
            text-align: left;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .bill-table td {
            padding: 16px 18px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 12px;
            vertical-align: middle;
        }

        .bill-table tbody tr {
            transition: background .2s ease;
        }

        .bill-table tbody tr:hover {
            background: rgba(255,255,255,.025);
        }

        .bill-month {
            color: var(--text);
            font-weight: 600;
        }

        .bill-code {
            display: block;
            margin-top: 4px;
            color: var(--muted-dark);
            font-size: 10px;
        }

        .bill-amount {
            color: var(--text);
            font-weight: 700;
            white-space: nowrap;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status::before {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            content: "";
        }

        .status-paid {
            color: var(--green);
            background: rgba(145,174,155,.12);
        }

        .status-pending {
            color: var(--yellow);
            background: rgba(217,183,127,.12);
        }

        .status-overdue {
            color: var(--danger);
            background: rgba(213,143,143,.12);
        }

        .status-unknown {
            color: var(--silver);
            background: rgba(187,196,205,.10);
        }

        .btn-detail {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 11px;
            border: 1px solid rgba(198,164,119,.3);
            border-radius: 7px;
            color: var(--primary-light);
            background: var(--primary-soft);
            font-size: 11px;
            font-weight: 600;
            transition: .2s ease;
        }

        .btn-detail:hover {
            border-color: var(--primary);
            background: rgba(198,164,119,.2);
        }

        .empty-state {
            padding: 55px 20px !important;
            color: var(--muted-dark) !important;
            text-align: center;
        }

        .empty-state i {
            display: block;
            margin-bottom: 12px;
            color: var(--primary);
            font-size: 31px;
        }

        .empty-state strong {
            display: block;
            margin-bottom: 5px;
            color: var(--text);
            font-size: 13px;
        }

        .empty-state span {
            font-size: 11px;
        }

        .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 15px 22px;
            border-top: 1px solid var(--border);
        }

        .table-count {
            color: var(--muted-dark);
            font-size: 11px;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .page-btn {
            min-width: 30px;
            height: 30px;
            padding: 0 8px;
            border: 1px solid var(--border);
            border-radius: 6px;
            color: var(--muted);
            background: var(--surface-2);
            font-size: 11px;
        }

        .page-btn.active {
            border-color: var(--primary);
            color: #F5F3EB;
            background: var(--primary);
            font-weight: 700;
        }

        .page-btn:disabled {
            cursor: not-allowed;
            opacity: .4;
        }

        .overlay {
            position: fixed;
            inset: 0;
            z-index: 200;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background: rgba(0,0,0,.68);
            backdrop-filter: blur(5px);
        }

        .overlay.show {
            display: flex;
        }

        .modal {
            width: 100%;
            max-width: 490px;
            max-height: 90vh;
            overflow-y: auto;
            border: 1px solid var(--border);
            border-radius: 15px;
            background: var(--surface);
            box-shadow: 0 25px 70px rgba(0,0,0,.4);
            animation: modalIn .2s ease;
        }

        @keyframes modalIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 22px;
            border-bottom: 1px solid var(--border);
        }

        .modal-header h3 {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            font-weight: 600;
        }

        .modal-close {
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--muted);
            background: var(--surface-2);
            font-size: 17px;
        }

        .modal-body {
            padding: 22px;
        }

        .detail-highlight {
            padding: 17px;
            margin-bottom: 18px;
            border: 1px solid rgba(198,164,119,.2);
            border-radius: 10px;
            background: var(--primary-soft);
            text-align: center;
        }

        .detail-highlight span {
            display: block;
            margin-bottom: 7px;
            color: var(--muted);
            font-size: 11px;
        }

        .detail-highlight strong {
            color: var(--primary-light);
            font-size: 25px;
            font-weight: 700;
        }

        .detail-list {
            display: flex;
            flex-direction: column;
            gap: 0;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
            font-size: 12px;
        }

        .detail-row span {
            color: var(--muted);
        }

        .detail-row strong {
            color: var(--text);
            text-align: right;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            padding: 16px 22px;
            border-top: 1px solid var(--border);
        }

        .btn {
            min-height: 39px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 0 16px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            transition: .2s ease;
        }

        .btn-primary {
            color: #F5F3EB;
            background: var(--primary);
        }

        .btn-primary:hover {
            background: var(--primary-light);
        }

        .btn-secondary {
            border-color: var(--border);
            color: var(--muted);
            background: var(--surface-2);
        }

        .btn-secondary:hover {
            color: var(--text);
            background: var(--surface-3);
        }

        .method-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 13px;
        }

        .method-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px;
            border: 1px solid var(--border);
            border-radius: 9px;
            background: var(--surface-2);
        }

        .method-item i {
            color: var(--primary);
            font-size: 19px;
        }

        .method-item strong {
            display: block;
            margin-bottom: 3px;
            color: var(--text);
            font-size: 12px;
        }

        .method-item small {
            color: var(--muted-dark);
            font-size: 10px;
        }

        .payment-warning {
            padding: 12px;
            margin-top: 15px;
            border: 1px solid rgba(217,183,127,.2);
            border-radius: 8px;
            color: var(--yellow);
            background: rgba(217,183,127,.07);
            font-size: 11px;
            line-height: 1.6;
        }

        .btn-disabled {
            cursor: not-allowed;
            opacity: .45;
        }

        .toast {
            position: fixed;
            right: 25px;
            bottom: 25px;
            z-index: 300;
            max-width: calc(100vw - 40px);
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 13px 17px;
            border: 1px solid var(--border);
            border-radius: 9px;
            color: var(--text);
            background: var(--surface-2);
            box-shadow: var(--shadow);
            font-size: 12px;
            opacity: 0;
            pointer-events: none;
            transform: translateY(10px);
            transition: .25s ease;
        }

        .toast.show {
            opacity: 1;
            transform: translateY(0);
        }

        .toast i {
            color: var(--primary);
            font-size: 17px;
        }

        .sidebar-backdrop {
            display: none;
        }

        @media (max-width: 1100px) {
            .content {
                padding-right: 25px;
                padding-left: 25px;
            }

            .topbar {
                padding-right: 25px;
                padding-left: 25px;
            }

            .summary-card {
                padding: 18px;
            }
        }

        @media (max-width: 850px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-backdrop.show {
                position: fixed;
                inset: 0;
                z-index: 90;
                display: block;
                background: rgba(0,0,0,.55);
            }

            .main {
                margin-left: 0;
            }

            .mobile-menu {
                display: inline-flex;
            }

            .summary-grid {
                gap: 12px;
            }

            .filter-area {
                grid-template-columns: 1fr 1fr;
            }

            .search-box {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 580px) {
            .topbar {
                height: 65px;
                padding: 0 17px;
            }

            .topbar-date {
                display: none;
            }

            .content {
                padding: 26px 16px 35px;
            }

            .page-heading {
                margin-bottom: 21px;
            }

            .page-heading h1 {
                font-size: 27px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .summary-card {
                padding: 16px 18px;
            }

            .summary-top {
                margin-bottom: 10px;
            }

            .summary-value {
                font-size: 22px;
            }

            .panel-header {
                align-items: flex-start;
                padding: 18px;
            }

            .filter-area {
                grid-template-columns: 1fr;
                padding: 15px 17px;
            }

            .search-box {
                grid-column: auto;
            }

            .table-footer {
                align-items: flex-start;
                flex-direction: column;
                padding: 14px 17px;
            }

            .pagination {
                align-self: flex-end;
            }

            .notice {
                padding: 13px;
            }

            .overlay {
                align-items: flex-end;
                padding: 0;
            }

            .modal {
                max-width: 100%;
                max-height: 88vh;
                border-radius: 16px 16px 0 0;
            }

            .toast {
                right: 15px;
                bottom: 15px;
            }
        }

        .pay-option-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            padding: 4px;
            border-radius: 10px;
            background: #F5F3EB;
            border: 1px solid var(--border);
        }

        .pay-option-item {
            position: relative;
        }

        .pay-option-item input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .pay-option-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 9px 12px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            cursor: pointer;
            border: 1px solid transparent;
            transition: background .2s ease, color .2s ease, border-color .2s ease;
            user-select: none;
        }

        .pay-option-item input[type="radio"]:checked + .pay-option-label {
            background: rgba(198,164,119,.18);
            color: var(--primary-light);
            border-color: rgba(198,164,119,.45);
        }

        .pay-option-item input[type="radio"]:disabled + .pay-option-label {
            opacity: .45;
            cursor: not-allowed;
        }

        .form-control[readonly] {
            background: #F5F3EB;
            color: var(--primary-light);
            border-color: rgba(198,164,119,.28);
            cursor: not-allowed;
        }

        .form-control.is-invalid {
            border-color: var(--danger);
            box-shadow: 0 0 0 3px rgba(213,143,143,.15);
        }

        .field-error-inline {
            display: none;
            margin-top: 5px;
            font-size: 11px;
            color: #F3B3B3;
            line-height: 1.45;
        }

        .field-error-inline.show {
            display: block;
        }

        .installment-section {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid var(--border);
        }

        .installment-title {
            font-size: 12px;
            font-weight: 700;
            color: var(--primary-light);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .installment-list {
            display: grid;
            gap: 8px;
        }

        .installment-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 9px;
            background: var(--surface-2);
            border: 1px solid var(--border);
            font-size: 12px;
        }

        .installment-meta {
            display: grid;
            gap: 2px;
        }

        .installment-meta strong {
            color: var(--text);
            font-size: 12.5px;
        }

        .installment-meta small {
            color: var(--muted);
            font-size: 11px;
        }

        .installment-right {
            text-align: right;
            display: grid;
            gap: 3px;
            justify-items: end;
        }

        .installment-amount {
            font-weight: 700;
            color: var(--primary-light);
        }

        .installment-links {
            display: inline-flex;
            gap: 8px;
            font-size: 11px;
        }

        .installment-links a {
            color: var(--primary-light);
            text-decoration: underline;
        }

        @media (max-width: 360px) {
            .content {
                padding-right: 12px;
                padding-left: 12px;
            }

            .page-heading h1 {
                font-size: 24px;
            }

            .heading-icon {
                width: 40px;
                height: 40px;
            }

            .topbar {
                padding-right: 12px;
                padding-left: 12px;
            }

            .modal-body {
                padding: 17px;
            }

            .modal-header,
            .modal-footer {
                padding-right: 17px;
                padding-left: 17px;
            }
        }
    
/* Shared KosHaven Penghuni palette */
:root { --primary:#24483D; --primary-light:#527665; --primary-soft:rgba(36,72,61,.10); --background:#F5F3EB; --sidebar:#24483D; --sidebar-bg:#24483D; --surface:#FFFFFF; --surface-2:#EAF1EB; --surface-3:#E2E9E2; --text:#24332D; --muted:#75817A; --muted-dark:#8A958D; --border:rgba(36,72,61,.12); --silver:#66756C; --green:#527665; --yellow:#C69B62; --shadow:0 18px 50px rgba(28,55,44,.10); }
body { background:#F5F3EB !important; color:#24332D !important; }

</style>
@endpush

@section('content')
@php
    $daftarTagihan = collect($tagihans ?? []);
    $bankAccountList = collect($bankAccounts ?? []);
    $totalTagihan = (int) ($ringkasan['total_nominal'] ?? $daftarTagihan->sum('jumlah'));
    $totalLunas = (int) ($ringkasan['total_terbayar'] ?? $daftarTagihan->where('status', 'lunas')->sum('jumlah'));
    $totalBelumLunas = (int) ($ringkasan['total_sisa'] ?? $daftarTagihan->sum('sisa'));
    $jumlahBelumLunas = $daftarTagihan
        ->whereIn('status', ['belum_dibayar', 'dibayar_sebagian', 'terlambat', 'menunggu_verifikasi'])
        ->count();
    $tagihanJson = $daftarTagihan->values();
@endphp








    <section class="content">

        <div class="page-heading">
            <div>
                <div class="eyebrow">Informasi Keuangan</div>
                <h1>Tagihan Bulanan</h1>
                <p>
                    Pantau tagihan sewa kos dan informasi pembayaran bulanan
                    Anda melalui halaman ini.
                </p>
            </div>

            <div class="heading-icon">
                <i class="bi bi-receipt-cutoff"></i>
            </div>
        </div>

        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-top">
                    <span class="summary-label">Total Tagihan</span>
                    <div class="summary-icon">
                        <i class="bi bi-wallet2"></i>
                    </div>
                </div>

                <div class="summary-value">
                    Rp {{ number_format($totalTagihan, 0, ',', '.') }}
                </div>

                <div class="summary-note">Akumulasi seluruh tagihan Anda</div>
            </div>

            <div class="summary-card">
                <div class="summary-top">
                    <span class="summary-label">Sudah Dibayar</span>
                    <div class="summary-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>

                <div class="summary-value">
                    Rp {{ number_format($totalLunas, 0, ',', '.') }}
                </div>

                <div class="summary-note">Total tagihan yang telah lunas</div>
            </div>

            <div class="summary-card">
                <div class="summary-top">
                    <span class="summary-label">Belum Dibayar</span>
                    <div class="summary-icon">
                        <i class="bi bi-clock-history"></i>
                    </div>
                </div>

                <div class="summary-value">
                    Rp {{ number_format($totalBelumLunas, 0, ',', '.') }}
                </div>

                <div class="summary-note">
                    {{ $jumlahBelumLunas }} tagihan masih perlu diselesaikan
                </div>
            </div>
        </div>

        <div class="notice">
            <i class="bi bi-info-circle-fill"></i>
            <div>
                <strong>Informasi Pembayaran</strong>
                <p>
                    Silakan periksa nominal dan tanggal jatuh tempo pada setiap
                    tagihan. Pastikan pembayaran dilakukan sesuai informasi
                    yang diberikan oleh pengelola kos.
                </p>
            </div>
        </div>

        <section class="panel">
            <div class="panel-header">
                <div>
                    <div class="panel-title">Daftar Tagihan</div>
                    <div class="panel-subtitle">
                        Informasi seluruh tagihan bulanan Anda
                    </div>
                </div>
            </div>

            <div class="filter-area">
                <div class="search-box">
                    <i class="bi bi-search"></i>
                    <input
                        type="text"
                        class="form-control"
                        id="searchInput"
                        placeholder="Cari tagihan atau bulan..."
                        autocomplete="off"
                    >
                </div>

                <select class="form-control" id="statusFilter">
                    <option value="">Semua Status</option>
                    <option value="lunas">Lunas</option>
                    <option value="menunggu_verifikasi">Menunggu Pembayaran Midtrans</option>
                    <option value="dibayar_sebagian">Dicicil</option>
                    <option value="belum_dibayar">Belum Bayar</option>
                    <option value="terlambat">Terlambat</option>
                </select>

                <select class="form-control" id="monthFilter">
                    <option value="">Semua Bulan</option>
                    @foreach ($daftarTagihan->pluck('bulan')->filter()->unique() as $bulan)
                        <option value="{{ strtolower($bulan) }}">
                            {{ $bulan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="table-wrap">
                <table class="bill-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Periode Tagihan</th>
                            <th>Jumlah Tagihan</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="billTableBody">
                        @forelse ($daftarTagihan as $index => $tagihan)
                            <tr
                                class="bill-row"
                                data-id="{{ $tagihan['id'] }}"
                                data-code="{{ strtolower($tagihan['kode']) }}"
                                data-month="{{ strtolower($tagihan['bulan']) }}"
                                data-status="{{ $tagihan['status'] }}"
                            >
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <span class="bill-month">
                                        {{ $tagihan['bulan'] }} {{ $tagihan['tahun'] }}
                                    </span>
                                    <span class="bill-code">
                                        {{ $tagihan['kode'] }}
                                    </span>
                                </td>

                                <td>
                                    <span class="bill-amount">
                                        Rp {{ number_format($tagihan['jumlah'], 0, ',', '.') }}
                                    </span>
                                </td>

                                <td>
                                    {{ $tagihan['jatuh_tempo']
                                        ? \Carbon\Carbon::parse($tagihan['jatuh_tempo'])->translatedFormat('d F Y')
                                        : '-' }}
                                </td>

                                <td>
                                    @if ($tagihan['status'] === 'lunas')
                                        <span class="status status-paid">Lunas</span>
                                    @elseif ($tagihan['status'] === 'terlambat')
                                        <span class="status status-overdue">Terlambat</span>
                                    @else
                                        <span class="status status-pending">Belum Dibayar</span>
                                    @endif
                                </td>

                                <td>
                                    <button
                                        type="button"
                                        class="btn-detail"
                                        onclick="showDetail({{ $index }})"
                                    >
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-state">
                                    <i class="bi bi-receipt"></i>
                                    <strong>Belum Ada Tagihan</strong>
                                    <span>Tagihan bulanan Anda akan ditampilkan di sini.</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div class="table-count" id="tableCount">
                    Menampilkan {{ $daftarTagihan->count() }} tagihan
                </div>

                <div class="pagination" id="pagination"></div>
            </div>
        </section>

    </section>


<!-- MODAL DETAIL TAGIHAN -->
<div class="overlay" id="detailModal">
    <div class="modal">
        <div class="modal-header">
            <h3>Detail Tagihan</h3>
            <button class="modal-close" type="button" onclick="closeModal('detailModal')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="modal-body">
            <div class="detail-highlight">
                <span>Total Tagihan</span>
                <strong id="detailAmount">Rp 0</strong>
            </div>

            <div class="detail-list">
                <div class="detail-row">
                    <span>Kode Tagihan</span>
                    <strong id="detailCode">-</strong>
                </div>

                <div class="detail-row">
                    <span>Periode</span>
                    <strong id="detailPeriod">-</strong>
                </div>

                <div class="detail-row">
                    <span>Tanggal Jatuh Tempo</span>
                    <strong id="detailDueDate">-</strong>
                </div>

                <div class="detail-row">
                    <span>Status</span>
                    <strong id="detailStatus">-</strong>
                </div>

                <div class="detail-row">
                    <span>Tanggal Pembayaran</span>
                    <strong id="detailPaidDate">-</strong>
                </div>

                <div class="detail-row">
                    <span>Metode Pembayaran</span>
                    <strong id="detailMethod">-</strong>
                </div>

                <div class="detail-row">
                    <span>Sudah Terbayar</span>
                    <strong id="detailTerbayar">Rp 0</strong>
                </div>

                <div class="detail-row">
                    <span>Sisa Tagihan</span>
                    <strong id="detailSisa">Rp 0</strong>
                </div>

                <div class="detail-row">
                    <span>Bukti Pembayaran</span>
                    <strong id="detailProof">-</strong>
                </div>

                <div class="detail-row">
                    <span>Keterangan</span>
                    <strong id="detailDescription">-</strong>
                </div>
            </div>

            <div class="installment-section" id="detailInstallmentSection">
                <div class="installment-title">
                    <span><i class="bi bi-clock-history"></i> Riwayat Cicilan / Pembayaran</span>
                    <small id="detailInstallmentCount" style="color:var(--muted);font-weight:500;">0 transaksi</small>
                </div>
                <div class="installment-list" id="detailInstallmentList"></div>
            </div>
        </div>

        <div class="modal-footer">
            <button class="btn btn-secondary" type="button" onclick="closeModal('detailModal')">
                Tutup
            </button>

            <button class="btn btn-primary" type="button" id="payButton" onclick="openPaymentModal()" style="background:#0D9488;border-color:#0D9488;">
                <i class="bi bi-credit-card-2-front"></i>
                Bayar via Midtrans
            </button>
        </div>
    </div>
</div>

<!-- MODAL FORM PEMBAYARAN TAGIHAN -->
<div class="overlay" id="paymentModal">
    <div class="modal" style="max-width:560px;">
        <div class="modal-header">
            <h3>Bayar Tagihan KosHaven</h3>
            <button class="modal-close" type="button" onclick="closeModal('paymentModal')">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form id="paymentForm">
            <div class="modal-body" style="max-height:70vh;overflow-y:auto;">
                <div class="detail-highlight" style="margin-bottom:14px;">
                    <span id="payModalLabel">Sisa Tagihan</span>
                    <strong id="payModalSisa">Rp 0</strong>
                </div>

                <div style="padding:12px 14px;border-radius:12px;background:rgba(13,148,136,.10);border:1px solid rgba(13,148,136,.30);margin-bottom:16px;font-size:12.5px;line-height:1.55;">
                    <strong style="display:flex;align-items:center;gap:6px;color:#0F766E;margin-bottom:4px;">
                        <i class="bi bi-shield-check"></i>
                        Pembayaran Otomatis via Midtrans
                    </strong>
                    <span style="color:var(--muted);">
                        Mendukung QRIS, Virtual Account (BCA, BRI, BNI, Mandiri), GoPay, ShopeePay, dan Kartu. Verifikasi &amp; penerbitan kuitansi berjalan <strong>otomatis</strong> tanpa menunggu persetujuan admin.
                        @if(empty($midtransConfig['is_production']))
                            <br>Mode Uji Sandbox: setelah menyalin nomor VA/QR, selesaikan pembayaran di
                            <a href="https://simulator.sandbox.midtrans.com/" target="_blank" rel="noopener noreferrer" style="color:#0D9488;font-weight:700;text-decoration:underline;">Midtrans Payment Simulator</a>
                            lalu kembali ke halaman ini (status akan otomatis diperbarui).
                        @endif
                    </span>
                </div>

                <div style="display:grid;gap:12px;">
                    <div>
                        <label style="display:block;font-size:12px;color:var(--muted);margin-bottom:6px;font-weight:600;">
                            Opsi Pembayaran <span style="color:var(--danger)">*</span>
                        </label>
                        <div class="pay-option-group" role="radiogroup" aria-label="Pilih opsi pembayaran">
                            <div class="pay-option-item">
                                <input type="radio" id="payOptionLunas" name="opsi_pembayaran" value="lunas" checked>
                                <label class="pay-option-label" for="payOptionLunas">
                                    <i class="bi bi-check2-circle"></i>
                                    Bayar Lunas
                                </label>
                            </div>
                            <div class="pay-option-item">
                                <input type="radio" id="payOptionCicil" name="opsi_pembayaran" value="cicil">
                                <label class="pay-option-label" for="payOptionCicil">
                                    <i class="bi bi-pie-chart"></i>
                                    Bayar Cicil
                                </label>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="payAmount" style="display:block;font-size:12px;color:var(--muted);margin-bottom:6px;font-weight:600;">
                            Nominal Pembayaran (Rp) <span style="color:var(--danger)">*</span>
                        </label>
                        <input
                            type="number"
                            id="payAmount"
                            name="jumlah_bayar"
                            class="form-control"
                            style="width:100%;"
                            min="1"
                            step="1"
                            required
                            readonly
                        >
                        <small id="payAmountHint" style="display:block;margin-top:4px;font-size:11px;color:var(--muted);">
                            Nominal otomatis mengikuti sisa tagihan.
                        </small>
                        <small id="payAmountError" class="field-error-inline" role="alert"></small>
                    </div>

                    <div id="paymentFormError" style="display:none;padding:10px 12px;border-radius:10px;background:rgba(213,143,143,.14);border:1px solid rgba(213,143,143,.35);color:#F3C2C2;font-size:12px;line-height:1.5;"></div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" onclick="closeModal('paymentModal')">
                    Batal
                </button>

                <button class="btn btn-primary" type="submit" id="submitPaymentBtn" style="background:#0D9488;border-color:#0D9488;">
                    <i class="bi bi-credit-card-2-front"></i>
                    Bayar Sekarang via Midtrans
                </button>
            </div>
        </form>
    </div>
</div>

<div class="toast" id="toast">
    <i class="bi bi-info-circle"></i>
    <span id="toastMessage">Informasi</span>
</div>

@if(!empty($midtransConfig['enabled']) && !empty($midtransConfig['client_key']))
<script src="{{ $midtransConfig['snap_script_url'] }}" data-client-key="{{ $midtransConfig['client_key'] }}"></script>
@endif

<script>
    /* =========================================================
       DATA TAGIHAN
    ========================================================= */

    const tagihanData = @json($tagihanJson);
    const bankAccounts = @json($bankAccountList);
    const midtransConfig = @json($midtransConfig ?? ['enabled' => false]);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    let currentTagihanIndex = null;
    let currentPage = 1;
    const rowsPerPage = 7;

    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const monthFilter = document.getElementById('monthFilter');
    const tableBody = document.getElementById('billTableBody');
    const tableCount = document.getElementById('tableCount');
    const pagination = document.getElementById('pagination');

    function formatRupiah(value) {
        return 'Rp ' + Number(value || 0).toLocaleString('id-ID');
    }

    function formatTanggal(value) {
        if (!value) return '-';

        const date = new Date(value);

        if (Number.isNaN(date.getTime())) return '-';

        return new Intl.DateTimeFormat('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        }).format(date);
    }

    function statusLabel(status) {
        if (status === 'lunas') return 'Lunas';
        if (status === 'menunggu_verifikasi') return 'Menunggu Pembayaran Midtrans';
        if (status === 'dibayar_sebagian') return 'Dicicil';
        if (status === 'terlambat') return 'Terlambat';
        if (status === 'belum_dibayar' || status === 'belum dibayar') return 'Belum Bayar';

        return 'Belum Bayar';
    }

    function statusClass(status) {
        if (status === 'lunas') return 'status-paid';
        if (status === 'terlambat') return 'status-overdue';
        if (status === 'menunggu_verifikasi' || status === 'dibayar_sebagian') return 'status-pending';

        return 'status-pending';
    }

    /* =========================================================
       FILTER DAN PENCARIAN
    ========================================================= */

    function getFilteredBills() {
        const keyword = searchInput.value.trim().toLowerCase();
        const selectedStatus = statusFilter.value;
        const selectedMonth = monthFilter.value;

        return tagihanData.filter(item => {
            const searchText = `${item.kode} ${item.bulan} ${item.tahun}`.toLowerCase();

            const matchSearch = searchText.includes(keyword);
            const matchStatus = !selectedStatus || item.status === selectedStatus;
            const matchMonth = !selectedMonth ||
                String(item.bulan).toLowerCase() === selectedMonth;

            return matchSearch && matchStatus && matchMonth;
        });
    }

    function renderTable() {
        const filtered = getFilteredBills();
        const totalPages = Math.max(1, Math.ceil(filtered.length / rowsPerPage));

        if (currentPage > totalPages) currentPage = totalPages;

        const start = (currentPage - 1) * rowsPerPage;
        const visibleItems = filtered.slice(start, start + rowsPerPage);

        if (visibleItems.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="empty-state">
                        <i class="bi bi-search"></i>
                        <strong>Tagihan Tidak Ditemukan</strong>
                        <span>Coba ubah kata kunci atau filter pencarian Anda.</span>
                    </td>
                </tr>
            `;
        } else {
            tableBody.innerHTML = visibleItems.map((item, index) => {
                const originalIndex = tagihanData.findIndex(
                    bill => String(bill.id) === String(item.id)
                );

                return `
                    <tr>
                        <td>${start + index + 1}</td>

                        <td>
                            <span class="bill-month">
                                ${escapeHTML(item.bulan)} ${escapeHTML(item.tahun)}
                            </span>
                            <span class="bill-code">
                                ${escapeHTML(item.kode)}
                            </span>
                        </td>

                        <td>
                            <span class="bill-amount">
                                ${formatRupiah(item.jumlah)}
                            </span>
                        </td>

                        <td>${formatTanggal(item.jatuh_tempo)}</td>

                        <td>
                            <span class="status ${statusClass(item.status)}">
                                ${statusLabel(item.status)}
                            </span>
                        </td>

                        <td>
                            <button
                                type="button"
                                class="btn-detail"
                                onclick="showDetail(${originalIndex})"
                            >
                                <i class="bi bi-eye"></i>
                                Detail
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        tableCount.textContent = filtered.length
            ? `Menampilkan ${visibleItems.length} dari ${filtered.length} tagihan`
            : 'Tidak ada tagihan yang ditemukan';

        renderPagination(totalPages);
    }

    function renderPagination(totalPages) {
        pagination.innerHTML = '';

        const prev = document.createElement('button');
        prev.type = 'button';
        prev.className = 'page-btn';
        prev.innerHTML = '<i class="bi bi-chevron-left"></i>';
        prev.disabled = currentPage === 1;
        prev.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                renderTable();
            }
        });

        pagination.appendChild(prev);

        for (let page = 1; page <= totalPages; page++) {
            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'page-btn' + (page === currentPage ? ' active' : '');
            button.textContent = page;

            button.addEventListener('click', () => {
                currentPage = page;
                renderTable();
            });

            pagination.appendChild(button);
        }

        const next = document.createElement('button');
        next.type = 'button';
        next.className = 'page-btn';
        next.innerHTML = '<i class="bi bi-chevron-right"></i>';
        next.disabled = currentPage === totalPages;
        next.addEventListener('click', () => {
            if (currentPage < totalPages) {
                currentPage++;
                renderTable();
            }
        });

        pagination.appendChild(next);
    }

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[character]);
    }

    searchInput.addEventListener('input', () => {
        currentPage = 1;
        renderTable();
    });

    statusFilter.addEventListener('change', () => {
        currentPage = 1;
        renderTable();
    });

    monthFilter.addEventListener('change', () => {
        currentPage = 1;
        renderTable();
    });

    /* =========================================================
       MODAL DETAIL TAGIHAN
    ========================================================= */

    function showDetail(index) {
        const item = tagihanData[index];

        if (!item) {
            showToast('Data tagihan tidak ditemukan.');
            return;
        }

        currentTagihanIndex = index;

        document.getElementById('detailAmount').textContent =
            formatRupiah(item.jumlah);

        document.getElementById('detailCode').textContent =
            item.kode || '-';

        document.getElementById('detailPeriod').textContent =
            `${item.bulan || '-'} ${item.tahun || ''}`.trim();

        document.getElementById('detailDueDate').textContent =
            formatTanggal(item.jatuh_tempo);

        document.getElementById('detailStatus').textContent =
            statusLabel(item.status);

        document.getElementById('detailPaidDate').textContent =
            formatTanggal(item.tanggal_bayar);

        document.getElementById('detailMethod').textContent =
            item.metode || '-';

        document.getElementById('detailTerbayar').textContent =
            formatRupiah(item.terbayar ?? 0);

        document.getElementById('detailSisa').textContent =
            formatRupiah(item.sisa ?? item.jumlah);

        const proofEl = document.getElementById('detailProof');
        if (item.bukti_url) {
            proofEl.innerHTML = `<a href="${escapeHTML(item.bukti_url)}" target="_blank" rel="noopener noreferrer" style="color:var(--primary-light);text-decoration:underline;">Lihat Bukti <i class="bi bi-box-arrow-up-right"></i></a>`;
        } else {
            proofEl.textContent = 'Belum ada bukti';
        }

        document.getElementById('detailDescription').textContent =
            item.alasan_tolak
                ? `${item.keterangan || '-'} (Ditolak: ${item.alasan_tolak})`
                : (item.keterangan || '-');

        const historyList = document.getElementById('detailInstallmentList');
        const historyCount = document.getElementById('detailInstallmentCount');
        const cicilans = Array.isArray(item.riwayat_cicilan) ? item.riwayat_cicilan : [];
        historyCount.textContent = `${cicilans.length} transaksi`;

        if (cicilans.length === 0) {
            historyList.innerHTML = `
                <div style="padding:12px;border-radius:9px;background:var(--surface-2);border:1px dashed var(--border);color:var(--muted);font-size:11.5px;text-align:center;">
                    Belum ada riwayat pembayaran atau cicilan untuk tagihan ${escapeHTML(item.kode || '')}.
                </div>
            `;
        } else {
            historyList.innerHTML = cicilans.map(c => {
                const links = [];
                if (c.bukti_url) {
                    links.push(`<a href="${escapeHTML(c.bukti_url)}" target="_blank" rel="noopener noreferrer">Bukti</a>`);
                }
                if (c.kuitansi_url) {
                    links.push(`<a href="${escapeHTML(c.kuitansi_url)}" target="_blank" rel="noopener noreferrer">Kuitansi</a>`);
                }
                if (c.midtrans_snap_token || c.midtrans_redirect_url) {
                    links.push(`<a href="javascript:void(0)" onclick="continueMidtransPayment('${escapeHTML(c.midtrans_snap_token || '')}', '${escapeHTML(c.midtrans_check_url || '')}', '${escapeHTML(c.midtrans_redirect_url || '')}')" style="color:#0D9488;font-weight:600;">Lanjutkan Bayar</a>`);
                }
                if (c.midtrans_check_url && !midtransConfig?.is_production) {
                    links.push(`<a href="javascript:void(0)" onclick="openMidtransSimulator('${escapeHTML(c.midtrans_check_url)}')" style="color:#2563EB;font-weight:600;">Bayar di Simulator</a>`);
                }
                if (c.midtrans_check_url) {
                    links.push(`<a href="javascript:void(0)" onclick="checkMidtransStatus('${escapeHTML(c.midtrans_check_url)}')" style="color:#F48120;font-weight:600;">Cek Status Midtrans</a>`);
                }
                if (c.midtrans_cancel_url) {
                    links.push(`<a href="javascript:void(0)" onclick="cancelMidtransTransaction('${escapeHTML(c.midtrans_cancel_url)}')" style="color:#DC2626;font-weight:600;">Batalkan</a>`);
                }

                return `
                    <div class="installment-item">
                        <div class="installment-meta">
                            <strong>${formatTanggal(c.tanggal)}</strong>
                            <small>${escapeHTML(c.metode || '-')} · ${escapeHTML(c.status_label || c.status || '-')}</small>
                        </div>
                        <div class="installment-right">
                            <span class="installment-amount">${formatRupiah(c.jumlah)}</span>
                            ${links.length ? `<div class="installment-links">${links.join(' · ')}</div>` : ''}
                        </div>
                    </div>
                `;
            }).join('');
        }

        const payButton = document.getElementById('payButton');

        if (item.bisa_bayar) {
            payButton.style.display = 'inline-flex';
        } else {
            payButton.style.display = 'none';
        }

        openModal('detailModal');
    }

    async function payWithMidtrans() {
        if (currentTagihanIndex === null) return;
        const item = tagihanData[currentTagihanIndex];
        if (!item || !item.midtrans_url) return;

        const btn = document.getElementById('midtransPayButton');
        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Menghubungkan Midtrans...';

        try {
            const response = await fetch(item.midtrans_url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({}),
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                showToast(data.message || 'Gagal memulai pembayaran Midtrans.');
                return;
            }

            if (window.snap && data.snap_token && data.client_key) {
                closeModal('detailModal');
                window.snap.pay(data.snap_token, {
                    onSuccess: function () {
                        checkMidtransStatus(data.check_status_url);
                    },
                    onPending: function () {
                        showToast('Transaksi Midtrans dibuat (Pending). Selesaikan pembayaran lalu klik Cek Status.');
                        setTimeout(() => window.location.reload(), 1200);
                    },
                    onError: function () {
                        showToast('Terjadi kesalahan pada pembayaran Midtrans.');
                    },
                    onClose: function () {
                        showToast('Popup Midtrans ditutup. Anda bisa melanjutkan atau cek status di riwayat pembayaran.');
                        setTimeout(() => window.location.reload(), 1000);
                    },
                });
            } else if (data.redirect_url) {
                window.location.href = data.redirect_url;
            } else {
                showToast('URL pembayaran Midtrans tidak tersedia.');
            }
        } catch (err) {
            showToast('Gagal terhubung ke server Midtrans.');
        } finally {
            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    }

    let pendingSimulatorSyncUrl = null;

    function openMidtransSimulator(checkUrl) {
        pendingSimulatorSyncUrl = checkUrl;
        window.open('https://simulator.sandbox.midtrans.com/', '_blank', 'noopener');
        showToast('Simulator Midtrans dibuka. Setelah klik Pay di simulator, kembali ke tab ini agar status otomatis terbayar.');
    }

    async function autoSyncAfterReturn() {
        if (!pendingSimulatorSyncUrl) return;
        const url = pendingSimulatorSyncUrl;
        pendingSimulatorSyncUrl = null;
        await checkMidtransStatus(url);
    }

    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'visible' && pendingSimulatorSyncUrl) {
            autoSyncAfterReturn();
        }
    });

    window.addEventListener('focus', () => {
        if (pendingSimulatorSyncUrl) {
            autoSyncAfterReturn();
        }
    });

    function ensureSnapScriptLoaded(clientKey) {
        return new Promise((resolve) => {
            if (window.snap) {
                resolve(true);
                return;
            }
            if (!clientKey || !midtransConfig?.snap_script_url) {
                resolve(false);
                return;
            }
            const existing = document.querySelector('script[data-midtrans-snap]');
            if (existing) {
                existing.addEventListener('load', () => resolve(Boolean(window.snap)));
                existing.addEventListener('error', () => resolve(false));
                return;
            }
            const script = document.createElement('script');
            script.src = midtransConfig.snap_script_url;
            script.setAttribute('data-client-key', clientKey);
            script.setAttribute('data-midtrans-snap', '1');
            script.onload = () => resolve(Boolean(window.snap));
            script.onerror = () => resolve(false);
            document.head.appendChild(script);
        });
    }

    async function openSnapPopup(snapToken, checkStatusUrl, redirectUrl, clientKey) {
        const key = clientKey || midtransConfig?.client_key || '';
        const loaded = snapToken && key ? await ensureSnapScriptLoaded(key) : false;

        if (loaded && window.snap && snapToken) {
            closeModal('detailModal');
            closeModal('paymentModal');
            window.snap.pay(snapToken, {
                onSuccess: function () {
                    if (checkStatusUrl) {
                        checkMidtransStatus(checkStatusUrl);
                    } else {
                        window.location.reload();
                    }
                },
                onPending: function () {
                    showToast('Transaksi Midtrans dibuat (Pending). Selesaikan pembayaran Anda.');
                    setTimeout(() => window.location.reload(), 1000);
                },
                onError: function () {
                    showToast('Terjadi kesalahan pada pembayaran Midtrans.');
                },
                onClose: function () {
                    showToast('Popup Midtrans ditutup. Anda bisa melanjutkan atau membatalkan transaksi di riwayat.');
                    setTimeout(() => window.location.reload(), 900);
                },
            });
            return true;
        }

        if (redirectUrl) {
            window.location.href = redirectUrl;
            return true;
        }

        return false;
    }

    function continueMidtransPayment(snapToken, checkStatusUrl, redirectUrl) {
        openSnapPopup(snapToken, checkStatusUrl, redirectUrl, midtransConfig?.client_key || '');
    }

    async function checkMidtransStatus(url) {
        if (!url) return;
        showToast('Mengecek status pembayaran ke Midtrans...');

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            });

            const data = await response.json();
            showToast(data.message || 'Status pembayaran telah diperbarui.');
            setTimeout(() => window.location.reload(), 1000);
        } catch (err) {
            showToast('Gagal mengecek status pembayaran Midtrans.');
        }
    }

    async function cancelMidtransTransaction(url) {
        if (!url) return;
        if (!confirm('Batalkan transaksi Midtrans ini agar Anda dapat membuat pembayaran baru?')) {
            return;
        }

        showToast('Membatalkan transaksi Midtrans...');

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            });

            const data = await response.json();
            showToast(data.message || 'Transaksi Midtrans dibatalkan.');
            setTimeout(() => window.location.reload(), 1000);
        } catch (err) {
            showToast('Gagal membatalkan transaksi Midtrans.');
        }
    }

    /* =========================================================
       METODE & FORM PEMBAYARAN (BACKEND TERHUBUNG)
    ========================================================= */

    function renderPaymentMethods() {
        const container = document.getElementById('paymentMethodList');

        if (!Array.isArray(bankAccounts) || bankAccounts.length === 0) {
            container.innerHTML = `
                <div class="method-item">
                    <i class="bi bi-cash-stack"></i>
                    <div>
                        <strong>Pembayaran Tunai / Hubungi Pengelola KosHaven</strong>
                        <small>Rekening bank belum dikonfigurasi, silakan gunakan metode Tunai.</small>
                    </div>
                </div>
            `;
            return;
        }

        container.innerHTML = bankAccounts.map(bank => `
            <div class="method-item" style="justify-content:space-between;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <i class="bi bi-bank"></i>
                    <div>
                        <strong>${escapeHTML(bank.nama_bank)} - ${escapeHTML(bank.nomor_rekening)}</strong>
                        <small>a.n. ${escapeHTML(bank.atas_nama)}</small>
                    </div>
                </div>
            </div>
        `).join('');
    }

    function syncProofRequirement() {
        const method = document.getElementById('payMethod').value;
        const proofInput = document.getElementById('payProof');
        const mark = document.getElementById('proofRequiredMark');
        const bankList = document.getElementById('paymentMethodList');
        const needsProof = method === 'transfer' || method === 'qris';

        proofInput.required = needsProof;
        mark.style.display = needsProof ? 'inline' : 'none';
        if (bankList) {
            bankList.style.display = method === 'transfer' ? '' : 'none';
        }
        window.KosHavenQris?.toggle('payQrisInstruction', method === 'qris');
    }

    const payMethodEl = document.getElementById('payMethod');
    if (payMethodEl) {
        payMethodEl.addEventListener('change', syncProofRequirement);
    }

    let currentSisaTagihan = 0;

    function setAmountError(message) {
        const amountInput = document.getElementById('payAmount');
        const errorEl = document.getElementById('payAmountError');

        if (message) {
            amountInput.classList.add('is-invalid');
            errorEl.textContent = message;
            errorEl.classList.add('show');
        } else {
            amountInput.classList.remove('is-invalid');
            errorEl.textContent = '';
            errorEl.classList.remove('show');
        }
    }

    function validatePayAmount() {
        const amountInput = document.getElementById('payAmount');
        const isLunas = document.getElementById('payOptionLunas').checked;
        const raw = amountInput.value.trim();
        const nominal = Number(raw);

        if (!raw || !Number.isFinite(nominal) || !Number.isInteger(nominal) || nominal <= 0) {
            setAmountError('Nominal pembayaran harus berupa angka bulat lebih dari Rp 0.');
            return false;
        }

        if (nominal > currentSisaTagihan) {
            setAmountError(`Nominal pembayaran tidak boleh melebihi sisa tagihan (${formatRupiah(currentSisaTagihan)}).`);
            return false;
        }

        if (isLunas && nominal !== currentSisaTagihan) {
            setAmountError(`Mode Bayar Lunas harus sesuai sisa tagihan (${formatRupiah(currentSisaTagihan)}).`);
            return false;
        }

        setAmountError('');
        return true;
    }

    function syncPaymentOptionMode() {
        const lunasRadio = document.getElementById('payOptionLunas');
        const cicilRadio = document.getElementById('payOptionCicil');
        const amountInput = document.getElementById('payAmount');
        const hintEl = document.getElementById('payAmountHint');

        cicilRadio.disabled = false;

        if (lunasRadio.checked) {
            amountInput.value = currentSisaTagihan;
            amountInput.readOnly = true;
            amountInput.min = 1;
            amountInput.max = currentSisaTagihan;
            hintEl.textContent = `Pembayaran penuh sesuai sisa tagihan (${formatRupiah(currentSisaTagihan)}).`;
            setAmountError('');
        } else {
            amountInput.readOnly = false;
            amountInput.min = 1;
            amountInput.max = currentSisaTagihan;
            hintEl.textContent = `Nominal cicilan bebas (lebih dari Rp 0), maksimal ${formatRupiah(currentSisaTagihan)}.`;
            amountInput.focus();
            amountInput.select();
            validatePayAmount();
        }
    }

    document.getElementById('payOptionLunas').addEventListener('change', syncPaymentOptionMode);
    document.getElementById('payOptionCicil').addEventListener('change', syncPaymentOptionMode);
    document.getElementById('payAmount').addEventListener('input', validatePayAmount);

    function openPaymentModal() {
        if (currentTagihanIndex === null) return;

        const item = tagihanData[currentTagihanIndex];

        if (!item || !item.bisa_bayar) {
            showToast(item?.ada_menunggu
                ? 'Tagihan ini memiliki transaksi Midtrans yang belum selesai. Lanjutkan bayar atau batalkan terlebih dahulu.'
                : 'Tagihan ini sudah lunas.');
            return;
        }

        const sisa = Number(item.sisa ?? item.jumlah ?? 0);
        currentSisaTagihan = sisa;
        document.getElementById('payModalLabel').textContent = `Sisa Tagihan (${item.kode})`;
        document.getElementById('payModalSisa').textContent = formatRupiah(sisa);

        document.getElementById('payOptionLunas').checked = true;
        const errBox = document.getElementById('paymentFormError');
        errBox.style.display = 'none';
        errBox.textContent = '';
        setAmountError('');

        syncPaymentOptionMode();
        closeModal('detailModal');
        openModal('paymentModal');
    }

    document.getElementById('paymentForm').addEventListener('submit', async function (event) {
        event.preventDefault();

        if (currentTagihanIndex === null) return;
        const item = tagihanData[currentTagihanIndex];
        if (!item || !item.midtrans_url) return;

        if (!validatePayAmount()) {
            document.getElementById('payAmount').focus();
            return;
        }

        const nominal = Number(document.getElementById('payAmount').value.trim());
        const submitBtn = document.getElementById('submitPaymentBtn');
        const errBox = document.getElementById('paymentFormError');
        errBox.style.display = 'none';
        errBox.textContent = '';

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Menghubungkan Midtrans...';

        try {
            const response = await fetch(item.midtrans_url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ jumlah_bayar: nominal })
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok || !data.success) {
                errBox.textContent = data.message || 'Gagal memulai pembayaran Midtrans. Silakan coba lagi.';
                errBox.style.display = 'block';
                return;
            }

            const opened = await openSnapPopup(
                data.snap_token,
                data.check_status_url,
                data.redirect_url,
                data.client_key
            );
            if (!opened) {
                errBox.textContent = 'URL pembayaran Midtrans tidak tersedia.';
                errBox.style.display = 'block';
            }
        } catch (error) {
            errBox.textContent = 'Terjadi gangguan jaringan ke Midtrans. Silakan coba lagi.';
            errBox.style.display = 'block';
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-credit-card-2-front"></i> Bayar Sekarang via Midtrans';
        }
    });

    /* =========================================================
       MODAL DAN NOTIFIKASI
    ========================================================= */

    function openModal(id) {
        document.getElementById(id).classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeModal(id) {
        document.getElementById(id).classList.remove('show');

        const anotherOpen = document.querySelector('.overlay.show');

        if (!anotherOpen) {
            document.body.style.overflow = '';
        }
    }

    document.querySelectorAll('.overlay').forEach(overlay => {
        overlay.addEventListener('click', event => {
            if (event.target === overlay) {
                closeModal(overlay.id);
            }
        });
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            const logoutModal = document.getElementById('khLogoutModal');

            // Biarkan komponen logout menangani tombol Escape sendiri.
            if (logoutModal && logoutModal.classList.contains('is-visible')) {
                return;
            }

            document.querySelectorAll('.overlay.show').forEach(modal => {
                closeModal(modal.id);
            });
        }
    });

    let toastTimeout;

    function showToast(message) {
        const toast = document.getElementById('toast');
        const toastMessage = document.getElementById('toastMessage');

        toastMessage.textContent = message;
        toast.classList.add('show');

        clearTimeout(toastTimeout);

        toastTimeout = setTimeout(() => {
            toast.classList.remove('show');
        }, 3000);
    }

    /* =========================================================
       RESPONSIVE SIDEBAR
    ========================================================= */

    const sidebar = document.getElementById('sidebar');
    const mobileMenu = document.getElementById('mobileMenu');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');

    function openSidebar() {
        sidebar.classList.add('open');
        sidebarBackdrop.classList.add('show');
    }

    function closeSidebar() {
        sidebar.classList.remove('open');
        sidebarBackdrop.classList.remove('show');
    }

    mobileMenu.addEventListener('click', () => {
        if (sidebar.classList.contains('open')) {
            closeSidebar();
        } else {
            openSidebar();
        }
    });

    sidebarBackdrop.addEventListener('click', closeSidebar);

    window.addEventListener('resize', () => {
        if (window.innerWidth > 850) {
            closeSidebar();
        }
    });

    /* =========================================================
       INISIALISASI
    ========================================================= */

    renderTable();

    // Jika penghuni membuka halaman dari notifikasi, langsung tampilkan
    // detail tagihan yang dimaksud tanpa harus mencarinya secara manual.
    const requestedTagihanId = new URLSearchParams(window.location.search).get('tagihan');
    if (requestedTagihanId) {
        const requestedIndex = tagihanData.findIndex(
            item => String(item.id) === String(requestedTagihanId)
        );
        if (requestedIndex >= 0) {
            showDetail(requestedIndex);
        }
    }
</script>
@endsection
