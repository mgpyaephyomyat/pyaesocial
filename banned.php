<?php
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
$banned_message = isset($_SESSION['pyae_banned_message']) ? $_SESSION['pyae_banned_message'] : 'Your account has been banned';
unset($_SESSION['pyae_banned_message']);
?>
<!DOCTYPE html>
<html>
<head>
	<title>Account Banned</title>
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
	<style type="text/css">
		*{
			box-sizing:border-box;
		}
		body{
			align-items:flex-start;
			background:
				radial-gradient(circle at top left,rgba(242,116,5,.22),transparent 32rem),
				linear-gradient(135deg,#111827,#030712);
			color:#fff;
			display:flex;
			font-family:Montserrat, Arial, sans-serif;
			justify-content:center;
			margin:0;
			min-height:100vh;
			overflow:hidden;
			padding:12px 24px;
		}
		.banned-shell{
			align-items:center;
			display:flex;
			flex-direction:column;
			gap:10px;
			height:calc(100vh - 24px);
			justify-content:flex-start;
			position:relative;
			z-index:1;
		}
		.main_wrapper {
			align-items: center;
			display: flex;
			font-size:clamp(13px, 1.62vw, 17px);
			height: 29em;
			justify-content: center;
			position:relative;
			transform:translateY(-22px);
			width: 30em;
		}
		.main {
			align-items: center;
			display: flex;
			flex-direction: column;
			justify-content: center;
			margin-top: 5em;
		}
		.antenna {
			background-color: #f27405;
			border: 2px solid black;
			border-radius: 50%;
			height: 5em;
			margin-bottom: -6em;
			margin-left: 0;
			width: 5em;
			z-index: -1;
		}
		.antenna_shadow {
			background-color: transparent;
			border: 4px solid transparent;
			border-radius: 45%;
			box-shadow: inset 0 16px #a85103, inset 0 16px 1px 1px #a85103;
			height: 56px;
			margin-left: 1.68em;
			position: absolute;
			transform: rotate(140deg);
			width: 50px;
		}
		.antenna:after {
			background-color: #f69e50;
			border-radius: 50%;
			content: "";
			height: 0.5em;
			margin-left: 0.4em;
			margin-top: -9.4em;
			position: absolute;
			transform: rotate(-25deg);
			width: 1em;
		}
		.antenna:before {
			background-color: #f69e50;
			border-radius: 50%;
			content: "";
			height: 0.8em;
			margin-left: 1.25em;
			margin-top: 0.2em;
			position: absolute;
			transform: rotate(-20deg);
			width: 1.5em;
		}
		.a1 {
			background-image: linear-gradient(#171717,#171717,#353535,#353535,#171717);
			border-radius: 50px;
			clip-path: polygon(50% 0%, 49% 100%, 52% 100%);
			height: 5.5em;
			left: -130%;
			position: relative;
			top: -102%;
			transform: rotate(-29deg);
			width: 12em;
		}
		.a1d {
			background-color: #979797;
			border: 2px solid black;
			border-radius: 50%;
			height: 0.5em;
			left: -35%;
			position: relative;
			top: -211%;
			transform: rotate(45deg);
			width: 0.5em;
			z-index: 99;
		}
		.a2 {
			background-color: #171717;
			background-image: linear-gradient(#171717,#171717,#353535,#353535,#171717);
			border-radius: 50px;
			clip-path: polygon(47% 0,47% 0,34% 34%,54% 25%,32% 100%,29% 96%,49% 32%,30% 38%);
			height: 4em;
			left: -10%;
			margin-right: 5em;
			position: relative;
			top: -210%;
			transform: rotate(-8deg);
			width: 12em;
		}
		.a2d {
			background-color: #979797;
			border: 2px solid black;
			border-radius: 50%;
			height: 0.5em;
			left: 94%;
			position: relative;
			top: -294%;
			width: 0.5em;
			z-index: 99;
		}
		.notfound_text {
			background-color: black;
			border-radius: 5px;
			color: white;
			font-size: 0.75em;
			letter-spacing: 0;
			padding-left: 0.3em;
			padding-right: 0.3em;
			z-index: 10;
		}
		.tv {
			background-color: #d36604;
			border: 2px solid #1d0e01;
			border-radius: 15px;
			box-shadow: inset 0.2em 0.2em #e69635;
			display: flex;
			height: 9em;
			justify-content: center;
			margin-top: 3em;
			position:relative;
			width: 17em;
		}
		.tv:after {
			background:
				repeating-radial-gradient(#d36604 0 0.0001%, #00000070 0 0.0002%) 50% 0/2500px 2500px,
				repeating-conic-gradient(#d36604 0 0.0001%, #00000070 0 0.0002%) 60% 60%/2500px 2500px;
			background-blend-mode: difference;
			border-radius: 15px;
			content: "";
			height: 9em;
			opacity: 0.09;
			position: absolute;
			width: 17em;
		}
		.curve_svg {
			height: 12px;
			margin-left: -0.25em;
			margin-top: 0.25em;
			position: absolute;
			width: 12px;
		}
		.display_div {
			align-items: center;
			align-self: center;
			border-radius: 15px;
			box-shadow: 3.5px 3.5px 0 #e69635;
			display: flex;
			justify-content: center;
		}
		.screen_out,
		.screen_out1 {
			border-radius: 10px;
		}
		.screen_out1 {
			align-items: center;
			display: flex;
			height: 7.75em;
			justify-content: center;
			width: 11em;
		}
		.screen {
			align-items: center;
			animation: b 0.2s infinite alternate;
			background:
				repeating-radial-gradient(#000 0 0.0001%, #fff 0 0.0002%) 50% 0/2500px 2500px,
				repeating-conic-gradient(#000 0 0.0001%, #fff 0 0.0002%) 60% 60%/2500px 2500px;
			background-blend-mode: difference;
			border: 2px solid #1d0e01;
			border-radius: 10px;
			color: #252525;
			display: flex;
			font-weight: bold;
			height: 7.85em;
			justify-content: center;
			letter-spacing: 0.15em;
			text-align: center;
			width: 13em;
			z-index: 99;
		}
		.screenM {
			align-items: center;
			background: linear-gradient(to right,#002fc6 0%,#002bb2 14.2857142857%,#3a3a3a 14.2857142857%,#303030 28.5714285714%,#ff0afe 28.5714285714%,#f500f4 42.8571428571%,#6c6c6c 42.8571428571%,#626262 57.1428571429%,#0affd9 57.1428571429%,#00f5ce 71.4285714286%,#3a3a3a 71.4285714286%,#303030 85.7142857143%,white 85.7142857143%,#fafafa 100%);
			border: 2px solid black;
			border-radius: 10px;
			color: #252525;
			display: flex;
			font-weight: bold;
			height: 7.85em;
			justify-content: center;
			letter-spacing: 0.15em;
			overflow: hidden;
			position: relative;
			text-align: center;
			width: 13em;
			z-index: 99;
		}
		.screenM:before,
		.screenM:after {
			content: "";
			left: 0;
			position: absolute;
			width: 100%;
			z-index: 1;
		}
		.screenM:before {
			background: linear-gradient(to right,white 0%,#fafafa 14.2857142857%,#ffe60a 14.2857142857%,#f5dc00 28.5714285714%,#0affd9 28.5714285714%,#00f5ce 42.8571428571%,#10ea00 42.8571428571%,#0ed600 57.1428571429%,#ff0afe 57.1428571429%,#f500f4 71.4285714286%,#ed0014 71.4285714286%,#d90012 85.7142857143%,#002fc6 85.7142857143%,#002bb2 100%);
			height: 68.4782608696%;
			top: 0;
		}
		.screenM:after {
			background: linear-gradient(to right,#006c6b 0%,#005857 16.6666666667%,white 16.6666666667%,#fafafa 33.3333333333%,#001b75 33.3333333333%,#001761 50%,#6c6c6c 50%,#626262 66.6666666667%,#929292 66.6666666667%,#888 83.3333333333%,#3a3a3a 83.3333333333%,#303030 100%);
			bottom: 0;
			height: 21.7391304348%;
		}
		@keyframes b {
			100% {
				background-position: 50% 0, 60% 50%;
			}
		}
		.lines {
			align-self: flex-end;
			column-gap: 0.1em;
			display: flex;
		}
		.line1,
		.line3 {
			background-color: black;
			border-radius: 25px 25px 0 0;
			height: 0.5em;
			margin-top: 0.5em;
			width: 2px;
		}
		.line2 {
			background-color: black;
			border-radius: 25px 25px 0 0;
			flex-grow: 1;
			height: 1em;
			width: 2px;
		}
		.buttons_div {
			align-items: center;
			align-self: center;
			background-color: #e69635;
			border: 2px solid #1d0e01;
			border-radius: 10px;
			box-shadow: 3px 3px 0 #e69635;
			display: flex;
			flex-direction: column;
			height: 8em;
			justify-content: center;
			padding: 0.6em;
			row-gap: 0.75em;
			width: 4.25em;
			z-index:2;
		}
		.b1,
		.b2 {
			background-color: #7f5934;
			border: 2px solid black;
			border-radius: 50%;
			box-shadow: inset 2px 2px 1px #b49577, -2px 0 #513721, -2px 0 0 1px black;
			height: 1.65em;
			position:relative;
			width: 1.65em;
		}
		.b1:before {
			background-color: #000;
			border-radius: 5px;
			content: "";
			height: 0.4em;
			margin-left: 0.5em;
			margin-top: 1em;
			position: absolute;
			transform: rotate(47deg);
			width: 0.1em;
		}
		.b1:after {
			background-color: #000;
			border-radius: 5px;
			content: "";
			height: 0.55em;
			margin-left: 0.8em;
			margin-top: 0.9em;
			position: absolute;
			transform: rotate(47deg);
			width: 0.1em;
		}
		.b1 div {
			background-color: #000;
			height: 1.5em;
			margin-left: 0.65em;
			margin-top: -0.1em;
			position: absolute;
			transform: rotate(45deg);
			width: 0.15em;
		}
		.b2:before {
			background-color: #000;
			border-radius: 5px;
			content: "";
			height: 0.4em;
			margin-left: 0.8em;
			margin-top: 1.05em;
			position: absolute;
			transform: rotate(-45deg);
			width: 0.15em;
		}
		.b2:after {
			background-color: #000;
			content: "";
			height: 1.5em;
			margin-left: 0.65em;
			margin-top: -0.1em;
			position: absolute;
			transform: rotate(-45deg);
			width: 0.15em;
		}
		.speakers {
			display: flex;
			flex-direction: column;
			row-gap: 0.5em;
		}
		.speakers .g1 {
			column-gap: 0.25em;
			display: flex;
		}
		.speakers .g1 .g11,
		.g12,
		.g13 {
			background-color: #7f5934;
			border: 2px solid black;
			border-radius: 50%;
			box-shadow: inset 1.25px 1.25px 1px #b49577;
			height: 0.65em;
			width: 0.65em;
		}
		.speakers .g {
			background-color: #171717;
			height: 2px;
			width: auto;
		}
		.bottom {
			align-items: center;
			column-gap: 8.7em;
			display: flex;
			height: auto;
			justify-content: center;
			width: 100%;
		}
		.base1,
		.base2 {
			background-color: #4d4d4d;
			border: 2px solid #171717;
			height: 1em;
			margin-top: -0.15em;
			width: 2em;
			z-index: -1;
		}
		.base3 {
			background-color: #171717;
			height: 0.15em;
			margin-top: 0.8em;
			position: absolute;
			width: 17.5em;
		}
		.text_404 {
			align-items: center;
			column-gap: 6em;
			display: flex;
			font-family: Montserrat, Arial, sans-serif;
			justify-content: center;
			margin-bottom: 2em;
			opacity: 0.18;
			position: absolute;
			z-index: -5;
		}
		.text_4041,
		.text_4042,
		.text_4043 {
			transform: scaleY(24.5) scaleX(9);
		}
		.banned-copy{
			background:rgba(255,255,255,.08);
			border:1px solid rgba(255,255,255,.14);
			border-radius:17px;
			box-shadow:0 18px 45px rgba(0,0,0,.22);
			max-width:620px;
			margin-top:-44px;
			padding:22px 28px;
			text-align:center;
		}
		.banned-copy h1{
			font-size:34px;
			margin:0 0 10px;
		}
		.banned-copy p{
			color:rgba(255,255,255,.72);
			font-family:Arial, sans-serif;
			font-size:16px;
			line-height:1.55;
			margin:0 0 18px;
		}
		.banned-actions{
			display:flex;
			flex-wrap:wrap;
			gap:14px;
			justify-content:center;
		}
		.banned-copy a,
		.banned-copy button{
			background:#f27405;
			border:2px solid #1d0e01;
			border-radius:10px;
			box-shadow:4px 4px 0 #1d0e01;
			color:#111827;
			cursor:pointer;
			display:inline-flex;
			font-size:15px;
			font-weight:900;
			padding:10px 18px;
			text-decoration:none;
			transition:transform .18s ease, box-shadow .18s ease;
		}
		.banned-copy button{
			background:#fff;
		}
		.banned-copy a:hover,
		.banned-copy button:hover{
			box-shadow:2px 2px 0 #1d0e01;
			transform:translate(2px,2px);
		}
		@media only screen and (max-width: 1024px) {
			.screenM {
				display: flex;
			}
			.screen {
				display: none;
			}
		}
		@media only screen and (min-width: 1025px) {
			.screen {
				display: flex;
			}
			.screenM {
				display: none;
			}
		}
		@media only screen and (max-width: 540px) {
			.banned-shell{
				justify-content:flex-start;
			}
			.main_wrapper{
				font-size:11px;
				height:27em;
				transform:translateY(-12px);
			}
			.banned-copy{
				margin-top:-34px;
				padding:16px 14px;
			}
			.banned-copy h1{
				font-size:24px;
			}
			.banned-copy p{
				font-size:13px;
			}
			.text_404{
				column-gap:4em;
			}
			.text_4041,
			.text_4042,
			.text_4043 {
				transform: scaleY(20) scaleX(7);
			}
		}
	</style>
</head>
<body>
	<div class="banned-shell">
		<div class="main_wrapper">
			<div class="main">
				<div class="antenna">
					<div class="antenna_shadow"></div>
					<div class="a1"></div>
					<div class="a1d"></div>
					<div class="a2"></div>
					<div class="a2d"></div>
					<div class="a_base"></div>
				</div>
				<div class="tv">
					<div class="cruve">
						<svg class="curve_svg" version="1.1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 189.929 189.929" xml:space="preserve">
							<path d="M70.343,70.343c-30.554,30.553-44.806,72.7-39.102,115.635l-29.738,3.951C-5.442,137.659,11.917,86.34,49.129,49.13C86.34,11.918,137.664-5.445,189.928,1.502l-3.95,29.738C143.041,25.54,100.895,39.789,70.343,70.343z"></path>
						</svg>
					</div>
					<div class="display_div">
						<div class="screen_out">
							<div class="screen_out1">
								<div class="screen">
									<span class="notfound_text"> BANNED </span>
								</div>
								<div class="screenM">
									<span class="notfound_text"> BANNED </span>
								</div>
							</div>
						</div>
					</div>
					<div class="lines">
						<div class="line1"></div>
						<div class="line2"></div>
						<div class="line3"></div>
					</div>
					<div class="buttons_div">
						<div class="b1"><div></div></div>
						<div class="b2"></div>
						<div class="speakers">
							<div class="g1">
								<div class="g11"></div>
								<div class="g12"></div>
								<div class="g13"></div>
							</div>
							<div class="g"></div>
							<div class="g"></div>
						</div>
					</div>
				</div>
				<div class="bottom">
					<div class="base1"></div>
					<div class="base2"></div>
					<div class="base3"></div>
				</div>
			</div>
			<div class="text_404">
				<div class="text_4041">4</div>
				<div class="text_4042">0</div>
				<div class="text_4043">4</div>
			</div>
		</div>
		<div class="banned-copy">
			<h1>Access denied</h1>
			<p><?php echo htmlspecialchars($banned_message); ?>. This profile cannot log in right now.</p>
			<div class="banned-actions">
				<button type="button" onclick="if (window.history.length > 1) { window.history.back(); } else { window.location.href='index.php'; }">Back</button>
				<a href="index.php">Back to login</a>
			</div>
		</div>
	</div>
</body>
</html>
