<!-- FIONA ELIAH UY
    WD-2021
    NOVEMBER 20, 2025 -->

<?php
  // INFO
  $title = "Moon River";
  $artist = "Frank Ocean";
  $mood = "Bittersweet";

  // ARRAYS
  $nouns = ["river", "mile", "dream", "maker", "heart", "breaker", "way", "drifters", "world", "ends", "life", "bend", "friend" ];
  $verbs = ["crossing", "goin",  "see","chasin",  "become"];
  $adjectives = ["wider", "crazy",  "same", "such"];

  // VERSE

  $intro = [
    " One, two ",
   ];

   $introlyrics = implode(" ", $intro);
   

  $chorus1 = [ 
    " Moon {$nouns[0]}, {$adjectives[0]} than a {$nouns[1]}
    I'm {$verbs[0]} you in style someday
    A {$nouns[2]} {$nouns[3]} (Maker)
    My {$nouns[4]} (You heart) {$nouns[5]}
    Wherever you're {$verbs[1]}', I'm goin' that {$nouns[6]} (Same) ",
   ];

    $chorus1lyrics = implode(" ", $chorus1);
   
   $refrain1 = [ 
    " Two {$nouns[7]} off to see the {$nouns[8]}
    There's such a{$adjectives[1]} world to {$verbs[3]}
    We're all chasin' after all the same
   {$verbs[4]}' after our {$nouns[9]} ",
   ]; 
     
    $refrain1lyrics = implode(" ", $refrain1);

   $chorus2 = [
    " Moon River, wider than a mile
    Crossin' in style someday
    My dream maker, heartbreaker
    Wherever you're goin', I'm goin' the {$adjectives[2]} ",
   ];

   $chorus2lyrics = implode(" ", $chorus2);

   $refrain2 = [
   " Two drifters off to see the world
    It's {$adjectives[3]} a crazy world, you'll see (What I see, who I become, what I see, who I {$verbs[4]})
    We're all chasin' after our ends
    Chasin' after our ends ",
   ]; 

   $refrain2lyrics = implode(" ", $refrain2);

   $outro = [ 
    " {$nouns[10]}'s just around the bend, my {$nouns[11]}
    Moon River and me"
   ];

   $outrolyrics = implode(" ", $outro);
?>

<!--OPERATOR-->

<!DOCTYPE html>
<html lang = "en">
    <head>
        <meta charset = "utf-8">
        <meta name = "viewport" content = "width=device-width, initial-scale=1">
        <title> Moon River - Frank Ocean</title>
        <style> 
         html{
            font-family: "Georgia", serif;
            color: white;
            font-size: 1em;
        
        }

        body {
            background-color:rgb(129, 14, 27);
            text-align: center;
        }

        .album-cover {
            background-image: url("moonriver.png");
            position: relative;
        }

        .name, section {
            font-family: "Times New Roman", Times, serif;
        }

  
        </style>

    </head>
    <body>
       <div class="album-cover">
         <img src = "moonriver.png">
        </div>

        <h1><?= $title?></h1>
        <h3><?= $artist?></h3>
        <h3><?= $mood?></h3>

        <h3>Intro</h3>
        <p><?= $introlyrics?></p>
        <br>

        <h3>Chorus 1</h3>
        <p><?= $chorus1lyrics?></p>
        <br>

        <h3>Refrain 1</h3>
        <p><?= $refrain1lyrics?></p>
        <br>

        <h3>Chorus 2</h3>
        <p><?= $chorus2lyrics?></p>
        <br>
        
        <h3>Refrain 2</h3>
        <p><?= $refrain2lyrics?></p>
        <br>

        <h3>Outro</h3>
        <p><?= $outrolyrics?></p>
        <br>

       
    </body>

    <footer>
        <p class = "name">Fiona Eliah Uy</p>
        <p class = "section"> WD-201 </p>

    </footer>
    

    
    

</html>
   




