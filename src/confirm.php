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
   名前（ひらがな・カタカナ・漢字・英字）
---------------------------- */
if (
    $name === "" ||
    !preg_match("/^[ぁ-んァ-ヶー一-龠a-zA-Z\s]+$/u", $name)
) {
    $errors[] = "名前はひらがな、カタカナ、漢字、英字のみ使用できます。";
}

/* ---------------------------
   年齢（0〜150）
---------------------------- */
if (
    $age === "" ||
    !is_numeric($age) ||
    $age < 0 ||
    $age > 150
) {
    $errors[] = "年齢は0から150の間で入力してください。";
}

/* ---------------------------
   電話番号（数字とハイフン）
---------------------------- */
if (
    $phone === "" ||
    !preg_match("/^[0-9-]+$/", $phone)
) {
    $errors[] = "電話番号は半角数字とハイフンのみ使用できます。";
}

/* ---------------------------
   メールアドレス
---------------------------- */
if (
    $email === "" ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    $errors[] = "メールアドレスの形式が正しくありません。";
}

/* ---------------------------
   住所（ひらがな・カタカナ・漢字・英字・半角数字・ハイフン）
---------------------------- */
if (
    $address === "" ||
    !preg_match("/^[ぁ-んァ-ヶー一-龠a-zA-Z0-9\-]+$/u", $address)
) {
    $errors[] = "住所はひらがな、カタカナ、漢字、英字、半角数字、ハイフンのみ使用できます。";
}

if (count($errors) > 0) {

    echo "<h2>エラー</h2>";

    foreach ($errors as $e) {
        echo "<p style='color:red;'>$e</p>";
    }

    echo "<a href='form.php'>戻る</a>";

} else {

    echo "<h2>入力内容確認</h2>";

    echo "<p>名前: " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "</p>";
    echo "<p>年齢: " . htmlspecialchars($age, ENT_QUOTES, 'UTF-8') . "</p>";
    echo "<p>電話番号: " . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . "</p>";
    echo "<p>メール: " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "</p>";
    echo "<p>住所: " . htmlspecialchars($address, ENT_QUOTES, 'UTF-8') . "</p>";
    echo "<p>質問: " . htmlspecialchars($question, ENT_QUOTES, 'UTF-8') . "</p>";
    echo "<p>性別: " . htmlspecialchars($gender, ENT_QUOTES, 'UTF-8') . "</p>";
}


?>

