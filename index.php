<?php
include 'config.php';

// Fetch items from database
$items = mysqli_query($conn, "SELECT * FROM items ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Sweet Bakery - Single Page Scroll</title>
<link rel="stylesheet" href="css/style.css">
<style>
    html { scroll-behavior: smooth; }
    body { margin:0; font-family:'Arial',sans-serif; background:#fff7f0; color:#333; }

    /* Navbar */
    .navbar { background:#d2691e; padding:12px 0; text-align:center; position:sticky; top:0; z-index:1000; }
    .navbar a { color:white; margin:0 15px; text-decoration:none; font-size:17px; font-weight:bold; transition:0.3s; }
    .navbar a:hover { color:#ffdbac; }

    /* Sections */
    section { padding:50px 20px; min-height:auto; }

    /* Home */
    #home { text-align:center; padding-top:60px; }
    #home h1 { font-size:45px; color:#6f4e37; margin-bottom:15px; }
    #home p { font-size:18px; margin-bottom:20px; }
    .btn { display:inline-block; padding:12px 25px; background:#d2691e; color:white; border-radius:25px; text-decoration:none; font-size:16px; }
    .btn:hover { background:#b35415; }

    /* Headings */
    .heading { text-align:center; color:#6f4e37; font-size:32px; margin-bottom:25px; }

    /* Products Cards */
    .products { display:flex; flex-wrap:wrap; justify-content:center; gap:15px; }
    .card { background:#fff; width:230px; border-radius:12px; box-shadow:0 4px 10px rgba(0,0,0,0.1); text-align:center; transition:0.3s; }
    .card img { width:100%; height:160px; object-fit:cover; border-radius:12px 12px 0 0; }
    .card h3 { margin:10px 0 5px 0; color:#6f4e37; font-size:18px; }
    .card p { font-size:13px; color:#555; margin:0 10px 8px 10px; }
    .card a { display:inline-block; margin-bottom:10px; padding:8px 18px; background:#d2691e; color:white; border-radius:20px; text-decoration:none; font-size:14px; }
    .card a:hover { background:#b35415; }

    /* Order Form */
    .order-box { width:380px; margin:0 auto; background:white; padding:20px; border-radius:12px; box-shadow:0 0 12px rgba(0,0,0,0.1); }
    .order-box input, .order-box textarea, .order-box select { width:100%; padding:10px; margin:8px 0; border-radius:6px; border:1px solid #ccc; font-size:14px; }
    .order-box button { width:100%; padding:10px; background:#d2691e; color:white; border:none; font-size:16px; border-radius:6px; cursor:pointer; }
    .order-box button:hover { background:#b35415; }

    /* Footer */
    .footer { background:#6f4e37; color:white; text-align:center; padding:15px 0; }

    /* Responsive */
    @media screen and (max-width:768px){
        .products { flex-direction:column; align-items:center; }
        .order-box { width:90%; margin:20px auto; }
        #home h1 { font-size:32px; }
        #home p { font-size:16px; }
        .card { width:90%; }
    }
</style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <a href="#home">Home</a>
    <a href="#products">Products</a>
    <a href="#order">Order</a>
    <a href="#contact">Contact</a>
</div>

<!-- Sections -->
<section id="home">
    <h1>Welcome to Sweet Bakery 🍰</h1>
    <p>Fresh cakes, pastries and bakery items made with love.</p>
    <a class="btn" href="#products">View Bakery Items</a>
</section>

<section id="products">
    <h2 class="heading">Our Bakery Items 🍩</h2>
    <div class="products">
        <?php while($row = mysqli_fetch_assoc($items)){ ?>
        <div class="card">
            <img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
            <h3><?php echo $row['name']; ?></h3>
            <p><?php echo $row['description']; ?></p>
            <a href="#order">Order Now</a>
        </div>
        <?php } ?>
        <?php if(mysqli_num_rows($items)==0){ echo "<p>No items available.</p>"; } ?>
    </div>
</section>

<section id="order">
    <h2 class="heading">Place Your Order 🍰</h2>
    <div class="order-box">
        <form id="orderForm">
            <input type="text" name="name" placeholder="Your Name" required>
            <select name="product" required>
                <option value="">Select Bakery Item</option>
                <?php
                $items_dropdown = mysqli_query($conn, "SELECT * FROM items ORDER BY id DESC");
                while($item = mysqli_fetch_assoc($items_dropdown)){
                    echo '<option value="'.$item['name'].'">'.$item['name'].'</option>';
                }
                ?>
            </select>
            <textarea name="address" placeholder="Your Address" required></textarea>
            <button type="submit">Place Order</button>
        </form>
    </div>
</section>

<section id="contact">
    <h2 class="heading">Contact Us 📞</h2>
    <div class="order-box">
        <form>
            <input type="text" placeholder="Your Name" required>
            <input type="email" placeholder="Your Email" required>
            <textarea placeholder="Your Message" required></textarea>
            <button type="submit">Send Message</button>
        </form>
    </div>
</section>

<div class="footer">
    <p>© 2026 Sweet Bakery | All Rights Reserved</p>
</div>

<!-- AJAX + Notification JS -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Ask for notification permission
    if (Notification.permission !== "granted") {
        Notification.requestPermission();
    }

    const form = document.getElementById('orderForm');
    form.addEventListener('submit', function(e) {
        e.preventDefault(); // prevent page reload

        const formData = new FormData(form);

        // Send AJAX request
        fetch('order_handler.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            // Show notification
            if (Notification.permission === "granted") {
                new Notification("Sweet Bakery 🍰", {
                    body: "✅ Your order has been placed!",
                    icon: "images/cake_icon.png"
                });
            } else {
                alert("✅ Your order has been placed!");
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert("❌ Something went wrong. Please try again.");
        });
    });
});
</script>

</body>
</html>
