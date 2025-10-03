<?php
    // This variable will hold our result
    $result = '';
    $error = '';

    // Check if the form has been submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Get the numbers and the operator from the form
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        $operator = $_POST['operator'];

        // Make sure the inputs are numbers
        if (is_numeric($num1) && is_numeric($num2)) {
            // Perform the calculation using a switch statement
            switch ($operator) {
                case "add":
                    $result = $num1 + $num2;
                    break;
                case "subtract":
                    $result = $num1 - $num2;
                    break;
                case "multiply":
                    $result = $num1 * $num2;
                    break;
                case "divide":
                    // Handle division by zero
                    if ($num2 == 0) {
                        $error = "Error: Cannot divide by zero!";
                    } else {
                        $result = $num1 / $num2;
                    }
                    break;
            }
        } else {
            $error = "Error: Please enter valid numbers.";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple PHP Calculator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="calculator-container">
        <h1>Simple Calculator</h1>

        <form action="index.php" method="POST">
            <input type="text" name="num1" placeholder="Enter first number" required>
            <select name="operator">
                <option value="add">+</option>
                <option value="subtract">-</option>
                <option value="multiply">*</option>
                <option value="divide">/</option>
            </select>
            <input type="text" name="num2" placeholder="Enter second number" required>
            <button type="submit">Calculate</button>
        </form>

        <?php
            // If there is an error, show it
            if ($error) {
                echo "<h2 class='error'>{$error}</h2>";
            }
            // If a result was calculated, show it
            elseif ($result !== '') {
                echo "<h2>Result: {$result}</h2>";
            }
        ?>

    </div>

</body>
</html>