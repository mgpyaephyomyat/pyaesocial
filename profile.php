<?php
include_once('db.php');
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
if (!isset($_SESSION['id'])) {
	header('location:index.php');
	exit();
}

pyae_ensure_profile_columns($conn);

$viewer_id = (int) $_SESSION['id'];
$profile_id = isset($_GET['id']) ? (int) $_GET['id'] : $viewer_id;
if ($profile_id <= 0) {
	$profile_id = $viewer_id;
}

$profile_sql = mysqli_query($conn, "SELECT * FROM users WHERE id='$profile_id' AND (status IS NULL OR status!='banned') LIMIT 1");
$profile_user = $profile_sql ? mysqli_fetch_assoc($profile_sql) : null;
if (!$profile_user) {
	header('location:friend.php');
	exit();
}

$is_owner = $profile_id === $viewer_id;
$pyae_alert = null;
if (isset($_SESSION['pyae_alert'])) {
	$pyae_alert = $_SESSION['pyae_alert'];
	unset($_SESSION['pyae_alert']);
}

function pyae_profile_text($value, $fallback = 'Not added yet') {
	$value = trim((string)$value);
	return $value === '' ? $fallback : $value;
}

$post_sql = mysqli_query($conn, "
	SELECT posts.*, users.name, users.photo
	FROM posts
	INNER JOIN users ON posts.user_id = users.id
	WHERE posts.user_id='$profile_id' AND (users.status IS NULL OR users.status!='banned')
	ORDER BY posts.id DESC
");
?>
<!DOCTYPE html>
<html>
<head>
	<title><?php echo htmlspecialchars($profile_user['name']); ?> Profile</title>
	<?php include('cdn.php'); ?>
	<?php if ($pyae_alert) { ?>
	<script>
		window.addEventListener('DOMContentLoaded', function() {
			window.pyaeAlert(
				<?php echo json_encode($pyae_alert['message'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>,
				<?php echo json_encode(isset($pyae_alert['type']) ? $pyae_alert['type'] : 'info'); ?>
			);
		});
	</script>
	<?php } ?>
	<style type="text/css">
		body.profile-page{
			background:
				linear-gradient(180deg,rgba(255,255,255,.92),rgba(255,255,255,0) 260px),
				radial-gradient(circle at 18% 10%,rgba(219,234,254,.88),transparent 30%),
				radial-gradient(circle at 86% 8%,rgba(226,232,240,.75),transparent 28%),
				#edf2f7;
			color:#111827;
			min-height:100vh;
			overflow-x:hidden;
		}
		body.profile-page:before{
			background-image:
				linear-gradient(rgba(15,23,42,.035) 1px,transparent 1px),
				linear-gradient(90deg,rgba(15,23,42,.035) 1px,transparent 1px);
			background-size:48px 48px;
			content:"";
			inset:0;
			opacity:.34;
			pointer-events:none;
			position:fixed;
			z-index:0;
		}
		.profile-sticky-bar{
			align-items:center;
			background:rgba(226,232,240,.72);
			backdrop-filter:blur(24px);
			border:1px solid rgba(148,163,184,.32);
			border-radius:22px;
			box-shadow:0 18px 42px rgba(15,23,42,.1);
			color:#111827;
			display:flex;
			justify-content:space-between;
			margin:84px auto 14px;
			max-width:1120px;
			padding:12px 14px;
			position:sticky;
			top:78px;
			width:calc(100% - 32px);
			z-index:25;
		}
		.profile-glass-back,
		.profile-status-pill{
			align-items:center;
			background:rgba(248,250,252,.68);
			border:1px solid rgba(148,163,184,.34);
			border-radius:16px;
			color:#111827;
			display:inline-flex;
			font-size:13px;
			font-weight:900;
			gap:8px;
			min-height:42px;
			padding:9px 13px;
			text-decoration:none;
		}
		.profile-glass-back:hover{
			background:#eef6ff;
			color:#111827;
			text-decoration:none;
		}
		.profile-status-pill{
			font-size:12px;
			letter-spacing:.12em;
			text-transform:uppercase;
		}
		#profile-dirty-status{
			background:#111827;
			border-color:#111827;
			color:#fff;
		}
		.profile-shell{
			margin:22px auto 34px;
			max-width:1120px;
			padding:0 16px;
			position:relative;
			z-index:1;
		}
		body.profile-public-view .profile-shell{
			margin-top:22px;
		}
		.profile-card{
			background:rgba(226,232,240,.58);
			backdrop-filter:blur(26px);
			border:1px solid rgba(148,163,184,.32);
			border-radius:28px;
			box-shadow:0 24px 64px rgba(15,23,42,.12);
			overflow:hidden;
		}
		.profile-cover{
			background:transparent;
			border-bottom:1px solid rgba(226,232,240,.82);
			height:132px;
		}
		.profile-head{
			align-items:flex-end;
			display:flex;
			gap:18px;
			justify-content:space-between;
			padding:0 32px 22px;
		}
		.profile-person{
			align-items:center;
			display:flex;
			gap:16px;
			min-width:0;
		}
		.profile-avatar-wrap{
			flex:0 0 auto;
			margin-top:-62px;
			position:relative;
		}
		.profile-avatar{
			border:5px solid rgba(255,255,255,.86);
			border-radius:50%;
			box-shadow:
				0 0 0 8px rgba(248,250,252,.72),
				0 18px 38px rgba(15,23,42,.16);
			height:144px;
			object-fit:cover;
			object-position:center;
			width:144px;
		}
		.profile-avatar-edit{
			align-items:center;
			background:rgba(17,24,39,.92);
			border:3px solid rgba(255,255,255,.95);
			border-radius:50%;
			bottom:8px;
			box-shadow:0 12px 24px rgba(15,23,42,.22);
			color:#fff;
			cursor:pointer;
			display:flex;
			height:38px;
			justify-content:center;
			margin:0;
			position:absolute;
			right:6px;
			transition:transform .18s ease, background .18s ease;
			width:38px;
		}
		.profile-avatar-edit:hover{
			background:#0f766e;
			transform:translateY(-1px) scale(1.04);
		}
		.profile-avatar-edit input{
			height:1px;
			opacity:0;
			pointer-events:none;
			position:absolute;
			width:1px;
		}
		.profile-name{
			color:#111827;
			font-size:38px;
			font-weight:900;
			line-height:1.1;
			margin:0;
			text-shadow:none;
		}
		.profile-meta{
			color:#64748b;
			font-size:15px;
			font-weight:700;
			margin-top:6px;
		}
		.profile-actions{
			display:flex;
			flex-wrap:wrap;
			gap:10px;
		}
		.profile-action{
			align-items:center;
			border-radius:16px;
			display:inline-flex;
			font-weight:900;
			gap:8px;
			min-height:44px;
			padding:10px 16px;
		}
		.profile-grid{
			display:grid;
			gap:18px;
			grid-template-columns:1fr;
			padding:8px 32px 32px;
		}
		.profile-form-section{
			animation:profile-section-in .58s cubic-bezier(.22,1,.36,1) both;
			background:rgba(226,232,240,.6);
			backdrop-filter:blur(24px);
			border:1px solid rgba(148,163,184,.3);
			border-radius:22px;
			box-shadow:0 18px 42px rgba(15,23,42,.08);
			overflow:hidden;
			padding:24px;
			position:relative;
		}
		.profile-form-section:nth-child(2){ animation-delay:.08s; }
		.profile-form-section:nth-child(3){ animation-delay:.16s; }
		.profile-form-section:nth-child(4){ animation-delay:.24s; }
		.profile-form-section:before{
			background:linear-gradient(90deg,var(--accent-a,#0ea5e9),var(--accent-b,#64748b),var(--accent-c,#111827));
			content:"";
			height:6px;
			left:0;
			position:absolute;
			right:0;
			top:0;
		}
		.profile-form-section.personal{
			--accent-a:#38bdf8;
			--accent-b:#94a3b8;
			--accent-c:#334155;
		}
		.profile-form-section.about{
			--accent-a:#7dd3fc;
			--accent-b:#cbd5e1;
			--accent-c:#475569;
		}
		.profile-form-section.media{
			--accent-a:#e0f2fe;
			--accent-b:#94a3b8;
			--accent-c:#0f172a;
		}
		.profile-form-section.privacy{
			--accent-a:#bae6fd;
			--accent-b:#94a3b8;
			--accent-c:#334155;
		}
		.profile-section-copy{
			margin-bottom:18px;
		}
		.profile-section-copy h2{
			color:#0f172a;
			font-size:18px;
			font-weight:900;
			margin:0;
		}
		.profile-section-copy p{
			color:#64748b;
			font-size:14px;
			font-weight:600;
			margin:4px 0 0;
		}
		.profile-field-grid{
			display:grid;
			gap:16px;
			grid-template-columns:repeat(2,minmax(0,1fr));
		}
		.profile-field{
			position:relative;
		}
		.profile-field.full{
			grid-column:1 / -1;
		}
		.profile-field > label,
		.profile-section-title{
			color:#334155;
			font-size:12px;
			font-weight:900;
			left:14px;
			margin:0;
			pointer-events:none;
			position:absolute;
			text-transform:uppercase;
			top:8px;
			transition:.2s ease;
			z-index:2;
		}
		.profile-field input,
		.profile-field select,
		.profile-field textarea{
			background:rgba(248,250,252,.64);
			border:1px solid rgba(148,163,184,.34);
			border-radius:18px;
			color:#111827;
			font-weight:700;
			min-height:56px;
			outline:0;
			padding:24px 14px 9px;
			transition:.2s ease;
			width:100%;
		}
		.profile-field select{
			appearance:none;
			background-image:linear-gradient(45deg,transparent 50%,#64748b 50%),linear-gradient(135deg,#64748b 50%,transparent 50%);
			background-position:calc(100% - 18px) 26px,calc(100% - 12px) 26px;
			background-repeat:no-repeat;
			background-size:6px 6px,6px 6px;
		}
		.profile-field textarea{
			min-height:136px;
			resize:vertical;
		}
		.profile-field input:focus,
		.profile-field select:focus,
		.profile-field textarea:focus{
			background:rgba(255,255,255,.86);
			border-color:#c4b5fd;
			box-shadow:0 0 0 4px rgba(139,92,246,.14),0 18px 42px rgba(79,70,229,.14);
			outline:0;
		}
		.profile-field input:focus + label,
		.profile-field select:focus + label,
		.profile-field textarea:focus + label{
			color:#7c3aed;
		}
		.profile-gender-choice{
			display:flex;
			flex-direction:column;
			gap:10px;
		}
		.profile-gender-title{
			color:#334155;
			font-size:12px;
			font-weight:900;
			text-transform:uppercase;
		}
		.profile-gender-options{
			display:flex;
			flex-direction:column;
			gap:10px;
			isolation:isolate;
		}
		.profile-gender-options *{
			box-sizing:border-box;
			margin:0;
			padding:0;
		}
		.profile-gender-options .label{
			align-items:center;
			background:rgba(248,250,252,.74);
			border:1px solid rgba(148,163,184,.42);
			border-radius:16px;
			box-shadow:0 10px 24px rgba(15,23,42,.07);
			cursor:pointer;
			display:flex;
			gap:14px;
			min-height:54px;
			padding:0 18px;
			transition:.2s ease;
			width:100%;
		}
		.profile-gender-options .label:hover{
			background:rgba(239,246,255,.9);
			border-color:#93c5fd;
			transform:translateY(-1px);
		}
		.profile-gender-options .label:has(input:checked){
			background:#2d3750;
			border-color:#435dd8;
			box-shadow:0 16px 30px rgba(67,93,216,.2);
		}
		.profile-gender-options .text{
			color:#111827;
			font-size:13px;
			font-weight:900;
			letter-spacing:1px;
			text-transform:uppercase;
		}
		.profile-gender-options .label:has(input:checked) .text{
			color:#fff;
		}
		.profile-gender-options input[type="radio"]{
			align-items:center;
			appearance:none;
			background:#1f2937;
			border-radius:50%;
			display:flex;
			height:17px;
			justify-content:center;
			width:17px;
		}
		.profile-gender-options input[type="radio"]:checked{
			animation:profile-radio-pulse .7s forwards;
			background:#435dd8;
		}
		.profile-gender-options input[type="radio"]:before{
			background:#fff;
			border-radius:50%;
			content:"";
			height:6px;
			transform:scale(0);
			transition:.1s cubic-bezier(.165,.84,.44,1);
			width:6px;
		}
		.profile-gender-options input[type="radio"]:checked:before{
			transform:scale(1);
		}
		@keyframes profile-radio-pulse{
			0%{box-shadow:0 0 0 0 rgba(255,255,255,.4);}
			70%{box-shadow:0 0 0 8px rgba(255,255,255,0);}
			100%{box-shadow:0 0 0 0 rgba(255,255,255,0);}
		}
		.profile-upload-row{
			align-items:center;
			display:flex;
			flex-wrap:wrap;
			gap:12px;
		}
		.profile-toggle{
			align-items:center;
			color:#475569;
			display:flex;
			font-size:13px;
			font-weight:800;
			gap:8px;
			margin-top:8px;
		}
		.profile-switch-card{
			align-items:center;
			background:rgba(248,250,252,.58);
			border:1px solid rgba(148,163,184,.3);
			border-radius:24px;
			display:flex;
			justify-content:space-between;
			padding:16px;
		}
		.profile-switch-card strong{
			display:block;
			font-size:14px;
			font-weight:900;
		}
		.profile-switch-card small{
			color:#64748b;
			display:block;
			font-weight:600;
			margin-top:3px;
		}
		.profile-switch-card .profile-toggle-text{
			display:none;
		}
		.checkbox-btn{
			cursor:pointer;
			display:block;
			margin:8px 0 0;
			padding-left:34px;
			position:relative;
			user-select:none;
		}
		.checkbox-btn input{
			cursor:pointer;
			height:0;
			opacity:0;
			position:absolute;
			width:0;
		}
		.checkbox-btn .profile-toggle-text{
			color:#475569;
			display:block;
			font-size:13px;
			font-weight:800;
			line-height:25px;
		}
		.checkmark{
			border:2.5px solid #cbd5e1;
			height:25px;
			left:0;
			position:absolute;
			top:0;
			transition:.2s linear;
			width:25px;
		}
		.checkmark:after{
			border:2px solid #0ea021;
			border-width:0 2.5px 2.5px 0;
			content:"";
			filter:drop-shadow(0 0 10px #0ea021);
			height:14px;
			left:50%;
			opacity:0;
			position:absolute;
			top:40%;
			transform:translate(-50%, -50%) rotate(-90deg) scale(.2);
			transition:.2s linear;
			visibility:hidden;
			width:10px;
		}
		.checkbox-btn input:checked ~ .checkmark{
			background-color:transparent;
			border:none;
			transform:rotate(45deg);
		}
		.checkbox-btn input:checked ~ .checkmark:after{
			animation:profile-checkbox-pulse 1s ease-in;
			opacity:1;
			transform:translate(-50%, -50%) rotate(0deg) scale(1);
			visibility:visible;
		}
		@keyframes profile-checkbox-pulse{
			0%,100%{
				transform:translate(-50%, -50%) rotate(0deg) scale(1);
			}
			50%{
				transform:translate(-50%, -50%) rotate(0deg) scale(1.6);
			}
		}
		.profile-submit-row{
			align-items:center;
			display:flex;
			justify-content:flex-end;
		}
		.profile-save-button{
			background:transparent;
			border:0;
			border-radius:18px;
			cursor:pointer;
			overflow:visible;
			padding:2px;
			position:relative;
		}
		.profile-save-button:before{
			background:linear-gradient(90deg,#cbd5e1,#94a3b8,#334155);
			border-radius:18px;
			content:"";
			filter:blur(12px);
			inset:0;
			opacity:.8;
			position:absolute;
			transition:.2s ease;
		}
		.profile-save-button span{
			align-items:center;
			background:linear-gradient(90deg,#f8fafc,#e2e8f0,#cbd5e1);
			border-radius:16px;
			box-shadow:inset 0 1px 0 rgba(255,255,255,.35);
			color:#111827;
			display:flex;
			font-size:14px;
			font-weight:900;
			gap:8px;
			min-height:54px;
			padding:0 22px;
			position:relative;
		}
		.profile-save-button:disabled{
			cursor:not-allowed;
			opacity:1;
		}
		.profile-save-button:disabled:before{
			background:#111827;
			opacity:.18;
		}
		.profile-save-button:disabled span{
			background:#111827;
			color:#fff;
		}
		@keyframes profile-section-in{
			from{
				filter:blur(8px);
				opacity:0;
				transform:translateY(24px);
			}
			to{
				filter:blur(0);
				opacity:1;
				transform:translateY(0);
			}
		}
		.profile-public{
			display:grid;
			gap:16px;
			grid-template-columns:minmax(240px,.75fr) minmax(0,1.25fr);
			padding:20px 28px 28px;
		}
		.profile-panel{
			background:#f8fafc;
			border:1px solid #e2e8f0;
			border-radius:8px;
			padding:18px;
		}
		.profile-info-list{
			display:grid;
			gap:10px;
			margin-top:14px;
		}
		.profile-info-item{
			align-items:flex-start;
			color:#475569;
			display:flex;
			gap:9px;
		}
		.profile-info-item i{
			color:#2563eb;
			margin-top:3px;
			width:18px;
		}
		.profile-info-item span{
			line-height:1.55;
		}
		.profile-timeline{
			display:grid;
			gap:14px;
		}
		.profile-post{
			background:#fff;
			border:1px solid #e2e8f0;
			border-radius:8px;
			overflow:hidden;
		}
		.profile-post-body{
			padding:16px;
		}
		.profile-post-author{
			align-items:center;
			display:flex;
			gap:10px;
			margin-bottom:14px;
		}
		.profile-post-author img{
			border-radius:50%;
			display:block;
			flex:0 0 42px;
			height:42px;
			object-fit:cover;
			object-position:center;
			width:42px;
		}
		.profile-post-author strong{
			display:block;
			font-size:15px;
			font-weight:900;
			line-height:1.1;
		}
		.profile-post-author small{
			color:#64748b;
			display:block;
			font-size:12px;
			margin-top:3px;
		}
		.profile-post h5{
			font-weight:900;
			margin:0 0 8px;
		}
		.profile-post p{
			color:#475569;
			margin:0;
			white-space:pre-wrap;
		}
		.profile-post-image{
			display:block;
			max-height:420px;
			object-fit:cover;
			object-position:center;
			width:100%;
		}
		.profile-post-image{
			border-top:1px solid #e2e8f0;
		}
		.profile-react{
			align-items:center;
			border-top:1px solid #e2e8f0;
			color:#475569;
			display:flex;
			gap:10px;
			justify-content:space-between;
			padding:10px 14px;
		}
		.profile-react a,
		.profile-react button,
		.profile-react span{
			align-items:center;
			color:#475569;
			display:inline-flex;
			font-size:13px;
			font-weight:900;
			gap:6px;
			text-decoration:none;
		}
		.profile-react button{
			background:transparent;
			border:0 !important;
			box-shadow:none;
			cursor:pointer;
			outline:0;
			padding:0;
		}
		.profile-react a:hover,
		.profile-react button:hover{
			color:#111827;
			text-decoration:none;
		}
		.profile-react .badge{
			background:transparent;
			border:0;
			box-shadow:none;
			color:inherit;
			font-size:12px;
			min-width:24px;
			justify-content:center;
			padding:0;
		}
		.profile-empty{
			background:#fff;
			border:1px dashed #cbd5e1;
			border-radius:8px;
			color:#64748b;
			padding:26px;
			text-align:center;
		}
		@media (max-width:767px){
			.profile-sticky-bar{
				margin-top:128px;
				top:96px;
			}
			.profile-head{
				align-items:flex-start;
				flex-direction:column;
				padding:0 20px 20px;
			}
			.profile-name{
				font-size:28px;
			}
			.profile-avatar{
				height:118px;
				width:118px;
			}
			.profile-avatar-wrap{
				margin-top:-64px;
			}
			.profile-grid,
			.profile-public{
				grid-template-columns:1fr;
				padding:18px;
			}
			.profile-field-grid{
				grid-template-columns:1fr;
			}
			.profile-form-section{
				border-radius:24px;
				padding:20px;
			}
		}
	</style>
</head>
<body class="profile-page <?php echo $is_owner ? 'profile-owner-view' : 'profile-public-view'; ?>">
<?php include('nav.php'); ?>

<div class="profile-sticky-bar">
	<a class="profile-glass-back" href="home.php" onclick="if (window.history.length > 1) { window.history.back(); return false; }">
		<i class="fas fa-arrow-left"></i>
		Back
	</a>
	<?php if ($is_owner) { ?>
	<span class="profile-status-pill" id="profile-dirty-status">
		<i class="fas fa-sparkles"></i>
		All changes saved
	</span>
	<?php } ?>
</div>

<main class="profile-shell">
	<section class="profile-card">
		<div class="profile-cover"></div>
		<div class="profile-head">
			<div class="profile-person">
				<div class="profile-avatar-wrap">
					<img class="profile-avatar" src="<?php echo htmlspecialchars(pyae_photo_src($profile_user['photo'])); ?>" alt="<?php echo htmlspecialchars($profile_user['name']); ?>">
					<?php if ($is_owner) { ?>
					<label class="profile-avatar-edit" title="Change profile photo">
						<i class="fas fa-pen"></i>
						<input id="profile-photo-input" type="file" name="photo" form="profile-update-form" accept="image/*" onchange="if(this.files && this.files[0]){document.querySelector('.profile-avatar').src=URL.createObjectURL(this.files[0]);document.getElementById('profile-photo-name').textContent=this.files[0].name;}">
					</label>
					<?php } ?>
				</div>
				<div>
					<h1 class="profile-name"><?php echo htmlspecialchars($profile_user['name']); ?></h1>
					<div class="profile-meta">
						<i class="fas fa-map-marker-alt mr-1"></i>
						<?php echo htmlspecialchars(pyae_profile_text(isset($profile_user['address']) ? $profile_user['address'] : '', 'Location not added yet')); ?>
					</div>
				</div>
			</div>
			<div class="profile-actions">
				<?php if ($is_owner) { ?>
					<a class="btn btn-dark profile-action" href="home.php"><i class="fas fa-arrow-left"></i>Home</a>
				<?php } else { ?>
					<button class="btn btn-dark profile-action active-chat-trigger" type="button"
						data-friend-id="<?php echo (int)$profile_user['id']; ?>"
						data-friend-name="<?php echo htmlspecialchars($profile_user['name']); ?>"
						data-friend-photo="<?php echo htmlspecialchars(pyae_photo_src($profile_user['photo'])); ?>">
						<i class="fas fa-comment-dots"></i>Chat
					</button>
					<a class="btn btn-secondary profile-action" href="friend.php"><i class="fas fa-users"></i>Friends</a>
				<?php } ?>
			</div>
		</div>

		<?php if ($is_owner) { ?>
		<form id="profile-update-form" method="POST" action="auth/profile_update.php" enctype="multipart/form-data" class="profile-grid">
			<section class="profile-form-section personal">
				<div class="profile-section-copy">
					<h2>Personal Details</h2>
					<p>Core information shown across your Cryofrost social space.</p>
				</div>
				<div class="profile-field-grid">
					<div class="profile-field">
						<input type="text" name="name" value="<?php echo htmlspecialchars($profile_user['name']); ?>" placeholder=" " required>
						<label>Full Name</label>
					</div>
					<div class="profile-field">
						<input type="email" name="email" value="<?php echo htmlspecialchars($profile_user['email']); ?>" placeholder=" " required>
						<label>Email Address</label>
					</div>
					<div class="profile-field">
						<input type="text" name="phone" value="<?php echo htmlspecialchars($profile_user['phone']); ?>" placeholder=" ">
						<label>Phone</label>
					</div>
					<div class="profile-gender-choice">
						<span class="profile-gender-title">Gender</span>
						<div class="profile-gender-options">
							<label class="label">
								<input type="radio" name="gender" value="male" <?php echo (isset($profile_user['gender']) ? $profile_user['gender'] : '') == 'male' || empty($profile_user['gender']) ? 'checked' : ''; ?> required>
								<p class="text">Male</p>
							</label>
							<label class="label">
								<input type="radio" name="gender" value="female" <?php echo (isset($profile_user['gender']) ? $profile_user['gender'] : '') == 'female' ? 'checked' : ''; ?>>
								<p class="text">Female</p>
							</label>
							<label class="label">
								<input type="radio" name="gender" value="gay" <?php echo (isset($profile_user['gender']) ? $profile_user['gender'] : '') == 'gay' ? 'checked' : ''; ?>>
								<p class="text">Gay</p>
							</label>
						</div>
					</div>
					<div class="profile-field">
						<input type="date" name="dob" value="<?php echo htmlspecialchars($profile_user['dob']); ?>" placeholder=" ">
						<label>Date of Birth</label>
					</div>
					<div class="profile-field">
						<input type="text" name="address" value="<?php echo htmlspecialchars($profile_user['address']); ?>" placeholder=" ">
						<label>Location</label>
					</div>
				</div>
			</section>

			<section class="profile-form-section privacy">
				<div class="profile-section-copy">
					<h2>Privacy</h2>
					<p>Choose what friends can see on your public profile.</p>
				</div>
				<div class="profile-switch-card">
					<div>
						<strong>Show Birthday</strong>
						<small>Let friends see your date of birth on your profile.</small>
					</div>
					<label class="profile-toggle checkbox-btn">
						<span class="profile-toggle-text">Birthday visibility</span>
						<input id="show_dob" type="checkbox" name="show_dob" value="1" <?php echo !empty($profile_user['show_dob']) ? 'checked' : ''; ?>>
						<span class="checkmark"></span>
					</label>
				</div>
			</section>

			<section class="profile-form-section about">
				<div class="profile-section-copy">
					<h2>About You</h2>
					<p>A short bio and hobbies give your profile more life.</p>
				</div>
				<div class="profile-field-grid">
					<div class="profile-field full">
						<textarea name="bio" placeholder=" "><?php echo htmlspecialchars(isset($profile_user['bio']) ? $profile_user['bio'] : ''); ?></textarea>
						<label>Bio</label>
					</div>
					<div class="profile-field full">
						<input type="text" name="hobbies" value="<?php echo htmlspecialchars(isset($profile_user['hobbies']) ? $profile_user['hobbies'] : ''); ?>" placeholder=" ">
						<label>Hobbies</label>
					</div>
				</div>
			</section>

			<small class="text-muted" id="profile-photo-name"></small>

			<div class="profile-submit-row">
				<button class="profile-save-button" id="profile-save-button" type="submit" disabled>
					<span><i class="fas fa-check"></i><b>Saved</b></span>
				</button>
			</div>
		</form>
		<?php } else { ?>
		<div class="profile-public">
			<aside class="profile-panel">
				<div class="profile-info-list">
					<div class="profile-info-item">
						<i class="fas fa-align-left"></i>
						<span><?php echo nl2br(htmlspecialchars(pyae_profile_text(isset($profile_user['bio']) ? $profile_user['bio'] : '', 'No bio added yet.'))); ?></span>
					</div>
					<div class="profile-info-item">
						<i class="fas fa-heart"></i>
						<span><?php echo htmlspecialchars(pyae_profile_text(isset($profile_user['hobbies']) ? $profile_user['hobbies'] : '', 'No hobbies added yet.')); ?></span>
					</div>
					<div class="profile-info-item">
						<i class="fas fa-map-marker-alt"></i>
						<span><?php echo htmlspecialchars(pyae_profile_text(isset($profile_user['address']) ? $profile_user['address'] : '', 'Location not added yet')); ?></span>
					</div>
					<?php if (!empty($profile_user['show_dob']) && !empty($profile_user['dob'])) { ?>
					<div class="profile-info-item">
						<i class="fas fa-birthday-cake"></i>
						<span><?php echo htmlspecialchars($profile_user['dob']); ?></span>
					</div>
					<?php } ?>
				</div>
			</aside>
			<section>
				<div class="profile-timeline">
					<?php if ($post_sql && mysqli_num_rows($post_sql) > 0) {
						while ($post = mysqli_fetch_assoc($post_sql)) { ?>
						<?php
							$post_id = (int)$post['id'];
							$liked_sql = mysqli_query($conn, "SELECT id FROM like_data WHERE post_id='$post_id' AND user_id='$viewer_id' LIMIT 1");
							$is_liked = $liked_sql && mysqli_num_rows($liked_sql) > 0;
							$like_count_sql = mysqli_query($conn, "SELECT like_data.id FROM like_data
								INNER JOIN users ON like_data.user_id = users.id
								WHERE like_data.post_id='$post_id'
								AND (users.status IS NULL OR users.status!='banned')");
							$like_count = $like_count_sql ? mysqli_num_rows($like_count_sql) : 0;
							$comment_count_sql = mysqli_query($conn, "SELECT comments.id FROM comments
								INNER JOIN users ON comments.user_id = users.id
								WHERE comments.post_id='$post_id'
								AND (users.status IS NULL OR users.status!='banned')");
							$comment_count = $comment_count_sql ? mysqli_num_rows($comment_count_sql) : 0;
						?>
						<article class="profile-post">
							<div class="profile-post-body">
								<div class="profile-post-author">
									<img src="<?php echo htmlspecialchars(pyae_photo_src($post['photo'])); ?>" alt="<?php echo htmlspecialchars($post['name']); ?>">
									<div>
										<strong><?php echo htmlspecialchars($post['name']); ?></strong>
										<small><?php echo htmlspecialchars(isset($post['created_date']) ? $post['created_date'] : ''); ?></small>
									</div>
								</div>
								<h5><?php echo htmlspecialchars($post['title']); ?></h5>
								<p><?php echo htmlspecialchars($post['description']); ?></p>
							</div>
							<?php if (!empty($post['post_photo'])) { ?>
								<img class="profile-post-image" src="img/<?php echo htmlspecialchars($post['post_photo']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
							<?php } ?>
							<div class="profile-react">
								<button class="profile-like-toggle" type="button" data-post-id="<?php echo $post_id; ?>">
									<i class="fas fa-thumbs-up <?php echo $is_liked ? 'text-primary' : ''; ?>"></i>
									<span class="badge badge-light" id="profile_like_number<?php echo $post_id; ?>"><?php echo $like_count; ?></span>
								</button>
								<a href="comment.php?pid=<?php echo $post_id; ?>">
									<i class="far fa-comment-alt"></i>
									<span>Comment</span>
									<span class="badge badge-light"><?php echo $comment_count; ?></span>
								</a>
								<span><i class="fas fa-share"></i>Share</span>
							</div>
						</article>
					<?php }
					} else { ?>
						<div class="profile-empty">No posts on this timeline yet.</div>
					<?php } ?>
				</div>
			</section>
		</div>
		<?php } ?>
	</section>
</main>
<script type="text/javascript">
	(function(){
		var form = document.getElementById('profile-update-form');
		var input = document.getElementById('profile-photo-input');
		var nameLabel = document.getElementById('profile-photo-name');
		var saveButton = document.getElementById('profile-save-button');
		var dirtyStatus = document.getElementById('profile-dirty-status');
		var maxBytes = 1800 * 1024;

		if (form) {
			form.querySelectorAll('input, select, textarea').forEach(function(field) {
				field.addEventListener('input', markDirty);
				field.addEventListener('change', markDirty);
			});
		}
		if (input) {
			input.addEventListener('change', markDirty);
		}

		function markDirty() {
			if (form) {
				form.dataset.dirty = '1';
			}
			if (saveButton) {
				saveButton.disabled = false;
				saveButton.innerHTML = '<span><i class="fas fa-save"></i><b>Save Changes</b></span>';
			}
			if (dirtyStatus) {
				dirtyStatus.innerHTML = '<i class="fas fa-pen"></i> Unsaved changes';
			}
		}

		if (!form || !input || !window.DataTransfer) {
			return;
		}

		function loadImage(file) {
			return new Promise(function(resolve, reject) {
				var img = new Image();
				var url = URL.createObjectURL(file);
				img.onload = function() {
					URL.revokeObjectURL(url);
					resolve(img);
				};
				img.onerror = function() {
					URL.revokeObjectURL(url);
					reject();
				};
				img.src = url;
			});
		}

		function canvasBlob(canvas, quality) {
			return new Promise(function(resolve) {
				canvas.toBlob(resolve, 'image/jpeg', quality);
			});
		}

		async function compressProfilePhoto(file) {
			if (!file || file.size <= maxBytes || !file.type.match(/^image\//)) {
				return file;
			}

			var img = await loadImage(file);
			var maxSide = 1800;
			var quality = .86;
			var blob = null;

			while (maxSide >= 480) {
				var scale = Math.min(1, maxSide / Math.max(img.width, img.height));
				var canvas = document.createElement('canvas');
				canvas.width = Math.max(1, Math.round(img.width * scale));
				canvas.height = Math.max(1, Math.round(img.height * scale));
				var ctx = canvas.getContext('2d');
				ctx.fillStyle = '#fff';
				ctx.fillRect(0, 0, canvas.width, canvas.height);
				ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

				blob = await canvasBlob(canvas, quality);
				if (blob && blob.size <= maxBytes) {
					break;
				}

				if (quality > .58) {
					quality -= .08;
				} else {
					maxSide = Math.floor(maxSide * .82);
					quality = .82;
				}
			}

			if (!blob) {
				return file;
			}

			var baseName = file.name.replace(/\.[^.]+$/, '') || 'profile';
			return new File([blob], baseName + '.jpg', { type: 'image/jpeg', lastModified: Date.now() });
		}

		form.addEventListener('submit', async function(event) {
			var file = input.files && input.files[0];
			if (!file || file.size <= maxBytes || form.dataset.photoCompressed === '1') {
				return;
			}

			event.preventDefault();
			if (nameLabel) {
				nameLabel.textContent = 'Optimizing image...';
			}

			try {
				var compressed = await compressProfilePhoto(file);
				var files = new DataTransfer();
				files.items.add(compressed);
				input.files = files.files;
				form.dataset.photoCompressed = '1';
				if (nameLabel) {
					nameLabel.textContent = compressed.name + ' (' + Math.round(compressed.size / 1024) + ' KB)';
				}
				form.submit();
			} catch (error) {
				if (nameLabel) {
					nameLabel.textContent = 'Could not optimize this image';
				}
			}
		});
	})();

	$(document).on('click', '.profile-like-toggle', function(){
		var button = $(this);
		var post_id = button.data('post-id');
		button.find('i').toggleClass('text-primary');

		$.ajax({
			url: 'like_unlike.php',
			method: 'POST',
			data: { post_id: post_id },
			success: function(){
				$.ajax({
					url: 'like_count.php',
					method: 'POST',
					data: { id: post_id },
					success: function(result){
						$('#profile_like_number' + post_id).text(result);
					}
				});
			},
			error: function(){
				button.find('i').toggleClass('text-primary');
			}
		});
	});
</script>
</body>
</html>
