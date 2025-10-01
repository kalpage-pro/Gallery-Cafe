<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="The Gallery Cafe.css">
    <title>Dinner Menu</title>
</head>
<body>
    <section class="Dinner">

    
        <div class="bard">
            <h1>&mdash; Dinner &mdash;
                <a href="cart.html"><button class="cartimg"><img src="cart.jpg" width="30px"> <span class="quantity">0</span></button></a>
            </h1>
        </div>

 
        <!-- Dinner Item 1 -->
        <div class="containerd">
            <div class="ditem"><img src="nasigoreng.jpg"> <br> &nbsp;&nbsp;&nbsp;<h1>Nasi goreng</h1></div>
            <div class="didetal"><br><h1>Nasi goreng</h1><br><p>Nasi goreng (fried rice) is one of the national dishes of Indonesia. Although similar to fried rice from other countries in Asia, what makes nasi goreng different is sweet soy sauce (kecap manis). 
                Nasi goreng is highly influenced by the Chinese immigrants in Indonesia...</p><br><h1>$12.00</h1></div>
            <div class="dbtn"><button class="add-to-cart" data-name="Nasi goreng" data-price="12.00" data-img="nasigoreng.jpg">Add</button></div>
        </div>

        <!-- Dinner Item 2 -->
        <div class="containerd">
            <div class="ditem"><img src="dpasta.jpg">  <br> &nbsp;&nbsp;&nbsp;<h1>Cheese pasta</h1></div>
            <div class="didetal"><br><h1>Cheese pasta</h1><br><p>This Cheese Pasta has your choice of pasta smothered in a delicious broccoli cheese sauce! This 30-minute recipe makes a perfect side dish or meatless meal!</p>
                <br><h1>$15.00</h1></div>
            <div class="dbtn"><button class="add-to-cart" data-name="Cheese pasta" data-price="15.00" data-img="dpasta.jpg">Add</button></div>
        </div>

        <!-- Dinner Item 3 -->
        <div class="containerd">
            <div class="ditem"><img src="dchickenpasta.jpg"> <br> &nbsp;&nbsp;&nbsp; <h1>Chicken Pasta</h1></div>
            <div class="didetal"><br> <h1>Chicken Pasta</h1><br><p>This Chicken Pasta is deliciously smothered in a rich and creamy sauce. Perfect for a hearty meal!</p>
                <br><h1>$18.00</h1></div>
            <div class="dbtn"><button class="add-to-cart" data-name="Chicken Pasta" data-price="18.00" data-img="dchickenpasta.jpg">Add</button></div>
        </div>

        <!-- Dinner Item 4 -->
        <div class="containerd">
            <div class="ditem"><img src="dfrenchbread.jpg"> <br> &nbsp;&nbsp;&nbsp;<h1>French bread</h1></div>
            <div class="didetal"><br><h1>French bread</h1><br><p>This French bread recipe yields hot, fresh loaves with a crisp, crunchy crust and slightly chewy center. Perfect for any meal!</p>
                <br><h1>$05.00</h1></div>
            <div class="dbtn"><button class="add-to-cart" data-name="French bread" data-price="05.00" data-img="dfrenchbread.jpg">Add</button></div>
        </div>

        <!-- Dinner Item 5 -->
        <div class="containerd">
            <div class="ditem"><img src="dlasagna.jpg"> <br> &nbsp;&nbsp;&nbsp; <h1>Lasagna</h1></div>
            <div class="didetal"><br><h1>Lasagna</h1><br><p>The Best Lasagna is here! Layered with a rich, tomato sauce, a creamy parmesan white sauce and topped with fresh mozzarella!</p>
                <br><h1>$20.00</h1></div>
            <div class="dbtn"><button class="add-to-cart" data-name="Lasagna" data-price="20.00" data-img="dlasagna.jpg">Add</button></div>
        </div>

        <!-- Dinner Item 6 -->
        <div class="containerd">
            <div class="ditem"><img src="dveggiesoup.jpg"> <br> &nbsp;&nbsp;&nbsp; <h1>Veggie Soup</h1></div>
            <div class="didetal"><br><h1>Veggie Soup</h1><br><p>This hearty veggie soup is packed with fresh vegetables and spices. Perfect for a cozy dinner!</p><br>
                <h1>$08.00</h1></div>
            <div class="dbtn"><button class="add-to-cart" data-name="Veggie Soup" data-price="08.00" data-img="dveggiesoup.jpg">Add</button></div>
        </div>

        <!-- Dinner Item 7 -->
        <div class="containerd">
            <div class="ditem"><img src="bakenandeggs.jpg"> <br> &nbsp;&nbsp;&nbsp;<h1>Cheese Lasagna</h1></div>
            <div class="didetal"><br><h1>Cheese Lasagna</h1><br><p>Layers of lasagna noodles stuffed with a delicious cheese sauce, bacon, and more cheese! Prep this the night before for a convenient meal.</p>
                <br><h1>$22.00</h1></div>
            <div class="dbtn"><button class="add-to-cart" data-name="Cheese Lasagna" data-price="22.00" data-img="bakenandeggs.jpg">Add</button></div>
        </div>

        <!-- Dinner Item 8 -->
        <div class="containerd">
            <div class="ditem"><img src="pizzmargherita.jpg"> <br> &nbsp;&nbsp;&nbsp;<h1>Pizza Margherita</h1></div>
            <div class="didetal"><br><h1>Pizza Margherita</h1><br><p>Pizza Margherita with hand-crushed peeled tomatoes, mozzarella, fresh basil leaves, and extra virgin olive oil. A classic Italian favorite!</p>
                <br><h1>$14.00</h1></div>
            <div class="dbtn"><button class="add-to-cart" data-name="Pizza Margherita" data-price="14.00" data-img="pizzmargherita.jpg">Add</button></div>
        </div>


        <?php
        include 'config.php';
        $sql = "SELECT * FROM dinner_items";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '
                <div class="containerd">
                    <div class="ditem"><img src="' . $row['image'] . '"> <br> &nbsp;&nbsp;&nbsp;<h1>' . $row['name'] . '</h1></div>
                    <div class="didetal"><br><h1>' . $row['name'] . '</h1><br><p>' . $row['description'] . '</p><br><h1>$' . number_format($row['price'], 2) . '</h1></div>
                    <div class="dbtn"><button class="add-to-cart" data-name="' . $row['name'] . '" data-price="' . number_format($row['price'], 2) . '" data-img="' . $row['image'] . '">Add</button></div>
                </div>';
            }
        } else {
            echo "No dinner items found.";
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

<!-- CREATE TABLE dinner_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL
);
    -->