<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>成績判定システム</title>
</head>
<body>

<?php
// 学生データの定義
$students = [
    ["name" => "田中太郎", "score" => 85],
    ["name" => "佐藤花子", "score" => 92],
    ["name" => "鈴木一郎", "score" => 78],
    ["name" => "高橋美咲", "score" => 65],
    ["name" => "伊藤健太", "score" => 58],
];


// 評価判定関数
function getGrade($score) {
    if ($score >= 90) {
        return "A";
    } elseif ($score >= 80) {
        return "B";
    } elseif ($score >= 70) {
        return "C";
    } elseif ($score >= 60) {
        return "D";
    } else {
        return "F";
    }
}

// 初期データ
$pass_count = 0;
$fail_count = 0;
$total_score = 0;

## →初期化の後にヘッド
echo "<h1>成績判定システム</h1>";
echo "<h2> 【個別成績】 </h2>";

// ループ
foreach ($students as $student) {
    $name = $student["name"];
    $score = $student["score"];
    $grade = getGrade($score);

    ## }← ×場所違う

    
    // 合格・不合格カウント
    if ($score >= 60) {
        $pass_count++;
    } else {
        $fail_count++;
    }


    //　合計
    $total_score += $score;

    // 結果の表示

    echo "{$name}: {$score}点 - 評価{$grade}<br>";
}
## echoで表示した後にforeachの括弧を閉じる


// 統計情報の表示
echo "<h2>【統計情報】</h2>";
$average = $total_score /count($students);

echo "合格者数: " . $pass_count . "人<br>";
echo "不合格者数: " . $fail_count . "人<br>";
echo "平均点: " . number_format($average, 1) . "点<br>";

?>
</body>
</html>