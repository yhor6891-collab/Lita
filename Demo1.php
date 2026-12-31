
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>While loop</h3>
    <?php
    $i=1;
    While($i<=10){
        echo $i."<br>";
        $i++;
    }
    ?>
    <h3>Do while loop</h3>
    <?php
    do{
        echo $i."<br>";
        $i++;
    }while($i<=10);
    ?>
    <h3>For loop</h3>
    <?php
    for($i=1;$i<=10;$i++){  
        echo $i."<br>";
    }       
    ?>
    <?php
    for ($i=0;$i<=20;$i+=5){
        echo $i." ,";
    }
    ?>
     <?php
    for ($i=0;$i<=100;$i+=5){
        echo $i." ,";
    }
    ?>
    <hr>
    <?php
    $sum = 0;
    for ($i=0;$i<=100;$i+=2){
        $sum += $i;
    }
    echo "Sum: " . $sum;

    ?>
    <hr>
     <?php
    $sum = 0;
    for ($i=1;$i<=100;$i+=2){
        $sum += $i;
    }
    echo "Sum: " . $sum;

    ?>
    <h3>Multiplication For Loops</h3>
    <?php
    for ($i=1;$i<=10;$i++){
        for ($j=1;$j<=10;$j++){
            echo $i." * ".$j." = ".$i*$j."<br>";
        }
        echo "<hr>";
    }  
    ?>
   <h3>Nested For Loops</h3>
   <?php
    for ($i=1;$i<=5;$i++){
        for ($j=1;$j<=$i;$j++){
            echo "*";
        }
        echo "<br>";
    }  
    ?>

    <style>
        .pattern-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }
        .pattern-card {
            min-height: 220px;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background: #fafafa;
        }
        .pattern-card h4 {
            margin-top: 0;
        }
        .pattern-card pre {
            margin: 0;
            line-height: 1.25;
            font-family: Consolas, monospace;
        }
    </style>

    <h3>16 Pyramid and Pattern Examples</h3>
    <div class="pattern-grid">
        <?php
        $n = 5;

        function renderPattern($title, $output)
        {
            echo '<div class="pattern-card">';
            echo '<h4>' . htmlspecialchars($title) . '</h4>';
            echo '<pre>' . htmlspecialchars($output) . '</pre>';
            echo '</div>';
        }

        // 1. Right triangle
        $output = "";
        for ($i = 1; $i <= $n; $i++) {
            $output .= str_repeat("*", $i) . "\n";
        }
        renderPattern("1. Right Triangle", $output);

        // 2. Inverted right triangle
        $output = "";
        for ($i = $n; $i >= 1; $i--) {
            $output .= str_repeat("*", $i) . "\n";
        }
        renderPattern("2. Inverted Right Triangle", $output);

        // 3. Left triangle
        $output = "";
        for ($i = 1; $i <= $n; $i++) {
            $output .= str_repeat(" ", $n - $i) . str_repeat("*", $i) . "\n";
        }
        renderPattern("3. Left Triangle", $output);

        // 4. Inverted left triangle
        $output = "";
        for ($i = $n; $i >= 1; $i--) {
            $output .= str_repeat(" ", $n - $i) . str_repeat("*", $i) . "\n";
        }
        renderPattern("4. Inverted Left Triangle", $output);

        // 5. Full pyramid
        $output = "";
        for ($i = 1; $i <= $n; $i++) {
            $output .= str_repeat(" ", $n - $i) . str_repeat("*", 2 * $i - 1) . "\n";
        }
        renderPattern("5. Full Pyramid", $output);

        // 6. Inverted full pyramid
        $output = "";
        for ($i = $n; $i >= 1; $i--) {
            $output .= str_repeat(" ", $n - $i) . str_repeat("*", 2 * $i - 1) . "\n";
        }
        renderPattern("6. Inverted Full Pyramid", $output);

        // 7. Diamond
        $output = "";
        for ($i = 1; $i <= $n; $i++) {
            $output .= str_repeat(" ", $n - $i) . str_repeat("*", 2 * $i - 1) . "\n";
        }
        for ($i = $n - 1; $i >= 1; $i--) {
            $output .= str_repeat(" ", $n - $i) . str_repeat("*", 2 * $i - 1) . "\n";
        }
        renderPattern("7. Diamond", $output);

        // 8. Hollow pyramid
        $output = "";
        for ($i = 1; $i <= $n; $i++) {
            $line = str_repeat(" ", $n - $i);
            if ($i == 1) {
                $line .= "*";
            } elseif ($i == $n) {
                $line .= str_repeat("*", 2 * $i - 1);
            } else {
                $line .= "*" . str_repeat(" ", 2 * $i - 3) . "*";
            }
            $output .= $line . "\n";
        }
        renderPattern("8. Hollow Pyramid", $output);

        // 9. Hollow diamond
        $output = "";
        for ($i = 1; $i <= $n; $i++) {
            $line = str_repeat(" ", $n - $i);
            $line .= $i == 1 ? "*" : "*" . str_repeat(" ", 2 * $i - 3) . "*";
            $output .= $line . "\n";
        }
        for ($i = $n - 1; $i >= 1; $i--) {
            $line = str_repeat(" ", $n - $i);
            $line .= $i == 1 ? "*" : "*" . str_repeat(" ", 2 * $i - 3) . "*";
            $output .= $line . "\n";
        }
        renderPattern("9. Hollow Diamond", $output);

        // 10. Number right triangle
        $output = "";
        for ($i = 1; $i <= $n; $i++) {
            for ($j = 1; $j <= $i; $j++) {
                $output .= $j . " ";
            }
            $output .= "\n";
        }
        renderPattern("10. Number Triangle", $output);

        // 11. Repeated row numbers
        $output = "";
        for ($i = 1; $i <= $n; $i++) {
            for ($j = 1; $j <= $i; $j++) {
                $output .= $i . " ";
            }
            $output .= "\n";
        }
        renderPattern("11. Repeated Numbers", $output);

        // 12. Floyd's triangle
        $output = "";
        $number = 1;
        for ($i = 1; $i <= $n; $i++) {
            for ($j = 1; $j <= $i; $j++) {
                $output .= $number . " ";
                $number++;
            }
            $output .= "\n";
        }
        renderPattern("12. Floyd's Triangle", $output);

        // 13. Pascal's triangle
        $output = "";
        for ($i = 0; $i < $n; $i++) {
            $output .= str_repeat(" ", $n - $i);
            $value = 1;
            for ($j = 0; $j <= $i; $j++) {
                $output .= $value . " ";
                $value = $value * ($i - $j) / ($j + 1);
            }
            $output .= "\n";
        }
        renderPattern("13. Pascal's Triangle", $output);

        // 14. Alphabet triangle
        $output = "";
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j <= $i; $j++) {
                $output .= chr(65 + $j) . " ";
            }
            $output .= "\n";
        }
        renderPattern("14. Alphabet Triangle", $output);

        // 15. Repeating alphabet by row
        $output = "";
        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j <= $i; $j++) {
                $output .= chr(65 + $i) . " ";
            }
            $output .= "\n";
        }
        renderPattern("15. Repeated Alphabet", $output);

        // 16. Hourglass
        $output = "";
        for ($i = $n; $i >= 1; $i--) {
            $output .= str_repeat(" ", $n - $i) . str_repeat("*", 2 * $i - 1) . "\n";
        }
        for ($i = 2; $i <= $n; $i++) {
            $output .= str_repeat(" ", $n - $i) . str_repeat("*", 2 * $i - 1) . "\n";
        }
        renderPattern("16. Hourglass", $output);
        ?>
    </div>
</body>
</html>