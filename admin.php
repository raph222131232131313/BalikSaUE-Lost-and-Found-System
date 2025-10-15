<?php 
include 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') { 
    header("Location: index.php"); 
    exit(); 
} 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Lost & Found</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <!-- Fixed Header -->
    <header class="header">
        <h2>Hi <?php echo htmlspecialchars($_SESSION['username']); ?> (Admin)</h2>
        <nav>
            <button class="btn small" id="btnAddItem">Add Found Item</button>
            <a href="items.php" class="btn small">View Items</a>
            <a href="logout.php" class="btn small">Logout</a>
        </nav>
    </header>

    <!-- Messages -->
    <?php if (isset($_GET['msg'])) { echo "<div class='success'>" . htmlspecialchars($_GET['msg']) . "</div>"; } ?>
    <?php if (isset($_GET['error'])) { echo "<div class='error'>" . htmlspecialchars($_GET['error']) . "</div>"; } ?>

    <!-- Main Dashboard -->
    <div class="dashboard">
        <section class="panel matching">
            <h3>Match Lost & Found Items (Admin Claiming)</h3>
            <p style="color: #6c757d; margin-bottom: 15px;">Click "Claim" on an open found item to mark it as claimed.</p>
            
            <h4 style="color: #495057; margin-top: 20px; margin-bottom: 10px;">Open Lost Items</h4>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>User ID</th>
                        <th>Location</th>
                        <th>Date Lost</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM lost_items WHERE status = 'open' ORDER BY id DESC";
                    $result = mysqli_query($conn, $sql);
                    if (mysqli_num_rows($result) == 0) {
                        echo "<tr><td colspan='5' style='text-align:center;'>No open lost items.</td></tr>";
                    }
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                            <td>" . $row['id'] . "</td>
                            <td>" . htmlspecialchars($row['title']) . "</td>
                            <td>" . $row['user_id'] . "</td>
                            <td>" . htmlspecialchars($row['location']) . "</td>
                            <td>" . $row['date_lost'] . "</td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
            
            <h4 style="color: #495057; margin-top: 30px; margin-bottom: 10px;">Open Found Items (Click to Claim)</h4>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>User ID</th>
                        <th>Location</th>
                        <th>Date Found</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM found_items WHERE status = 'open' ORDER BY id DESC";
                    $result = mysqli_query($conn, $sql);
                    if (mysqli_num_rows($result) == 0) {
                        echo "<tr><td colspan='6' style='text-align:center;'>No open found items to claim.</td></tr>";
                    }
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                            <td>" . $row['id'] . "</td>
                            <td>" . htmlspecialchars($row['title']) . "</td>
                            <td>" . $row['user_id'] . "</td>
                            <td>" . htmlspecialchars($row['location']) . "</td>
                            <td>" . $row['date_found'] . "</td>
                            <td>
                                <form action='process_admin_claim.php' method='POST' style='display:inline;'>
                                    <input type='hidden' name='found_id' value='" . $row['id'] . "'>
                                    <button type='submit' class='btn small' onclick='return confirm(\"Claim this found item?\")'>Claim</button>
                                </form>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>

        <section class="panel reports">
            <h3>Reports</h3>
            <div class="report-box">
                <div>
                    Total Lost Items
                    <strong><?php $r=mysqli_query($conn,"SELECT COUNT(*) as c FROM lost_items"); echo mysqli_fetch_assoc($r)['c']; ?></strong>
                </div>
                <div>
                    Total Found Items
                    <strong><?php $r=mysqli_query($conn,"SELECT COUNT(*) as c FROM found_items"); echo mysqli_fetch_assoc($r)['c']; ?></strong>
                </div>
                <div>
                    Open Lost Items
                    <strong><?php $r=mysqli_query($conn,"SELECT COUNT(*) as c FROM lost_items WHERE status='open'"); echo mysqli_fetch_assoc($r)['c']; ?></strong>
                </div>
                <div>
                    Claimed Items
                    <strong><?php $r=mysqli_query($conn,"SELECT COUNT(*) as c FROM found_items WHERE status='claimed'"); echo mysqli_fetch_assoc($r)['c']; ?></strong>
                </div>
            </div>
        </section>

        <section class="panel users">
            <h3>All Users</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM users ORDER BY id DESC";
                    $result = mysqli_query($conn, $sql);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                            <td>" . $row['id'] . "</td>
                            <td>" . htmlspecialchars($row['username']) . "</td>
                            <td>" . htmlspecialchars($row['email']) . "</td>
                            <td>" . $row['role'] . "</td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>

        <section class="panel found">
            <h3>Found Items (Delete)</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>User ID</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM found_items ORDER BY id DESC";
                    $result = mysqli_query($conn, $sql);
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                            <td>" . $row['id'] . "</td>
                            <td>" . htmlspecialchars($row['title']) . "</td>
                            <td>" . $row['user_id'] . "</td>
                            <td>" . $row['status'] . "</td>
                            <td>
                                <form action='process_delete.php' method='POST' style='display:inline;'>
                                    <input type='hidden' name='found_id' value='" . $row['id'] . "'>
                                    <button type='submit' class='btn small danger' onclick='return confirm(\"Delete this item?\")'>Delete</button>
                                </form>
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>

        <section class="panel logs">
            <h3>Activity Logs</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User ID</th>
                        <th>Action</th>
                        <th>Details</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM logs ORDER BY id DESC LIMIT 20";
                    $result = mysqli_query($conn, $sql);
                    if (mysqli_num_rows($result) == 0) {
                        echo "<tr><td colspan='5' style='text-align:center;'>No logs yet.</td></tr>";
                    }
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>
                            <td>" . $row['id'] . "</td>
                            <td>" . $row['user_id'] . "</td>
                            <td>" . htmlspecialchars($row['action']) . "</td>
                            <td>" . htmlspecialchars(substr($row['details'], 0, 50)) . "...</td>
                            <td>" . $row['created_at'] . "</td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </section>
    </div>

    <!-- Add Found Item Modal -->
    <div class="modal" id="addItemModal">
        <div class="modal-content">
            <h3>Add Found Item</h3>
            <form action="process_item.php" method="POST">
                <input type="hidden" name="item_type" value="found">
                <div class="form-group">
                    <label>Title (e.g., Wallet):</label>
                    <input type="text" name="title" required>
                </div>
                <div class="form-group">
                    <label>Description:</label>
                    <textarea name="description"></textarea>
                </div>
                <div class="form-group">
                    <label>Location:</label>
                    <input type="text" name="location">
                </div>
                <div class="form-group">
                    <label>Date Found:</label>
                    <input type="date" name="date_found" required>
                </div>
                <div class="modal-actions">
                    <button type="submit" class="btn">Add Item</button>
                    <button type="button" class="btn close-btn" id="closeModal">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('addItemModal');
        const openBtn = document.getElementById('btnAddItem');
        const closeBtn = document.getElementById('closeModal');

        openBtn.addEventListener('click', () => modal.style.display = 'flex');
        closeBtn.addEventListener('click', () => modal.style.display = 'none');
        
        window.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });
    </script>
</body>
</html>
<?php mysqli_close($conn); ?>