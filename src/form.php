<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>フォーム入力</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <!-- 左 -->
    <div class="form-area">

        <h1>フォーム入力</h1>

        <form action="confirm.php" method="POST">

            <div class="form-group">
                <p>名前</p>
                <input
                    type="text"
                    id="name"
                    name="name">
            </div>

            <div class="form-group">
                <p>年齢</p>
                <input type="text" id="age" name="age">
            </div>

            <div class="form-group">
                <p>電話番号</p>
                <input type="text" id="phone" name="phone">
            </div>

            <div class="form-group">
                <p>メール</p>
                <input type="email" id="email" name="email">

            </div>

            <div class="form-group">
                <p>住所</p>
                <input type="text" id="address" name="address">
            </div>

            <!-- 質問 -->
            <div class="form-group">
                <p>質問</p>
                <input
                   type="text"
                   id="question"
                   name="question">
            </div>       

            <!-- 性別 -->
            <div class="form-group">
                <p>性別</p>

                <select id="gender" name="gender">
                   <option value="男性">男性</option>
                   <option value="女性">女性</option>
                </select>
            </div>

            <button type="submit">送信</button>

        </form>

    </div>

    <!-- 右 -->
    <div class="preview-area">

        <h1>入力内容確認</h1>

        <p>ここに確認内容が表示されます</p>

    </div>

</div>

</body>
</html>