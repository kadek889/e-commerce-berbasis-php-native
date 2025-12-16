<?php
/**
 * Customer Login - LokFash
 */
require_once 'includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    if (isAdmin()) {
        redirect('admin/index.php');
    } else {
        redirect('index.php');
    }
}

$error = '';
$email = '';
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $redirect = $_POST['redirect'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Email dan password wajib diisi.';
    } else {
        $conn = getConnection();
        
        $stmt = $conn->prepare("SELECT id, nama, email, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password'])) {
                // Clear any existing session data first
                session_regenerate_id(true);
                
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                
                setFlash('success', 'Selamat datang, ' . $user['nama'] . '!');
                
                $stmt->close();
                $conn->close();
                
                // Redirect based on role
                if ($user['role'] === 'admin') {
                    redirect('admin/index.php');
                } else {
                    if (!empty($redirect)) {
                        redirect($redirect);
                    } else {
                        redirect('index.php');
                    }
                }
                exit();
            } else {
                $error = 'Password salah.';
            }
        } else {
            $error = 'Email tidak terdaftar.';
        }
        
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - LokFash</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <a href="index.php" class="auth-logo d-block">Lok<span>Fash</span></a>
            
            <h4 class="text-center mb-4">Masuk ke Akun</h4>
            
            <?php 
            displayFlash();
            if (!empty($error)): 
            ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>
            
            <form method="POST" action="login.php">
                <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect) ?>">
                
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control form-control-custom" 
                           value="<?= htmlspecialchars($email) ?>" required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control form-control-custom" required>
                </div>
                
                <button type="submit" class="btn btn-primary-custom w-100 mb-3">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                </button>
                
                <p class="text-center text-muted mb-3">
                    Belum punya akun? <a href="register.php" class="text-primary-custom">Daftar sekarang</a>
                </p>
                
                <hr>
                
                <p class="text-center mb-0">
                    <a href="admin/login.php" class="text-muted small">
                        <i class="bi bi-shield-lock me-1"></i>Login Admin
                    </a>
                </p>
            </form>
            
            <div class="mt-4 pt-3 border-top">
                <p class="text-muted small mb-1">Demo Customer:</p>
                <p class="text-muted small mb-0">
                    Email: <code>budi@email.com</code><br>
                    Password: <code>password</code>
                </p>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
