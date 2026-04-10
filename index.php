<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Exploring WordPress Customization</h1>
    <p>Jason Buzzeo</p>
    <p>04.10.2026</p>

    <?php
    // 1. Defining three different types of variables
    $foodName = "Apple";    // String
    $foodID = 1;         // Integer
    $isFruit = true;      // Boolean

    // 2. A user-defined function using at least two of the variables
    function displayFoodDetails($name, $fruit) {
        $YorN = ($fruit) ? "Yes" : "No";
        return "Food Item: " . $name . "<br/> Is it a type of fruit?: " . $YorN;
    }

    // 3. An echo statement to display the results in a heading 2
    echo "<h2>" . displayFoodDetails($foodName, $isFruit) . "</h2>";

    // 4. An echo statement comparing JavaScript and PHP in a paragraph
    echo "<p>While both are popular web languages, PHP is primarily a server-side language used for backend tasks like database management, whereas JavaScript traditionally handles client-side interactivity within the browser.</p>";
    ?>

</body>
</html>