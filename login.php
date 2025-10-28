<?php  
session_start(); 
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="css/admin_style2403.css">
	<title>login</title>
</head>
<body>

	<div class="center">
		<h1>Kirish</h1>
		<form action="php/router.php" method="post">
			<?php
			if(isset($_GET['error'])){
				?>
				<p class="error"><?php echo $_GET['error'];?></p>
				<?php
			}
			?>
			<div class="txt_field">
				<input type="text" name="username" required>
				<span></span>
				<label>Username</label>
			</div>
			<div class="txt_field">
				<input type="password" name="password" required>
				<span></span>
				<label>Password</label>
			</div>
			<input type="submit" value="Kirish" name="kirish">
		</form>
		<hr style="border: 1px solid silver;">
		<div class="admin_logo">
			<a href="index.php"><img src="images/logo2.png"></a>	
		</div>
	</div>
</body>
</html>
