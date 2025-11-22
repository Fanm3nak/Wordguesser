<?PHP
session_start();
$words = [
    "METRO", "HOTEL", "POKUS", "STROM", "ROBOT",
    "TITUL", "MOTOR", "KAPSA", "RADAR", "MODEL",
    "JAZYK", "KARTA", "PRAHA", "KOPEC", "BUNDA"
];

if (isset($_POST["reset"]) || !isset($_SESSION["secret_word"])) {
    $_SESSION["secret_word"] = $words[array_rand($words)];
    $_SESSION["guessed_words"] = [];
    header("Location: index.php");
    exit;
}

if(isset($_POST["submit"]) && !empty($_POST["guessed_word"])){
    $_SESSION["guessed_words"][] = strtoupper($_POST["guessed_word"]);
    header("Location: index.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
<section>
    <h1 style="color:white; font-size:3em; font-family:'Times New Roman', Times, serif;">Wordguesser</h1>
    <form action="index.php"method="POST">
        <input type="text" name="guessed_word" placeholder="Zadej slovo...">
        <button name="submit">Odeslat</button>
    </form>

<?php
if(isset($_SESSION["guessed_words"])){
    foreach($_SESSION["guessed_words"] as $guess){
        echo "<div class='row'>";

        $guess_letters = str_split($guess);
        $secret_letters = str_split($_SESSION["secret_word"]);

        foreach($guess_letters as $i => $letters){
            
            $color = "gray";

            if(isset($secret_letters[$i]) && $letters == $secret_letters[$i]){
                $color = "green";
            }elseif(in_array($letters,$secret_letters)){
                $color = "yellow";
            }
            echo "<span class='".$color."'>".$letters."</span>";
        }
        echo"</div>";
        echo "<form action= 'index.php' method='POST'>";
        if($guess == $_SESSION["secret_word"]){
            echo "<p style='color:green;'>Uhádl si správně slovo!</p>";
            echo "<button id='reset' name='reset'>Nová hra</button>";
        }
        echo "</form>";
    }
    
}
?>
</section>
</body>
</html>