<?php
$hoTen = "Bùi Thị Bích Trà";
$lop = "Lớp : CNTTD2025B / Khoa Toán - CNTT";
$gioiThieu = "Sinh viên ngành Công nghệ thông tin, quan tâm đến phát triển web và cơ sở dữ liệu.";

$duAnDaLam = [
    [
        "ten" => "Dự án Lập trình Web",
        "congNghe" => "PHP, MySQL, HTML, CSS, JavaScript",
        "moTa" => "Xây dựng ứng dụng web cơ bản và thực hành quản lý mã nguồn với Git/GitHub."
    ],
    [
        "ten" => "Dự án / Bài tập lớn khác (ví dụ: Quản lý / C++ / Java)",
        "congNghe" => "C++ / Java / SQL",
        "moTa" => "Mô tả ngắn gọn chức năng chính và phần bạn đã thực hiện."
    ]
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>About - <?= htmlspecialchars($hoTen) ?></title>
</head>
<body>
    <h1>Giới thiệu bản thân</h1>
    <p><strong>Họ tên: Bùi Thị Bích Trà </strong> <?= htmlspecialchars($hoTen) ?></p>
    <p><strong>Lớp/Khoa: CNTTD2025B / Toán - CNTT </strong> <?= htmlspecialchars($lop) ?></p>
    <p><?= htmlspecialchars($gioiThieu) ?></p>

    <h2>Các dự án đã làm</h2>
    <ul>
        <?php foreach ($duAnDaLam as $da): ?>
            <li>
                <strong><?= htmlspecialchars($da["ten"]) ?></strong>
                (<?= htmlspecialchars($da["congNghe"]) ?>):
                <?= htmlspecialchars($da["moTa"]) ?>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
