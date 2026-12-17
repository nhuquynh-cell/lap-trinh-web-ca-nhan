<?php
$hoTen = "Nguyễn Thị Như Quỳnh";
$lopNganh = "Công nghệ thông tin - Trường Đại học Thủ đô Hà Nội";
$gioiThieu = "Sinh viên năm 2 ngành Công nghệ thông tin, đang học môn Lập trình web.";

$duAnDaLam = [
    [
        "ten" => "Dự án Lập trình Web (đang thực hiện cùng nhóm)",
        "moTa" => "Xây dựng website theo Chủ đề 7: Website luyện tập trắc nghiệm theo chủ đề, dùng PHP và MySQL.",
    ],
    [
        "ten" => "Bài tập lớn Cấu trúc dữ liệu và Giải thuật",
        "moTa" => "Hệ thống quản lý sách thư viện bằng C++ và báo cáo tổng hợp."
    ],
    [
        "ten" => "Ứng dụng quản lý kho hàng",
        "moTa" => "Ứng dụng quản lý kho hàng bằng Java kết nối cơ sở dữ liệu."
    ]
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giới thiệu - <?php echo htmlspecialchars($hoTen); ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 780px; margin: 32px auto; padding: 0 16px; line-height: 1.6; }
        .box { border: 1px solid #ccc; border-radius: 8px; padding: 18px; margin-bottom: 18px; }
        h1, h2 { margin-top: 0; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Giới thiệu bản thân</h1>
        <p><strong>Họ và tên:</strong> <?php echo htmlspecialchars($hoTen); ?></p>
        <p><strong>Ngành / Trường:</strong> <?php echo htmlspecialchars($lopNganh); ?></p>
        <p><?php echo htmlspecialchars($gioiThieu); ?></p>
    </div>

    <div class="box">
        <h2>Các dự án đã làm</h2>
        <?php foreach ($duAnDaLam as $duAn): ?>
            <div>
                <strong><?php echo htmlspecialchars($duAn["ten"]); ?></strong>
                <p><?php echo htmlspecialchars($duAn["moTa"]); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
EOcd ~/Desktop/LapTrinhWeb_CaNhan
cp ~/Desktop/Screenshot* buoi1/kiem-tra-php-mysql.jpg 2>/dev/null || true

cat << 'EOF' > about.php
<?php
$hoTen = "Nguyễn Thị Như Quỳnh";
$lopNganh = "Công nghệ thông tin - Trường Đại học Thủ đô Hà Nội";
$gioiThieu = "Sinh viên năm 2 ngành Công nghệ thông tin, đang học môn Lập trình web.";

$duAnDaLam = [
    [
        "ten" => "Dự án Lập trình Web (đang thực hiện cùng nhóm)",
        "moTa" => "Xây dựng website theo đề tài dự kiến của nhóm, dùng PHP và MySQL."
    ],
    [
        "ten" => "Bài tập lớn Cấu trúc dữ liệu và Giải thuật",
        "moTa" => "Hệ thống quản lý sách thư viện bằng C++ và báo cáo tổng hợp."
    ],
    [
        "ten" => "Ứng dụng quản lý (Java Desktop)",
        "moTa" => "Ứng dụng quản lý bằng Java kết nối cơ sở dữ liệu."
    ]
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giới thiệu - <?php echo htmlspecialchars($hoTen); ?></title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 780px; margin: 32px auto; padding: 0 16px; line-height: 1.6; }
        .box { border: 1px solid #ccc; border-radius: 8px; padding: 18px; margin-bottom: 18px; }
        h1, h2 { margin-top: 0; }
    </style>
</head>
<body>
    <div class="box">
        <h1>Giới thiệu bản thân</h1>
        <p><strong>Họ và tên:</strong> <?php echo htmlspecialchars($hoTen); ?></p>
        <p><strong>Ngành / Trường:</strong> <?php echo htmlspecialchars($lopNganh); ?></p>
        <p><?php echo htmlspecialchars($gioiThieu); ?></p>
    </div>

    <div class="box">
        <h2>Các dự án đã làm</h2>
        <?php foreach ($duAnDaLam as $duAn): ?>
            <div>
                <strong><?php echo htmlspecialchars($duAn["ten"]); ?></strong>
                <p><?php echo htmlspecialchars($duAn["moTa"]); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
