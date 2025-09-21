<?php
session_start(); // Start PHP session

$result = "";
if (!isset($_SESSION['history'])) {
    $_SESSION['history'] = []; // Initialize history array
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $n1 = floatval($_POST['num1']);
    $n2 = floatval($_POST['num2']);
    $op = $_POST['operator'];

    switch($op) {
        case '+': $result = $n1 + $n2; break;
        case '-': $result = $n1 - $n2; break;
        case '*': $result = $n1 * $n2; break;
        case '/': $result = $n2 != 0 ? $n1 / $n2 : "Error (divide by 0)"; break;
        default: $result = "Invalid operation"; break;
    }

    // Save calculation to history
    $_SESSION['history'][] = "$n1 $op $n2 = $result";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP Calculator with History</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f0f0f0;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding-top: 50px;
    }
    .calculator {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0px 4px 8px rgba(0,0,0,0.2);
      text-align: center;
      width: 300px;
    }
    input {
      width: 200px;
      padding: 10px;
      margin: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 18px;
    }
    button {
      padding: 10px 15px;
      margin: 5px;
      font-size: 16px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      background: #007bff;
      color: white;
    }
    button:hover {
      background: #0056b3;
    }
    h3 {
      margin-top: 15px;
    }
    .history {
      margin-top: 20px;
      text-align: left;
    }
    .history h4 {
      margin-bottom: 5px;
    }
    .history ul {
      padding-left: 20px;
    }
  </style>
</head>
<body>

  <div class="calculator">
    <h2>PHP Calculator</h2>
    <form method="POST">
      <input type="number" name="num1" placeholder="Enter first number" required><br>
      <input type="number" name="num2" placeholder="Enter second number" required><br>

      <button type="submit" name="operator" value="+">+</button>
      <button type="submit" name="operator" value="-">-</button>
      <button type="submit" name="operator" value="*">*</button>
      <button type="submit" name="operator" value="/">/</button>
    </form>

    <h3>Result: <?php echo $result; ?></h3>

    <div class="history">
      <h4>History:</h4>
      <ul>
        <?php 
        if (!empty($_SESSION['history'])) {
            foreach (array_reverse($_SESSION['history']) as $calc) {
                echo "<li>$calc</li>";
            }
        }
        ?>
      </ul>
    </div>
  </div>

</body>
</html>
