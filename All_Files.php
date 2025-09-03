php<?php
// index.php - Homepage
session_start();

// Database connection
$host = "localhost";
$dbname = "dbdjvjqy9pi9jp";
$username = "uaosgoziu56jm";
$password = "i0yvztqo0dbe";
$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create tables if not exist (one-time setup)
$createUsers = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($createUsers);

$createDestinations = "CREATE TABLE IF NOT EXISTS destinations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2),
    image VARCHAR(255),
    type VARCHAR(50)
)";
$conn->query($createDestinations);

// Insert sample destinations if empty
$checkDest = "SELECT COUNT(*) as count FROM destinations";
$result = $conn->query($checkDest);
$row = $result->fetch_assoc();
if ($row['count'] == 0) {
    $samples = [
        ['Paris', 'City of Love', 500.00, 'paris.jpg', 'city'],
        ['Bali', 'Tropical Paradise', 800.00, 'bali.jpg', 'beach'],
        ['New York', 'The Big Apple', 600.00, 'ny.jpg', 'city']
    ];
    foreach ($samples as $s) {
        $conn->query("INSERT INTO destinations (name, description, price, image, type) VALUES ('$s[0]', '$s[1]', $s[2], '$s[3]', '$s[4]')");
    }
}

$createBookings = "CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    dest_id INT,
    booking_date DATE,
    status VARCHAR(20) DEFAULT 'confirmed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (dest_id) REFERENCES destinations(id)
)";
$conn->query($createBookings);

$createBlogs = "CREATE TABLE IF NOT EXISTS blogs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100),
    content TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($createBlogs);

// Insert sample blogs if empty
$checkBlogs = "SELECT COUNT(*) as count FROM blogs";
$result = $conn->query($checkBlogs);
$row = $result->fetch_assoc();
if ($row['count'] == 0) {
    $samples = [
        ['Top 10 Destinations', 'Explore the world...'],
        ['Travel Tips', 'Pack light...']
    ];
    foreach ($samples as $s) {
        $conn->query("INSERT INTO blogs (title, content) VALUES ('$s[0]', '$s[1]')");
    }
}

$createReviews = "CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT,
    rating INT,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (booking_id) REFERENCES bookings(id)
)";
$conn->query($createReviews);

$createWishlists = "CREATE TABLE IF NOT EXISTS wishlists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    dest_id INT,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (dest_id) REFERENCES destinations(id)
)";
$conn->query($createWishlists);

// Fetch popular destinations
$destinations = $conn->query("SELECT * FROM destinations LIMIT 3");

$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hilton Hostel - Home</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: linear-gradient(to right, #f0f4f8, #d9e2ec); color: #333; }
        header { background: #007bff; color: white; padding: 20px; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .dest-grid { display: flex; flex-wrap: wrap; justify-content: space-around; }
        .dest-card { background: #fff; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin: 10px; padding: 15px; width: 300px; text-align: center; transition: transform 0.3s; }
        .dest-card:hover { transform: scale(1.05); }
        .dest-card img { width: 100%; height: 200px; object-fit: cover; border-radius: 10px; }
        button { background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; transition: background 0.3s; }
        button:hover { background: #218838; }
        nav { display: flex; justify-content: space-around; margin: 20px 0; }
        nav a { color: white; text-decoration: none; padding: 10px; background: #0056b3; border-radius: 5px; transition: background 0.3s; }
        nav a:hover { background: #004085; }
        @media (max-width: 768px) { .dest-grid { flex-direction: column; align-items: center; } }
    </style>
</head>
<body>
    <header>
        <h1>Welcome to Hilton Hostel</h1>
        <?php if ($isLoggedIn): ?>
            <p>Hello, <?php echo $_SESSION['username']; ?>! <a href="logout.php" style="color: white;">Logout</a></p>
        <?php else: ?>
            <p><a href="login.php" style="color: white;">Login</a> | <a href="signup.php" style="color: white;">Signup</a></p>
        <?php endif; ?>
    </header>
    <nav>
        <a href="search.php">Search Trips</a>
        <a href="blog.php">Travel Guides</a>
        <?php if ($isLoggedIn): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="profile.php">Profile</a>
        <?php endif; ?>
    </nav>
    <div class="container">
        <h2>Popular Destinations</h2>
        <div class="dest-grid">
            <?php while ($dest = $destinations->fetch_assoc()): ?>
                <div class="dest-card">
                    <img src="<?php echo $dest['image']; ?>" alt="<?php echo $dest['name']; ?>">
                    <h3><?php echo $dest['name']; ?></h3>
                    <p><?php echo $dest['description']; ?></p>
                    <p>Price: $<?php echo $dest['price']; ?></p>
                    <button onclick="redirectToBook(<?php echo $dest['id']; ?>)">Book Now</button>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    <script>
        function redirectToBook(id) {
            location.href = 'book.php?dest_id=' + id;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// signup.php
session_start();
if (isset($_SESSION['user_id'])) {
    echo "<script>location.href = 'index.php';</script>";
    exit;
}

// Database connection
$host = "localhost";
$dbname = "dbdjvjqy9pi9jp";
$username = "uaosgoziu56jm";
$password = "i0yvztqo0dbe";
$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $user, $email, $pass);
    if ($stmt->execute()) {
        $message = "Signup successful! Redirecting to login...";
        echo "<script>setTimeout(() => { location.href = 'login.php'; }, 2000);</script>";
    } else {
        $message = "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup - Hilton Hostel</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: linear-gradient(to right, #f0f4f8, #d9e2ec); color: #333; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .form-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #007bff; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; transition: background 0.3s; }
        button:hover { background: #0056b3; }
        p { text-align: center; }
        @media (max-width: 768px) { .form-container { width: 90%; } }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Signup</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Signup</button>
        </form>
        <p><?php echo $message; ?></p>
        <p>Already have an account? <a href="login.php">Login</a></p>
    </div>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// login.php
session_start();
if (isset($_SESSION['user_id'])) {
    echo "<script>location.href = 'index.php';</script>";
    exit;
}

// Database connection
$host = "localhost";
$dbname = "dbdjvjqy9pi9jp";
$username = "uaosgoziu56jm";
$password = "i0yvztqo0dbe";
$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $pass = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        if (password_verify($pass, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $message = "Login successful! Redirecting...";
            echo "<script>setTimeout(() => { location.href = 'index.php'; }, 2000);</script>";
        } else {
            $message = "Invalid password.";
        }
    } else {
        $message = "No user found.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Hilton Hostel</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: linear-gradient(to right, #f0f4f8, #d9e2ec); color: #333; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .form-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #007bff; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; transition: background 0.3s; }
        button:hover { background: #0056b3; }
        p { text-align: center; }
        @media (max-width: 768px) { .form-container { width: 90%; } }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Login</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p><?php echo $message; ?></p>
        <p>Don't have an account? <a href="signup.php">Signup</a></p>
    </div>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// logout.php
session_start();
session_destroy();
echo "<script>location.href = 'index.php';</script>";
?>
php<?php
// profile.php - Profile Management
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>location.href = 'login.php';</script>";
    exit;
}

// Database connection
$host = "localhost";
$dbname = "dbdjvjqy9pi9jp";
$username = "uaosgoziu56jm";
$password = "i0yvztqo0dbe";
$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_username = $_POST['username'];
    $new_email = $_POST['email'];
    $new_pass = !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : null;
    
    $update = "UPDATE users SET username = '$new_username', email = '$new_email'";
    if ($new_pass) {
        $update .= ", password = '$new_pass'";
    }
    $update .= " WHERE id = $user_id";
    if ($conn->query($update)) {
        $_SESSION['username'] = $new_username;
        $message = "Profile updated!";
    } else {
        $message = "Error: " . $conn->error;
    }
}

// Fetch current user
$user = $conn->query("SELECT username, email FROM users WHERE id = $user_id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Hilton Hostel</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: linear-gradient(to right, #f0f4f8, #d9e2ec); color: #333; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .form-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #007bff; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; transition: background 0.3s; }
        button:hover { background: #0056b3; }
        p { text-align: center; }
        @media (max-width: 768px) { .form-container { width: 90%; } }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Profile</h2>
        <form method="POST">
            <input type="text" name="username" value="<?php echo $user['username']; ?>" required>
            <input type="email" name="email" value="<?php echo $user['email']; ?>" required>
            <input type="password" name="password" placeholder="New Password (optional)">
            <button type="submit">Update</button>
        </form>
        <p><?php echo $message; ?></p>
        <p><a href="index.php">Back to Home</a></p>
    </div>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// search.php - Trip Search and Filter
session_start();

// Database connection
$host = "localhost";
$dbname = "dbdjvjqy9pi9jp";
$username = "uaosgoziu56jm";
$password = "i0yvztqo0dbe";
$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$price_min = isset($_GET['price_min']) ? $_GET['price_min'] : 0;
$price_max = isset($_GET['price_max']) ? $_GET['price_max'] : 10000;
$type = isset($_GET['type']) ? $_GET['type'] : '';

$query = "SELECT * FROM destinations WHERE price >= $price_min AND price <= $price_max";
if ($search) $query .= " AND name LIKE '%$search%'";
if ($type) $query .= " AND type = '$type'";
$destinations = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Trips - Hilton Hostel</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: linear-gradient(to right, #f0f4f8, #d9e2ec); color: #333; }
        header { background: #007bff; color: white; padding: 20px; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        form { display: flex; flex-wrap: wrap; justify-content: space-around; margin-bottom: 20px; }
        input, select { padding: 10px; margin: 10px; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        .dest-grid { display: flex; flex-wrap: wrap; justify-content: space-around; }
        .dest-card { background: #fff; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin: 10px; padding: 15px; width: 300px; text-align: center; transition: transform 0.3s; }
        .dest-card:hover { transform: scale(1.05); }
        .dest-card img { width: 100%; height: 200px; object-fit: cover; border-radius: 10px; }
        @media (max-width: 768px) { .dest-grid { flex-direction: column; align-items: center; } form { flex-direction: column; } }
    </style>
</head>
<body>
    <header>
        <h1>Search Trips</h1>
        <a href="index.php" style="color: white;">Home</a>
    </header>
    <div class="container">
        <form method="GET">
            <input type="text" name="search" placeholder="Destination Name" value="<?php echo $search; ?>">
            <input type="number" name="price_min" placeholder="Min Price" value="<?php echo $price_min; ?>">
            <input type="number" name="price_max" placeholder="Max Price" value="<?php echo $price_max; ?>">
            <select name="type">
                <option value="">Any Type</option>
                <option value="city" <?php if($type=='city') echo 'selected'; ?>>City</option>
                <option value="beach" <?php if($type=='beach') echo 'selected'; ?>>Beach</option>
            </select>
            <button type="submit">Search</button>
        </form>
        <div class="dest-grid">
            <?php while ($dest = $destinations->fetch_assoc()): ?>
                <div class="dest-card">
                    <img src="<?php echo $dest['image']; ?>" alt="<?php echo $dest['name']; ?>">
                    <h3><?php echo $dest['name']; ?></h3>
                    <p><?php echo $dest['description']; ?></p>
                    <p>Price: $<?php echo $dest['price']; ?></p>
                    <button onclick="redirectToBook(<?php echo $dest['id']; ?>)">Book</button>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <button onclick="addToWishlist(<?php echo $dest['id']; ?>)">Save</button>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    <script>
        function redirectToBook(id) {
            location.href = 'book.php?dest_id=' + id;
        }
        function addToWishlist(id) {
            location.href = 'dashboard.php?action=add_wishlist&dest_id=' + id;
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// book.php - Book a Trip
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>location.href = 'login.php';</script>";
    exit;
}

// Database connection
$host = "localhost";
$dbname = "dbdjvjqy9pi9jp";
$username = "uaosgoziu56jm";
$password = "i0yvztqo0dbe";
$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$dest_id = $_GET['dest_id'];
$user_id = $_SESSION['user_id'];
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booking_date = $_POST['date'];
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, dest_id, booking_date) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $user_id, $dest_id, $booking_date);
    if ($stmt->execute()) {
        // Simulate email
        $dest = $conn->query("SELECT name FROM destinations WHERE id = $dest_id")->fetch_assoc()['name'];
        mail($_SESSION['email'], "Booking Confirmation", "Your booking for $dest on $booking_date is confirmed!");
        $message = "Booked successfully! Redirecting...";
        echo "<script>setTimeout(() => { location.href = 'dashboard.php'; }, 2000);</script>";
    } else {
        $message = "Error: " . $stmt->error;
    }
    $stmt->close();
}

$dest = $conn->query("SELECT * FROM destinations WHERE id = $dest_id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book <?php echo $dest['name']; ?> - Hilton Hostel</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: linear-gradient(to right, #f0f4f8, #d9e2ec); color: #333; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .form-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #28a745; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; transition: background 0.3s; }
        button:hover { background: #218838; }
        p { text-align: center; }
        @media (max-width: 768px) { .form-container { width: 90%; } }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Book <?php echo $dest['name']; ?></h2>
        <p>Price: $<?php echo $dest['price']; ?></p>
        <form method="POST">
            <input type="date" name="date" required>
            <button type="submit">Confirm Booking</button>
        </form>
        <p><?php echo $message; ?></p>
        <p><a href="search.php">Back to Search</a></p>
    </div>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// blog.php - Travel Guide and Blog
session_start();

// Database connection
$host = "localhost";
$dbname = "dbdjvjqy9pi9jp";
$username = "uaosgoziu56jm";
$password = "i0yvztqo0dbe";
$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$blogs = $conn->query("SELECT * FROM blogs");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Guides - Hilton Hostel</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: linear-gradient(to right, #f0f4f8, #d9e2ec); color: #333; }
        header { background: #007bff; color: white; padding: 20px; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .blog-list { display: flex; flex-direction: column; }
        .blog-item { background: #f8f9fa; border-radius: 5px; padding: 15px; margin: 10px 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .blog-item h3 { margin: 0; }
        button { background: #007bff; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer; }
        @media (max-width: 768px) { .container { padding: 10px; } }
    </style>
</head>
<body>
    <header>
        <h1>Travel Guides & Blog</h1>
        <a href="index.php" style="color: white;">Home</a>
    </header>
    <div class="container">
        <div class="blog-list">
            <?php while ($blog = $blogs->fetch_assoc()): ?>
                <div class="blog-item">
                    <h3><?php echo $blog['title']; ?></h3>
                    <p><?php echo substr($blog['content'], 0, 100); ?>...</p>
                    <button onclick="viewBlog(<?php echo $blog['id']; ?>)">Read More</button>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <button onclick="saveBlog(<?php echo $blog['id']; ?>)">Save</button>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    <script>
        function viewBlog(id) {
            location.href = 'view_blog.php?id=' + id;
        }
        function saveBlog(id) {
            // For simplicity, alert saved. In real, add to user saves table.
            alert('Blog saved!');
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// view_blog.php - View Single Blog
session_start();

// Database connection
$host = "localhost";
$dbname = "dbdjvjqy9pi9jp";
$username = "uaosgoziu56jm";
$password = "i0yvztqo0dbe";
$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];
$blog = $conn->query("SELECT * FROM blogs WHERE id = $id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $blog['title']; ?> - Hilton Hostel</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: linear-gradient(to right, #f0f4f8, #d9e2ec); color: #333; }
        header { background: #007bff; color: white; padding: 20px; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .container { max-width: 800px; margin: 20px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        @media (max-width: 768px) { .container { padding: 10px; } }
    </style>
</head>
<body>
    <header>
        <h1><?php echo $blog['title']; ?></h1>
        <a href="blog.php" style="color: white;">Back to Blogs</a>
    </header>
    <div class="container">
        <p><?php echo nl2br($blog['content']); ?></p>
    </div>
</body>
</html>
<?php $conn->close(); ?>
php<?php
// dashboard.php - User Dashboard
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>location.href = 'login.php';</script>";
    exit;
}

// Database connection
$host = "localhost";
$dbname = "dbdjvjqy9pi9jp";
$username = "uaosgoziu56jm";
$password = "i0yvztqo0dbe";
$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = $_SESSION['user_id'];

// Handle add to wishlist
if (isset($_GET['action']) && $_GET['action'] == 'add_wishlist' && isset($_GET['dest_id'])) {
    $dest_id = $_GET['dest_id'];
    $check = $conn->query("SELECT * FROM wishlists WHERE user_id = $user_id AND dest_id = $dest_id");
    if ($check->num_rows == 0) {
        $conn->query("INSERT INTO wishlists (user_id, dest_id) VALUES ($user_id, $dest_id)");
    }
    echo "<script>location.href = 'dashboard.php';</script>";
}

// Fetch bookings
$bookings = $conn->query("SELECT b.*, d.name FROM bookings b JOIN destinations d ON b.dest_id = d.id WHERE user_id = $user_id");

// Fetch wishlists
$wishlists = $conn->query("SELECT w.*, d.name FROM wishlists w JOIN destinations d ON w.dest_id = d.id WHERE user_id = $user_id");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Hilton Hostel</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: linear-gradient(to right, #f0f4f8, #d9e2ec); color: #333; }
        header { background: #007bff; color: white; padding: 20px; text-align: center; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background: white; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .section { margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: left; }
        th { background: #f8f9fa; }
        button { background: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer; }
        @media (max-width: 768px) { table { font-size: 14px; } }
    </style>
</head>
<body>
    <header>
        <h1>User Dashboard</h1>
        <a href="index.php" style="color: white;">Home</a>
    </header>
    <div class="container">
        <div class="section">
            <h2>Upcoming Trips</h2>
            <table>
                <tr><th>Destination</th><th>Date</th><th>Status</th><th>Action</th></tr>
                <?php while ($booking = $bookings->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $booking['name']; ?></td>
                        <td><?php echo $booking['booking_date']; ?></td>
                        <td><?php echo $booking['status']; ?></td>
                        <td><button onclick="reviewTrip(<?php echo $booking['id']; ?>)">Review</button></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>
        <div class="section">
            <h2>Saved Destinations</h2>
            <table>
                <tr><th>Destination</th><th>Action</th></tr>
                <?php while ($wishlist = $wishlists->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $wishlist['name']; ?></td>
                        <td><button onclick="removeWishlist(<?php echo $wishlist['id']; ?>)">Remove</button></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
    <script>
        function reviewTrip(id) {
            location.href = 'review.php?booking_id=' + id;
        }
        function removeWishlist(id) {
            if (confirm('Remove from wishlist?')) {
                location.href = 'dashboard.php?action=remove_wishlist&wishlist_id=' + id;
            }
        }
    </script>
</body>
</html>
<?php 
// Handle remove wishlist
if (isset($_GET['action']) && $_GET['action'] == 'remove_wishlist' && isset($_GET['wishlist_id'])) {
    $wishlist_id = $_GET['wishlist_id'];
    $conn->query("DELETE FROM wishlists WHERE id = $wishlist_id AND user_id = $user_id");
    echo "<script>location.href = 'dashboard.php';</script>";
}
$conn->close(); 
?>
php<?php
// review.php - Add Review
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>location.href = 'login.php';</script>";
    exit;
}

// Database connection
$host = "localhost";
$dbname = "dbdjvjqy9pi9jp";
$username = "uaosgoziu56jm";
$password = "i0yvztqo0dbe";
$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$booking_id = $_GET['booking_id'];
$user_id = $_SESSION['user_id'];
$message = "";

// Check if booking belongs to user
$check = $conn->query("SELECT * FROM bookings WHERE id = $booking_id AND user_id = $user_id");
if ($check->num_rows == 0) {
    echo "<script>location.href = 'dashboard.php';</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    $stmt = $conn->prepare("INSERT INTO reviews (booking_id, rating, comment) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $booking_id, $rating, $comment);
    if ($stmt->execute()) {
        $message = "Review submitted! Redirecting...";
        echo "<script>setTimeout(() => { location.href = 'dashboard.php'; }, 2000);</script>";
    } else {
        $message = "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Review - Hilton Hostel</title>
    <style>
        body { font-family: 'Arial', sans-serif; margin: 0; padding: 0; background: linear-gradient(to right, #f0f4f8, #d9e2ec); color: #333; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .form-container { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 300px; }
        input, select, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #007bff; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; transition: background 0.3s; }
        button:hover { background: #0056b3; }
        p { text-align: center; }
        @media (max-width: 768px) { .form-container { width: 90%; } }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Add Review</h2>
        <form method="POST">
            <select name="rating" required>
                <option value="">Select Rating</option>
                <option value="1">1 Star</option>
                <option value="2">2 Stars</option>
                <option value="3">3 Stars</option>
                <option value="4">4 Stars</option>
                <option value="5">5 Stars</option>
            </select>
            <textarea name="comment" placeholder="Your Comment" required></textarea>
            <button type="submit">Submit Review</button>
        </form>
        <p><?php echo $message; ?></p>
        <p><a href="dashboard.php">Back to Dashboard</a></p>
    </div>
</body>
</html>
<?php $conn->close(); ?>
