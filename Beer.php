<?php
include 'config.php';

$sql = "SELECT * FROM Beer_items";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="The Gallery Cafe.Css">
    <link rel="stylesheet" href="addcart.css">
    <title>Beer</title>
</head>
<body>
    <br>
    <div class="menubarb">
        <h1>&mdash; Beer &mdash; <a href="Cart.html"><button class="cartimg"><img src="cart.jpg" width="30px"> <span class="quantity">0</span></button></a></h1>
    </div>
    <br>

    <section class="bdrinks">

    <!-- Static items -->
    <div class="bbitem">
            <img src="beer1.jpg" alt="">
            <div class="cdetail">
                <h3>Heineken</h3>
                <h3>$12.00</h3>
                <button class="add-to-cart" data-name="Heineken" data-price="12.00" data-img="beer1.jpg">Add</button>
            </div>
        </div>

        <div class="bbitem">
            <img src="beer2.jpg" alt="">
            <div class="cdetail">
                <h3>Modelo</h3>
                <h3>$10.00</h3>
                <button class="add-to-cart" data-name="Modelo" data-price="10.00" data-img="beer2.jpg">Add</button>
            </div>
        </div>

        <div class="bbitem">
            <img src="beer3.jpg" alt="">
            <div class="cdetail">
                <h3>Bintang</h3>
                <h3>$11.00</h3>
                <button class="add-to-cart" data-name="Bintang" data-price="11.00" data-img="beer3.jpg">Add</button>
            </div>
        </div>

        <div class="bbitem">
            <img src="beer4.jpg" alt="">
            <div class="cdetail">
                <h3>Mug</h3>
                <h3>$11.10</h3>
                <button class="add-to-cart" data-name="Mug" data-price="11.10" data-img="beer4.jpg">Add</button>
            </div>
        </div>

        <div class="bbitem">
            <img src="beer5.jpg" alt="">
            <div class="cdetail">
                <h3>Small Cann</h3>
                <h3>$04.00</h3>
                <button class="add-to-cart" data-name="Small Cann" data-price="4.00" data-img="beer5.jpg">Add</button>
            </div>
        </div>

        <div class="bbitem">
            <img src="beer6.jpg" alt="">
            <div class="cdetail">
                <h3>Cann</h3>
                <h3>$05.00</h3>
                <button class="add-to-cart" data-name="Cann" data-price="5.00" data-img="beer6.jpg">Add</button>
            </div>
        </div>
        
        <!-- Dynamic items -->
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '
                <div class="bbitem">
                    <img src="' . $row['image'] . '" alt="' . $row['name'] . '">
                    <div class="cdetail">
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
                    <a href="https://www.instagram.com"><img src="instagram.jpg"width="40px" height="40px" ></a>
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
