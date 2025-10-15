<?php 
include 'config.php'; 

if (!isset($_SESSION['user_id'])) { 
    header("Location: index.php"); 
    exit(); 
} 
$is_student = ($_SESSION['role'] == 'student');
$search_term = trim($_GET['search'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View All Items - BalikSaUE</title>
    <link rel="stylesheet" href="ViewItems.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="header-content">
                <h1 class="logo">BalikSaUE</h1>
                <p class="welcome">Hi <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo $_SESSION['role']; ?>)</p>
            </div>
            <nav class="nav">
                <a href="<?php if ($is_student) { echo 'student.php'; } else { echo 'admin.php'; } ?>" class="nav-link">Back</a>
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
            <section class="card search-section">
                <?php if ($is_student): ?>
                    <h2 class="section-title">
                        <span class="title-icon">📋</span>
                        Found Items
                    </h2>
                    <p style="color: #666; margin-bottom: 20px;">Your Found items are listed below. Admin will match with found items.</p>
                    
                    <form action="items.php" method="GET" class="filters">
                        <input type="text" name="search" placeholder="Search Found items" value="<?php echo htmlspecialchars($search_term); ?>" class="search-input">
                        <button type="submit" class="btn btn-search">Search</button>
                        <?php if (!empty($search_term)): ?>
                            <a href="items.php" class="btn btn-secondary">Clear</a>
                        <?php endif; ?>
                    </form>
                    
                    <div class="items-grid">
                        <?php
                        $sql = "SELECT * FROM lost_items WHERE user_id = " . $_SESSION['user_id'];
                        if (!empty($search_term)) {
                            $search_escaped = mysqli_real_escape_string($conn, $search_term);
                            $sql .= " AND (title LIKE '%$search_escaped%' OR location LIKE '%$search_escaped%')";
                        }
                        $sql .= " ORDER BY id DESC";
                        $result = mysqli_query($conn, $sql);
                        
                        if (mysqli_num_rows($result) == 0) {
                            echo '<div class="empty-state">
                                <div class="empty-icon">🔭</div>
                                <p>No lost items match your search.</p>
                            </div>';
                        }
                        
                        while ($row = mysqli_fetch_assoc($result)) {
                            $status_class = $row['status'] == 'open' ? 'status-lost' : 'status-found';
                            echo '<div class="item-card">
                                <div class="item-header">
                                    <h3 class="item-title">' . htmlspecialchars($row['title']) . '</h3>
                                    <span class="status-badge ' . $status_class . '">' . $row['status'] . '</span>
                                </div>
                                <p class="item-description">' . htmlspecialchars($row['description']) . '</p>
                                <div class="item-details">
                                    <div class="detail">
                                        <span class="icon">📍</span>
                                        <span>' . htmlspecialchars($row['location']) . '</span>
                                    </div>
                                    <div class="detail">
                                        <span class="icon">📅</span>
                                       <span>' . htmlspecialchars($row['date_found']) . '</span>
                                    </div>
                                </div>
                            </div>';
                        }
                        ?>
                    </div>
                <?php else: ?>
                    <h2 class="section-title">
                        <span class="title-icon">📋</span>
                        All Lost Items
                    </h2>
                    
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Location</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM lost_items ORDER BY id DESC";
                            $result = mysqli_query($conn, $sql);
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>
                                    <td>" . $row['id'] . "</td>
                                    <td>" . htmlspecialchars($row['title']) . "</td>
                                    <td>" . htmlspecialchars($row['description']) . "</td>
                                    <td>" . htmlspecialchars($row['location']) . "</td>
                                    <td>" . $row['date_lost'] . "</td>
                                    <td>" . $row['status'] . "</td>
                                    <td>
                                        <form action='process_delete_lost.php' method='POST' style='display:inline;'>
                                            <input type='hidden' name='lost_id' value='" . $row['id'] . "'>
                                            <button type='submit' class='btn btn-danger' onclick='return confirm(\"Delete?\")'>Delete</button>
                                        </form>
                                    </td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>
</html>
<?php mysqli_close($conn); ?>