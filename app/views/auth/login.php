<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login — Mo-Chi Time</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fredoka+One&family=Inter:wght@400;600;800&display=swap');
        body { margin:0; background: #c5ebc3; font-family: 'Inter', sans-serif; }
        .box { min-height: 100vh; display: grid; place-items: center; }
        .card { border: 0; border-radius: 24px; box-shadow: 0 20px 60px rgba(0,0,0,0.1); background: #fff; padding: 40px; }
        .btn-yellow { background-color: #ffbc0d; color: #112B3C; font-weight: 800; border: none; padding: 15px; border-radius: 12px; font-size: 1.1rem; text-transform: uppercase; }
        .btn-yellow:hover { background-color: #e5a80b; }
        .brand-title { font-family: 'Fredoka One', cursive; color: #112B3C; font-size: 2.5rem; }
    </style>
</head>
<body>
    <div class="box">
        <div class="card" style="width:min(430px,92%)">
            <div class="text-center mb-4">
                <h2 class="brand-title">MO-CHI TIME</h2>
                <p class="text-muted">Masuk ke akunmu untuk berbelanja</p>
            </div>
            
            <?php if($f=flash()): ?>
                <div class="alert alert-<?=$f['type']?>"><?=$f['message']?></div>
            <?php endif; ?>
            
            <form method="post" action="<?=e($_SERVER['SCRIPT_NAME'] ?? 'index.php')?>?route=login" autocomplete="on">
                <?=csrf_field()?>
                <div class="mb-3">
                    <label class="form-label fw-bold">Email</label>
                    <input class="form-control form-control-lg bg-light" type="email" name="email" value="<?=e($_POST['email'] ?? '')?>" autocomplete="username" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-bold">Kata Sandi</label>
                    <input class="form-control form-control-lg bg-light" type="password" name="password" autocomplete="current-password" required>
                </div>
                <button type="submit" class="btn btn-yellow w-100">MASUK</button>
            </form>
            
            <div class="small text-center mt-4 text-muted">
                <a href="<?=e(base_url('index.php?route=catalog'))?>" class="text-decoration-none text-muted">&larr; Kembali ke Katalog</a>
            </div>
        </div>
    </div>
</body>
</html>
