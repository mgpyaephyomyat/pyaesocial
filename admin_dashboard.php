<?php
include_once("db.php");
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id']) || !isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location:index.php");
    exit();
}

if (isset($_GET['ban_id'])) {
    $ban_id = (int) $_GET['ban_id'];

    if ($ban_id != $_SESSION['id']) {
        mysqli_begin_transaction($conn);

        mysqli_query($conn, "
            DELETE comments FROM comments
            INNER JOIN posts ON comments.post_id = posts.id
            WHERE posts.user_id = '$ban_id'
        ");
        mysqli_query($conn, "
            DELETE like_data FROM like_data
            INNER JOIN posts ON like_data.post_id = posts.id
            WHERE posts.user_id = '$ban_id'
        ");
        mysqli_query($conn, "DELETE FROM comments WHERE user_id='$ban_id'");
        mysqli_query($conn, "DELETE FROM like_data WHERE user_id='$ban_id'");
        mysqli_query($conn, "DELETE FROM online_users WHERE user_id='$ban_id'");
        mysqli_query($conn, "DELETE FROM posts WHERE user_id='$ban_id'");
        mysqli_query($conn, "UPDATE users SET status='banned' WHERE id='$ban_id'");

        mysqli_commit($conn);
    }

    header("location:admin_dashboard.php");
    exit();
}

if (isset($_GET['unban_id'])) {
    $unban_id = (int) $_GET['unban_id'];

    mysqli_query($conn, "UPDATE users SET status='active' WHERE id='$unban_id'");

    header("location:admin_dashboard.php");
    exit();
}

$user_sql = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
$users = array();
$active_count = 0;
$banned_count = 0;
$admin_count = 0;

if ($user_sql) {
    while($row = mysqli_fetch_assoc($user_sql)) {
        $row['status'] = isset($row['status']) && $row['status'] ? $row['status'] : 'active';
        $row['role'] = isset($row['role']) && $row['role'] ? $row['role'] : 'user';
        $users[] = $row;

        if ($row['status'] == 'banned') {
            $banned_count++;
        } else {
            $active_count++;
        }

        if ($row['role'] == 'admin') {
            $admin_count++;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <?php include("cdn.php"); ?>
    <script crossorigin src="https://unpkg.com/react@18/umd/react.production.min.js"></script>
    <script crossorigin src="https://unpkg.com/react-dom@18/umd/react-dom.production.min.js"></script>

    <style type="text/css">
        body.admin-page{
            background:#edf2f7;
            color:#111827;
        }
        .admin-shell{
            margin:0 auto;
            max-width:1180px;
            padding:34px 16px;
        }
        .admin-hero{
            background:
                radial-gradient(circle at 24% 0,rgba(255,255,255,.28),rgba(255,255,255,0) 28%),
                radial-gradient(circle at 84% 18%,rgba(147,197,253,.28),rgba(147,197,253,0) 36%),
                linear-gradient(135deg,rgba(17,24,39,.92),rgba(15,118,110,.82) 58%,rgba(37,99,235,.86));
            border:1px solid rgba(255,255,255,.34);
            border-radius:14px;
            box-shadow:
                0 18px 46px rgba(15,23,42,.16),
                inset 0 1px 0 rgba(255,255,255,.32);
            color:#fff;
            isolation:isolate;
            margin-bottom:18px;
            overflow:hidden;
            padding:22px;
            position:relative;
            -webkit-backdrop-filter:blur(18px) saturate(160%);
            backdrop-filter:blur(18px) saturate(160%);
        }
        .admin-hero:before{
            background:linear-gradient(115deg,rgba(255,255,255,.34),rgba(255,255,255,0) 34%);
            content:"";
            inset:0;
            pointer-events:none;
            position:absolute;
            z-index:0;
        }
        .admin-hero:after{
            background:linear-gradient(105deg,rgba(255,255,255,0),rgba(255,255,255,.46),rgba(255,255,255,0));
            content:"";
            height:150%;
            left:-70%;
            pointer-events:none;
            position:absolute;
            top:-25%;
            transform:rotate(14deg);
            width:44%;
            z-index:1;
            animation:admin-hero-sweep 3.6s ease-in-out infinite;
        }
        .admin-hero > *{
            position:relative;
            z-index:2;
        }
        @keyframes admin-hero-sweep{
            0%,100%{
                left:-70%;
                opacity:.08;
            }
            45%{
                left:122%;
                opacity:.52;
            }
        }
        .admin-hero-top{
            align-items:center;
            display:flex;
            gap:14px;
            justify-content:space-between;
        }
        .admin-kicker{
            color:rgba(255,255,255,.72);
            display:block;
            font-size:12px;
            font-weight:900;
            text-transform:uppercase;
        }
        .admin-title{
            font-size:34px;
            font-weight:900;
            line-height:1.1;
            margin:4px 0 6px;
        }
        .admin-subtitle{
            color:rgba(255,255,255,.74);
            margin:0;
        }
        .admin-back{
            background:linear-gradient(#ffffff,#d7dee9);
            border:0;
            border-radius:10px;
            box-shadow:0 6px 16px rgba(0,0,0,.28), inset 0 1px 0 rgba(255,255,255,.95);
            color:#111827;
            cursor:pointer;
            display:inline-flex;
            min-width:154px;
            overflow:hidden;
            padding:2px;
            position:relative;
            text-decoration:none;
            text-shadow:0 1px 0 rgba(255,255,255,.72);
            transition:box-shadow .3s ease, transform .2s ease;
            white-space:nowrap;
        }
        .admin-back:hover{
            box-shadow:0 10px 24px rgba(0,0,0,.34), inset 0 1px 0 rgba(255,255,255,1);
            color:#111827;
            text-decoration:none;
            transform:translateY(-1px);
        }
        .admin-back:active{
            box-shadow:0 0 0 rgba(0,0,0,0), inset 0 2px 8px rgba(15,23,42,.22);
            transform:translateY(1px);
        }
        .admin-back-inner{
            background:
                radial-gradient(circle at 50% 100%,rgba(255,255,255,.96) 8%,rgba(255,255,255,0) 56%),
                linear-gradient(#f8fafc,#dbe3ef);
            border-radius:8px;
            display:block;
            overflow:hidden;
            padding:12px 17px;
            position:relative;
            transition:inherit;
            width:100%;
        }
        .admin-back-inner:before{
            animation:admin-back-sheen 3s ease infinite;
            background:linear-gradient(-65deg,rgba(255,255,255,0) 40%,rgba(255,255,255,.82) 50%,rgba(255,255,255,0) 70%);
            background-repeat:no-repeat;
            background-size:200% 100%;
            content:"";
            inset:0;
            position:absolute;
        }
        .admin-back-top-white{
            background:radial-gradient(circle at 50% -270%,#fff 45%,rgba(255,255,255,.45) 60%,rgba(255,255,255,0) 60%);
            border-radius:inherit;
            inset:0 -8em;
            position:absolute;
            transition:inherit;
        }
        .admin-back-inner:after{
            border-radius:inherit;
            box-shadow:inset 0 1px 0 rgba(255,255,255,.84), inset 0 -10px 18px rgba(15,23,42,.08);
            content:"";
            inset:0;
            position:absolute;
            transition:inherit;
        }
        .admin-back:active .admin-back-inner:after{
            box-shadow:inset 0 2px 8px rgba(15,23,42,.24);
        }
        .admin-back-text{
            align-items:center;
            color:#111827;
            display:flex;
            font-size:14px;
            font-weight:900;
            gap:8px;
            justify-content:center;
            line-height:1;
            position:relative;
            transition:inherit;
            z-index:1;
        }
        .admin-back-text i{
            color:#334155;
            font-size:14px;
        }
        @keyframes admin-back-sheen{
            0%{
                background-position:130%;
                opacity:1;
            }
            100%{
                background-position:-166%;
                opacity:0;
            }
        }
        .admin-stats{
            display:grid;
            gap:12px;
            grid-template-columns:repeat(4,minmax(0,1fr));
            margin-top:18px;
        }
        .admin-stat{
            background:rgba(255,255,255,.12);
            border:1px solid rgba(255,255,255,.16);
            border-radius:8px;
            padding:14px;
        }
        .admin-stat span{
            color:rgba(255,255,255,.72);
            display:block;
            font-size:12px;
            font-weight:800;
        }
        .admin-stat strong{
            display:block;
            font-size:28px;
            line-height:1;
            margin-top:8px;
        }
        .admin-panel{
            background:#fff;
            border:1px solid rgba(15,23,42,.08);
            border-radius:8px;
            box-shadow:0 14px 34px rgba(15,23,42,.08);
            overflow:hidden;
        }
        .admin-panel-head{
            align-items:center;
            border-bottom:1px solid #e2e8f0;
            display:flex;
            justify-content:space-between;
            padding:16px;
        }
        .admin-panel-head h5{
            font-weight:900;
            margin:0;
        }
        .admin-tools{
            align-items:center;
            background:#f8fafc;
            border-bottom:1px solid #e2e8f0;
            display:flex;
            gap:10px;
            padding:12px 16px;
        }
        .admin-search{
            align-items:center;
            background:#fff;
            border:1px solid #e2e8f0;
            border-radius:8px;
            display:flex;
            flex:1;
            gap:8px;
            padding:0 12px;
        }
        .admin-search i{
            color:#94a3b8;
        }
        .admin-search input{
            background:transparent;
            border:0;
            height:42px;
            outline:0;
            width:100%;
        }
        .admin-filter{
            background:#fff;
            border:1px solid #e2e8f0;
            border-radius:8px;
            color:#111827;
            font-weight:800;
            height:42px;
            padding:0 10px;
        }
        .admin-table-wrap{
            overflow:auto;
        }
        .admin-table{
            margin:0;
            min-width:850px;
        }
        .admin-table thead th{
            background:#f8fafc;
            border-bottom:1px solid #e2e8f0;
            color:#64748b;
            font-size:12px;
            font-weight:900;
            text-transform:uppercase;
            vertical-align:middle;
        }
        .admin-table tbody tr{
            transition:background .18s ease, transform .18s ease;
        }
        .admin-table tbody tr:hover{
            background:#f8fafc;
        }
        .admin-user{
            align-items:center;
            display:flex;
            gap:10px;
            min-width:190px;
        }
        .admin-avatar{
            border-radius:50%;
            display:block;
            flex:0 0 42px;
            height:42px;
            object-fit:cover;
            object-position:center;
            width:42px;
        }
        .admin-user strong{
            display:block;
            line-height:1.1;
        }
        .admin-user small{
            color:#64748b;
            display:block;
            margin-top:4px;
        }
        .admin-badge{
            border-radius:8px;
            display:inline-flex;
            font-size:12px;
            font-weight:900;
            padding:6px 9px;
        }
        .admin-badge.active{
            background:#dcfce7;
            color:#166534;
        }
        .admin-badge.banned{
            background:#fee2e2;
            color:#991b1b;
        }
        .admin-badge.role{
            background:#e0f2fe;
            color:#075985;
        }
        .admin-action{
            border-radius:8px;
            font-weight:900;
            min-width:78px;
        }
        .admin-confirm-layer{
            align-items:center;
            background:rgba(15,23,42,.62);
            backdrop-filter:blur(4px);
            display:none;
            inset:0;
            justify-content:center;
            padding:18px;
            position:fixed;
            z-index:3000;
        }
        .admin-confirm-layer.show{
            display:flex;
        }
        .admin-confirm-box{
            animation:admin-confirm-in .2s ease forwards;
            background:rgba(17,24,39,.96);
            border:1px solid rgba(255,255,255,.16);
            border-radius:16px;
            box-shadow:0 22px 60px rgba(0,0,0,.36);
            color:#fff;
            max-width:460px;
            opacity:0;
            padding:20px;
            transform:translateY(14px) scale(.98);
            width:100%;
        }
        .admin-confirm-head{
            align-items:center;
            display:flex;
            gap:12px;
            margin-bottom:12px;
        }
        .admin-confirm-icon{
            align-items:center;
            background:#fee2e2;
            border-radius:50%;
            color:#dc2626;
            display:flex;
            flex:0 0 40px;
            height:40px;
            justify-content:center;
            width:40px;
        }
        .admin-confirm-box h5{
            font-size:18px;
            font-weight:900;
            margin:0;
        }
        .admin-confirm-box p{
            color:rgba(255,255,255,.72);
            font-size:14px;
            line-height:1.55;
            margin:0 0 18px;
        }
        .admin-confirm-actions{
            display:flex;
            gap:10px;
            justify-content:flex-end;
        }
        .admin-confirm-actions button{
            border:0;
            border-radius:10px;
            cursor:pointer;
            font-weight:900;
            min-width:88px;
            padding:10px 14px;
        }
        .admin-confirm-cancel{
            background:#e5e7eb;
            color:#111827;
        }
        .admin-confirm-ok{
            background:#2563eb;
            color:#fff;
        }
        .admin-confirm-ok.danger{
            background:#dc2626;
        }
        @keyframes admin-confirm-in{
            to{
                opacity:1;
                transform:translateY(0) scale(1);
            }
        }
        .admin-current{
            color:#64748b;
            font-size:13px;
            font-weight:800;
        }
        .admin-empty{
            color:#64748b;
            padding:28px;
            text-align:center;
        }
        @media (max-width: 767px){
            .admin-hero-top,
            .admin-tools{
                align-items:stretch;
                flex-direction:column;
            }
            .admin-stats{
                grid-template-columns:repeat(2,minmax(0,1fr));
            }
            .admin-back{
                justify-content:center;
            }
        }
    </style>
</head>
<body class="admin-page">

<div class="admin-shell">
    <section class="admin-hero">
        <div class="admin-hero-top">
            <div>
                <span class="admin-kicker">Admin Control</span>
                <h1 class="admin-title">User Management</h1>
                <p class="admin-subtitle">Review accounts, watch status, and control access quickly.</p>
            </div>
            <a href="home.php" class="admin-back">
                <span class="admin-back-inner">
                    <span class="admin-back-top-white"></span>
                    <span class="admin-back-text"><i class="fas fa-home"></i>Back to Home</span>
                </span>
            </a>
        </div>

        <div class="admin-stats">
            <div class="admin-stat"><span>Total Users</span><strong><?php echo count($users); ?></strong></div>
            <div class="admin-stat"><span>Active</span><strong><?php echo $active_count; ?></strong></div>
            <div class="admin-stat"><span>Banned</span><strong><?php echo $banned_count; ?></strong></div>
            <div class="admin-stat"><span>Admins</span><strong><?php echo $admin_count; ?></strong></div>
        </div>
    </section>

    <section class="admin-panel">
        <div class="admin-panel-head">
            <h5><i class="fas fa-users-gear mr-1"></i>Accounts</h5>
            <span class="badge badge-info"><?php echo count($users); ?> users</span>
        </div>
        <div id="admin-tools-root"></div>

        <div class="admin-table-wrap">
            <table class="table admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th width="150">Action</th>
                    </tr>
                </thead>
                <tbody id="admin-user-table">
                    <?php foreach($users as $user) {
                        $status = $user['status'];
                        $role = $user['role'];
                        $photo_src = pyae_photo_src($user['photo']);
                    ?>
                        <tr data-name="<?php echo htmlspecialchars(strtolower($user['name'])); ?>"
                            data-email="<?php echo htmlspecialchars(strtolower($user['email'])); ?>"
                            data-status="<?php echo htmlspecialchars($status); ?>">
                            <td><strong>#<?php echo (int)$user['id']; ?></strong></td>
                            <td>
                                <div class="admin-user">
                                    <img src="<?php echo htmlspecialchars($photo_src); ?>" class="admin-avatar" alt="<?php echo htmlspecialchars($user['name']); ?>">
                                    <span>
                                        <strong><?php echo htmlspecialchars($user['name']); ?></strong>
                                        <small><?php echo $user['id'] == $_SESSION['id'] ? 'Current admin' : 'Member account'; ?></small>
                                    </span>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><span class="admin-badge role"><?php echo htmlspecialchars($role); ?></span></td>
                            <td>
                                <span class="admin-badge <?php echo $status == 'banned' ? 'banned' : 'active'; ?>">
                                    <?php echo $status == 'banned' ? 'Banned' : 'Active'; ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($user['id'] == $_SESSION['id']) { ?>
                                    <span class="admin-current">Current Admin</span>
                                <?php } else if ($status == 'banned') { ?>
                                    <a href="admin_dashboard.php?unban_id=<?php echo (int)$user['id']; ?>"
                                       class="btn btn-success btn-sm admin-action"
                                       data-admin-confirm="Are you sure you want to unban this user?"
                                       data-admin-confirm-title="Unban user"
                                       data-admin-confirm-type="success">
                                       Unban
                                    </a>
                                <?php } else { ?>
                                    <a href="admin_dashboard.php?ban_id=<?php echo (int)$user['id']; ?>"
                                       class="btn btn-danger btn-sm admin-action"
                                       data-admin-confirm="Are you sure you want to ban this user? Their posts will also be removed."
                                       data-admin-confirm-title="Ban user"
                                       data-admin-confirm-type="danger">
                                       Ban
                                    </a>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>

                    <?php if (count($users) == 0) { ?>
                        <tr>
                            <td colspan="6" class="admin-empty">No users found.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<div class="admin-confirm-layer" id="admin-confirm-layer">
    <div class="admin-confirm-box" role="dialog" aria-modal="true" aria-labelledby="admin-confirm-title">
        <div class="admin-confirm-head">
            <span class="admin-confirm-icon"><i class="fas fa-exclamation"></i></span>
            <h5 id="admin-confirm-title">Confirm action</h5>
        </div>
        <p id="admin-confirm-message">Are you sure?</p>
        <div class="admin-confirm-actions">
            <button type="button" class="admin-confirm-cancel" id="admin-confirm-cancel">Cancel</button>
            <button type="button" class="admin-confirm-ok" id="admin-confirm-ok">OK</button>
        </div>
    </div>
</div>

<script type="text/javascript">
    (function(){
        const e = React.createElement;

        function AdminTools() {
            const [search, setSearch] = React.useState('');
            const [status, setStatus] = React.useState('all');

            React.useEffect(function(){
                const keyword = search.trim().toLowerCase();
                $('#admin-user-table tr[data-name]').each(function(){
                    const row = $(this);
                    const matchesText = !keyword ||
                        row.data('name').indexOf(keyword) !== -1 ||
                        row.data('email').indexOf(keyword) !== -1;
                    const matchesStatus = status === 'all' || row.data('status') === status;
                    row.toggle(matchesText && matchesStatus);
                });
            }, [search, status]);

            return e('div', { className: 'admin-tools' },
                e('label', { className: 'admin-search' },
                    e('i', { className: 'fas fa-search' }),
                    e('input', {
                        type: 'search',
                        placeholder: 'Search by name or email',
                        value: search,
                        onChange: function(event) { setSearch(event.target.value); }
                    })
                ),
                e('select', {
                    className: 'admin-filter',
                    value: status,
                    onChange: function(event) { setStatus(event.target.value); }
                },
                    e('option', { value: 'all' }, 'All status'),
                    e('option', { value: 'active' }, 'Active'),
                    e('option', { value: 'banned' }, 'Banned')
                )
            );
        }

        ReactDOM.createRoot(document.getElementById('admin-tools-root')).render(e(AdminTools));

        let pendingHref = '';
        const confirmLayer = document.getElementById('admin-confirm-layer');
        const confirmTitle = document.getElementById('admin-confirm-title');
        const confirmMessage = document.getElementById('admin-confirm-message');
        const confirmCancel = document.getElementById('admin-confirm-cancel');
        const confirmOk = document.getElementById('admin-confirm-ok');

        function closeConfirm() {
            confirmLayer.classList.remove('show');
            pendingHref = '';
        }

        document.querySelectorAll('[data-admin-confirm]').forEach(function(link) {
            link.addEventListener('click', function(event) {
                event.preventDefault();
                pendingHref = link.getAttribute('href');
                confirmTitle.textContent = link.getAttribute('data-admin-confirm-title') || 'Confirm action';
                confirmMessage.textContent = link.getAttribute('data-admin-confirm') || 'Are you sure?';
                confirmOk.classList.toggle('danger', link.getAttribute('data-admin-confirm-type') === 'danger');
                confirmLayer.classList.add('show');
                confirmOk.focus();
            });
        });

        confirmCancel.addEventListener('click', closeConfirm);
        confirmLayer.addEventListener('click', function(event) {
            if (event.target === confirmLayer) {
                closeConfirm();
            }
        });
        confirmOk.addEventListener('click', function() {
            if (pendingHref) {
                window.location.href = pendingHref;
            }
        });
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && confirmLayer.classList.contains('show')) {
                closeConfirm();
            }
        });
    })();
</script>
</body>
</html>
