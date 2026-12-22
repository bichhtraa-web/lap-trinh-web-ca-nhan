<?php

$students = [
    [
        'name'  => 'Nguyễn Minh Anh',
        'class' => 'CNTT1',
        'a11'   => 8.5,
        'a12'   => 8.0,
        'a2'    => 9.0,
    ],
    [
        'name'  => 'Trần Hoàng Nam',
        'class' => 'CNTT1',
        'a11'   => 7.0,
        'a12'   => 6.5,
        'a2'    => 7.5,
    ],
    [
        'name'  => 'Lê Thị Thu Hà',
        'class' => 'CNTT2',
        'a11'   => 5.5,
        'a12'   => 6.0,
        'a2'    => 5.0,
    ],
    [
        'name'  => 'Phạm Đức Mạnh',
        'class' => 'CNTT2',
        'a11'   => 9.0,
        'a12'   => 8.5,
        'a2'    => 8.0,
    ],
    [
        'name'  => 'Vũ Khánh Linh',
        'class' => 'CNTT3',
        'a11'   => 4.0,
        'a12'   => 5.0,
        'a2'    => 4.5,
    ],
];


function tinhDiemTongKet(float $a11, float $a12, float $a2): float
{
    $tongKet = ($a11 * 0.3) + ($a12 * 0.3) + ($a2 * 0.4);
    return round($tongKet, 2);
}


function phanLoaiKetQua(float $diemTongKet): string
{
    if ($diemTongKet >= 8) {
        return 'Giỏi';
    } elseif ($diemTongKet >= 6.5) {
        return 'Khá';
    } elseif ($diemTongKet >= 5) {
        return 'Trung bình';
    } else {
        return 'Chưa đạt';
    }
}


$errors = [];
$formResult = null;

$inputName  = trim($_POST['name'] ?? '');
$inputClass = trim($_POST['class'] ?? '');
$rawA11     = trim($_POST['a11'] ?? '');
$rawA12     = trim($_POST['a12'] ?? '');
$rawA2      = trim($_POST['a2'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($inputName === '') {
        $errors[] = 'Vui lòng nhập tên sinh viên.';
    } elseif (mb_strlen($inputName) < 2) {
        $errors[] = 'Tên sinh viên phải có ít nhất 2 ký tự.';
    }

    if ($inputClass === '') {
        $errors[] = 'Vui lòng nhập lớp sinh viên.';
    }

    $validateScore = function (string $raw, string $label) use (&$errors): ?float {
        if ($raw === '') {
            $errors[] = "Vui lòng nhập điểm {$label}.";
            return null;
        }
        if (!is_numeric($raw)) {
            $errors[] = "Điểm {$label} phải là số hợp lệ.";
            return null;
        }
        $score = (float) $raw;
        if ($score < 0 || $score > 10) {
            $errors[] = "Điểm {$label} phải nằm trong khoảng từ 0 đến 10.";
            return null;
        }
        return $score;
    };

    $scoreA11 = $validateScore($rawA11, 'A11');
    $scoreA12 = $validateScore($rawA12, 'A12');
    $scoreA2  = $validateScore($rawA2, 'A2');

    if (empty($errors) && $scoreA11 !== null && $scoreA12 !== null && $scoreA2 !== null) {
        $tongKet = tinhDiemTongKet($scoreA11, $scoreA12, $scoreA2);
        $xepLoai = phanLoaiKetQua($tongKet);

        $formResult = [
            'name'     => $inputName,
            'class'    => $inputClass,
            'tongKet'  => $tongKet,
            'xepLoai'  => $xepLoai,
        ];
    }
}

function e(string $str): string
{
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý điểm sinh viên - PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #fff8fa;
            color: #222;
        }
        h2 {
            color: #b02a5b;
            border-bottom: 2px solid #f3c6d6;
            padding-bottom: 6px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 980px;
            background: #fff;
            margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #e5b8c8;
            padding: 8px 12px;
            text-align: center;
        }
        th {
            background-color: #fce4ec;
            color: #880e4f;
        }
        td.left {
            text-align: left;
            min-width: 190px;
            white-space: nowrap;
        }
        td.status {
            white-space: nowrap;
        }
        form {
            max-width: 460px;
            background: #fff;
            padding: 20px;
            border: 1px solid #e5b8c8;
            border-radius: 6px;
        }
        .form-group {
            margin-bottom: 12px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 4px;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            box-sizing: border-box;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background-color: #c2185b;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background-color: #ad1457;
        }
        .error-box {
            max-width: 460px;
            background: #ffebee;
            border: 1px solid #ef9a9a;
            color: #b71c1c;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
        }
        .result-box {
            max-width: 460px;
            background: #e8f5e9;
            border: 1px solid #a5d6a7;
            color: #1b5e20;
            padding: 14px 16px;
            border-radius: 6px;
            margin-top: 16px;
        }
    </style>
</head>
<body>

    
    <h2>Yêu cầu 1: Danh sách 5 sinh viên</h2>
    <table>
        <thead>
            <tr>
                <th>STT</th>
                <th>Tên sinh viên</th>
                <th>Lớp</th>
                <th>Điểm A11 (30%)</th>
                <th>Điểm A12 (30%)</th>
                <th>Điểm A2 (40%)</th>
                <th>Điểm tổng kết</th>
                <th>Phân loại</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $index => $sv): ?>
                <?php
                    $tongKet = tinhDiemTongKet((float)$sv['a11'], (float)$sv['a12'], (float)$sv['a2']);
                    $xepLoai = phanLoaiKetQua($tongKet);
                ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td class="left"><?= e($sv['name']) ?></td>
                    <td><?= e($sv['class']) ?></td>
                    <td><?= number_format((float)$sv['a11'], 2) ?></td>
                    <td><?= number_format((float)$sv['a12'], 2) ?></td>
                    <td><?= number_format((float)$sv['a2'], 2) ?></td>
                    <td><strong><?= number_format($tongKet, 2) ?></strong></td>
                    <td class="status"><?= e($xepLoai) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    
    <h2>Yêu cầu 2: Nhập thông tin sinh viên</h2>

    <?php if (!empty($errors)): ?>
        <div class="error-box">
            <strong>Lỗi nhập liệu:</strong>
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="name">Tên sinh viên:</label>
            <input type="text" id="name" name="name" value="<?= e($inputName) ?>" placeholder="Ví dụ: Nguyễn Văn A">
        </div>

        <div class="form-group">
            <label for="class">Lớp:</label>
            <input type="text" id="class" name="class" value="<?= e($inputClass) ?>" placeholder="Ví dụ: CNTT1">
        </div>

        <div class="form-group">
            <label for="a11">Điểm A11 (30%):</label>
            <input type="number" step="0.01" min="0" max="10" id="a11" name="a11" value="<?= e($rawA11) ?>" placeholder="0 - 10">
        </div>

        <div class="form-group">
            <label for="a12">Điểm A12 (30%):</label>
            <input type="number" step="0.01" min="0" max="10" id="a12" name="a12" value="<?= e($rawA12) ?>" placeholder="0 - 10">
        </div>

        <div class="form-group">
            <label for="a2">Điểm A2 (40%):</label>
            <input type="number" step="0.01" min="0" max="10" id="a2" name="a2" value="<?= e($rawA2) ?>" placeholder="0 - 10">
        </div>

        <button type="submit">Tính điểm &amp; Phân loại</button>
    </form>

    <?php if ($formResult !== null): ?>
        <div class="result-box">
            <h3>Kết quả sinh viên vừa nhập</h3>
            <p><strong>Tên sinh viên:</strong> <?= e($formResult['name']) ?></p>
            <p><strong>Điểm tổng kết:</strong> <?= number_format($formResult['tongKet'], 2) ?></p>
            <p><strong>Phân loại:</strong> <?= e($formResult['xepLoai']) ?></p>
        </div>
    <?php endif; ?>

</body>
</html>