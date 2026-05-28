<?php
 //ネストされた配列
 $nesteArray = [
    "fruits" => ["apple", "banana"],
    "numbers" => [1, 2, 3],
    "nested" => [
        "a",
        "b",
        "c" => ["x", "y", "z"]
    ]
    ];

    //配列の中身を出力
    print_r($nesteArray);

    //要素数の再帰的カウント
    echo count($nesteArray, COUNT_RECURSIVE);
?>