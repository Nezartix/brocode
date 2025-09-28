<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grades Checkup</title>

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
            font-weight: bold;
        }
        .decision {
            color: green;
            font-weight: bold;
        }
        #decision {
            color: red;
            font-weight: bold;
        }
           </style>
        
</head>
<body>

    <center>

        <form method="post">

            <label>PHP Learning</label>
            <input type="number" name="module1" required><br><br>
            <label>Basics of Networking</label>
            <input type="number" name="module2" required><br><br>
            <label>Database</label>
            <input type="number" name="module3" required><br><br>
            <label>Data Structure</label>
            <input type="number" name="module4" required><br><br>
            <label>Machine Learning</label>
            <input type="number" name="module5" required><br><br>
            <input type="submit" value="Check Out!">

        </form>

    </center>



<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $grades = [
        $_POST["module1"],
        $_POST["module2"],
        $_POST["module3"],
        $_POST["module4"],
        $_POST["module5"],
    ];

    $total = array_sum($grades);
    $average = $total / count($grades);

    if ($average >= 70) {
        $decision = '<span style="color: green;">Competent!</span>';
    } else {
        $decision = '<span style="color: red;">Not Yet Competent!</span>';
    }

    echo "<div class='result'>";
    echo "<center>Total Grades: $total</center><br>";
    echo "<center>Average: $average%</center><br>";
    echo "<center>Decision: $decision</center>";
    echo "</div>";

}
?>


</body>
</html>