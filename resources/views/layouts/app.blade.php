<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'TeloHago') }} - @yield('title', 'Plataforma de Trabajos Informales')</title>

    <!-- Google Fonts - Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Font Awesome 6.4 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            color-scheme: light dark;
            --bg: #F8FAFC;
            --surface: #FFFFFF;
            --surface-soft: #F1F5F9;
            --surface-strong: #E2E8F0;
            --text-1: #0F172A;
            --text-2: #475569;
            --muted: #64748B;
            --border: rgba(15, 23, 42, 0.08);
            --card-border: rgba(226, 232, 240, 1);
            --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04);
            --shadow-md: 0 4px 6px rgba(15, 23, 42, 0.08), 0 2px 4px rgba(15, 23, 42, 0.06);
            --shadow-lg: 0 10px 15px rgba(15, 23, 42, 0.12), 0 4px 6px rgba(15, 23, 42, 0.08);
            --shadow-xl: 0 20px 25px rgba(15, 23, 42, 0.14), 0 10px 10px rgba(15, 23, 42, 0.10);
            --primary: #8B5CF6;
            --primary-hover: #A78BFA;
            --secondary: #7C6FAE;
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
            --nav-bg: linear-gradient(135deg, #2563EB 0%, #7C3AED 100%);
            --button-hover: rgba(255, 255, 255, 0.15);
            --control-bg: #FFFFFF;
            --control-border: rgba(226, 232, 240, 1);
            --placeholder: #94A3B8;
            --icon: #0F172A;
            --footer-bg: #1F2937;
            --footer-text: #F8FAFC;
            --hero-text: #FFFFFF;
            --hero-overlay: rgba(255, 255, 255, 0.08);
        }

        @media (prefers-color-scheme: dark) {
            :root:not([data-theme="light"]) {
                --bg: #0E0B1A;
                --surface: #161228;
                --surface-soft: #120F23;
                --surface-strong: #1A1832;
                --text-1: #F1EEFF;
                --text-2: #A89FC8;
                --muted: #7C6FAE;
                --border: rgba(255, 255, 255, 0.08);
                --card-border: rgba(255, 255, 255, 0.10);
                --shadow-sm: 0 1px 2px rgba(255, 255, 255, 0.05);
                --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.35), 0 2px 4px rgba(0, 0, 0, 0.25);
                --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.45), 0 4px 6px rgba(0, 0, 0, 0.30);
                --shadow-xl: 0 20px 25px rgba(0, 0, 0, 0.50), 0 10px 10px rgba(0, 0, 0, 0.35);
                --primary: #8B5CF6;
                --primary-hover: #A78BFA;
                --secondary: #7C6FAE;
                --success: #34D399;
                --warning: #F59E0B;
                --danger: #F87171;
                --nav-bg: linear-gradient(135deg, #2E1A4B 0%, #0F0B1D 100%);
                --button-hover: rgba(139, 92, 246, 0.18);
                --control-bg: #120F23;
                --control-border: rgba(255, 255, 255, 0.08);
                --placeholder: #7C6FAE;
                --icon: #F1EEFF;
                --footer-bg: #120F23;
                --footer-text: #E8ECFF;
                --hero-text: #F8F4FF;
                --hero-overlay: rgba(139, 92, 246, 0.16);
            }
        }

        [data-theme="dark"] {
            --bg: #0E0B1A;
            --surface: #161228;
            --surface-soft: #120F23;
            --surface-strong: #1A1832;
            --text-1: #F1EEFF;
            --text-2: #A89FC8;
            --muted: #7C6FAE;
            --border: rgba(255, 255, 255, 0.08);
            --card-border: rgba(255, 255, 255, 0.10);
            --shadow-sm: 0 1px 2px rgba(255, 255, 255, 0.05);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.35), 0 2px 4px rgba(0, 0, 0, 0.25);
            --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.45), 0 4px 6px rgba(0, 0, 0, 0.30);
            --shadow-xl: 0 20px 25px rgba(0, 0, 0, 0.50), 0 10px 10px rgba(0, 0, 0, 0.35);
            --primary: #8B5CF6;
            --primary-hover: #A78BFA;
            --secondary: #7C6FAE;
            --success: #34D399;
            --warning: #F59E0B;
            --danger: #F87171;
            --nav-bg: linear-gradient(135deg, #2E1A4B 0%, #0F0B1D 100%);
            --button-hover: rgba(139, 92, 246, 0.18);
            --control-bg: #120F23;
            --control-border: rgba(255, 255, 255, 0.08);
            --placeholder: #7C6FAE;
            --icon: #F1EEFF;
            --footer-bg: #120F23;
            --footer-text: #E8ECFF;
            --hero-text: #F8F4FF;
            --hero-overlay: rgba(139, 92, 246, 0.16);
        }

        [data-theme="dark"] *,
        [data-theme="dark"] *::before,
        [data-theme="dark"] *::after {
            color: #F1EEFF !important;
        }

        [data-theme="dark"] ::placeholder,
        [data-theme="dark"] ::-webkit-input-placeholder,
        [data-theme="dark"] ::-moz-placeholder,
        [data-theme="dark"] :-ms-input-placeholder,
        [data-theme="dark"] :-moz-placeholder {
            color: #A89FC8 !important;
            opacity: 1 !important;
        }

        [data-theme="dark"] .pagination .page-link,
        [data-theme="dark"] .pagination .page-item.active .page-link {
            color: #60A5FA !important;
        }

        [data-theme="dark"] .bg-white,
        [data-theme="dark"] .card-header.bg-white {
            background-color: var(--surface) !important;
        }

        [data-theme="dark"] .table,
        [data-theme="dark"] .table-hover tbody tr,
        [data-theme="dark"] .table-responsive {
            --bs-table-bg: var(--surface);
            --bs-table-color: var(--text-1);
            background-color: var(--surface) !important;
            color: var(--text-1) !important;
        }

        [data-theme="dark"] .table-light,
        [data-theme="dark"] .table-light th,
        [data-theme="dark"] .table-light tr,
        [data-theme="dark"] thead.table-light,
        [data-theme="dark"] thead.table-light tr,
        [data-theme="dark"] thead.table-light th {
            --bs-table-bg: var(--surface-strong) !important;
            --bs-table-color: var(--text-1) !important;
            background-color: var(--surface-strong) !important;
            color: var(--text-1) !important;
        }

        [data-theme="dark"] .table-hover tbody tr:hover {
            --bs-table-hover-bg: var(--surface-strong);
            background-color: var(--surface-strong) !important;
        }

        [data-theme="dark"] .table td,
        [data-theme="dark"] .table th {
            border-color: var(--border) !important;
            background-color: inherit !important;
        }

        [data-theme="dark"] .table > :not(caption) > * > * {
            --bs-table-bg: var(--surface);
            background-color: var(--surface) !important;
            color: var(--text-1) !important;
            border-color: var(--border) !important;
        }

        [data-theme="dark"] thead.table-light > * > * {
            --bs-table-bg: var(--surface-strong) !important;
            background-color: var(--surface-strong) !important;
        }

        [data-theme="dark"] .card,
        [data-theme="dark"] .card-header,
        [data-theme="dark"] .card-body,
        [data-theme="dark"] .card-footer {
            background-color: var(--surface) !important;
            border-color: var(--card-border) !important;
        }

        [data-theme="dark"] .text-dark,
        [data-theme="dark"] a.text-dark,
        [data-theme="dark"] .text-dark:hover {
            color: var(--text-1) !important;
        }

        [data-theme="dark"] .text-muted {
            color: var(--muted) !important;
        }

        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select,
        [data-theme="dark"] textarea.form-control {
            background-color: var(--control-bg) !important;
            border-color: var(--control-border) !important;
            color: var(--text-1) !important;
        }

        [data-theme="dark"] .modal-content {
            background-color: var(--surface) !important;
            border-color: var(--card-border) !important;
        }

        [data-theme="dark"] .btn-outline-primary {
            color: #A78BFA !important;
            border-color: #A78BFA !important;
        }

        [data-theme="dark"] .btn-outline-primary:hover {
            background-color: rgba(139, 92, 246, 0.15) !important;
            color: #C4B5FD !important;
        }

        [data-theme="dark"] .btn-outline-secondary {
            color: #A89FC8 !important;
            border-color: #A89FC8 !important;
        }

        [data-theme="dark"] .btn-outline-dark {
            color: var(--text-1) !important;
            border-color: var(--card-border) !important;
            background-color: var(--surface) !important;
        }

        [data-theme="dark"] .btn-outline-dark:hover {
            background-color: var(--surface-strong) !important;
        }

        [data-theme="dark"] .alert-info {
            background-color: rgba(59, 130, 246, 0.15) !important;
            border-color: rgba(59, 130, 246, 0.25) !important;
        }

        [data-theme="dark"] .alert-success {
            background-color: rgba(16, 185, 129, 0.15) !important;
            border-color: rgba(16, 185, 129, 0.25) !important;
        }

        [data-theme="dark"] .alert-danger {
            background-color: rgba(239, 68, 68, 0.15) !important;
            border-color: rgba(239, 68, 68, 0.25) !important;
        }

        [data-theme="dark"] .nav-tabs {
            border-color: var(--border) !important;
        }

        [data-theme="dark"] .nav-tabs .nav-link {
            color: var(--muted) !important;
        }

        [data-theme="dark"] .nav-tabs .nav-link.active {
            background-color: var(--surface) !important;
            border-color: var(--border) var(--border) var(--surface) !important;
            color: var(--text-1) !important;
        }

        [data-theme="dark"] .mensaje-box {
            background-color: var(--surface-strong) !important;
            color: var(--text-1) !important;
        }

        [data-theme="dark"] .badge.bg-warning {
            color: #92400E !important;
        }

        [data-theme="dark"] .badge.bg-success {
            color: #FFFFFF !important;
        }

        [data-theme="dark"] .badge.bg-danger {
            color: #FFFFFF !important;
        }

        [data-theme="dark"] .badge.bg-primary {
            color: #FFFFFF !important;
        }

        [data-theme="dark"] .badge.bg-secondary {
            color: #FFFFFF !important;
        }

        [data-theme="dark"] .pagination .page-link {
            background-color: var(--surface) !important;
            border-color: var(--border) !important;
        }

        [data-theme="dark"] .pagination .page-item.active .page-link {
            background-color: var(--primary) !important;
            border-color: var(--primary) !important;
            color: #FFFFFF !important;
        }

        [data-theme="dark"] hr {
            border-color: var(--border) !important;
            opacity: 1 !important;
        }

        [data-theme="light"] {
            --bg: #F8FAFC;
            --surface: #FFFFFF;
            --surface-soft: #F1F5F9;
            --surface-strong: #E2E8F0;
            --text-1: #0F172A;
            --text-2: #475569;
            --muted: #64748B;
            --border: rgba(15, 23, 42, 0.08);
            --card-border: rgba(226, 232, 240, 1);
            --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.04);
            --shadow-md: 0 4px 6px rgba(15, 23, 42, 0.08), 0 2px 4px rgba(15, 23, 42, 0.06);
            --shadow-lg: 0 10px 15px rgba(15, 23, 42, 0.12), 0 4px 6px rgba(15, 23, 42, 0.08);
            --shadow-xl: 0 20px 25px rgba(15, 23, 42, 0.14), 0 10px 10px rgba(15, 23, 42, 0.10);
            --primary: #8B5CF6;
            --primary-hover: #A78BFA;
            --secondary: #7C6FAE;
            --success: #10B981;
            --warning: #F59E0B;
            --danger: #EF4444;
            --nav-bg: linear-gradient(135deg, #2563EB 0%, #7C3AED 100%);
            --button-hover: rgba(255, 255, 255, 0.15);
            --control-bg: #FFFFFF;
            --control-border: rgba(226, 232, 240, 1);
            --placeholder: #94A3B8;
            --icon: #0F172A;
            --footer-bg: #1F2937;
            --footer-text: #F8FAFC;
            --hero-text: #FFFFFF;
            --hero-overlay: rgba(255, 255, 255, 0.08);
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: var(--bg);
            color: var(--text-1);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
        }

        .navbar {
            background: var(--nav-bg) !important;
            padding: 0.75rem 0;
            box-shadow: var(--shadow-md);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #FFFFFF !important;
        }

        .navbar-brand i {
            font-size: 1.75rem;
            color: #FFFFFF !important;
        }

        .nav-link {
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
            color: #FFFFFF !important;
        }

        .nav-link:hover {
            background: var(--button-hover);
            color: #FFFFFF !important;
        }

        .nav-link i {
            margin-right: 0.5rem;
            color: inherit;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-hover) 100%);
            border: none;
            color: var(--surface);
            font-weight: 600;
            padding: 0.625rem 1.25rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            background: linear-gradient(135deg, var(--primary-hover) 0%, #C4B5FD 100%);
            color: var(--surface);
        }

        .btn-outline-custom {
            background: transparent;
            border: 2px solid var(--surface);
            color: var(--surface);
            font-weight: 600;
            padding: 0.5rem 1.25rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-outline-custom:hover {
            background: var(--surface);
            color: var(--text-1);
        }

        .btn-success-custom {
            background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
            border: none;
            color: var(--surface);
            font-weight: 600;
            padding: 0.625rem 1.25rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-success-custom:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
            color: var(--surface);
        }

        .card,
        .job-card,
        .filters-card,
        .dropdown-menu,
        .alert,
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--card-border);
            border-radius: 1rem;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
            color: var(--text-1);
        }

        .card:hover,
        .job-card:hover,
        .filters-card:hover,
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-xl);
        }

        .card-header {
            background: var(--surface);
            border-bottom: 1px solid var(--card-border);
            border-radius: 1rem 1rem 0 0 !important;
            font-weight: 600;
            color: var(--text-1);
        }

        .job-card {
            padding: 1.5rem;
            margin-bottom: 1rem;
            border: 1px solid var(--card-border);
        }

        .job-card:hover {
            border-color: var(--primary);
        }

        .job-card .category-tag {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: rgba(139, 92, 246, 0.12);
            color: var(--primary);
        }

        .job-card .urgent-badge {
            background: var(--danger);
            color: var(--surface);
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .job-card .price-tag {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--success);
        }

        .hero-section {
            background: var(--nav-bg);
            padding: 4rem 0;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
            color: var(--hero-text);
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: var(--hero-overlay);
        }

        .hero-section h1 {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--hero-text);
        }

        .hero-section .stat-item {
            text-align: center;
            color: var(--hero-text);
        }

        .hero-section .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--hero-text);
        }

        .hero-section .stat-label {
            font-size: 0.875rem;
            opacity: 0.9;
            color: var(--hero-text);
        }

        .filters-card {
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .form-control,
        .form-select {
            background: var(--control-bg);
            border: 2px solid var(--control-border);
            border-radius: 0.5rem;
            padding: 0.625rem 1rem;
            transition: all 0.2s ease;
            color: var(--text-1);
        }

        .form-control::placeholder,
        .form-select::placeholder {
            color: var(--placeholder);
            opacity: 1;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.16);
        }

        .badge-category {
            background: rgba(139, 92, 246, 0.12);
            color: var(--primary);
            font-weight: 600;
            padding: 0.375rem 0.75rem;
            border-radius: 2rem;
        }

        .badge-status {
            font-weight: 600;
            padding: 0.375rem 0.75rem;
            border-radius: 2rem;
        }

        .badge-pending {
            background: #FEF3C7;
            color: #92400E;
        }

        .badge-accepted {
            background: #D1FAE5;
            color: #065F46;
        }

        .badge-rejected {
            background: #FEE2E2;
            color: #991B1B;
        }

        .badge-completed {
            background: #DBEAFE;
            color: #1E40AF;
        }

        footer {
            background: var(--footer-bg);
            color: var(--footer-text);
            padding: 3rem 0 1.5rem;
            margin-top: auto;
        }

        footer h5 {
            font-weight: 600;
            margin-bottom: 1rem;
        }

        footer a {
            color: var(--footer-text);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        footer a:hover {
            color: var(--surface);
        }

        footer .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            margin-right: 0.5rem;
            transition: all 0.3s ease;
        }

        footer .social-links a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .fade-in-up {
            animation: fadeInUp 0.5s ease forwards;
        }

        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.4s; }

        .dropdown-menu {
            border: none;
            border-radius: 0.75rem;
            box-shadow: var(--shadow-lg);
            padding: 0.5rem;
            background: var(--surface);
        }

        .dropdown-item {
            border-radius: 0.5rem;
            padding: 0.625rem 1rem;
            font-weight: 500;
            transition: all 0.2s ease;
            color: var(--text-1);
        }

        .dropdown-item:hover {
            background: rgba(139, 92, 246, 0.12);
            color: var(--text-1);
        }

        .alert {
            border: none;
            border-radius: 0.75rem;
            padding: 1rem 1.25rem;
            background: var(--surface);
            color: var(--text-1);
        }

        .theme-toggle-btn {
            border-radius: 0.75rem;
            padding: 0.55rem 1rem;
            font-weight: 600;
            transition: all 0.2s ease;
            color: var(--surface);
            border: 2px solid rgba(255, 255, 255, 0.65);
            background: rgba(255, 255, 255, 0.10);
        }

        .theme-toggle-btn:hover {
            transform: translateY(-1px);
            color: var(--surface);
            background: rgba(255, 255, 255, 0.18);
        }

        .bi,
        .navbar-brand i,
        .nav-link i,
        .dropdown-item i,
        .btn i,
        .page-header i,
        .hero-section i,
        footer i {
            color: var(--icon) !important;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            border-bottom: 2px solid var(--card-border);
            font-weight: 600;
            color: var(--text-1);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }

        .table tbody tr {
            transition: background 0.2s ease;
        }

        .table tbody tr:hover {
            background: rgba(139, 92, 246, 0.08);
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--nav-bg);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: var(--surface);
            font-weight: 600;
        }

        .avatar-sm {
            width: 32px;
            height: 32px;
            font-size: 0.875rem;
        }

        .avatar-lg {
            width: 56px;
            height: 56px;
            font-size: 1.25rem;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .page-header h1 {
            font-weight: 700;
            color: var(--text-1);
        }

        .stat-card {
            padding: 1.5rem;
            text-align: center;
        }

        .stat-card .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: var(--surface);
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        }

        .stat-card .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-1);
        }

        .stat-card .stat-label {
            color: var(--text-2);
            font-size: 0.875rem;
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('jobs.index') }}">
                <i class="bi bi-briefcase-fill"></i> TeloHago
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('jobs.index') }}">
                            <i class="bi bi-search"></i> Buscar Trabajos
                        </a>
                    </li>

                    @auth
                        @if(auth()->user()->es_trabajador)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('dashboard.trabajador') }}">
                                    <i class="bi bi-speedometer2"></i> Mi Panel
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('jobs.create') }}">
                                    <i class="bi bi-plus-circle"></i> Publicar Servicio
                                </a>
                            </li>
                        @elseif(auth()->user()->es_cliente)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('postular.trabajador') }}">
                                    <i class="bi bi-person-badge"></i> Postular como Trabajador
                                </a>
                            </li>
                        @endif

                        @if(auth()->user()->es_trabajador && auth()->user()->es_cliente)
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="misSolicitudesDropdown" role="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-send-check"></i> Mis solicitudes
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="{{ route('mis.solicitudes') }}"><i class="bi bi-person"></i> Como cliente</a></li>
                                    <li><a class="dropdown-item" href="{{ route('solicitudes.recibidas') }}"><i class="bi bi-people"></i> Como trabajador</a></li>
                                </ul>
                            </li>
                        @else
                            @if(auth()->user()->es_trabajador)
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('solicitudes.recibidas') }}">
                                        <i class="bi bi-send-check"></i> Mis solicitudes
                                    </a>
                                </li>
                            @elseif(auth()->user()->es_cliente)
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('mis.solicitudes') }}">
                                        <i class="bi bi-send-check"></i> Mis solicitudes
                                    </a>
                                </li>
                            @endif
                        @endif

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('messages.index') }}">
                                <i class="bi bi-chat-dots"></i> Mensajes
                            </a>
                        </li>
                    @endauth
                </ul>

                <ul class="navbar-nav">
                    <li class="nav-item d-flex align-items-center me-2">
                        <button class="btn btn-outline-custom theme-toggle-btn" id="themeToggleBtn" type="button" aria-label="Alternar modo noche">
                            <i class="bi bi-moon-stars me-1"></i>
                            <span class="d-none d-md-inline">Modo noche</span>
                        </button>
                    </li>
                    @guest
                        <li class="nav-item">
                            <a class="btn btn-outline-custom me-2" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary-custom" href="{{ route('register') }}">
                                <i class="bi bi-person-plus"></i> Registrarse
                            </a>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <div class="avatar avatar-sm me-2">
                                    {{ substr(auth()->user()->nombre, 0, 1) }}
                                </div>
                                {{ auth()->user()->nombre }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    <i class="bi bi-person me-2"></i> Mi Perfil
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="bi bi-box-arrow-right me-2"></i> Cerrar Sesión
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @if(session('success'))
            <div class="container mt-3">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container mt-3">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5><i class="bi bi-briefcase-fill me-2"></i>TeloHago</h5>
                    <p class="text-muted">Conectando clientes con trabajadores de confianza para todo tipo de trabajos informales.</p>
                    <div class="social-links">
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 mb-4 mb-md-0">
                    <h5>Enlaces</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('jobs.index') }}">Buscar Trabajos</a></li>
                        <li class="mb-2"><a href="#">Cómo Funciona</a></li>
                        <li class="mb-2"><a href="#">Preguntas Frecuentes</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4 mb-4 mb-md-0">
                    <h5>Legal</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#">Términos de Uso</a></li>
                        <li class="mb-2"><a href="#">Política de Privacidad</a></li>
                        <li class="mb-2"><a href="#">Cookies</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-4">
                    <h5>Contacto</h5>
                    <ul class="list-unstyled text-muted">
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i>contacto@telohago.com</li>
                        <li class="mb-2"><i class="bi bi-phone me-2"></i>+1 234 567 890</li>
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>Ciudad, País</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
            <div class="row">
                <div class="col-md-6">
                    <p class="text-muted mb-0">&copy; {{ date('Y') }} TeloHago. Todos los derechos reservados.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-muted mb-0">Hecho con <i class="bi bi-heart-fill text-danger"></i> para trabajadores informales</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const themeToggleBtn = document.getElementById('themeToggleBtn');
        const themeKey = 'teloHagoTheme';
        const root = document.documentElement;

        const updateThemeButton = (theme) => {
            if (!themeToggleBtn) return;
            themeToggleBtn.innerHTML = theme === 'dark'
                ? '<i class="bi bi-sun me-1"></i><span class="d-none d-md-inline">Modo claro</span>'
                : '<i class="bi bi-moon-stars me-1"></i><span class="d-none d-md-inline">Modo noche</span>';
        };

        const setTheme = (theme) => {
            root.setAttribute('data-theme', theme);
            root.style.colorScheme = theme;
            updateThemeButton(theme);
        };

        const savedTheme = localStorage.getItem(themeKey);
        if (savedTheme) {
            setTheme(savedTheme);
        } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            setTheme('dark');
        } else {
            setTheme('light');
        }

        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('click', () => {
                const current = root.getAttribute('data-theme');
                const nextTheme = current === 'dark' ? 'light' : 'dark';
                localStorage.setItem(themeKey, nextTheme);
                setTheme(nextTheme);
            });
        }
    </script>

    @stack('scripts')
</body>
</html>
