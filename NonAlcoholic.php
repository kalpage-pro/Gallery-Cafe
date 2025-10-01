<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="The Gallery Cafe.Css">
    <link rel="stylesheet" href="addcart.css">
    <title>Non-Alcoholic Drinks</title>
</head>
<body>
    <br>
    <div class="menubarn">
        <h1>&mdash; Drinks &mdash; <a href="Cart.html"><button class="cartimg"><img src="cart.jpg" width="30px"> <span class="quantity">0</span> </button></a></h1>
    </div>
    <br>

    <section class="ndrinks">
    <div class="nitem">
            <img src="banana.jpg" alt="">
            <div class="ndetail">
                <h3>Banana Milk</h3>
                <h3>$11.00</h3>
                <button class="add-to-cart" data-name="Banana Milk" data-price="11.00" data-img="banana.jpg">Add</button>
            </div>
        </div>
        
        <div class="nitem">
            <img src="almond-milk.jpg" alt="">
            <div class="ndetail">
                <h3>Almond Milk</h3>
                <h3>$19.00</h3>
                <button class="add-to-cart" data-name="Almond Milk" data-price="19.00" data-img="almond-milk.jpg">Add</button>
            </div>
        </div>

        <div class="nitem">
            <img src="avacado.jpg" alt="">
            <div class="ndetail">
                <h3>Avocado</h3>
                <h3>$12.00</h3>
                <button class="add-to-cart" data-name="Avocado" data-price="12.00" data-img="avacado.jpg">Add</button>
            </div>
        </div>
        
        <div class="nitem">
            <img src="orange.jpg" alt="">
            <div class="ndetail">
                <h3>Orange Juice</h3>
                <h3>$08.00</h3>
                <button class="add-to-cart" data-name="Orange Juice" data-price="8.00" data-img="orange.jpg">Add</button>
            </div>
        </div>
        
        <div class="nitem">
            <img src="woodapple.jpg" alt="">
            <div class="ndetail">
                <h3>Woodapple Juice</h3>
                <h3>$9.00</h3>
                <button class="add-to-cart" data-name="Woodapple Juice" data-price="9.00" data-img="woodapple.jpg">Add</button>
            </div>
        </div>
        
        <div class="nitem">
            <img src="mango.jpg" alt="">
            <div class="ndetail">
                <h3>Mango Juice</h3>
                <h3>$10.00</h3>
                <button class="add-to-cart" data-name="Mango Juice" data-price="10.00" data-img="mango.jpg">Add</button>
            </div>
        </div>

        <div class="nitem">
            <img src="cocacola.jpg" alt="">
            <div class="ndetail">
                <h3>Coca-Cola</h3>
                <h3>$05.00</h3>
                <button class="add-to-cart" data-name="Coca-Cola" data-price="5.00" data-img="cocacola.jpg">Add</button>
            </div>
        </div>
        
        <div class="nitem">
            <img src="pineapple.jpg" alt="">
            <div class="ndetail">
                <h3>Pineapple Juice</h3>
                <h3>$10.22</h3>
                <button class="add-to-cart" data-name="Pineapple Juice" data-price="10.22" data-img="pineapple.jpg">Add</button>
            </div>
        </div>

        <div class="nitem">
            <img src="apple.jpg" alt="">
            <div class="ndetail">
                <h3>Apple Juice</h3>
                <h3>$13.00</h3>
                <button class="add-to-cart" data-name="Apple Juice" data-price="13.00" data-img="apple.jpg">Add</button>
            </div>
        </div>    

        <?php
        include 'config.php';

        $sql = "SELECT * FROM NonAlcholic_items";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '
                <div class="nitem">
                    <img src="' . $row['image'] . '" alt="' . $row['name'] . '">
                    <div class="ndetail">
                        <h3>' . $row['name'] . '</h3>
                        <h3>$' . number_format($row['price'], 2) . '</h3>
                        <button class="add-to-cart" data-name="' . $row['name'] . '" data-price="' . $row['price'] . '" data-img="' . $row['image'] . '">Add</button>
                    </div>
                </div>';
            }
        } else {
            echo "No non-alcoholic items available.";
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
                    <li><a href="Booking.html">Reservation</a></li>
                    <li><a href="Facilities.html">Facility</a></li>
                    <li><a href="Food.html">Cuisine</a></li>
                    <li><a href="Feedback.html">Rating</a></li>
                    <li><a href="About Us.html">About Us</a></li>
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
                    <a href="https://www.instagram.com"><img src="instagram.jpg" width="40px" height="40px"></a>
                    <a href="https://www.facebook.com"><img src="facebook.png" width="40px" height="40px"></a>
                    <a href="https://www.twitter.com"><img src="twitter.png" width="40px" height="40px"></a>
                    <a href="https://www.google.com"><img src="web.png" width="40px" height="40px"></a>
                </div>
            </div>
        </div>
        <hr>
        <p class="copyright">The Gallery Cafe 2024 - All Rights Reserved</p>
    </footer>

    <script src="addcart.js"></script>
</body>
</html>
