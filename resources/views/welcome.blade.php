<!DOCTYPE HTML>
<!--
	Eventually by HTML5 UP
	html5up.net | @ajlkn
	Free for personal and commercial use under the CCA 3.0 license (html5up.net/license)
-->
<html>
	<head>
		<title>Borrowing Boardgames</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
		<link rel="stylesheet" href="assets/css/main.css" />
	</head>
	<body class="is-preload">

		<!-- Header -->
			<header id="header">	
				<h1>BORROWING BOARDGAMES</h1>
				<p>A website to borrow a variety of tabletop boardgames!<br />
				<!-- your next big thing. Brought to you by <a href="http://html5up.net">HTML5 UP</a>.</p> -->
			</header>

		<!-- Signup Form -->
			<div id="welcome-buttons" style="text-align:center; margin-top:50px;">
				<a href="{{ route('login') }}" 
				style="display:inline-block; padding:15px 40px; font-size:1.2rem; border-radius:50px; 
						background-color:#0078D7; color:white; text-decoration:none; font-weight:bold; 
						transition:0.3s;">
					Login
				</a>
				<a href="{{ route('register') }}" 
				style="display:inline-block; padding:15px 40px; font-size:1.2rem; border-radius:50px; 
						background-color:#555; color:white; text-decoration:none; font-weight:bold; 
						transition:0.3s; margin-right:20px;">
					Register
				</a>
			</div>

			<script>
				// Optional hover effect
				const buttons = document.querySelectorAll('#welcome-buttons a');
				buttons.forEach(btn => {
					btn.addEventListener('mouseenter', () => {
						btn.style.transform = 'translateY(-3px)';
						btn.style.boxShadow = '0 5px 15px rgba(0,0,0,0.3)';
					});
					btn.addEventListener('mouseleave', () => {
						btn.style.transform = 'translateY(0)';
						btn.style.boxShadow = 'none';
					});
				});
			</script>

		<!-- Footer 
			<footer id="footer">
				<ul class="icons">
					<li><a href="#" class="icon brands fa-twitter"><span class="label">Twitter</span></a></li>
					<li><a href="#" class="icon brands fa-instagram"><span class="label">Instagram</span></a></li>
					<li><a href="#" class="icon brands fa-github"><span class="label">GitHub</span></a></li>
					<li><a href="#" class="icon fa-envelope"><span class="label">Email</span></a></li>
				</ul>
				<ul class="copyright">
					<li>&copy; Untitled.</li><li>Credits: <a href="http://html5up.net">HTML5 UP</a></li>
				</ul>
			</footer> -->

		<!-- Scripts -->
			<script src="assets/js/main.js"></script>

	</body>
