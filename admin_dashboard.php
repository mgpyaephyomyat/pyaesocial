<?php
include("db.php");
session_start();

// Protect admin page
if (!isset($_SESSION['id']) || !isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    echo "<script>window.location.href='index.php';</script>";
    exit();
}

// Ban user
if (isset($_GET['ban_id'])) {
    $ban_id = (int) $_GET['ban_id'];

    // Admin cannot ban themselves
    if ($ban_id != $_SESSION['id']) {
        mysqli_query($conn, "UPDATE users SET status='banned' WHERE id='$ban_id'");
    }

    echo "<script>window.location.href='admin_dashboard.php';</script>";
    exit();
}

// Unban user
if (isset($_GET['unban_id'])) {
    $unban_id = (int) $_GET['unban_id'];

    mysqli_query($conn, "UPDATE users SET status='active' WHERE id='$unban_id'");

    echo "<script>window.location.href='admin_dashboard.php';</script>";
    exit();
}

// Get all users
$user_sql = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <?php include("cdn.php"); ?>

    <style type="text/css">
        body{
            background:#E9EBEE;
        }
        .dashboard-card{
            margin-top: 50px;
        }
        .table td, .table th{
            vertical-align: middle;
        }
    </style>
</head>
<body>

<div class="container dashboard-card">
    <div class="card shadow">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Admin Dashboard</h4>
            <a href="home.php" class="btn btn-sm btn-light">Back to Home</a>
        </div>

        <div class="card-body">
            <h5 class="mb-3">User Management</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover bg-white">
                    <thead class="thead-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Photo</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($user = mysqli_fetch_assoc($user_sql)) { ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td>
                                    <?php if (!empty($user['photo'])) { ?>
                                        <img src="img/<?php echo $user['photo']; ?>" width="40" height="40" class="rounded-circle" alt="User Photo">
                                    <?php } else { ?>
                                        <span class="text-muted">No Photo</span>
                                    <?php } ?>
                                </td>
                                <td>
                                    <?php echo isset($user['role']) ? htmlspecialchars($user['role']) : 'user'; ?>
                                </td>
                                <td>
                                    <?php
                                    $status = isset($user['status']) ? $user['status'] : 'active';
                                    if ($status == 'banned') {
                                        echo '<span class="badge badge-danger">Banned</span>';
                                    } else {
                                        echo '<span class="badge badge-success">Active</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <?php if ($user['id'] == $_SESSION['id']) { ?>
                                        <span class="text-muted">Current Admin</span>
                                    <?php } else { ?>
                                        <?php if ((isset($user['status']) ? $user['status'] : 'active') == 'banned') { ?>
                                            <a href="admin_dashboard.php?unban_id=<?php echo $user['id']; ?>"
                                               class="btn btn-success btn-sm"
                                               onclick="return confirm('Are you sure you want to unban this user?')">
                                               Unban
                                            </a>
                                        <?php } else { ?>
                                            <a href="admin_dashboard.php?ban_id=<?php echo $user['id']; ?>"
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Are you sure you want to ban this user?')">
                                               Ban
                                            </a>
                                        <?php } ?>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>

                        <?php if (mysqli_num_rows($user_sql) == 0) { ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">No users found.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

</body>
</html>