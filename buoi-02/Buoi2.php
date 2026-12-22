<?php
// Khởi tạo biến lưu dữ liệu và mảng lỗi
$ho_ten = '';
$email = '';
$chu_de = 'Hỗ trợ kỹ thuật';
$noi_dung = '';
$errors = [];
$success = false;
$uploaded_file_path = '';

// Thư mục lưu ảnh (đặt ngoài webroot nếu muốn an toàn tối đa; ở đây dùng uploads/ + .htaccess chặn thực thi)
$upload_dir = __DIR__ . '/uploads';
$public_upload_prefix = 'uploads/';

// Tạo .htaccess chặn thực thi mã server trong thư mục uploads (nếu chạy trên Apache)
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}
$htaccess_path = $upload_dir . '/.htaccess';
if (!file_exists($htaccess_path)) {
    $htaccess_content = <<<HTACCESS
php_flag engine off
RemoveHandler .php .phtml .php3 .php4 .php5 .php7 .php8 .phar
Options -ExecCGI
<FilesMatch "\.(php|phtml|php3|php4|php5|php7|php8|phar|cgi|pl|py|jsp|asp|aspx|sh)$">
    Require all denied
</FilesMatch>
HTACCESS;
    file_put_contents($htaccess_path, $htaccess_content);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ho_ten = trim($_POST['ho_ten'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $chu_de = trim($_POST['chu_de'] ?? 'Hỗ trợ kỹ thuật');
    $noi_dung = trim($_POST['noi_dung'] ?? '');

    // 1. Kiểm tra họ tên không rỗng
    if ($ho_ten === '') {
        $errors['ho_ten'] = 'Vui lòng nhập họ tên.';
    }

    // 2. Kiểm tra email đúng định dạng
    if ($email === '') {
        $errors['email'] = 'Vui lòng nhập địa chỉ email.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email không đúng định dạng.';
    }

    // 3. Nội dung: KHÔNG bắt buộc; nếu có nhập thì kiểm tra 10 - 500 ký tự
    $len_noi_dung = mb_strlen($noi_dung, 'UTF-8');
     if ($noi_dung !== '' && ($len_noi_dung < 10 || $len_noi_dung > 500)) {
    $errors['noi_dung'] = 'Nội dung phải từ 10 đến 500 ký tự.';
     }

    // 4. Upload ảnh đại diện (3 kiểm tra bắt buộc + không tin tên/đuôi file từ client)
    $safe_ext = '';
    if (!isset($_FILES['avatar']) || $_FILES['avatar']['error'] === UPLOAD_ERR_NO_FILE) {
        // Kiểm tra 1: Bắt buộc chọn file & không lỗi upload
        $errors['avatar'] = 'Vui lòng chọn ảnh đại diện.';
    } elseif ($_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
        $errors['avatar'] = 'Có lỗi xảy ra khi tải file lên (mã lỗi: ' . (int)$_FILES['avatar']['error'] . ').';
    } else {
        $file = $_FILES['avatar'];
        $max_size = 2 * 1024 * 1024; // 2MB

        // Kiểm tra 2: Dung lượng tối đa
        if ($file['size'] <= 0 || $file['size'] > $max_size) {
            $errors['avatar'] = 'Dung lượng ảnh phải lớn hơn 0 và không vượt quá 2MB.';
        } else {
            // Kiểm tra 3: MIME type thật từ nội dung file (không tin đuôi file người dùng gửi)
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $detected_mime = $finfo->file($file['tmp_name']);

            $mime_to_ext = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/gif'  => 'gif',
                'image/webp' => 'webp',
            ];

            $img_info = @getimagesize($file['tmp_name']);

            if (
                !is_string($detected_mime) ||
                !isset($mime_to_ext[$detected_mime]) ||
                $img_info === false ||
                !isset($mime_to_ext[$img_info['mime'] ?? ''])
            ) {
                $errors['avatar'] = 'Chỉ chấp nhận file ảnh hợp lệ (JPG, PNG, GIF, WEBP).';
            } else {
                $safe_ext = $mime_to_ext[$detected_mime];
            }
        }
    }

    // Nếu hợp lệ -> đổi tên file an toàn & lưu
    if (empty($errors)) {
        $random_name = bin2hex(random_bytes(16)) . '.' . $safe_ext;
        $destination = $upload_dir . '/' . $random_name;

        if (move_uploaded_file($_FILES['avatar']['tmp_name'], $destination)) {
            chmod($destination, 0644);
            $success = true;
            $uploaded_file_path = $public_upload_prefix . $random_name;
        } else {
            $errors['avatar'] = 'Không thể lưu ảnh vào thư mục đích.';
        }
    }
}

$topics = [
    'Hỗ trợ kỹ thuật',
    'Tư vấn sản phẩm / dịch vụ',
    'Hỗ trợ đơn hàng / thanh toán',
    'Khiếu nại / phản ánh chất lượng',
    'Góp ý / cải thiện trải nghiệm',
    'Hợp tác / Báo giá',
    'Bảo hành / đổi trả',
    'Khác',
];
if (!in_array($chu_de, $topics, true)) {
    $chu_de = 'Hỗ trợ kỹ thuật';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form liên hệ</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background-color: #f4f6f9;
            margin: 0;
            padding: 30px 15px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
        }
        .card {
            background: #ffffff;
            width: 100%;
            max-width: 520px;
            padding: 32px 28px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        h1 {
            text-align: center;
            color: #1f4e79;
            margin: 0 0 6px;
            font-size: 26px;
        }
        .subtitle {
            text-align: center;
            color: #6c757d;
            font-size: 14px;
            margin: 0 0 24px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #222;
            font-size: 14px;
        }
        input[type="text"],
        input[type="email"],
        input[type="file"],
        select,
        textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            background-color: #fff;
        }
        input:focus, select:focus, textarea:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }
        textarea {
            resize: vertical;
            min-height: 110px;
        }
        .is-invalid {
            border-color: #e55353 !important;
            background-color: #fff5f5 !important;
        }
        .error-text {
            color: #dc2626;
            font-size: 12.5px;
            margin-top: 5px;
        }
        .hint {
            color: #6c757d;
            font-size: 12px;
            margin-top: 4px;
        }
        .btn-submit {
            width: 100%;
            background-color: #1971b8;
            color: #fff;
            border: none;
            padding: 12px;
            font-size: 15px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 6px;
            transition: background-color 0.2s;
        }
        .btn-submit:hover {
            background-color: #145b94;
        }
        .alert-success {
            background-color: #e6f4ea;
            border: 1px solid #a8dab5;
            color: #137333;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.6;
        }
        .avatar-preview {
            margin-top: 10px;
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #137333;
            display: block;
        }
    </style>
</head>
<body>
    <div class="card">
        <h1>Liên hệ</h1>
        <p class="subtitle">Vui lòng nhập đầy đủ thông tin bên dưới.</p>

        <?php if ($success): ?>
            <div class="alert-success">
                <strong>Gửi liên hệ thành công!</strong><br>
                <b>Họ tên:</b> <?= htmlspecialchars($ho_ten, ENT_QUOTES, 'UTF-8') ?><br>
                <b>Email:</b> <?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?><br>
                <b>Chủ đề:</b> <?= htmlspecialchars($chu_de, ENT_QUOTES, 'UTF-8') ?><br>
                <b>Nội dung:</b> <?= nl2br(htmlspecialchars($noi_dung, ENT_QUOTES, 'UTF-8')) ?><br>
                <b>Ảnh đại diện:</b>
                <img src="<?= htmlspecialchars($uploaded_file_path, ENT_QUOTES, 'UTF-8') ?>" alt="Ảnh đại diện" class="avatar-preview">
            </div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data" novalidate>
            <div class="form-group">
                <label for="ho_ten">Họ tên</label>
                <input
                    type="text"
                    id="ho_ten"
                    name="ho_ten"
                    placeholder="Nhập họ tên..."
                    value="<?= htmlspecialchars($ho_ten, ENT_QUOTES, 'UTF-8') ?>"
                    class="<?= isset($errors['ho_ten']) ? 'is-invalid' : '' ?>"
                >
                <?php if (isset($errors['ho_ten'])): ?>
                    <div class="error-text"><?= htmlspecialchars($errors['ho_ten'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="example@edu.vn"
                    value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                    class="<?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                >
                <?php if (isset($errors['email'])): ?>
                    <div class="error-text"><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="chu_de">Chủ đề</label>
                <select id="chu_de" name="chu_de">
                    <?php foreach ($topics as $t): ?>
                        <option value="<?= htmlspecialchars($t, ENT_QUOTES, 'UTF-8') ?>" <?= $chu_de === $t ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="avatar">Ảnh đại diện</label>
                <input
                    type="file"
                    id="avatar"
                    name="avatar"
                    accept="image/jpeg,image/png,image/gif,image/webp"
                    class="<?= isset($errors['avatar']) ? 'is-invalid' : '' ?>"
                >
                <div class="hint">Định dạng JPG, PNG, GIF, WEBP — Tối đa 2MB.</div>
                <?php if (isset($errors['avatar'])): ?>
                    <div class="error-text"><?= htmlspecialchars($errors['avatar'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="noi_dung">Nội dung</label>
                <textarea
                    id="noi_dung"
                    name="noi_dung"
                    placeholder="Nhập nội dung liên hệ..."
                    class="<?= isset($errors['noi_dung']) ? 'is-invalid' : '' ?>"
                ><?= htmlspecialchars($noi_dung, ENT_QUOTES, 'UTF-8') ?></textarea>
                <?php if (isset($errors['noi_dung'])): ?>
                    <div class="error-text"><?= htmlspecialchars($errors['noi_dung'], ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn-submit">Gửi liên hệ</button>
        </form>
    </div>
</body>
</html>