<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>確認画面</title>
</head>
<body>

<h1>入力内容確認</h1>

<?php

$name = $_POST["name"] ?? "";
$age = $_POST["age"] ?? "";
$phone = $_POST["phone"] ?? "";
$email = $_POST["email"] ?? "";
$address = $_POST["address"] ?? "";
$question = $_POST["question"] ?? "";
$gender = $_POST["gender"] ?? "";

$errors = [];

/* ---------------------------
   名前（ひらがな・カタカナ・漢字・）
---------------------------- */
if (!preg_match("/^[ぁ-んァ-ヶー一-龠]+$/u", $name)) {
    $errors[] = "名前の形式が正しくありません";
}

/* ---------------------------
   年齢（0〜1２０）
---------------------------- */
if (!is_numeric($age) || $age < 0 || $age > 120) {
    $errors[] = "年齢は0〜120で入力してください";
}

/* ---------------------------
   電話番号（数字とハイフン）
---------------------------- */
if (!preg_match("/^[0-9-]+$/", $phone)) {
    $errors[] = "電話番号の形式が正しくありません";
}

/* ---------------------------
   メールアドレス
---------------------------- */
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "メールアドレスの形式が正しくありません";
}

/* ---------------------------
   住所（日本語＋英数字＋ハイフン）
---------------------------- */
if (!preg_match("/^[ぁ-んァ-ヶー一-龠々ー0-9０-９a-zA-Z\s\-]+$/u", $address)) {
    $errors[] = "住所の形式が正しくありません";
}

/* ---------------------------
   エラー表示 or 正常表示
---------------------------- */

if (count($errors) > 0) {

    echo "<h2>エラー</h2>";
    foreach ($errors as $e) {
        echo "<p style='color:red;'>$e</p>";
    }

    echo "<br><a href='form.php'>戻る</a>";

} else {

    echo "<p>名前: $name</p>";
    echo "<p>年齢: $age</p>";
    echo "<p>電話番号: $phone</p>";
    echo "<p>メール: $email</p>";
    echo "<p>住所: $address</p>";
    echo "<p>質問: " . htmlspecialchars($question, ENT_QUOTES, 'UTF-8') . "</p>";
    echo "<p>性別: " . htmlspecialchars($gender, ENT_QUOTES, 'UTF-8') . "</p>";
}

?>

</body>
</html>