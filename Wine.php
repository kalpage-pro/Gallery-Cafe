<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="The Gallery Cafe.Css">
    <title>Wine Section</title>
</head>

<body>
    <br>
    <div class="menubarw">
        <h1>&mdash; Wine Section &mdash;  
            <a href="Cart.html"><button class="cartimg"><img src="cart.jpg" width="30px"> <span class="quantity">0</span></button></a>
        </h1>     
    </div>
    <br>

    <section class="wdrinks">
    <div class="item">
            <img src="CabernetSauvignonwine.jpg" alt="Cabernet Sauvignon Wine">
            <div class="detail">
                <h3>Cabernet Sauvignon Wine</h3>
                <h3>$14.00</h3>
                <button class="add-to-cart" data-name="Cabernet Sauvignon Wine" data-price="14.00" data-img="CabernetSauvignonwine.jpg">Add</button>
            </div>
        </div>

        <div class="item">
            <img src="bobalwine.jpg" alt="Bobal Wine">
            <div class="detail">
                <h3>Bobal Wine</h3>
                <h3>$27.02</h3>
                <button class="add-to-cart" data-name="Bobal Wine" data-price="27.02" data-img="bobalwine.jpg">Add</button>
            </div>
        </div>
        
        <div class="item">
            <img src="Tempranillowine.jpg" alt="Tempranillo Wine">
            <div class="detail">
                <h3>Tempranillo Wine</h3>
                <h3>$78.05</h3>
                <button class="add-to-cart" data-name="Tempranillo Wine" data-price="78.05" data-img="Tempranillowine.jpg">Add</button>
            </div>
        </div>

        <div class="item">
            <img src="Malbecwine.jpg" alt="Malbec Wine">
            <div class="detail">
                <h3>Malbec Wine</h3>
                <h3>$18.00</h3>
                <button class="add-to-cart" data-name="Malbec Wine" data-price="18.00" data-img="Malbecwine.jpg">Add</button>
            </div>
        </div>

        <div class="item">
            <img src="redwine.webp" alt="Red Wine">
            <div class="detail">
                <h3>Red Wine</h3>
                <h3>$20.22</h3>
                <button class="add-to-cart" data-name="Red Wine" data-price="20.22" data-img="redwine.webp">Add</button>
            </div>
        </div>

        <div class="item">
            <img src="grapewine.jpg" alt="Grape Wine">
            <div class="detail">
                <h3>Grape Wine</h3>
                <h3>$52.00</h3>
                <button class="add-to-cart" data-name="Grape Wine" data-price="52.00" data-img="grapewine.jpg">Add</button>
            </div>
        </div>

        <div class="item">
            <img src="Pinotnoirwine.jpg" alt="Pinot Noir Wine">
            <div class="detail">
                <h3>Pinot Noir Wine</h3>
                <h3>$30.05</h3>
                <button class="add-to-cart" data-name="Pinot Noir Wine" data-price="30.05" data-img="Pinotnoirwine.jpg">Add</button>
            </div>
        </div>

        <div class="item">
            <img src="Malbecwine.jpg" alt="Malbec Wine">
            <div class="detail">
                <h3>Malbec Wine</h3>
                <h3>$19.00</h3>
                <button class="add-to-cart" data-name="Malbec Wine" data-price="19.00" data-img="Malbecwine.jpg">Add</button>
            </div>
        </div>
        <?php
        include 'config.php';
        
        $sql = "SELECT * FROM Wine_items";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '
                <div class="item">
                    <img src="' . $row['image'] . '" alt="' . $row['name'] . '">
                    <div class="detail">
                        <h3>' . $row['name'] . '</h3>
                        <h3>$' . number_format($row['price'], 2) . '</h3>
                        <button class="add-to-cart" data-name="' . $row['name'] . '" data-price="' . $row['price'] . '" data-img="' . $row['image'] . '">Add</button>
                    </div>
                </div>';
            }
        } else {
            echo "No items found.";
        }
        
        $conn->close();
        ?>
    </section>
    
    <footer>
        <div class="fbdy">
            <div class="col"><img src="logo.png" class="lgo">
                <p>The Gallery Café situated in Colombo,
                    is renowned for its unique blend of culinary excellence and cultural ambiance.
                    Housed within a beautifully restored 19th-century colonial mansion,
                    it offers a dining experience that seamlessly combines history with contemporary flair. </p>
            </div>

            <div class="col">
                <h3>Office <div class="underline"><span></span></div></h3>
                <p>De Kretser Place,</p>
                <p>Bambalapitiya,</p>
                <p>Colombo, Sri Lanka</p>
                <p class="email-id"> thegallerycafe@email.com</p>
                <h4>+94 - 112547652</h4>
            </div>

            <div class="col">
                <h3>Links<div class="underline"><span></span></div></h3>
                <ol class="fot">
                    <li> <a href="Booking.html"> Reservation </a></li>
                    <li> <a href="Facilities.html"> Facility</a></li>
                    <li> <a href="Food.html"> Cuisine</a></li>
                    <li> <a href="Feedback.html">Rating</a></li>
                    <li> <a href="About Us.html">About Us</a></li>
                </ol>
            </div>
            <div class="col">
                <h3>Newsletter<div class="underline"><span></span></div></h3>
                <form>
                    <img src="email.webp" class="mail">
                    <input class="email" type="email" placeholder="Enter your email id" required>
                    <button type="submit" class="bmail"><img src="go.jpg" class="mail"></button>
                </form>

                <div class="social-icon">
                    <a href="https://www.instagram.com"><img src="instagram.jpg" width="40px" height="40px" ></a>
                    <a href="https://www.facebook.com"><img src="facebook.png" width="40px" height="40px" ></a>
                    <a href="https://www.twitter.com"><img src="twitter.png" width="40px" height="40px" ></a>
                    <a href="https://www.google.com"><img src="web.png" width="40px" height="40px" ></a>
                </div>
            </div>
        </div>
        <hr>
        <p class="copyright">The Gallery Caffe 2024 - All Rights Reserved</p>
    </footer>
    <script src="addcart.js"></script>
</body>

</html>
