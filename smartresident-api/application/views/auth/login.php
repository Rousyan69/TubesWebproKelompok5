<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — SmartResident</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 40%, #0f3460 100%);
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 30% 50%, rgba(0,212,170,0.08) 0%, transparent 50%),
                        radial-gradient(circle at 70% 80%, rgba(0,180,216,0.06) 0%, transparent 40%);
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(2%, -2%) rotate(1deg); }
            50% { transform: translate(-1%, 3%) rotate(-1deg); }
            75% { transform: translate(3%, 1%) rotate(0.5deg); }
        }

        .login-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .login-brand {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-brand .brand-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #00d4aa, #00b4d8);
            border-radius: 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: #1a1a2e;
            margin-bottom: 16px;
            box-shadow: 0 8px 24px rgba(0,212,170,0.3);
        }

        .login-brand h2 {
            color: #fff;
            font-weight: 800;
            font-size: 1.6rem;
            margin-bottom: 4px;
        }

        .login-brand p {
            color: rgba(255,255,255,0.5);
            font-size: 0.9rem;
        }

        .login-card {
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 20px;
            padding: 36px;
            box-shadow: 0 16px 48px rgba(0,0,0,0.2);
        }

        .login-card h4 {
            color: #fff;
            font-weight: 700;
            margin-bottom: 24px;
            font-size: 1.2rem;
        }

        .form-floating-custom {
            margin-bottom: 18px;
            position: relative;
        }

        .form-floating-custom label {
            color: rgba(255,255,255,0.6);
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 6px;
            display: block;
        }

        .form-floating-custom .input-wrapper {
            position: relative;
        }

        .form-floating-custom .input-wrapper i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.3);
            font-size: 1.05rem;
        }

        .form-floating-custom input {
            width: 100%;
            padding: 12px 14px 12px 42px;
            background: rgba(255,255,255,0.07);
            border: 2px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            color: #fff;
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
        }

        .form-floating-custom input::placeholder {
            color: rgba(255,255,255,0.3);
        }

        .form-floating-custom input:focus {
            outline: none;
            border-color: #00d4aa;
            background: rgba(0,212,170,0.06);
            box-shadow: 0 0 0 3px rgba(0,212,170,0.12);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #00d4aa, #00b4d8);
            border: none;
            border-radius: 12px;
            color: #1a1a2e;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 6px 20px rgba(0,212,170,0.3);
            margin-top: 8px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(0,212,170,0.4);
        }

        .login-footer {
            text-align: center;
            margin-top: 24px;
            color: rgba(255,255,255,0.5);
            font-size: 0.9rem;
        }

        .login-footer a {
            color: #00d4aa;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }

        .login-footer a:hover {
            color: #00b4d8;
        }

        .alert-glass {
            background: rgba(239,68,68,0.15);
            border: 1px solid rgba(239,68,68,0.3);
            color: #fca5a5;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.85rem;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-glass-success {
            background: rgba(16,185,129,0.15);
            border: 1px solid rgba(16,185,129,0.3);
            color: #6ee7b7;
        }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-brand">
        <div class="brand-icon">
            <i class="bi bi-building"></i>
        </div>
        <h2>SmartResident</h2>
        <p>Sistem Manajemen Laporan Perumahan</p>
    </div>

    <div class="login-card">
        <h4><i class="bi bi-shield-lock" style="margin-right: 8px;"></i>Masuk ke Akun</h4>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert-glass">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <?php echo $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('success')): ?>
            <div class="alert-glass alert-glass-success">
                <i class="bi bi-check-circle-fill"></i>
                <?php echo $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?>

        <?php if(validation_errors()): ?>
            <div class="alert-glass">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <?php echo validation_errors(); ?>
            </div>
        <?php endif; ?>

        <?php echo form_open('auth/login'); ?>
            <div class="form-floating-custom">
                <label>Email</label>
                <div class="input-wrapper">
                    <i class="bi bi-envelope"></i>
                    <input type="email" name="email" placeholder="contoh@email.com" required value="<?php echo set_value('email'); ?>">
                </div>
            </div>

            <div class="form-floating-custom">
                <label>Password</label>
                <div class="input-wrapper">
                    <i class="bi bi-lock"></i>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-arrow-right-circle" style="margin-right: 6px;"></i> Login
            </button>
        <?php echo form_close(); ?>

        <div class="login-footer">
            Belum punya akun? <a href="<?php echo base_url('auth/register'); ?>">Daftar Sekarang</a>
        </div>
    </div>
</div>

</body>
</html>
