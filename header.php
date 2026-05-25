<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITENAME; ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <!-- Custom CSS (if any) -->
    <link rel="stylesheet" href="<?php echo URLROOT; ?>/css/style.css">
    
    <style>
        :root {
            --primary-color: #007bff;
            --secondary-color: #00d2ff;
            --dark-blue: #0a2540;
            --soft-bg: #f4f7fa;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--soft-bg);
            color: var(--dark-blue);
        }

        /* Navbar Professional Styling */
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 15px 0;
        }

        .navbar-brand { 
            font-weight: 800; 
            letter-spacing: -1px;
            color: var(--primary-color) !important;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
        }
        
        .logo-icon {
            background: var(--primary-color);
            color: white;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            margin-right: 10px;
        }

        .nav-link {
            font-weight: 600;
            color: var(--dark-blue) !important;
            font-size: 0.95rem;
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 5px;
            left: 15%;
            background-color: var(--primary-color);
            transition: width 0.4s ease;
            border-radius: 2px;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
        }

        .nav-link:hover::after {
            width: 70%;
        }

        .btn-login {
            font-weight: 700;
            color: var(--primary-color) !important;
            text-decoration: none;
            margin-right: 20px;
            font-size: 0.95rem;
            padding: 8px 18px;
            border: 2px solid transparent;
            border-radius: 12px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
        }

        .btn-login:hover {
            background: rgba(0, 123, 255, 0.08);
            border-color: rgba(0, 123, 255, 0.2);
            transform: translateY(-1px);
        }

        .btn-signup {
            background: var(--primary-color);
            color: white !important;
            border: none;
            padding: 10px 25px;
            border-radius: 12px;
            font-weight: 700;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.2);
        }

        .btn-signup:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 123, 255, 0.3);
            background: #0056b3;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="<?php echo URLROOT; ?>">
                <div class="logo-icon"><i class="fas fa-tooth"></i></div>
                ASNANGI
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link px-3" href="<?php echo URLROOT; ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="<?php echo URLROOT; ?>/home/about">About Us</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="<?php echo URLROOT; ?>/marketplace">Marketplace</a></li>
                </ul>
                
                <div class="d-flex align-items-center">
                    <?php if(isset($_SESSION['user_id'])) : ?>
                        <div class="dropdown">
                            <div class="user-profile-nav d-flex align-items-center bg-white px-3 py-2 rounded-pill shadow-sm border cursor-pointer" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                                <img src="https://ui-avatars.com/api/?name=<?php echo $_SESSION['user_name'] ?? 'User'; ?>" alt="User" class="rounded-circle me-2" width="30">
                                <span class="fw-bold small me-2 text-dark"><?php echo $_SESSION['user_name'] ?? 'User'; ?></span>
                                <i class="fas fa-chevron-down text-muted" style="font-size: 0.7rem;"></i>
                            </div>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-2" aria-labelledby="userDropdown" style="border-radius: 15px; min-width: 200px;">
                                <li><a class="dropdown-item py-2" href="<?php echo URLROOT; ?>/<?php echo $_SESSION['user_type'] ?? 'student'; ?>"><i class="fas fa-columns me-2 text-primary"></i> Dashboard</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item py-2 text-danger" href="<?php echo URLROOT; ?>/auth/logout"><i class="fas fa-sign-out-alt me-2"></i> Logout</a></li>
                            </ul>
                        </div>
                    <?php else : ?>
                        <a href="<?php echo URLROOT; ?>/auth/login" class="btn-login text-decoration-none">Log In</a>
                        <a href="<?php echo URLROOT; ?>/auth/register" class="btn btn-signup">Sign Up</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    <div style="padding-top: 80px;"> <!-- Push content below fixed navbar -->
