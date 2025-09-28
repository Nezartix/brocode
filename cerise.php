<!DOCTYPE html>
<html>
<head>
    <title>Software Development Competency Checker</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            padding: 20px;
        }
        h2 {
            color: #333;
        }
        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            max-width: 400px;
        }
        input[type="number"] {
            width: 100%;
            padding: 8px;
            margin: 6px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        input[type="submit"] {
            background-color: #0078D7;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .result {
            margin-top: 20px;
            font-size: 18px;
        }
        .decision {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h2>Software Development Competency Checker</h2>

<form method="post">
    <label>Course 1:</label><input type="number" name="course1" required><br>
    <label>Course 2:</label><input type="number" name="course2" required><br>
    <label>Course 3:</label><input type="number" name="course3" required><br>
    <label>Course 4:</label><input type="number" name="course4" required><br>
    <label>Course 5:</label><input type="number" name="course5" required><br>
    <input type="submit" value="Check Competency">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $marks = [
        $_POST["course1"],
        $_POST["course2"],
        $_POST["course3"],
        $_POST["course4"],
        $_POST["course5"]
    ];

    $total = array_sum($marks);
    $average = $total / count($marks);
    $decision = $average >= 70 ? "Competent" : "Not Yet Competent";

    echo "<div class='result'>";
    echo "Total Marks: $total<br>";
    echo "Average: $average<br>";
    echo "<span class='decision'>Decision: $decision</span>";
    echo "</div>";
}
?>

</body>
</html>