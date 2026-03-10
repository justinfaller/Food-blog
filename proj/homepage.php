<?php
    session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="homepage.js"></script>
    <link rel="stylesheet" href="homepage.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
</head>
<body>
    <!--  HEADER  -->
    <div class="banner">
        <div id="logo">
            <img src="images/logo1.png" alt="delish logo">
        </div>
    <div class="options">
        <div class="option1">
            Main
        </div>
        <div class="option2">
            Recommendations
        </div>
        <div class="option3">
            Recipes
        </div>
        <div id="login">
            <?php
                if (isset($_SESSION['username'])){
                    echo '<a href="profile.php">'.htmlspecialchars($_SESSION['username']).'</a>';
                } else {
                    echo ' <a href="project_login.php">Login</a>';
                }
            ?>
           
        </div>
    </div>
    </div>
    <!--  CONTENT  BODY    -->
    <div class="main">
        <span id="sitename">WELCOME</span>

        <!--FIRST-->
        <div class="introduction">
            <article id="introtext">
                <div>
                    <img src="images\logo2.png" alt="">
                    <p>
                   <h1> Welcome to Delish!</h1>
                    <hr>
                    <p id="label">The Blog That Makes Your Mouth Water!</p>


                </p>
                </div>
                
            </article>
            <span id="title">DELISH!!</span>
            <img id="introimg" src="images/fruits.jpg" alt="fruits"> 
        </div>

        <!--SECOND-->
        <div class="recommendation">
            <span>RECOMMENDATIONS</span>
            <div class="reco_content">
                <article id="hot1">
                    <div>HOT TOPIC</div><hr>
                    <img src="images\grillby.jpg" alt="">
                    <p>
                        <h3>Shocking news in the food world!!!</h3> 
                        <hr>
                        Residents of the town Snowdin, Ohio flabbergasted as a man reportedly
                        broke into the establishment of Grillby's Ice Cold Beer and began 
                        chugging down 5 gallons of ketchup!
                        <hr>
                        With such a shocking event to witness the owner had also attempted to chase 
                        the culprit down the highway on a scooter after they refused to pay!
                    </p>
                </article>
                <article id="hot2">
                    <div>TOP TODAY</div><hr>
                    <img src="images\oatmeal-syrup.gif" alt="">
                    <p>
                        <h3> A Healthy Breakfast</h3>
                        <hr>
                        As they say, good food is good medicine! And with this tasty and nutricous meal
                        No matter the scenario you can never go wring with a bowl of oatmeal with a
                        stream of syrup in the morning!

                    </p>                    
                </article>
                <article id="hot3">
                    <div>HOT TOPIC</div><hr>
                    <img src="images\escoffier.png" alt="">
                    <p>
                       <h3> An Amazing Innovation!</h3>
                        <hr>
                        With the remarkable collaboration between the enginneers of the Commonwealth
                        Institute of Technology and renowned sous chef Miss Escoffier, they have 
                        succussfully invented a fully automated cooking machine!
                        <hr>
                        What could this new creation possibly imply for the culinary world's future?

                    </p>
                </article>
            </div>
        </div>

        <!--THIRD-->
        <div class="recipes">
            <span>RECIPES</span>
                <div class="reci_content">
                    <div id="recipe1">
                        <article>
                            <img src="images\burgerfinal.gif" alt="">
                            <div>
                            <h1 id="reci_step">The Chicken Stack Burger</h1>
                            
                                <ol>
                                    <li>Burger Buns</li>
                                    <li>Chicken Tenders</li>
                                    <li>Garlic</li>
                                    <li>Cheese</li>
                                </ol>
                            
                            </div>
                            
                        </article>
                    </div>
                    
                    <div id="recipe2">
                        <article>
                            <img src="images\oats.jpg" alt="oats">
                            <div id="reci_step">
                               <h1>Morning Oats</h1>
                            
                                 <ol>
                                    <li>Oatmeal</li>
                                    <li>Banana</li>
                                    <li>2x Wheat Breat Slices</li>
                                    <li>Milk</li>
                                </ol>
                            
                            </div>
                            
                        </article>
                    </div>
                    
                    <div id="recipe3">
                        <article>
                            <img src="images\blueberry raspberry.gif" alt="">
                            <div id="reci_step">
                               <h1>Sweet Strawberry 'n Blueberry Cooler</h1>
                            
                                 <ol>
                                    <li>Strawberries</li>
                                    <li>Blueberries</li>
                                    <li>Sugar</li>
                                    <li>Ice</li>
                                </ol>
                            
                            </div>
                            
                        </article>
                    </div>
                 
                    
                </div>
        </div>
    </div>
</body>
</html>