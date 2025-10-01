<?php
include 'config.php';

$sql = "SELECT * FROM Cocktails_items";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="The Gallery Cafe.Css">
    <link rel="stylesheet" href="addcart.css">
    <title>Cocktails</title>
</head>
<body>
    <br>
    <div class="menubarc">
        <h1>&mdash; Cocktails &mdash; <a href="Cart.html"><button class="cartimg"><img src="cart.jpg" width="30px"> <span class="quantity">0</span></button></a></h1>
    </div>
    <br>

    <section class="cdrinks">
        <!-- Static items -->
        <div class="citem">
            <img src="tommys-margarita.jpg" alt="">
            <div class="cdetail">
                <h3>Tommys Margarita</h3>
                <h3>$08.00</h3>
                <button class="add-to-cart" data-name="Tommys Margarita" data-price="8.00" data-img="tommys-margarita.jpg">Add</button>
            </div>
        </div>

        <div class="citem">
            <img src="old-fashioned.jpg" alt="">
            <div class="cdetail">
                <h3>Old Fashioned</h3>
                <h3>$10.00</h3>
                <button class="add-to-cart" data-name="Old Fashioned" data-price="10.00" data-img="old-fashioned.jpg">Add</button>
            </div>
        </div>

        <div class="citem">
            <img src="manhattan.jpg" alt="">
            <div class="cdetail">
                <h3>Manhattan</h3>
                <h3>$11.00</h3>
                <button class="add-to-cart" data-name="Manhattan" data-price="11.00" data-img="manhattan.jpg">Add</button>
            </div>
        </div>

        <div class="citem">
            <img src="noncock.jpg" alt="">
            <div class="cdetail">
                <h3>Non-Cocktail</h3>
                <h3>$09.10</h3>
                <button class="add-to-cart" data-name="Non-Cocktail" data-price="9.10" data-img="noncock.jpg">Add</button>
            </div>
        </div>

        <div class="citem">
            <img src="Gimlet.jpg" alt="">
            <div class="cdetail">
                <h3>Gimlet</h3>
                <h3>$08.72</h3>
                <button class="add-to-cart" data-name="Gimlet" data-price="8.72" data-img="Gimlet.jpg">Add</button>
            </div>
        </div>

        <div class="citem">
            <img src="cosmo.jpg" alt="">
            <div class="cdetail">
                <h3>Cosmo</h3>
                <h3>$10.00</h3>
                <button class="add-to-cart" data-name="Cosmo" data-price="10.00" data-img="cosmo.jpg">Add</button>
            </div>
        </div>

        <!-- Dynamic items -->
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '
                <div class="citem">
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
