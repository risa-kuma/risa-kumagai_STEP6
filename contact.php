<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせフォーム</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="wrap">
        <header>
            <h2>お問い合わせフォーム</h2>
        </header>

        <aside class="sidebar">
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

        <form id="contact-form" action="confirm.php" method="post" novalidate>
            <p id="form-error" class="form-error" role="alert" hidden></p>
            <table class="form-table">
                <tr>
                    <th>お名前</th>
                    <td><input type="text" name="name" id="name" size="40" maxlength="100"></td>
                </tr>
                <tr>
                    <th>会社名</th>
                    <td><input type="text" name="companyName" id="companyName" size="40" maxlength="200"></td>
                </tr>
                <tr>
                    <th>メールアドレス</th>
                    <td><input type="email" name="email" id="email" size="40" maxlength="254"></td>
                </tr>
                <tr>
                    <th>年齢</th>
                    <td><input type="text" name="age" id="age" size="40" maxlength="10" inputmode="numeric" pattern="[0-9]*"></td>
                </tr>
                <tr>
                    <th>お問い合わせ内容</th>
                    <td><textarea name="message" id="message" rows="8" cols="40" placeholder="お問い合わせ内容"></textarea></td>
                </tr>
            </table>
            <div class="actions">
                <input type="submit" name="submit" value="送信">
            </div>
        </form>

        <footer id="page-footer">
            <p>横のボタンを押すとfooterの背景色が変わります。</p>
            <button type="button" id="footer-color-btn">押してみてね！</button>
        </footer>
    </div>
    <script src="style.js"></script>
</body>
</html>
