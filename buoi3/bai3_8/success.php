<?php
session_start();

$record = $_SESSION['contact_success'] ?? null;
unset($_SESSION['contact_success']);

function e(string $v): string {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

if (!$record) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>Gửi liên hệ thành công</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f3f5f7; padding: 32px; }
    .box { max-width: 560px; margin: 0 auto; background: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,.08); }
    .ok { background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 6px; font-weight: 600; margin-bottom: 18px; }
    .avatar { width: 120px; height: 120px; object-fit: cover; border-radius: 8px; border: 1px solid #cbd5e1; }
    .row { margin-bottom: 10px; }
    a { display: inline-block; margin-top: 16px; color: #1d6fb8; text-decoration: none; font-weight: 600; }
  </style>
</head>
<body>
  <div class="box">
    <div class="ok">Gửi liên hệ thành công! Thông tin đã được tiếp nhận.</div>
    <div class="row"><strong>Họ tên:</strong> <?= e($record['name']) ?></div>
    <div class="row"><strong>Email:</strong> <?= e($record['email']) ?></div>
    <div class="row"><strong>Chủ đề:</strong> <?= e($record['topic']) ?></div>
    <div class="row"><strong>Nội dung:</strong><br><?= nl2br(e($record['message'])) ?></div>
    <?php if (!empty($record['avatar_path'])): ?>
      <div class="row"><strong>Ảnh đại diện:</strong><br><img class="avatar" src="<?= e($record['avatar_path']) ?>" alt="Ảnh đại diện"></div>
    <?php endif; ?>
    <a href="index.php">← Quay lại form liên hệ</a>
  </div>
</body>
</html>