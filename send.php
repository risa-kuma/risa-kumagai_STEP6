<?php
declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.php', true, 302);
    exit;
}

$name = isset($_POST['name']) ? trim((string) $_POST['name']) : '';
$companyName = isset($_POST['companyName']) ? trim((string) $_POST['companyName']) : '';
$email = isset($_POST['email']) ? trim((string) $_POST['email']) : '';
$age = isset($_POST['age']) ? trim((string) $_POST['age']) : '';
$message = isset($_POST['message']) ? trim((string) $_POST['message']) : '';

if ($name === '' || $email === '' || $message === '') {
    header('Location: contact.php', true, 302);
    exit;
}

$emailValid = filter_var($email, FILTER_VALIDATE_EMAIL) !== false;

$to = 'admin@example.com';
$subject = '【お問い合わせ】' . $name;
$bodyLines = [
    'お名前: ' . $name,
    '会社名: ' . $companyName,
    'メールアドレス: ' . $email,
    '年齢: ' . $age,
    '',
    'お問い合わせ内容:',
    $message,
];
$body = implode("\r\n", $bodyLines);

$headers = [
    'From: noreply@example.com',
    'Content-Type: text/plain; charset=UTF-8',
    'X-Mailer: PHP/' . PHP_VERSION,
];
if ($emailValid) {
    $headers[] = 'Reply-To: ' . $email;
}

$sent = false;
if ($emailValid) {
    $sent = @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, implode("\r\n", $headers));
}

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$completionMessage = 'お問い合わせが送信されました。ありがとうございます！';
$failureMessage = 'メールの送信に失敗しました。';
$emailInvalidHint = 'メールアドレスの形式が正しくない可能性があります。';
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせフォーム - 送信完了画面</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Hiragino Sans", "Hiragino Kaku Gothic ProN", Meiryo, sans-serif;
            background: linear-gradient(135deg, #b8e0ff 0%, #ffe4d6 100%);
        }
        .wrap {
            max-width: 640px;
            margin: 2rem auto;
            padding: 1.5rem 2rem 2rem;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
        }
        .ok { color: #111; }
        .ng { color: #a30a0a; }
        p { line-height: 1.6; }
        .back-link { color: #551a8b; }
    </style>
</head>
<body>
    <div class="wrap">
        <header>
            <h1>お問い合わせフォーム - 送信完了画面</h1>
        </header>
        <?php if ($sent): ?>
            <p class="ok"><?php echo h($completionMessage); ?></p>
        <?php else: ?>
            <p class="ng"><?php echo h($failureMessage); ?></p>
            <?php if (!$emailValid): ?>
                <p><?php echo h($emailInvalidHint); ?></p>
            <?php endif; ?>
        <?php endif; ?>
        <p><a class="back-link" href="contact.php">お問い合わせフォームに戻る</a></p>
    </div>
</body>
</html>
