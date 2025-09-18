<?php
    $size = $_POST['size'];

    if (!is_numeric($size) || $size < 1) {
        echo "Please enter a valid positive number.";
        exit;
    }

    echo "<h2>Multiplication Table of Size $size x $size</h2>";
    echo "<table border='1' cellpadding='5'>";

    // Top row
    echo "<tr><th></th>";
    for ($i = 1; $i <= $size; $i++) {
        echo "<th>$i</th>";
    }
    echo "</tr>";

    // Table rows
    for ($i = 1; $i <= $size; $i++) {
        echo "<tr>";
        echo "<th>$i</th>"; // row header
        for ($j = 1; $j <= $size; $j++) {
            echo "<td>" . ($i * $j) . "</td>";
        }
        echo "</tr>";
    }

    echo "</table>";
    // Add return links
    echo '<a href="practice4.html">Return to Multiplication Table Input</a><br><br>';
    echo '<a href="index.html">Return to Main Menu</a>';
?>
