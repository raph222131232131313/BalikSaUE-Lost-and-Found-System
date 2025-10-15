<?php 
include 'config.php'; 
if (!isset($_SESSION['user_id'])) { 
    header("Location: index.php"); 
    exit(); 
} 
if ($_SESSION['role'] != 'student') {
    echo "<p style='color:red;'>Debug: Role is '" . ($_SESSION['role'] ?? 'not set') . "'. Expected 'student'. Check DB or login again.</p>";
}
if ($_SESSION['role'] != 'student') { 
    header("Location: index.php?error=Access denied - student only."); 
    exit(); 
} 
$student_id = $_SESSION['user_id'];
$search_term = trim($_GET['search'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Page - Lost & Found</title>
    <link rel="stylesheet" href="StudentPage.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="header-content">
                <h1 class="logo">BalikSaUE</h1>
                <p class="welcome">Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
            </div>
            <nav class="nav">
                <a href="items.php" class="nav-link">View Items</a>
                <a href="logout.php" class="nav-link logout">Logout</a>
            </nav>
        </header>

        <?php 
        if (isset($_GET['msg'])) { 
            echo "<div class='success'>" . htmlspecialchars($_GET['msg']) . "</div>"; 
        } 
        if (isset($_GET['error'])) { 
            echo "<div class='error'>" . htmlspecialchars($_GET['error']) . "</div>"; 
        } 
        ?>

        <main class="main-content">
            <section class="card post-section">
                <h2 class="section-title">
                    <span class="title-icon">📝</span>
                    Post Your Lost Item
                </h2>
                <form class="post-form" action="process_item.php" method="POST">
                    <input type="hidden" name="item_type" value="lost">
                    <div class="form-group">
                        <label for="item-title">Item Title</label>
                        <input type="text" id="item-title" name="title" placeholder="e.g., Blue Backpack" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="4" placeholder="Describe your lost item in detail..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="location">Location</label>
                        <input type="text" id="location" name="location" placeholder="Where did you lose it?">
                    </div>
                    
                    <div class="form-group">
                        <label for="date-lost">Date Lost</label>
                        <input type="date" id="date-lost" name="date_lost" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Post Lost Item</button>
                </form>
            </section>

            <section class="card search-section">
                <h2 class="section-title">
                    <span class="title-icon">🔍</span>
                    Your Lost Items
                </h2>
                <form action="student.php" method="GET" class="search-bar">
                    <input type="text" name="search" placeholder="Search title or location..." class="search-input" value="<?php echo htmlspecialchars($search_term); ?>">
                    <button type="submit" class="btn btn-secondary">Search My Items</button>
                    <?php if (!empty($search_term)): ?>
                        <a href="student.php" class="btn btn-secondary">Clear</a>
                    <?php endif; ?>
                </form>
                
                <div class="items-table">
                    <div class="table-header">
                        <div class="col">Title</div>
                        <div class="col">Description</div>
                        <div class="col">Location</div>
                        <div class="col">Date Lost</div>
                        <div class="col">Status</div>
                    </div>
                    <?php
                    $sql = "SELECT * FROM lost_items WHERE user_id = $student_id";
                    if (!empty($search_term)) {
                        $search_escaped = mysqli_real_escape_string($conn, $search_term);
                        $sql .= " AND (title LIKE '%$search_escaped%' OR location LIKE '%$search_escaped%')";
                    }
                    $sql .= " ORDER BY id DESC";
                    $result = mysqli_query($conn, $sql);
                    
                    if (mysqli_num_rows($result) == 0) {
                        echo '<div class="empty-state">
                            <div class="empty-icon">🔭</div>
                            <p>';
                        if (!empty($search_term)) {
                            echo "No lost items found for '" . htmlspecialchars($search_term) . "'.";
                        } else {
                            echo "No lost items yet. Post one above!";
                        }
                        echo '</p></div>';
                    } else {
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<div class="table-row">';
                            echo '<div class="col">' . htmlspecialchars($row['title']) . '</div>';
                            echo '<div class="col">' . htmlspecialchars($row['description']) . '</div>';
                            echo '<div class="col">' . htmlspecialchars($row['location']) . '</div>';
                            echo '<div class="col">' . $row['date_lost'] . '</div>';
                            echo '<div class="col"><span class="status-badge">' . $row['status'] . '</span></div>';
                            echo '</div>';
                        }
                    }
                    ?>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
<?php mysqli_close($conn); ?>