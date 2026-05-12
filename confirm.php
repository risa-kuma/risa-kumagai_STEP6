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

$errors = [];
if ($name === '') {
    $errors[] = 'お名前は必須です。';
}
if ($email === '') {
    $errors[] = 'メールアドレスは必須です。';
}
if ($message === '') {
    $errors[] = 'お問い合わせ内容は必須です。';
}
$valid = $errors === [];

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせフォーム - 確認画面</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Hiragino Sans", "Hiragino Kaku Gothic ProN", Meiryo, sans-serif;
            background: linear-gradient(135deg, #b8e0ff 0%, #ffe4d6 100%);
        }
        .wrap {
            max-width: 720px;
            margin: 2rem auto;
            padding: 1.5rem 2rem 2rem;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
        }
        table.form-table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 1rem;
        }
        table.form-table th,
        table.form-table td {
            border: 3px solid #333;
            padding: 0.5rem 0.75rem;
            vertical-align: top;
            word-break: break-word;
        }
        table.form-table th {
            width: 12em;
            text-align: left;
            font-weight: normal;
            background: #f5f5f5;
        }
        aside nav ul {
            margin: 0.5rem 0 0;
            padding-left: 1.25rem;
        }
        .actions {
            margin-top: 1rem;
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
            align-items: center;
        }
        .error-box {
            margin-top: 1rem;
            padding: 1rem 1.25rem;
            border: 3px solid #a30a0a;
            background: #fff0f0;
            border-radius: 8px;
        }
        .error-box .error-title {
            margin: 0 0 0.5rem;
            color: #a30a0a;
            font-weight: bold;
        }
        .error-box ul {
            margin: 0 0 1rem;
            padding-left: 1.25rem;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="wrap">
        <header>
            <h2>お問い合わせフォーム - 確認画面</h2>
        </header>

        <aside>
            <nav>
                <ul>
                    <li><a href="index.php">トップページ</a></li>
                    <li><a href="popular.php">人気投稿</a></li>
                    <li><a href="products.php">エンジニアおすすめ商品</a></li>
                    <li><a href="articles.php">エンジニアおすすめ記事</a></li>
                    <li><a href="post.php">投稿ページ</a></li>
                </ul>
            </nav>
        </aside>

        <?php if (!$valid): ?>
            <div class="error-box" role="alert">
                <p class="error-title">入力内容にエラーがあります。</p>
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?php echo h($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <table class="form-table">
                <tr>
                    <th>お名前</th>
                    <td><?php echo h($name); ?></td>
                </tr>
                <tr>
                    <th>会社名</th>
                    <td><?php echo h($companyName); ?></td>
                </tr>
                <tr>
                    <th>メールアドレス</th>
                    <td><?php echo h($email); ?></td>
                </tr>
                <tr>
                    <th>年齢</th>
                    <td><?php echo h($age); ?></td>
                </tr>
                <tr>
                    <th>お問い合わせ内容</th>
                    <td><?php echo nl2br(h($message), false); ?></td>
                </tr>
            </table>

            <div class="actions">
                <p><a href="contact.php">お問い合わせフォームに戻る</a></p>
            </div>
        <?php else: ?>
            <table class="form-table">
                <tr>
                    <th>お名前</th>
                    <td><?php echo h($name); ?></td>
                </tr>
                <tr>
                    <th>会社名</th>
                    <td><?php echo h($companyName); ?></td>
                </tr>
                <tr>
                    <th>メールアドレス</th>
                    <td><?php echo h($email); ?></td>
                </tr>
                <tr>
                    <th>年齢</th>
                    <td><?php echo h($age); ?></td>
                </tr>
                <tr>
                    <th>お問い合わせ内容</th>
                    <td><?php echo nl2br(h($message), false); ?></td>
                </tr>
            </table>

            <form action="send.php" method="post" class="actions">
                <input type="hidden" name="name" value="<?php echo h($name); ?>">
                <input type="hidden" name="companyName" value="<?php echo h($companyName); ?>">
                <input type="hidden" name="email" value="<?php echo h($email); ?>">
                <input type="hidden" name="age" value="<?php echo h($age); ?>">
                <input type="hidden" name="message" value="<?php echo h($message); ?>">
                <input type="submit" name="submit" value="送信">
                <button type="button" onclick="history.back();">戻る</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
