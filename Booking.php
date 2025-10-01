<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'user') {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="The Gallery Cafe.css">
    <link rel="stylesheet" href="booking.css">
    <title>Reservation</title>
</head>
<body>
    <header>     
        <br> 
        <img src="logo.png" alt="The Gallery Cafe">
        <br><hr>
        <div class="list">
            <ul>
                <li><a href="The Gallery Cafe.html"><button>Home</button></a></li>
                <li><a href="Menu.html"><button>Menu</button></a></li>
                <li><a href="Food.html"><button>Food</button></a></li>
                <li><a href="Beverages.html"><button>Beverages</button></a></li>
                <li><a href="Offers.html"><button>Offers</button></a></li>
                <li><a href="Facilities.html"><button>Facilities</button></a></li>
                <li><a href="Booking.html"><button>Booking</button></a></li>
                <li><a href="About Us.html"><button>About Us</button></a></li>
                <li><a href="Feedback.html"><button>Feedback</button></a></li>
            </ul>
        </div>
    </header>
    <br>

    <section class="bobody">
        <div class="Reservation">
            <h2>Reservation</h2>
            <form action="save_reservation.php" method="POST">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" required>
        
                <label for="email">Email</label>
                <input type="email" name="email" id="email" required>
        
                <label for="number">Phone</label>
                <input type="tel" name="number" id="number" required>
        
                <label for="location">Location</label>
                <select name="location" id="location" required>
                    <option value="Gampaha">Gampaha</option>
                    <option value="Colombo">Colombo</option>
                    <option value="Kaluthara">Kaluthara</option>
                    <option value="Kandy">Kandy</option>
                    <option value="Galle">Galle</option>
                </select>
        
                <label for="date">Date</label>
                <input type="date" name="date" id="date" required>
        
                <label for="time">Time</label>
                <input type="time" name="time" id="time" required>
        
                <label for="parking">Parking Availability</label>
                <select name="parking" id="parking" required>
                    <option value="Available">Available</option>
                    <option value="Not Available">Not Available</option>
                </select>
        
                <label for="capacity">Table Capacity</label>
                <select name="capacity" id="capacity" required>
                    <option value="Other">Other</option>
                    <option value="Couple">Couple</option>
                    <option value="Family">Family</option>
                    <option value="Private Area">Private Area</option>
                    <option value="Pool Area">Pool Area</option>
                </select>
                <br>
                <button type="submit">Submit Reservation</button>
            </form>
        </div>
    </section>

    <footer>
        <div class="fbdy">
            <div class="col">
                <img src="logo.png" class="lgo">
                <p>The Gallery Café situated in Colombo,
                    is renowned for its unique blend of culinary excellence and cultural ambiance.
                    Housed within a beautifully restored 19th-century colonial mansion,
                    it offers a dining experience that seamlessly combines history with contemporary flair. 
                </p>
            </div>
            <div class="col">
                <h3>Office <div class="underline"><span></span></div></h3>
                <p>De Kretser Place,</p>
                <p>Bambalapitiya,</p>
                <p>Colombo, Sri Lanka</p>
                <p class="email-id">thegallerycafe@email.com</p>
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
                    <button type="submit" class="bmail">
                        <img src="go.jpg" class="mail">
                    </button>
                </form>
                <div class="social-icon">
                    <a href="https://www.instagram.com">
                        <img src="instagram.jpg" width="40px" height="40px">
                    </a>
                    <a href="https://www.facebook.com">
                        <img src="facebook.png" width="40px" height="40px">
                    </a>
                    <a href="https://www.twitter.com">
                        <img src="twitter.png" width="40px" height="40px">
                    </a>
                    <a href="https://www.google.com">
                        <img src="web.png" width="40px" height="40px">
                    </a>
                </div>
            </div>
        </div>
        <hr>
        <p class="copyright">The Gallery Café 2024 - All Rights Reserved</p>
    </footer>
</body>
</html>
