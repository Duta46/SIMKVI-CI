<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->renderSection('title') ?> - SIMKVI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-container {
            max-width: 450px;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .card-header {
            background: #fff;
            border-bottom: none;
            padding-top: 40px;
            text-align: center;
        }
        .btn-primary {
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            background: #4e73df;
            border: none;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background: #2e59d9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.4);
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1px solid #e3e6f0;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.1);
            border-color: #4e73df;
        }
        .input-group-text {
            background-color: #f8f9fc;
            border: 1px solid #e3e6f0;
            border-radius: 12px 0 0 12px;
            color: #b7b9cc;
        }
        .form-control.with-icon {
            border-radius: 0 12px 12px 0;
        }
        .app-logo {
            font-size: 3rem;
            color: #4e73df;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="auth-container mx-auto w-100">
        <?= $this->renderSection('main') ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
