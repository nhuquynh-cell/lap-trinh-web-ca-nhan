<?php
session_start();

$allowedTopics = [
    'Hỗ trợ kĩ thuật',
    'Tư vấn dịch vụ',
    'Góp ý & phản hồi',
    'Hợp tác / tuyển dụng',
    'Khác',
];

$errors = $_SESSION['form_errors'] ?? [];
$data = $_SESSION['form_data'] ?? [
    'name'    => '',
    'email'   => '',
    'topic'   => $allowedTopics[0],
    'message' => '',
];
unset($_SESSION['form_errors'], $_SESSION['form_data']);

function e(string $v): string {
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}

function endsWith(string $haystack, string $needle): bool {
    $len = mb_strlen($needle, 'UTF-8');
    if ($len === 0) {
        return true;
    }
    return mb_substr($haystack, -$len, null, 'UTF-8') === $needle;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = [];
    $data = [
        'name'    => trim($_POST['name'] ?? ''),
        'email'   => trim($_POST['email'] ?? ''),
        'topic'   => trim($_POST['topic'] ?? $allowedTopics[0]),
        'message' => trim($_POST['message'] ?? ''),
    ];

    if (!in_array($data['topic'], $allowedTopics, true)) {
        $data['topic'] = $allowedTopics[0];
    }
    if ($data['name'] === '') {
        $errors['name'] = 'Vui lòng nhập họ tên.';
    }
    $emailLower = mb_strtolower($data['email'], 'UTF-8');
    if (
        $data['email'] === '' ||
        !filter_var($data['email'], FILTER_VALIDATE_EMAIL) ||
        !endsWith($emailLower, '@hnmu.edu.vn')
    ) {
        $errors['email'] = 'Email phải đúng định dạng và thuộc tên miền @hnmu.edu.vn.';
    }
    $msgLen = mb_strlen($data['message'], 'UTF-8');
    if ($data['message'] === '' || $msgLen < 10 || $msgLen > 500) {
        $errors['message'] = 'Nội dung phải từ 10 đến 500 ký tự.';
    }
    $avatarRelPath = '';
    $avatarFile = $_FILES['avatar'] ?? null;

    if (!$avatarFile || $avatarFile['error'] === UPLOAD_ERR_NO_FILE) {
        $errors['avatar'] = 'Vui lòng chọn ảnh đại diện.';
    } elseif ($avatarFile['error'] !== UPLOAD_ERR_OK) {
        $errors['avatar'] = 'Tải file thất bại (mã lỗi: ' . (int)$avatarFile['error'] . ').';
    } else {
        $maxBytes = 2 * 1024 * 1024; // 2MB
        if ($avatarFile['size'] > $maxBytes) {
            $errors['avatar'] = 'Kích thước ảnh tối đa là 2MB.';
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($avatarFile['tmp_name']);
        $mimeToExt = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];
        $ext = strtolower(pathinfo($avatarFile['name'], PATHINFO_EXTENSION));

        if (!isset($errors['avatar'])) {
            if (!isset($mimeToExt[$mime]) || !in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                $errors['avatar'] = 'Chỉ cho phép ảnh JPG, JPEG, PNG hoặc WEBP.';
            } elseif (getimagesize($avatarFile['tmp_name']) === false) {
                $errors['avatar'] = 'File tải lên không phải ảnh hợp lệ.';
            }
        }

        if (!isset($errors['avatar'])) {
            $uploadDir = __DIR__ . '/uploads';
            if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
                $errors['avatar'] = 'Không thể tạo thư mục lưu ảnh.';
            } else {
                $safeExt = $mimeToExt[$mime];
                $newName = 'avatar_' . bin2hex(random_bytes(12)) . '.' . $safeExt;
                $dest = $uploadDir . '/' . $newName;

                if (move_uploaded_file($avatarFile['tmp_name'], $dest)) {
                    $avatarRelPath = 'uploads/' . $newName;
                } else {
                    $errors['avatar'] = 'Không thể lưu ảnh đại diện lên máy chủ.';
                }
            }
        }
    }

    if (!empty($errors)) {
        $_SESSION['form_errors'] = $errors;
        $_SESSION['form_data'] = $data;
        header('Location: index.php');
        exit;
    }

    $_SESSION['contact_success'] = [
        'name'        => $data['name'],
        'email'       => $data['email'],
        'topic'       => $data['topic'],
        'message'     => $data['message'],
        'avatar_path' => $avatarRelPath,
    ];
    header('Location: success.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>3.8 - Form liên hệ</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f3f5f7; margin: 0; padding: 32px; }
    .card { max-width: 560px; margin: 0 auto; background: #fff; padding: 28px; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,.08); }
    h1 { margin: 0 0 6px; text-align: center; font-size: 28px; }
    .sub { text-align: center; color: #666; margin: 0 0 24px; }
    .group { margin-bottom: 16px; }
    label { display: block; font-weight: 600; margin-bottom: 6px; }
    input[type="text"], input[type="email"], select, textarea {
      width: 100%; box-sizing: border-box; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 15px;
    }
    textarea { min-height: 120px; resize: vertical; }
    .error-input { border-color: #dc2626 !important; background: #fef2f2; }
    .error-text { color: #dc2626; font-size: 13px; margin-top: 5px; }
    .hint { color: #64748b; font-size: 13px; margin-top: 5px; }
    button { width: 100%; padding: 12px; background: #1d6fb8; color: #fff; border: 0; border-radius: 6px; font-size: 16px; font-weight: 600; cursor: pointer; }
    button:hover { background: #155a96; }
  </style>
</head>
<body>
  <div class="card">
    <h1>Liên hệ</h1>
    <p class="sub">Vui lòng nhập đầy đủ thông tin bên dưới.</p>

    <form action="index.php" method="post" enctype="multipart/form-data" novalidate>
      <div class="group">
        <label for="name">Họ tên</label>
        <input id="name" type="text" name="name" value="<?= e($data['name']) ?>" class="<?= isset($errors['name']) ? 'error-input' : '' ?>" placeholder="Nguyễn Thị Như Quỳnh">
        <?php if (isset($errors['name'])): ?>
          <div class="error-text"><?= e($errors['name']) ?></div>
        <?php endif; ?>
      </div>

      <div class="group">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="<?= e($data['email']) ?>" class="<?= isset($errors['email']) ? 'error-input' : '' ?>" placeholder="ten@hnmu.edu.vn">
        <div class="hint">Chỉ chấp nhận email trường (@hnmu.edu.vn).</div>
        <?php if (isset($errors['email'])): ?>
          <div class="error-text"><?= e($errors['email']) ?></div>
        <?php endif; ?>
      </div>

      <div class="group">
        <label for="topic">Chủ đề</label>
        <select id="topic" name="topic">
          <?php foreach ($allowedTopics as $topic): ?>
            <option value="<?= e($topic) ?>" <?= $data['topic'] === $topic ? 'selected' : '' ?>><?= e($topic) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="group">
        <label for="message">Nội dung</label>
        <textarea id="message" name="message" class="<?= isset($errors['message']) ? 'error-input' : '' ?>" placeholder="Nhập nội dung liên hệ..."><?= e($data['message']) ?></textarea>
        <div class="hint">Nội dung phải từ 10 đến 500 ký tự.</div>
        <?php if (isset($errors['message'])): ?>
          <div class="error-text"><?= e($errors['message']) ?></div>
        <?php endif; ?>
      </div>

      <div class="group">
        <label for="avatar">Upload ảnh đại diện</label>
        <input id="avatar" type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
        <div class="hint">Định dạng JPG, PNG, WEBP — tối đa 2MB.</div>
        <?php if (isset($errors['avatar'])): ?>
          <div class="error-text"><?= e($errors['avatar']) ?></div>
        <?php endif; ?>
      </div>

      <button type="submit">Gửi liên hệ</button>
    </form>
  </div>
</body>
</html>