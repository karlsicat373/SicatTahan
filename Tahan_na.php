<?php

// title of our song as well as the artist and mood of this
$title = "Tahan";
$artist = "Carl Timbol";
$mood = "Romantic, Comforting";

// Nouns, Adjectives and our verbss
$nouns = ["luha", "sinta", "ganda", "kailan"];
$verbs = ["tahan", "nakilala", "noon", "bukas"];
$adjectives = ["ganda", "payapa", "kay", "panghabang buhay"];

// LYRICSS
$verses1 = [
    "[$verbs[0]] na, andito ka na",
    "'Di na tayo mag-iisa",
    "Oh aking [$nouns[1]], mahal kong sinta",
    "Kay lakas ng ulan kay [$nouns[2]] mong [$verbs[1]]",
    "[$nouns[3]] pa kita [$verbs[1]]",
    "Kay tagal ng hindi masaya",
    "At sa wakas ay nandito ka na",
];
//first part
$chor1 = [
    "[$adjectives[2]] [$nouns[2]] ng langit at ng 'yong mata",
    "Sa gitna ng ilaw ng ating siyudad",
    "Sa ngayon, [$verbs[3]] at [$verbs[2]]",
    "Buong buhay ko",
    "Ako'y sa'yong sa'yo",
];
//second part
$verses2 = [
    "Sa ngayon at sa pagtanda",
    "Ito ang aking nadarama",
    "[$verbs[0]] mo 'ko sa duyan mo",
    "Bibigay ang gabay para habang buhay",
    "Kahit kailan, ganito o ganiyan",
    "Pangakong ako ay nandito lamang",
    "At wala na 'kong hahanapin pa",
];
//third part
$chor2 = [
    "O kay [$nouns[2]] ng langit at ng 'yong mata",
    "Sa gitna ng ilaw ng ating siyudad",
    "Pwede ba o giliw 'wag nang mag-iiba",
    "Nangangamba palagi nang nag-iisa",
    "Sa wakas nahanap ang aking tahanan sa'yo",
    "Oh buhay ko hanggang dulo",
    "Ako'y sa'yong sa'yo",
];
//bridge part
$bridges = [
    "Mahal kita",
    "Sa hirap at ginhawa",
    "At [$adjectives[3]] na tayong dalawa",
];

$finalChorus = $chor2;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $title; ?></title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    scroll-behavior: smooth;
}

body {
    font-family: 'Arial', sans-serif;
    background: url('Tahan.jpg') no-repeat center center fixed;
    background-size: cover;
    color: white;
    padding: 40px 0;
}

/* this part is just me coloring the text in my code using css */
.container {
    width: 90%;
    max-width: 750px;
    margin: auto;
    padding: 30px; 
    border-radius: 20px;
    background: rgba(0, 0, 0, 0.45);
    backdrop-filter: blur(12px);  
    box-shadow: 0 0 25px rgba(0,0,0,0.6);
}

h1 {
    font-size: 3.2em;
    margin-bottom: 0.3em;
    text-transform: uppercase;
    letter-spacing: 3px;
    color: #FFD700;
    text-shadow: 0 0 15px rgba(255,215,0,0.6);
}

p {
    font-size: 1.2em;
    margin: 10px 0;
}

.highlight {
    font-weight: bold;
    color: #FFD700;
}

.highlighted {
    color: #ffeb76;
    font-weight: bold;
    font-size: 1.15em;
}

h2 {
    font-size: 1.9em;
    margin-top: 35px;
    margin-bottom: 10px;
    color: #FFD700;
    text-shadow: 0 0 10px rgba(255,215,0,0.5);
}

.lyrics p {
    margin: 8px 0;
    line-height: 1.6;
}

.chorus {
    font-style: italic;
    color: #FFE066;
    font-weight: bold;
}

.bridge {
    font-size: 1.3em;
    font-weight: bold;
    color: #ffffff;
}
/* this is where it can adjust to the screen  */
@media (max-width: 600px) {
    h1 { font-size: 2.4em; }
    h2 { font-size: 1.5em; }
    .container { padding: 20px; }
}
</style>
</head>

<body>

<div class="container">
    <h1><?php echo $title; ?></h1>
    <p>Artist: <?php echo $artist; ?></p>
    <p>Mood: <?php echo $mood; ?></p>

    <p><strong class="highlights">Nouns:</strong> 
        <span class="highlighted"><?php echo implode(", ", $nouns); ?></span>
    </p>

    <p><strong class="highlights">Verbs:</strong> 
        <span class="highlighted"><?php echo implode(", ", $verbs); ?></span>
    </p>
    
    <p><strong class="highlights">Adjective:</strong> 
        <span class="highlighted"><?php echo implode(", ", $adjectives); ?></span>
    </p>
    <!-- this is where we call the lyrics again -->
    <div class="lyrics">
         
        <h2>Verse 1</h2>
        <?php foreach ($verses1 as $line) echo "<p>$line</p>"; ?>

        <h2>CHORUS 1</h2>
        <?php foreach ($chor1 as $line) echo "<p class='chorus'>$line</p>"; ?>

        <h2>Verse 2</h2>
        <?php foreach ($verses2 as $line) echo "<p>$line</p>"; ?>

        <h2>CHORUS 2</h2>
        <?php foreach ($chor2 as $line) echo "<p class='chorus'>$line</p>"; ?>

        <h2>Bridge</h2>
        <?php foreach ($bridges as $line) echo "<p class='bridge'>$line</p>"; ?>

        <h2>Final CHORUS</h2>
        <?php foreach ($finalChorus as $line) echo "<p class='chorus'>$line</p>"; ?>

    </div>
</div>

</body>
</html>
