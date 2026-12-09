<!DOCTYPE html>
<html>
<head>
    <title>Student Marks Management</title>
    <style>
        body { font-family: Arial; 
        background: #f2f2f2; 
        padding: 20px; }
        .box { background: white; 
        padding: 20px;
         width: 400px; 
         margin: auto;
          border-radius: 8px; }
          
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: center; }
        th { background: #4CAF50; color: white; }
        p { font-size: 16px; }
    </style>
</head>
<body>
<div class="box">
    <h2>Student Marks</h2>

<?php

$marks = [85, 62, 90, 74, 55, 78, 95, 68, 81, 72];


echo "<table><tr><th>Student</th><th>Marks</th></tr>";
foreach ($marks as $i => $m) {
    echo "<tr><td>Student " . ($i + 1) . "</td><td>$m</td></tr>";
}
echo "</table>";

// 2. Average
$average = array_sum($marks) / count($marks);

// 3. Highest and lowest
$highest = max($marks);
$lowest  = min($marks);

// 4. Count above 75
$count = 0;
foreach ($marks as $m) {
    if ($m > 75) {
        $count++;
    }
}

echo "<p><b>Average Marks:</b> $average</p>";
echo "<p><b>Highest Marks:</b> $highest</p>";
echo "<p><b>Lowest Marks:</b> $lowest</p>";
echo "<p><b>Students above 75:</b> $count</p>";
?>

</div>
</body>
</html>