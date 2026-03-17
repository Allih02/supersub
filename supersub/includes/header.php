<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="description" content="Super Sub Jersey Store - Professional jersey and sportswear management system">
    <meta name="theme-color" content="#667eea">
    <title>Super Sub Jersey Store Management System</title>
    
    <!-- Preload critical resources -->
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></noscript>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>👕</text></svg>">
    
    <!-- External CSS -->
    <link rel="stylesheet" href="<?php echo getBasePath(); ?>assests/css/style.css">
    
    <style>
        :root {
            /* Modern Color System */
            --primary-50: #f0f4ff;
            --primary-100: #e0e9ff;
            --primary-200: #c7d6fe;
            --primary-300: #a5b9fc;
            --primary-400: #8b93f7;
            --primary-500: #667eea;
            --primary-600: #5a67d8;
            --primary-700: #4c51bf;
            --primary-800: #434190;
            --primary-900: #3c366b;
            
            --secondary-50: #faf5ff;
            --secondary-100: #f3e8ff;
            --secondary-200: #e9d5ff;
            --secondary-300: #d8b4fe;
            --secondary-400: #c084fc;
            --secondary-500: #a855f7;
            --secondary-600: #9333ea;
            --secondary-700: #7c2d12;
            --secondary-800: #6b21a8;
            --secondary-900: #581c87;
            
            /* Semantic Colors */
            --success: #10b981;
            --success-light: #6ee7b7;
            --success-dark: #059669;
            --warning: #f59e0b;
            --warning-light: #fcd34d;
            --warning-dark: #d97706;
            --danger: #ef4444;
            --danger-light: #f87171;
            --danger-dark: #dc2626;
            --info: #3b82f6;
            --info-light: #60a5fa;
            --info-dark: #2563eb;
            
            /* Neutral System */
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            
            /* Surface Colors */
            --surface-primary: #ffffff;
            --surface-secondary: var(--gray-50);
            --surface-tertiary: var(--gray-100);
            --surface-overlay: rgba(255, 255, 255, 0.95);
            --surface-glass: rgba(255, 255, 255, 0.1);
            
            /* Typography */
            --font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            --font-size-xs: 0.75rem;
            --font-size-sm: 0.875rem;
            --font-size-base: 1rem;
            --font-size-lg: 1.125rem;
            --font-size-xl: 1.25rem;
            --font-size-2xl: 1.5rem;
            --font-size-3xl: 1.875rem;
            --font-size-4xl: 2.25rem;
            
            /* Spacing Scale */
            --space-0: 0;
            --space-1: 0.25rem;
            --space-2: 0.5rem;
            --space-3: 0.75rem;
            --space-4: 1rem;
            --space-5: 1.25rem;
            --space-6: 1.5rem;
            --space-8: 2rem;
            --space-10: 2.5rem;
            --space-12: 3rem;
            --space-16: 4rem;
            --space-20: 5rem;
            
            /* Border Radius */
            --radius-none: 0;
            --radius-sm: 0.125rem;
            --radius-base: 0.375rem;
            --radius-md: 0.5rem;
            --radius-lg: 0.75rem;
            --radius-xl: 1rem;
            --radius-2xl: 1.5rem;
            --radius-full: 9999px;
            
            /* Shadows */
            --shadow-xs: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            --shadow-2xl: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            
            /* Transitions */
            --transition-fast: 150ms cubic-bezier(0.4, 0, 0.2, 1);
            --transition-base: 250ms cubic-bezier(0.4, 0, 0.2, 1);
            --transition-slow: 350ms cubic-bezier(0.4, 0, 0.2, 1);
            
            /* Z-index Scale */
            --z-dropdown: 1000;
            --z-sticky: 1020;
            --z-fixed: 1030;
            --z-modal-backdrop: 1040;
            --z-modal: 1050;
            --z-popover: 1060;
            --z-tooltip: 1070;
            --z-toast: 2000;
        }
        
        /* Modern Reset */
        *, *::before, *::after {
            box-sizing: border-box;
        }
        
        * {
            margin: 0;
            padding: 0;
        }
        
        html {
            font-size: 16px;
            line-height: 1.5;
            -webkit-text-size-adjust: 100%;
            scroll-behavior: smooth;
        }
        
        body {
            font-family: var(--font-family);
            font-size: var(--font-size-base);
            color: var(--gray-800);
            background: linear-gradient(135deg, var(--primary-500) 0%, var(--secondary-600) 100%);
            min-height: 100vh;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        /* Modern Sidebar */
        .modern-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            height: 100vh;
            background: linear-gradient(180deg, var(--gray-900) 0%, var(--gray-800) 50%, var(--gray-700) 100%);
            border-right: 1px solid var(--gray-600);
            transform: translateX(-280px);
            transition: transform var(--transition-base);
            z-index: var(--z-fixed);
            overflow-y: auto;
            overflow-x: hidden;
            box-shadow: var(--shadow-2xl);
            backdrop-filter: blur(20px);
        }

        .modern-sidebar.show {
            transform: translateX(0);
        }

        /* Left Edge Trigger Zone */
        .sidebar-trigger {
            position: fixed;
            top: 0;
            left: 0;
            width: 20px;
            height: 100vh;
            z-index: var(--z-modal);
            background: transparent;
            cursor: pointer;
        }
        
        .modern-sidebar::-webkit-scrollbar {
            width: 4px;
        }
        
        .modern-sidebar::-webkit-scrollbar-track {
            background: transparent;
        }
        
        .modern-sidebar::-webkit-scrollbar-thumb {
            background: var(--gray-600);
            border-radius: var(--radius-full);
        }
        
        .modern-sidebar::-webkit-scrollbar-thumb:hover {
            background: var(--gray-500);
        }
        
        /* Sidebar Header */
        .sidebar-brand {
            padding: var(--space-6);
            border-bottom: 1px solid var(--gray-600);
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.1));
            position: relative;
            overflow: hidden;
        }
        
        .sidebar-brand::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(102, 126, 234, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            z-index: 1;
        }
        
        .brand-content {
            position: relative;
            z-index: 2;
            text-align: center;
        }
        
        .brand-logo {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary-500), var(--secondary-500));
            border-radius: var(--radius-xl);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto var(--space-3);
            color: white;
            font-size: var(--font-size-xl);
            box-shadow: var(--shadow-lg);
            transition: transform var(--transition-base);
        }
        
        .brand-logo:hover {
            transform: scale(1.05);
        }
        
        .brand-title {
            color: white;
            font-size: var(--font-size-lg);
            font-weight: 700;
            margin-bottom: var(--space-2);
            line-height: 1.2;
        }
        
        .brand-subtitle {
            color: var(--gray-300);
            font-size: var(--font-size-sm);
            font-weight: 500;
        }
        
        /* Navigation */
        .sidebar-nav {
            padding: var(--space-4) 0;
        }
        
        .nav-item {
            margin: var(--space-1) var(--space-3);
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            padding: var(--space-3) var(--space-4);
            color: var(--gray-300);
            text-decoration: none;
            border-radius: var(--radius-lg);
            font-weight: 500;
            font-size: var(--font-size-sm);
            transition: all var(--transition-fast);
            position: relative;
            border: 1px solid transparent;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: var(--primary-500);
            border-radius: 0 var(--radius-base) var(--radius-base) 0;
            transform: scaleY(0);
            transition: transform var(--transition-fast);
        }
        
        .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.1);
            transform: translateX(2px);
        }
        
        .nav-link:hover::before {
            transform: scaleY(1);
        }
        
        .nav-link.active {
            color: white;
            background: rgba(102, 126, 234, 0.15);
            border-color: rgba(102, 126, 234, 0.3);
        }
        
        .nav-link.active::before {
            transform: scaleY(1);
        }
        
        .nav-icon {
            width: 20px;
            height: 20px;
            margin-right: var(--space-3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: var(--font-size-base);
            flex-shrink: 0;
        }
        
        .nav-text {
            flex: 1;
            white-space: nowrap;
        }
        
        .nav-badge {
            background: var(--danger);
            color: white;
            font-size: var(--font-size-xs);
            font-weight: 600;
            padding: var(--space-1) var(--space-2);
            border-radius: var(--radius-full);
            min-width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: var(--space-2);
        }
        
        /* User Section */
        .sidebar-user {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.2));
            border-top: 1px solid var(--gray-600);
            padding: var(--space-4);
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            padding: var(--space-3);
            color: var(--gray-300);
            text-decoration: none;
            border-radius: var(--radius-lg);
            transition: all var(--transition-fast);
            margin-bottom: var(--space-2);
        }
        
        .user-profile:hover {
            color: white;
            background: rgba(255, 255, 255, 0.05);
        }
        
        .user-avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--primary-500), var(--secondary-500));
            border-radius: var(--radius-lg);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: var(--space-3);
            color: white;
            font-weight: 600;
            font-size: var(--font-size-sm);
            flex-shrink: 0;
        }
        
        .user-info {
            flex: 1;
            min-width: 0;
        }
        
        .user-name {
            font-weight: 600;
            font-size: var(--font-size-sm);
            color: inherit;
            line-height: 1.3;
            margin-bottom: var(--space-1);
        }
        
        .user-role {
            font-size: var(--font-size-xs);
            color: var(--gray-400);
            text-transform: capitalize;
        }
        
        .logout-btn {
            display: flex;
            align-items: center;
            padding: var(--space-3);
            color: var(--danger-light);
            text-decoration: none;
            border-radius: var(--radius-lg);
            font-weight: 500;
            font-size: var(--font-size-sm);
            transition: all var(--transition-fast);
            border: 1px solid transparent;
        }
        
        .logout-btn:hover {
            color: white;
            background: rgba(239, 68, 68, 0.1);
            border-color: rgba(239, 68, 68, 0.2);
        }
        
        .logout-icon {
            width: 18px;
            height: 18px;
            margin-right: var(--space-2);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Mobile Menu Button */
        .mobile-menu-btn {
            position: fixed;
            top: var(--space-4);
            left: var(--space-4);
            z-index: var(--z-modal);
            background: var(--surface-overlay);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: var(--radius-xl);
            padding: var(--space-3);
            color: var(--gray-700);
            cursor: pointer;
            box-shadow: var(--shadow-lg);
            transition: all var(--transition-fast);
            display: none;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
        }
        
        .mobile-menu-btn:hover {
            background: white;
            transform: scale(1.05);
            box-shadow: var(--shadow-xl);
        }
        
        .mobile-menu-btn:active {
            transform: scale(0.95);
        }

        /* Language Switcher */
        .language-switcher {
            position: fixed;
            top: var(--space-4);
            right: var(--space-4);
            z-index: var(--z-modal);
        }

        .language-btn {
            background: var(--surface-overlay);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: var(--radius-xl);
            padding: var(--space-3);
            color: var(--gray-700);
            cursor: pointer;
            box-shadow: var(--shadow-lg);
            transition: all var(--transition-fast);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-2);
            min-width: 70px;
            height: 44px;
            font-size: var(--font-size-sm);
            font-weight: 600;
        }

        .language-btn:hover {
            background: white;
            transform: scale(1.05);
            box-shadow: var(--shadow-xl);
        }

        .language-btn:active {
            transform: scale(0.95);
        }

        .language-code {
            font-size: var(--font-size-xs);
            font-weight: 700;
            letter-spacing: 0.05em;
        }

        .language-menu {
            position: absolute;
            top: calc(100% + var(--space-2));
            right: 0;
            background: var(--surface-overlay);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xl);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all var(--transition-fast);
            min-width: 160px;
            z-index: var(--z-dropdown);
        }

        .language-switcher:hover .language-menu,
        .language-menu:hover {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .language-option {
            display: flex;
            align-items: center;
            gap: var(--space-3);
            padding: var(--space-3) var(--space-4);
            color: var(--gray-700);
            text-decoration: none;
            font-size: var(--font-size-sm);
            font-weight: 500;
            transition: all var(--transition-fast);
            border-radius: var(--radius-base);
            margin: var(--space-1);
        }

        .language-option:hover {
            background: rgba(102, 126, 234, 0.1);
            color: var(--primary-600);
            text-decoration: none;
        }

        .language-option.active {
            background: rgba(102, 126, 234, 0.15);
            color: var(--primary-600);
            font-weight: 600;
        }

        .language-option.active::after {
            content: '✓';
            margin-left: auto;
            font-weight: bold;
        }

        .flag-icon {
            font-size: var(--font-size-base);
            width: 20px;
            text-align: center;
        }

        .language-name {
            flex: 1;
        }
        
        /* Mobile Overlay */
        .mobile-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.6);
            z-index: var(--z-modal-backdrop);
            opacity: 0;
            visibility: hidden;
            transition: all var(--transition-base);
            backdrop-filter: blur(4px);
        }
        
        .mobile-overlay.show {
            opacity: 1;
            visibility: visible;
        }
        
        /* Main Content */
        .main-wrapper {
            margin-left: 0;
            min-height: 100vh;
            transition: margin-left var(--transition-base);
        }
        
        .main-content {
            padding: var(--space-8);
        }
        
        /* Container */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }
        
        /* Cards */
        .card {
            background: var(--surface-overlay);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-xl);
            overflow: hidden;
            margin-bottom: var(--space-6);
            transition: transform var(--transition-base);
        }
        
        .card:hover {
            transform: translateY(-2px);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-500), var(--secondary-500));
            color: white;
            padding: var(--space-6);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: var(--space-4);
        }
        
        .card-title {
            margin: 0;
            font-size: var(--font-size-xl);
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: var(--space-3);
        }
        
        .card-body {
            padding: var(--space-6);
        }
        
        /* Forms */
        .form-group {
            margin-bottom: var(--space-5);
        }
        
        .form-label {
            display: block;
            margin-bottom: var(--space-2);
            font-weight: 600;
            color: var(--gray-700);
            font-size: var(--font-size-sm);
        }
        
        .form-input {
            width: 100%;
            padding: var(--space-3) var(--space-4);
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-lg);
            font-size: var(--font-size-base);
            transition: all var(--transition-fast);
            background: white;
            font-family: var(--font-family);
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--primary-500);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: var(--space-3) var(--space-6);
            border: 2px solid transparent;
            border-radius: var(--radius-lg);
            font-size: var(--font-size-sm);
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all var(--transition-fast);
            margin-right: var(--space-2);
            margin-bottom: var(--space-2);
            gap: var(--space-2);
            white-space: nowrap;
            position: relative;
            overflow: hidden;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s ease;
        }
        
        .btn:hover::before {
            left: 100%;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-500), var(--secondary-500));
            color: white;
            box-shadow: var(--shadow-md);
        }
        
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-lg);
        }
        
        .btn-secondary {
            background: var(--gray-100);
            color: var(--gray-700);
            border-color: var(--gray-200);
        }
        
        .btn-secondary:hover {
            background: var(--gray-200);
            border-color: var(--gray-300);
        }
        
        .btn-success {
            background: linear-gradient(135deg, var(--success), var(--success-light));
            color: white;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, var(--danger), var(--danger-light));
            color: white;
        }
        
        .btn-sm {
            padding: var(--space-2) var(--space-4);
            font-size: var(--font-size-xs);
        }
        
        /* Tables */
        .table-wrapper {
            background: var(--surface-overlay);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: var(--radius-2xl);
            box-shadow: var(--shadow-xl);
            overflow: hidden;
        }
        
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            background: transparent;
        }
        
        .table th {
            background: linear-gradient(135deg, var(--primary-500), var(--secondary-500));
            color: white;
            padding: var(--space-4);
            text-align: left;
            font-weight: 600;
            font-size: var(--font-size-sm);
            white-space: nowrap;
        }
        
        .table td {
            padding: var(--space-4);
            border-bottom: 1px solid var(--gray-200);
            font-size: var(--font-size-sm);
            color: var(--gray-700);
        }
        
        .table tbody tr {
            transition: background-color var(--transition-fast);
        }
        
        .table tbody tr:hover {
            background: rgba(102, 126, 234, 0.05);
        }
        
        /* Alerts */
        .alert {
            padding: var(--space-4);
            border-radius: var(--radius-lg);
            margin-bottom: var(--space-4);
            border-left: 4px solid;
            backdrop-filter: blur(20px);
            border: 1px solid transparent;
        }
        
        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border-left-color: var(--success);
            border-color: rgba(16, 185, 129, 0.2);
            color: var(--success-dark);
        }
        
        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            border-left-color: var(--danger);
            border-color: rgba(239, 68, 68, 0.2);
            color: var(--danger-dark);
        }
        
        .alert-warning {
            background: rgba(245, 158, 11, 0.1);
            border-left-color: var(--warning);
            border-color: rgba(245, 158, 11, 0.2);
            color: var(--warning-dark);
        }
        
        .alert-info {
            background: rgba(59, 130, 246, 0.1);
            border-left-color: var(--info);
            border-color: rgba(59, 130, 246, 0.2);
            color: var(--info-dark);
        }
        
        /* Utilities */
        .text-success { color: var(--success) !important; }
        .text-danger { color: var(--danger) !important; }
        .text-warning { color: var(--warning) !important; }
        .text-info { color: var(--info) !important; }
        .text-muted { color: var(--gray-500) !important; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        
        /* Responsive Design */
        @media (max-width: 1024px) {
            .mobile-menu-btn {
                display: flex;
            }
            
            .sidebar-trigger {
                display: none;
            }
            
            .modern-sidebar {
                transform: translateX(-100%);
                z-index: var(--z-modal);
            }
            
            .modern-sidebar.mobile-open {
                transform: translateX(0);
            }
            
            .main-wrapper {
                margin-left: 0;
            }
            
            .main-content {
                padding: var(--space-4);
                margin-top: var(--space-12);
            }
            
            .card-header {
                flex-direction: column;
                align-items: stretch;
                text-align: center;
                gap: var(--space-3);
            }
            
            .btn-group {
                display: flex;
                flex-direction: column;
                gap: var(--space-2);
            }
            
            .btn-group .btn {
                margin: 0;
            }
        }
        
        @media (max-width: 768px) {
            .mobile-menu-btn {
                top: var(--space-3);
                left: var(--space-3);
                width: 40px;
                height: 40px;
            }
            
            .main-content {
                padding: var(--space-3);
                margin-top: var(--space-10);
            }
            
            .modern-sidebar {
                width: 260px;
            }
            
            .sidebar-brand {
                padding: var(--space-4);
            }
            
            .brand-title {
                font-size: var(--font-size-base);
            }
            
            .nav-link {
                padding: var(--space-3);
            }
            
            .card-body,
            .card-header {
                padding: var(--space-4);
            }
            
            .table th,
            .table td {
                padding: var(--space-2) var(--space-3);
                font-size: var(--font-size-xs);
            }
        }
        
        @media (max-width: 480px) {
            .modern-sidebar {
                width: 240px;
            }
            
            .main-content {
                padding: var(--space-2);
            }
            
            .card-body,
            .card-header {
                padding: var(--space-3);
            }
            
            .card-title {
                font-size: var(--font-size-lg);
            }
            
            .btn {
                padding: var(--space-3) var(--space-4);
            }
        }
        
        /* Animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-slide-in {
            animation: slideIn 0.3s ease-out;
        }
        
        /* Loading State */
        .loading {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: currentColor;
            animation: spin 0.8s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Focus Styles */
        .focus-ring {
            outline: 2px solid transparent;
            outline-offset: 2px;
        }
        
        .focus-ring:focus {
            outline: 2px solid var(--primary-500);
            outline-offset: 2px;
        }
        
        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--gray-100);
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--gray-400);
            border-radius: var(--radius-full);
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--gray-500);
        }
    </style>
</head>
<body>
    <!-- Mobile Menu Button -->
    <button class="mobile-menu-btn focus-ring" id="mobileMenuBtn" aria-label="Toggle navigation menu">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Language Switcher -->
    <div class="language-switcher" id="languageSwitcher">
        <button class="language-btn focus-ring" id="languageBtn" title="<?php echo function_exists('t') ? t('language') : 'Language'; ?>">
            <i class="fas fa-globe"></i>
            <span class="language-code"><?php echo function_exists('getCurrentLanguage') ? strtoupper(getCurrentLanguage()) : 'EN'; ?></span>
        </button>
        <div class="language-menu" id="languageMenu">
            <a href="<?php echo function_exists('getLanguageSwitchUrl') ? getLanguageSwitchUrl('en') : '?lang=en'; ?>" class="language-option <?php echo (function_exists('getCurrentLanguage') && getCurrentLanguage() === 'en') ? 'active' : ''; ?>">
                <span class="flag-icon">🇺🇸</span>
                <span class="language-name"><?php echo function_exists('t') ? t('english') : 'English'; ?></span>
            </a>
            <a href="<?php echo function_exists('getLanguageSwitchUrl') ? getLanguageSwitchUrl('sw') : '?lang=sw'; ?>" class="language-option <?php echo (function_exists('getCurrentLanguage') && getCurrentLanguage() === 'sw') ? 'active' : ''; ?>">
                <span class="flag-icon">🇹🇿</span>
                <span class="language-name"><?php echo function_exists('t') ? t('swahili') : 'Kiswahili'; ?></span>
            </a>
        </div>
    </div>

    <!-- Mobile Overlay -->
    <div class="mobile-overlay" id="mobileOverlay" aria-hidden="true"></div>

    <!-- Sidebar Trigger Zone for Desktop -->
    <div class="sidebar-trigger" id="sidebarTrigger"></div>

    <!-- Modern Sidebar -->
    <nav class="modern-sidebar" id="modernSidebar" role="navigation" aria-label="Main navigation">
        <!-- Brand Section -->
        <div class="sidebar-brand">
            <div class="brand-content">
                <div class="brand-logo">
                    <i class="fas fa-tshirt"></i>
                </div>
                <h1 class="brand-title">Super Sub Jersey Store</h1>
                <p class="brand-subtitle">Management System</p>
            </div>
        </div>

        <!-- Navigation Menu -->
        <div class="sidebar-nav">
            <div class="nav-item">
                <a href="<?php echo getBasePath(); ?>index.php" class="nav-link focus-ring" data-page="dashboard">
                    <div class="nav-icon">
                        <i class="fas fa-home"></i>
                    </div>
                    <span class="nav-text"><?php echo function_exists('t') ? t('dashboard') : 'Dashboard'; ?></span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="<?php echo getBasePath(); ?>products/view_products.php" class="nav-link focus-ring" data-page="products">
                    <div class="nav-icon">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <span class="nav-text"><?php echo function_exists('t') ? t('products') : 'Products'; ?></span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="<?php echo getBasePath(); ?>stock/stock_dashboard.php" class="nav-link focus-ring" data-page="stock">
                    <div class="nav-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <span class="nav-text"><?php echo function_exists('t') ? t('stock_management') : 'Stock Management'; ?></span>
                    <?php
                    // Check for low stock items
                    $low_stock_count = 0;
                    if (isset($conn)) {
                        $result = $conn->query("SELECT COUNT(*) FROM products WHERE stock_quantity <= 10");
                        if ($result) {
                            $low_stock_count = $result->fetch_row()[0];
                        }
                    }
                    if ($low_stock_count > 0):
                    ?>
                    <span class="nav-badge" title="<?php echo $low_stock_count; ?> items low on stock"><?php echo $low_stock_count; ?></span>
                    <?php endif; ?>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="<?php echo getBasePath(); ?>sales/sales_dashboard.php" class="nav-link focus-ring" data-page="sales">
                    <div class="nav-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <span class="nav-text"><?php echo function_exists('t') ? t('sales') : 'Sales'; ?></span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="<?php echo getBasePath(); ?>suppliers/view_suppliers.php" class="nav-link focus-ring" data-page="suppliers">
                    <div class="nav-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <span class="nav-text"><?php echo function_exists('t') ? t('suppliers') : 'Suppliers'; ?></span>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="<?php echo getBasePath(); ?>reports/reports.php" class="nav-link focus-ring" data-page="reports">
                    <div class="nav-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <span class="nav-text"><?php echo function_exists('t') ? t('reports_analytics') : 'Reports & Analytics'; ?></span>
                </a>
            </div>
        </div>

        <!-- User Section -->
        <div class="sidebar-user">
            <?php if (isLoggedIn()): ?>
                <div class="user-profile">
                    <div class="user-avatar">
                        <?php echo strtoupper(substr($_SESSION['username'], 0, 2)); ?>
                    </div>
                    <div class="user-info">
                        <div class="user-name"><?php echo htmlspecialchars($_SESSION['username']); ?></div>
                        <div class="user-role"><?php echo ucfirst($_SESSION['role']); ?></div>
                    </div>
                </div>
                <a href="<?php echo getBasePath(); ?>auth/logout.php" class="logout-btn focus-ring">
                    <div class="logout-icon">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <span><?php echo function_exists('t') ? t('sign_out') : 'Sign Out'; ?></span>
                </a>
            <?php else: ?>
                <a href="<?php echo getBasePath(); ?>auth/login.php" class="logout-btn focus-ring" style="color: var(--success-light);">
                    <div class="logout-icon">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                    <span><?php echo function_exists('t') ? t('sign_in') : 'Sign In'; ?></span>
                </a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Main Content Wrapper -->
    <div class="main-wrapper" id="mainWrapper">
        <main class="main-content" id="mainContent">
            <div class="container">

<script>
    // Modern Navigation System
    class ModernNavigation {
        constructor() {
            this.sidebar = document.getElementById('modernSidebar');
            this.overlay = document.getElementById('mobileOverlay');
            this.menuBtn = document.getElementById('mobileMenuBtn');
            this.mainWrapper = document.getElementById('mainWrapper');
            this.sidebarTrigger = document.getElementById('sidebarTrigger');
            
            this.isMobile = false;
            this.isOpen = false;
            this.autoHideTimeout = null;
            
            this.init();
        }
        
        init() {
            this.checkViewport();
            this.bindEvents();
            this.setActiveNavItem();
            this.initAutoHideSidebar();
        }
        
        checkViewport() {
            this.isMobile = window.innerWidth <= 1024;
        }
        
        bindEvents() {
            // Menu button click (mobile)
            this.menuBtn?.addEventListener('click', () => this.toggleSidebar());
            
            // Overlay click (mobile)
            this.overlay?.addEventListener('click', () => this.closeSidebar());
            
            // Escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && this.isOpen) {
                    this.closeSidebar();
                }
            });
            
            // Window resize
            let resizeTimeout;
            window.addEventListener('resize', () => {
                clearTimeout(resizeTimeout);
                resizeTimeout = setTimeout(() => {
                    this.checkViewport();
                    this.handleResize();
                }, 150);
            });
            
            // Navigation links
            document.querySelectorAll('.nav-link').forEach(link => {
                link.addEventListener('click', () => {
                    if (this.isMobile || !this.isMobile) {
                        setTimeout(() => this.closeSidebar(), 200);
                    }
                });
            });
        }
        
        initAutoHideSidebar() {
            if (!this.sidebarTrigger || !this.sidebar) return;
            
            // Show sidebar when hovering over trigger zone (desktop only)
            this.sidebarTrigger.addEventListener('mouseenter', () => {
                if (!this.isMobile) {
                    this.showSidebar();
                }
            });
            
            // Show sidebar when hovering over sidebar itself
            this.sidebar.addEventListener('mouseenter', () => {
                if (!this.isMobile) {
                    clearTimeout(this.autoHideTimeout);
                }
            });
            
            // Hide sidebar when mouse leaves sidebar
            this.sidebar.addEventListener('mouseleave', () => {
                if (!this.isMobile) {
                    this.autoHideTimeout = setTimeout(() => {
                        this.hideSidebar();
                    }, 300); // 300ms delay before hiding
                }
            });
            
            // Clear timeout if mouse re-enters trigger zone
            this.sidebarTrigger.addEventListener('mouseenter', () => {
                if (!this.isMobile) {
                    clearTimeout(this.autoHideTimeout);
                }
            });
        }
        
        showSidebar() {
            if (!this.isMobile) {
                this.sidebar.classList.add('show');
                this.isOpen = true;
            }
        }
        
        hideSidebar() {
            if (!this.isMobile) {
                this.sidebar.classList.remove('show');
                this.isOpen = false;
            }
        }
        
        toggleSidebar() {
            if (this.isOpen) {
                this.closeSidebar();
            } else {
                this.openSidebar();
            }
        }
        
        openSidebar() {
            this.isOpen = true;
            
            if (this.isMobile) {
                this.sidebar.classList.add('mobile-open');
                this.overlay.classList.add('show');
                document.body.style.overflow = 'hidden';
                this.menuBtn.style.opacity = '0';
            }
        }
        
        closeSidebar() {
            this.isOpen = false;
            
            if (this.isMobile) {
                this.sidebar.classList.remove('mobile-open');
                this.overlay.classList.remove('show');
                document.body.style.overflow = '';
                this.menuBtn.style.opacity = '1';
            } else {
                this.sidebar.classList.remove('show');
                clearTimeout(this.autoHideTimeout);
            }
        }
        
        handleResize() {
            if (this.isMobile) {
                // Mobile: Reset desktop auto-hide states
                this.sidebar.classList.remove('show');
                clearTimeout(this.autoHideTimeout);
                this.isOpen = false;
            } else {
                // Desktop: Reset mobile states
                this.sidebar.classList.remove('mobile-open');
                this.overlay.classList.remove('show');
                document.body.style.overflow = '';
                this.menuBtn.style.opacity = '1';
                this.isOpen = false;
            }
        }
        
        setActiveNavItem() {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link');
            
            // Remove all active states
            navLinks.forEach(link => link.classList.remove('active'));
            
            // Set active based on current page
            navLinks.forEach(link => {
                const href = link.getAttribute('href');
                if (!href) return;
                
                const linkPath = new URL(href, window.location.origin).pathname;
                const linkFilename = linkPath.split('/').pop();
                const currentFilename = currentPath.split('/').pop();
                
                // Direct match
                if (linkPath === currentPath) {
                    link.classList.add('active');
                    return;
                }
                
                // Directory-based matching
                if (currentPath.includes('/products/') && href.includes('/products/')) {
                    link.classList.add('active');
                } else if (currentPath.includes('/stock/') && href.includes('/stock/')) {
                    link.classList.add('active');
                } else if (currentPath.includes('/sales/') && href.includes('/sales/')) {
                    link.classList.add('active');
                } else if (currentPath.includes('/suppliers/') && href.includes('/suppliers/')) {
                    link.classList.add('active');
                } else if (currentPath.includes('/reports/') && href.includes('/reports/')) {
                    link.classList.add('active');
                } else if ((currentFilename === 'index.php' || currentPath.endsWith('/')) && href.includes('index.php')) {
                    link.classList.add('active');
                }
            });
        }
        
        restoreSidebarState() {
            // On larger screens, restore any saved state if needed
            if (!this.isMobile) {
                // Future enhancement: restore collapsed state
            }
        }
    }
    
    // Utility Functions
    function showNotification(message, type = 'info', duration = 5000) {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} animate-slide-in`;
        notification.innerHTML = `
            <i class="fas fa-${getIconForType(type)}"></i>
            <span>${message}</span>
        `;
        
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: var(--z-toast);
            min-width: 300px;
            max-width: 500px;
            cursor: pointer;
            box-shadow: var(--shadow-xl);
        `;
        
        document.body.appendChild(notification);
        
        // Auto remove
        const timeout = setTimeout(() => {
            removeNotification(notification);
        }, duration);
        
        // Click to dismiss
        notification.addEventListener('click', () => {
            clearTimeout(timeout);
            removeNotification(notification);
        });
        
        return notification;
    }
    
    function removeNotification(notification) {
        notification.style.opacity = '0';
        notification.style.transform = 'translateX(100%)';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }
    
    function getIconForType(type) {
        const icons = {
            success: 'check-circle',
            danger: 'exclamation-circle',
            warning: 'exclamation-triangle',
            info: 'info-circle'
        };
        return icons[type] || 'info-circle';
    }
    
    function setButtonLoading(button, loading = true) {
        if (loading) {
            button.disabled = true;
            button.setAttribute('data-original-html', button.innerHTML);
            button.innerHTML = '<span class="loading"></span> Loading...';
        } else {
            button.disabled = false;
            button.innerHTML = button.getAttribute('data-original-html') || 'Submit';
        }
    }
    
    function formatNumber(num) {
        return new Intl.NumberFormat().format(num);
    }
    
    function formatCurrency(amount, currency = 'TZS') {
        return new Intl.NumberFormat('en-TZ', {
            style: 'currency',
            currency: currency
        }).format(amount);
    }
    
    function validateEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }
    
    function validatePhone(phone) {
        return /^[\+]?[1-9][\d]{0,15}$/.test(phone.replace(/\s/g, ''));
    }
    
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    // Initialize navigation when DOM is ready
    document.addEventListener('DOMContentLoaded', () => {
        window.modernNav = new ModernNavigation();
        
        // Add smooth scrolling to anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Add loading states to forms
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function(e) {
                const submitBtn = this.querySelector('button[type="submit"], input[type="submit"]');
                if (submitBtn) {
                    setButtonLoading(submitBtn, true);
                }
            });
        });
    });
    
    // Export utilities to global scope
    window.showNotification = showNotification;
    window.setButtonLoading = setButtonLoading;
    window.formatNumber = formatNumber;
    window.formatCurrency = formatCurrency;
    window.validateEmail = validateEmail;
    window.validatePhone = validatePhone;
    window.debounce = debounce;
</script>
