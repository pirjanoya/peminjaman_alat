<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Peminjaman Alat')</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Playfair+Display:wght@600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            --font-display: 'Playfair Display', serif;
            --font-body: 'Poppins', sans-serif;
            --font-mono: 'Inter', sans-serif;
        }
        
        * {
            font-family: var(--font-body);
        }
        
        h1, h2, h3, h4, h5, h6,
        .h1, .h2, .h3, .h4, .h5, .h6 {
            font-family: var(--font-display);
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        
        .display-4, .display-5, .display-6 {
            font-family: var(--font-display);
            font-weight: 800;
            letter-spacing: -1px;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            background-attachment: fixed;
            font-family: var(--font-body);
            font-weight: 400;
            letter-spacing: 0.3px;
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        /* Card Enhancements */
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.25);
            border: 1px solid rgba(102, 126, 234, 0.3);
        }
        
        /* Button Enhancements */
        .btn {
            border-radius: 6px;
            font-weight: 600;
            padding: 0.65rem 1.3rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: var(--font-body);
            letter-spacing: 0.4px;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .btn:hover::before {
            width: 300px;
            height: 300px;
        }
        
        .btn-primary {
            background: var(--primary-gradient);
            border: none;
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
            border: none;
        }
        
        .btn-success {
            background: var(--success-gradient);
            border: none;
            color: white;
        }
        
        .btn-success:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(17, 153, 142, 0.4);
            border: none;
        }
        
        .btn-outline-secondary {
            border: 2px solid #6c757d;
            color: #6c757d;
            transition: all 0.3s ease;
        }
        
        .btn-outline-secondary:hover {
            background: #6c757d;
            border-color: #6c757d;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
        }
        
        .btn-outline-primary {
            border: 2px solid #667eea;
            color: #667eea;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-primary:hover {
            background: var(--primary-gradient);
            border-color: transparent;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
            color: white;
        }
        
        /* Stat Card Enhancements */
        .stat-card {
            border-radius: 8px;
            overflow: hidden;
            color: white;
            padding: 2.2rem;
            box-shadow: 0 8px 32px rgba(0,0,0,0.15);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .stat-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        }
        
        .stat-card h6 {
            font-size: 0.85rem;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 700;
        }
        
        .stat-card h2 {
            font-size: 2.8rem;
            font-weight: 800;
            margin: 0.8rem 0;
            font-family: var(--font-display);
            letter-spacing: -1px;
        }
        
        .stat-card.primary {
            background: var(--primary-gradient);
        }
        
        .stat-card.success {
            background: var(--success-gradient);
        }
        
        .stat-card.warning {
            background: var(--warning-gradient);
        }
        
        .stat-card.info {
            background: var(--info-gradient);
        }
        
        .stat-card .icon {
            font-size: 3.5rem;
            opacity: 0.25;
            position: absolute;
            right: -10px;
            bottom: -10px;
        }
        
        /* Table Enhancements */
        table {
            border-radius: 8px;
            overflow: hidden;
            font-family: var(--font-body);
        }
        
        .table {
            background: rgba(255, 255, 255, 0.95);
        }
        
        .table thead {
            background: var(--primary-gradient);
            color: white;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .table tbody tr:hover {
            background: linear-gradient(90deg, rgba(102, 126, 234, 0.08) 0%, rgba(118, 75, 162, 0.08) 100%);
            transform: scale(1.01);
            box-shadow: inset 0 0 10px rgba(102, 126, 234, 0.1);
        }
        
        /* Badge Enhancements */
        .badge {
            padding: 0.6rem 1.2rem;
            border-radius: 25px;
            font-weight: 700;
            letter-spacing: 0.4px;
            transition: all 0.3s ease;
        }
        
        .badge:hover {
            transform: scale(1.1);
        }
        
        /* Footer Enhancements */
        .footer {
            background: var(--primary-gradient);
            color: white;
            margin-top: 8rem;
            padding: 4rem 0 0;
            font-family: var(--font-body);
            position: relative;
            overflow: hidden;
        }

        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        }

        .footer-content {
            padding: 4rem 0;
            max-width: 1400px;
            margin: 0 auto;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
            padding: 0 2rem;
        }

        .footer-column {
            animation: fadeInUp 0.6s ease;
        }

        .footer-column:nth-child(2) {
            animation-delay: 0.1s;
        }

        .footer-column:nth-child(3) {
            animation-delay: 0.2s;
        }

        .footer-column:nth-child(4) {
            animation-delay: 0.3s;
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

        .footer-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            letter-spacing: -0.5px;
        }

        .footer-title i {
            font-size: 1.3rem;
            color: rgba(255, 255, 255, 0.8);
        }

        .footer-description {
            font-size: 0.95rem;
            line-height: 1.6;
            opacity: 0.8;
            margin-bottom: 1rem;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            padding-left: 0;
        }

        .footer-links a::before {
            content: '→';
            display: inline-block;
            opacity: 0;
            transform: translateX(-10px);
            transition: all 0.3s ease;
            margin-right: 0.5rem;
            color: rgba(255, 255, 255, 0.8);
        }

        .footer-links a:hover {
            color: white;
            padding-left: 10px;
        }

        .footer-links a:hover::before {
            opacity: 1;
            transform: translateX(0);
        }

        .footer-contact {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }

        .contact-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.8);
            flex-shrink: 0;
        }

        .contact-info {
            font-size: 0.9rem;
            line-height: 1.5;
            opacity: 0.85;
        }

        .footer-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            margin: 3rem 2rem;
        }

        .footer-bottom {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 2rem;
            padding: 0 2rem 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .footer-copyright {
            font-size: 0.9rem;
            opacity: 0.7;
            text-align: left;
        }

        .footer-socials {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .social-link {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
        }

        .social-link:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            transform: translateY(-5px);
            border-color: rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }

        .footer-links-bottom {
            text-align: right;
            display: flex;
            justify-content: flex-end;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .footer-links-bottom a {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.9rem;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-links-bottom a:hover {
            color: white;
        }

        @media (max-width: 768px) {
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
                padding: 0 1.5rem;
            }

            .footer-bottom {
                grid-template-columns: 1fr;
                text-align: center;
                padding: 0 1.5rem 2rem;
            }

            .footer-copyright {
                text-align: center;
            }

            .footer-links-bottom {
                justify-content: center;
                gap: 1rem;
            }

            .footer-divider {
                margin: 2rem 1.5rem;
            }
        }
        
        /* Form Enhancements */
        .form-control {
            border-radius: 6px;
            font-family: var(--font-body);
            letter-spacing: 0.3px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.95);
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.3rem rgba(102, 126, 234, 0.15);
            transform: translateY(-2px);
        }
        
        .form-label {
            font-family: var(--font-body);
            font-weight: 700;
            letter-spacing: 0.4px;
            color: #2c3e50;
        }
        
        /* Alert Enhancements */
        .alert {
            border-radius: 6px;
            font-family: var(--font-body);
            border: 2px solid;
            animation: slideIn 0.4s ease;
        }
        
        .alert-info {
            background: linear-gradient(135deg, rgba(79, 172, 254, 0.1) 0%, rgba(0, 242, 254, 0.1) 100%);
            border-color: #4facfe;
        }
        
        .alert-light {
            background: rgba(255, 255, 255, 0.9);
            border-color: #e0e0e0;
        }

        /* Success Alert Styling */
        .alert-success {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            border: 3px solid #11998e;
            border-radius: 12px;
            color: white;
            padding: 1.2rem 1.5rem;
            box-shadow: 0 8px 32px rgba(17, 153, 142, 0.3);
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .alert-success i {
            margin-right: 0.8rem;
            font-size: 1.3rem;
            animation: successBounce 0.6s ease-out;
        }

        .alert-success .btn-close {
            background-color: rgba(255, 255, 255, 0.8);
            filter: invert(1);
        }

        .alert-success .btn-close:hover {
            background-color: white;
        }

        /* Danger Alert Styling */
        .alert-danger {
            background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%);
            border: 3px solid #f5576c;
            border-radius: 12px;
            color: white;
            padding: 1.2rem 1.5rem;
            box-shadow: 0 8px 32px rgba(245, 87, 108, 0.3);
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .alert-danger i {
            margin-right: 0.8rem;
            font-size: 1.3rem;
        }

        .alert-danger .btn-close {
            background-color: rgba(255, 255, 255, 0.8);
            filter: invert(1);
        }

        .alert-danger .btn-close:hover {
            background-color: white;
        }
        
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

        @keyframes successBounce {
            0% {
                transform: scale(0) rotate(-45deg);
                opacity: 0;
            }
            50% {
                transform: scale(1.2);
            }
            100% {
                transform: scale(1) rotate(0deg);
                opacity: 1;
            }
        }
        
        /* Smooth Transitions */
        a {
            transition: all 0.3s ease;
        }
        
        /* Container Styling */
        .container, .container-fluid {
            transition: all 0.3s ease;
        }

        .container-lg {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            width: 100%;
        }

        @media (max-width: 1200px) {
            .container-lg {
                max-width: 95%;
            }
        }
        
        /* Heading Animations */
        h1, h2, h3, h4, h5, h6 {
            animation: fadeInDown 0.6s ease;
        }
        
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Navbar Styles */
        .navbar-top {
            background: var(--primary-gradient);
            padding: 1.2rem 2rem;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
            position: fixed;
            top: 0;
            left: 240px;
            right: 0;
            z-index: 999;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            overflow: visible;
        }

        .sidebar.hidden ~ .navbar-top {
            left: 0;
        }

        .navbar-top-left {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .navbar-title {
            font-family: var(--font-display);
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            margin: 0;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .navbar-title i {
            font-size: 1.8rem;
        }

        .navbar-icon {
            transition: all 0.3s ease;
        }

        .navbar-top-right {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .profile-dropdown {
            position: relative;
            z-index: 1100;
        }

        /* Navbar Toggle Sidebar Button */
        .navbar-toggle-sidebar {
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            align-items: center;
            justify-content: center;
            display: flex;
            position: relative;
            overflow: hidden;
        }

        .navbar-toggle-sidebar::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.3) 0%, transparent 70%);
            border-radius: 8px;
            opacity: 0;
            transition: all 0.3s ease;
            transform: scale(0);
        }

        .navbar-toggle-sidebar i {
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            display: inline-block;
        }

        .navbar-toggle-sidebar:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.5);
            transform: scale(1.08);
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
        }

        .navbar-toggle-sidebar:hover::before {
            opacity: 1;
            transform: scale(1);
        }

        .navbar-toggle-sidebar.collapsed i {
            transform: rotate(180deg);
        }

        .navbar-toggle-sidebar:active {
            transform: scale(0.95);
        }

        /* Navbar Profile Link */
        .navbar-profile-link {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.6rem 1.2rem;
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            color: white;
            text-decoration: none;
            position: relative;
            z-index: 1050;
        }

        .navbar-profile-link:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            color: white;
        }

        .navbar-profile-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1rem;
            border: 2px solid rgba(255, 255, 255, 0.4);
        }

        .navbar-profile-name {
            font-size: 0.9rem;
            color: white;
            font-weight: 700;
        }

        .profile-toggle {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.6rem 1.2rem;
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            color: white;
            text-decoration: none;
            position: relative;
            z-index: 1050;
        }

        .profile-toggle:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .profile-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1rem;
            border: 2px solid rgba(255, 255, 255, 0.4);
        }

        .profile-name {
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
        }

        .profile-name-text {
            font-size: 0.9rem;
            color: white;
            font-weight: 700;
        }

        .profile-name-label {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.7);
            font-weight: 500;
        }

        .profile-icon {
            color: rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
        }

        .profile-toggle.active .profile-icon {
            transform: rotate(180deg);
            color: white;
        }

        .profile-menu {
            position: absolute;
            top: calc(100% + 0.8rem);
            right: 0;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            min-width: 220px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            border: 1px solid rgba(102, 126, 234, 0.1);
            z-index: 2000;
            overflow: hidden;
        }

        .profile-menu.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .profile-menu-header {
            padding: 1.2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            border-bottom: 1px solid rgba(102, 126, 234, 0.2);
        }

        .profile-menu-header-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0 auto 0.8rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .profile-menu-header-name {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 0.3rem;
        }

        .profile-menu-header-email {
            font-size: 0.85rem;
            opacity: 0.9;
        }

        .profile-menu-items {
            padding: 0.8rem 0;
            list-style: none;
            margin: 0;
        }

        .profile-menu-item {
            margin: 0;
        }

        .profile-menu-link {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.75rem 1.2rem;
            color: #2c3e50;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }

        .profile-menu-link:hover {
            background: rgba(102, 126, 234, 0.08);
            color: #667eea;
            border-left-color: #667eea;
            padding-left: 1.5rem;
        }

        .profile-menu-link i {
            font-size: 1rem;
            width: 1.2rem;
            text-align: center;
            color: #667eea;
        }

        .profile-menu-divider {
            height: 1px;
            background: rgba(0, 0, 0, 0.05);
            margin: 0.5rem 0;
        }

        .profile-menu-link-logout {
            color: #dc3545;
        }

        .profile-menu-link-logout:hover {
            background: rgba(220, 53, 69, 0.08);
            border-left-color: #dc3545;
        }

        .profile-menu-link-logout i {
            color: #dc3545;
        }

        /* Sidebar Styles */
        body {
            padding-left: 240px;
            padding-top: 70px;
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        body.sidebar-hidden {
            padding-left: 0;
        }

        .sidebar {
            width: 240px;
            background: var(--primary-gradient);
            color: white;
            padding: 1.5rem 0;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            box-shadow: 4px 0 20px rgba(102, 126, 234, 0.3);
            overflow-y: auto;
            z-index: 1000;
            transition: all 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            padding-bottom: 120px;
        }

        .sidebar.hidden {
            transform: translateX(-100%);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            opacity: 0.9;
        }

        .sidebar-brand {
            padding: 0 1.2rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 1rem;
        }

        .sidebar-brand a {
            font-weight: 800;
            font-size: 1.2rem;
            font-family: var(--font-display);
            letter-spacing: -0.5px;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            transition: all 0.3s ease;
        }

        .sidebar-brand a:hover {
            opacity: 0.9;
            transform: scale(1.05);
        }

        .sidebar-brand i {
            font-size: 1.5rem;
        }

        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-nav-item {
            margin: 0.4rem 0.8rem;
        }

        .sidebar-nav-link {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.7rem 0.8rem;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-weight: 500;
            letter-spacing: 0.3px;
            font-size: 0.95rem;
        }

        .sidebar-nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            transform: translateX(5px);
            padding-left: 1rem;
        }

        .sidebar-nav-link.active {
            background: rgba(255, 255, 255, 0.25);
            color: white;
            font-weight: 700;
        }

        .sidebar-nav-link i {
            font-size: 1rem;
            width: 1.3rem;
            text-align: center;
        }

        /* Sidebar Footer */
        .sidebar-footer {
            position: fixed;
            bottom: 1.5rem;
            left: 0.8rem;
            width: 220px;
            padding: 0;
            z-index: 1001;
        }

        .logout-form {
            margin: 0;
            width: 100%;
        }

        .btn-logout {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
            padding: 0.8rem 1rem;
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: var(--font-body);
            text-decoration: none;
        }

        .btn-logout:hover {
            background: rgba(220, 53, 69, 0.3);
            border-color: rgba(220, 53, 69, 0.5);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(220, 53, 69, 0.2);
        }

        .btn-logout i {
            font-size: 1rem;
        }

        main {
            width: 100%;
            transition: all 0.3s ease;
            padding: 3rem 2rem !important;
            margin-top: 0;
        }

        /* Mobile Sidebar Toggle */
        .sidebar-toggle {
            display: none;
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 0.8rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            margin-bottom: 1rem;
            gap: 0.5rem;
            align-items: center;
            transition: all 0.3s ease;
        }

        .sidebar-toggle:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            transition: opacity 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(4px);
        }

        .sidebar-overlay.active {
            display: block;
            opacity: 1;
        }

        @media (max-width: 768px) {
            body {
                padding-left: 0;
                padding-top: 70px;
            }

            .navbar-top {
                left: 0;
                padding: 1rem 1rem;
            }

            .navbar-top-left {
                gap: 1rem;
            }

            .navbar-title {
                font-size: 1.2rem;
            }

            .sidebar {
                width: 240px;
                transform: translateX(-100%);
                z-index: 1100;
                transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1), 
                            box-shadow 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .sidebar.active {
                transform: translateX(0);
                box-shadow: 8px 0 32px rgba(102, 126, 234, 0.4);
            }

            main {
                width: 100%;
                padding: 1.5rem 1rem !important;
            }

            .sidebar-toggle {
                display: flex !important;
            }

            div[style*="margin-left: 280px"] {
                margin-left: 0 !important;
            }
        }
        
        p, span, li {
            font-family: var(--font-body);
        }
    </style>
</head>
<body>
    <!-- Top Navbar -->
    <nav class="navbar-top">
        <div class="navbar-top-left">
            
        </div>
        
        <div class="navbar-top-right">
            
            <!-- Profile Button -->
            <a href="#" class="navbar-profile-link">
                <div class="navbar-profile-avatar">
                    {{ strtoupper(substr(Auth::user()->nama ?? 'U', 0, 1)) }}
                </div>
                <span class="navbar-profile-name">{{ Auth::user()->nama ?? 'User' }}</span>
            </a>
        </div>
    </nav>

    <!-- Sidebar Overlay (Mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar Navigation -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <a href="{{ route('dashboard') }}">
                <i class="fas fa-tools"></i>
                <span>Peminjaman Alat</span>
            </a>
            <div style="padding-top: 0.5rem; border-top: 1px solid rgba(255, 255, 255, 0.2); margin-top: 0.8rem; padding-left: 0.8rem;">
                <span style="font-size: 0.75rem; color: rgba(255, 255, 255, 0.7); text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600;">
                    @if(Auth::user()->role === 'admin')
                        <i class="fas fa-crown"></i> Administrator
                    @elseif(Auth::user()->role === 'petugas')
                        <i class="fas fa-user-tie"></i> Petugas
                    @else
                        <i class="fas fa-user"></i> Peminjam
                    @endif
                </span>
            </div>
        </div>

        <ul class="sidebar-nav">
            <li class="sidebar-nav-item">
                <a href="{{ route('dashboard') }}" class="sidebar-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            @if(Auth::user()->role === 'admin')
                <!-- Admin Menu -->
                <li class="sidebar-nav-item">
                    <a href="{{ route('admin.users') }}" class="sidebar-nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i>
                        <span>Kelola User</span>
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a href="{{ route('admin.tools') }}" class="sidebar-nav-link {{ request()->routeIs('admin.tools*') ? 'active' : '' }}">
                        <i class="fas fa-hammer"></i>
                        <span>Kelola Alat</span>
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a href="{{ route('admin.categories') }}" class="sidebar-nav-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
                        <i class="fas fa-tags"></i>
                        <span>Kelola Kategori</span>
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a href="{{ route('admin.borrowings') }}" class="sidebar-nav-link {{ request()->routeIs('admin.borrowings*') ? 'active' : '' }}">
                        <i class="fas fa-file-alt"></i>
                        <span>Data Peminjaman</span>
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a href="{{ route('admin.returns') }}" class="sidebar-nav-link {{ request()->routeIs('admin.returns*') ? 'active' : '' }}">
                        <i class="fas fa-undo"></i>
                        <span>Data Pengembalian</span>
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a href="{{ route('admin.logs') }}" class="sidebar-nav-link {{ request()->routeIs('admin.logs*') ? 'active' : '' }}">
                        <i class="fas fa-clipboard-list"></i>
                        <span>Log Aktivitas</span>
                    </a>
                </li>
            @elseif(Auth::user()->role === 'petugas')
                <!-- Petugas Menu -->
               
            @else
                <!-- Peminjam Menu -->
                <li class="sidebar-nav-item">
                    <a href="{{ route('tools.index') }}" class="sidebar-nav-link {{ request()->routeIs('tools.*') ? 'active' : '' }}">
                        <i class="fas fa-boxes"></i>
                        <span>Daftar Alat</span>
                    </a>
                </li>
                <li class="sidebar-nav-item">
                    <a href="{{ route('borrowings.index') }}" class="sidebar-nav-link {{ request()->routeIs('borrowings.*') ? 'active' : '' }}">
                        <i class="fas fa-history"></i>
                        <span>Riwayat Peminjaman</span>
                    </a>
                </li>
            @endif
        </ul>

        <!-- Logout Button -->
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Alert Messages -->
    <div style="padding: 1.5rem 2rem 0;">
        <button class="sidebar-toggle" id="sidebarToggle" style="display: none;">
            <i class="fas fa-bars"></i> Menu
        </button>
        @if ($message = session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($message = session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle Sidebar Function (Desktop)
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const navbar = document.querySelector('.navbar-top');
            const body = document.body;
            const toggleBtn = document.querySelector('.navbar-toggle-sidebar');
            
            sidebar.classList.toggle('hidden');
            toggleBtn.classList.toggle('collapsed');
            navbar.style.left = sidebar.classList.contains('hidden') ? '0' : '240px';
            body.classList.toggle('sidebar-hidden');
            
            // Store preference in localStorage
            const isSidebarHidden = sidebar.classList.contains('hidden');
            localStorage.setItem('sidebarHidden', isSidebarHidden);
        }

        // Restore sidebar state on page load
        window.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.querySelector('.sidebar');
            const body = document.body;
            const toggleBtn = document.querySelector('.navbar-toggle-sidebar');
            const isSidebarHidden = localStorage.getItem('sidebarHidden') === 'true';
            
            if (isSidebarHidden && window.innerWidth > 768) {
                sidebar.classList.add('hidden');
                body.classList.add('sidebar-hidden');
                toggleBtn.classList.add('collapsed');
                document.querySelector('.navbar-top').style.left = '0';
            }
        });

        // Sidebar toggle for mobile with overlay
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.querySelector('.sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        
        function closeSidebar() {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
            document.body.style.overflow = '';
        }

        function openSidebar() {
            sidebar.classList.add('active');
            sidebarOverlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function() {
                if (sidebar.classList.contains('active')) {
                    closeSidebar();
                } else {
                    openSidebar();
                }
            });
        }

        // Close sidebar when overlay is clicked
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', function() {
                closeSidebar();
            });
        }

        // Close sidebar when a link is clicked on mobile
        const sidebarLinks = document.querySelectorAll('.sidebar-nav-link');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    closeSidebar();
                }
            });
        });

        // Also close on logout button click
        const logoutForm = document.querySelector('.logout-form');
        if (logoutForm && window.innerWidth <= 768) {
            logoutForm.addEventListener('click', function() {
                closeSidebar();
            });
        }

        // Update toggle button visibility on window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                closeSidebar();
            }
        });
            }
        });

        // Profile Menu Toggle
        function toggleProfileMenu(event) {
            event.preventDefault();
            event.stopPropagation();
            const profileMenu = document.getElementById('profileMenu');
            const profileToggle = event.currentTarget;
            
            if (profileMenu) {
                profileMenu.classList.toggle('active');
                profileToggle.classList.toggle('active');
            }
        }

        // Close profile menu when clicking outside
        document.addEventListener('click', function(event) {
            const profileDropdown = document.querySelector('.profile-dropdown');
            const profileMenu = document.getElementById('profileMenu');
            const profileToggle = document.querySelector('.profile-toggle');
            
            if (!profileDropdown.contains(event.target)) {
                profileMenu.classList.remove('active');
                profileToggle.classList.remove('active');
            }
        });

        // Close profile menu when clicking on menu items
        const profileMenuLinks = document.querySelectorAll('.profile-menu-link');
        profileMenuLinks.forEach(link => {
            link.addEventListener('click', function() {
                const profileMenu = document.getElementById('profileMenu');
                const profileToggle = document.querySelector('.profile-toggle');
                
                if (link.tagName !== 'FORM' && !link.querySelector('form')) {
                    profileMenu.classList.remove('active');
                    profileToggle.classList.remove('active');
                }
            });
        });

        // Update navbar title when sidebar link is clicked
        const sidebarLinks = document.querySelectorAll('.sidebar-nav-link');
        const navbarTitle = document.getElementById('navbarTitle');
        const navbarIcon = document.querySelector('.navbar-icon');

        const titleMap = {
            'dashboard': { title: 'Dashboard', icon: 'fa-chart-line' },
            'tools': { title: 'Daftar Alat', icon: 'fa-boxes' },
            'borrowings': { title: 'Riwayat Peminjaman', icon: 'fa-history' }
        };

        sidebarLinks.forEach(link => {
            link.addEventListener('click', function() {
                const href = this.getAttribute('href');
                let pageType = 'dashboard';

                if (href.includes('tools')) {
                    pageType = 'tools';
                } else if (href.includes('borrowings')) {
                    pageType = 'borrowings';
                }

                const pageInfo = titleMap[pageType];
                navbarTitle.textContent = pageInfo.title;
                navbarIcon.className = `navbar-icon fas ${pageInfo.icon}`;
            });
        });

        // Set initial navbar title based on current page
        const currentPath = window.location.pathname;
        let currentPageType = 'dashboard';

        if (currentPath.includes('tools')) {
            currentPageType = 'tools';
        } else if (currentPath.includes('borrowings')) {
            currentPageType = 'borrowings';
        }

        if (titleMap[currentPageType]) {
            const pageInfo = titleMap[currentPageType];
            navbarTitle.textContent = pageInfo.title;
            navbarIcon.className = `navbar-icon fas ${pageInfo.icon}`;
        }
    </script>
</body>
</html>
