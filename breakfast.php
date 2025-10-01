
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="The Gallery Cafe.css">
    <title>Breakfast Menu</title>
</head>
<body>
<section class="breakfast">
        <div class="barb">
            <h1>&mdash; Breakfast &mdash;
                <a href="cart.html"><button class="cartimg"><img src="cart.jpg" width="30px"> <span class="quantity">0</span></button></a>
            </h1>
        </div>
 
        <div class="containerb">
            <div class="bitem"><img src="breakfastburrito.jpg"> <h1>Chicken Burrito</h1></div>
            <div class="bidetal"><br><h1>Chicken Burrito</h1><br><p>These easy 30 minute Chicken Burritos are stuffed with an incredibly delicious and perfectly seasoned chicken filling, Mexican rice, refried beans, corn and lots of cheese. If you have some leftovers, they’re perfect for freezing so you can enjoy some.</p> 
                <br><h1>$10.00</h1></div>
            <div class="bbtn"><button class="add-to-cart" data-name="Chicken Burrito" data-price="10.00" data-img="breakfastburrito.jpg">Add</button>
            </div>
        </div>

        <div class="containerb">
            <div class="bitem"><img src="breakfastsandwich.jpg"><h1>Breakfast Sandwich</h1> </div>
            <div class="bidetal"><br><h1>Breakfast Sandwich</h1><br><p>The Ultimate Breakfast Sandwich with eggs, bacon, guacamole, chunky tomato sauce, pepper jack cheese, all on a toasted croissant. Kinda spicy. Kinda buttery. Kinda crunchy. Totally over the top.</p>
                <br><h1>$08.00</h1></div>
            <div class="bbtn"><button class="add-to-cart" data-name="Breakfast Sandwich" data-price="08.00" data-img="breakfastsandwich.jpg">Add</button></div>
        </div>

        <div class="containerb">
            <div class="bitem"><img src="breakfastsandwich1.jpg"><h1>Breakfast Sandwich</h1></div>
            <div class="bidetal"><br><h1>Breakfast Sandwich</h1><br><p>Waking up is never easy. But we've figured out the ultimate way to practically guarantee we sprint out of bed in the morning: a hearty and delicious breakfast sandwich. Especially if you're all about meal-prepping breakfast to make your future self super happy, making a batch of breakfast sandwiches at the beginning of the week is one of our favorite ways to start the day off on the best foot. </p>
                <br><h1>$09.00</h1></div>
            <div class="bbtn"><button class="add-to-cart" data-name="Breakfast Sandwich" data-price="09.00" data-img="breakfastsandwich1.jpg">Add</button></div>
        </div>

        <div class="containerb">
            <div class="bitem"><img src="bakenandeggs.jpg"><h1>Breakfast Lasagna</h1></div>
            <div class="bidetal"><br><h1>Breakfast Lasagna</h1><br><p>Overnight Breakfast Lasagna Recipe ~ Layers of Lasagna Noodles Stuffed with a Delicious Cheese Sauce, Bacon and More Cheese! Prep this the Night Before and Enjoy it for Breakfast or Brunch!</p>
                <br><h1>$11.00</h1></div>
            <div class="bbtn"><button class="add-to-cart" data-name="Breakfast Lasagna" data-price="11.00" data-img="bakenandeggs.jpg">Add</button></div>
        </div>

        <div class="containerb">
            <div class="bitem"><img src="hamburger.jpg"><h1>Chicken Burger</h1></div>
            <div class="bidetal"><br><h1>Chicken Burger</h1><br><p>Eat your heart out! Our Fried Chicken Burger is way crispier than yours, the chicken is way juicier and it tastes way better. The trick is to mix a bit of marinade into the flour coating – this creates lumps that fries up into an awesome ultra crunchy crust.</p>
                <br><h1>$12.00</h1></div>
            <div class="bbtn"><button class="add-to-cart" data-name="Chicken Burger" data-price="12.00" data-img="hamburger.jpg">Add</button></div>
        </div>

        <div class="containerb">
            <div class="bitem"><img src="Pancake.jpg"><h1>Cinnamon Honey Pancakes</h1></div>
            <div class="bidetal"><br><h1>Cinnamon Honey Pancakes</h1><br><p>Our Cinnamon Honey Pancakes are the perfect start to any day of the week! These fluffy, healthier pancakes are made with whole wheat flour and are sweetened with honey instead of regular sugar. They have a warm spice and are easy to whip up in less than 30 minutes!</p>
                <br><h1>$07.00</h1></div>
            <div class="bbtn"><button class="add-to-cart" data-name="Cinnamon Honey Pancakes" data-price="07.00" data-img="Pancake.jpg">Add</button></div>
        </div>

        <div class="containerb">
            <div class="bitem"><img src="frenchtoast.jpg"><h1>French Toast</h1></div>
            <div class="bidetal"><br><h1>French Toast</h1>br<p>French toast will always be a staple for leisurely weekend breakfasts along with my favourite fluffy Pancakes and Pancakes bursting with Blueberries. So skip the bistro queue and make happy this weekend!</p>
                <br><h1>$06.00</h1></div>
            <div class="bbtn"><button class="add-to-cart" data-name="French Toast" data-price="06.00" data-img="frenchtoast.jpg">Add</button></div>
        </div>

        <div class="containerb">
            <div class="bitem"><img src="waffle.jpg"><h1>Waffle</h1></div>
            <div class="bidetal"><br><h1>Waffle</h1><br><p>Waffles are easy – same ingredients as pancakes, just different ratios so they’re crispy outside, soft and fluffy inside. You can enjoy this waffle recipe right now, though if you make the batter the night before they’re even better!</p>
                <br><h1>$05.00</h1></div>
            <div class="bbtn"><button class="add-to-cart" data-name="Waffle" data-price="05.00" data-img="waffle.jpg">Add</button></div>
        </div>
        

        <div class="barb">
            <h1>&mdash; Breakfast &mdash;
                <a href="cart.html"><button class="cartimg"><img src="cart.jpg" width="30px"> <span class="quantity">0</span></button></a>
            </h1>
        </div>

        <?php
        include 'config.php';

        $sql = "SELECT * FROM breakfast_items";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo '
                <div class="containerb">
                    <div class="bitem"><img src="' . $row['image'] . '"> <h1>' . $row['name'] . '</h1></div>
                    <div class="bidetal"><br><h1>' . $row['name'] . '</h1><br><p>' . $row['description'] . '</p> 
                        <br><h1>$' . number_format($row['price'], 2) . '</h1></div>
                    <div class="bbtn"><button class="add-to-cart" data-name="' . $row['name'] . '" data-price="' . number_format($row['price'], 2) . '" data-img="' . $row['image'] . '">Add</button>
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
