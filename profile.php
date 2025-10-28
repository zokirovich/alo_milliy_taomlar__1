<?php
include 'php/connect.php';
if($_SESSION['admin_sid']==session_id())
{
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/fontawesome.min.css" integrity="sha384-jLKHWM3JRmfMU0A5x5AkjWkw/EYfGUAGagvnfryNV3F9VqM98XiIH7VBGVoxVSc7" crossorigin="anonymous">
	<link rel="stylesheet" href="css/admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Cookie&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="font-awesome.min.css">
    <title>admin</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <script src="jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>

</head>
<body>

    <div class="contain">
        <div class="navigation">
            <ul>
                <li>
                    <a href="#">
                        <span class="icon"></span>
                        <span class="title">A`lo</span>
                    </a>
                </li>
                
                <li>
                    <a href="admin.php">
                        <span class="icon"><i class="fa fa-home" aria-hidden="true"></i></span>
                        <span class="title">Asosiy menu</span>
                    </a>
                </li>

                <li>
                    <a href="orders.php">
                        <span class="icon"><i class="fa fa-cart-arrow-down" aria-hidden="true"></i></span>
                        <span class="title">Buyurtmalar</span>
                    </a>
                </li>

                <li>
                    <a href="delivered.php">
                        <span class="icon"><i class="fa fa-cart-plus" aria-hidden="true"></i></span>
                        <span class="title">Yetkazib berilganlar</span>
                    </a>
                </li>

                <li>
                    <a href="ovqatlar.php">
                        <span class="icon"><i class="fa fa-cutlery" aria-hidden="true"></i></span>
                        <span class="title">Ovqatlar</span>
                    </a>
                </li>

                <li>
                    <a href="adminlar.php">
                        <span class="icon"><i class="fa fa-user-o" aria-hidden="true"></i></span>
                        <span class="title">Adminlar</span>
                    </a>
                </li>
                <li>
                    <a href="users.php">
                        <span class="icon"><i class="fa fa-users" aria-hidden="true"></i></span>
                        <span class="title">Foydalanuvchilar</span>
                    </a>
                </li>

                <li>
                    <a href="settings.php">
                        <span class="icon"><i class="fa fa-cog" aria-hidden="true"></i></span>
                        <span class="title">Settings</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="main">
            <div class="topbar">
                <div class="toogle" onclick="toggleMenu();"></div>
                <div class="page-name"><h2>Profile</h2></div>
                <div class="user" onclick="Info();">
                    <img src="images/user_logo1.png" width="40px" height="40px" alt="">
                    <div>
                        <h4><?php echo $_SESSION['name']?></h4>
                        <small>
                            <?php if($_SESSION['type']==1):?>
                                Super admin
                            <?php else:?>
                                Admin
                            <?php endif;?>
                        </small>
                    </div>
                </div>
            </div>
            <div class="cardBox">

                <fieldset class="editBox">
				<?php
					if (isset($_POST['Profile'])) 
					{
						$id=$_POST['User-ID'];

						$query = "SELECT * FROM adminlar WHERE ID='$id' ";
						$query_run=mysqli_query($conn, $query);
						
						foreach($query_run as $row)
						{
							?>

							<form action="php/code.php" method="POST">
								<input type="hidden" name="edit_id" value="<?php echo $row['ID']?>">
								<div class="inputbox">
									<label for="">Ism</label>
									<input type="text" class="form-control" name="edit_Admin_ismi" value="<?php echo $row['Admin_ismi']?>" placeholder="Ism">
								</div>
								<div class="inputbox">
									<label for="">Familiya</label>
									<input type="text" class="form-control" name="edit_Admin_familiyasi" value="<?php echo $row['Admin_familiyasi']?>" placeholder="Familiya">
								</div>
                                <div class="inputbox">
									<label for="">Telefon nomer</label>
									<input type="text" class="form-control" name="edit_tel_nomer" value="<?php echo $row['Tel_nomer']?>" placeholder="Username">
								</div>
								<div class="inputbox">
									<label for="">Login</label>
									<input type="text" class="form-control" name="edit_login" value="<?php echo $row['login']?>" placeholder="Username">
								</div>
								<div class="inputbox">
									<label for="">Parol</label>
									<input type="text" class="form-control" name="edit_parol" value="<?php echo $row['parol']?>" placeholder="Password">
								</div>
								<div class="clr"></div>
								<br>
								<a href="admin.php" class="btn btn-danger">Cancel</a>
								<button type="submit" name="updatebtn" class="btn btn-primary">Saqlash</button>
                                
                                <input type="hidden" name="delete_id3" value="<?php echo $row['ID'];?>">
                                <button type="submit" name="delete_btn3" class="btn btn-outline-danger">
                                    <i class="fa fa-trash-o" aria-hidden="true"></i>
                                    <span> Delete</span>
                                </button>	
							</form>

							<?php
						}						
					}
				?>
                </fieldset>  
            </div>
        </div>
    </div>


    <script>
        $(document).ready(function(){
            $("#Btn1").click(function(){
                $("#addAdminpage").modal();
            });
        });
    </script>

<script>
    function toggleMenu() {
        let toggle = document.querySelector('.toogle');
        let navigation = document.querySelector('.navigation');
        let main = document.querySelector('.main');
        let topbar = document.querySelector('.topbar');
        toggle.classList.toggle('active');
        navigation.classList.toggle('navigationactive');
        main.classList.toggle('activemain');
        topbar.classList.toggle('topbaractive');
    }

    function Info() {
        let info = document.querySelector('.infoadmin');
        info.classList.toggle('activeInfo');
    }
</script>

<div class="infoadmin">
    <a href="#" class="dropdown-item">
        <i class="fa fa-user mr-2"></i>
        Profile
    </a>
    <div class="dropdown-divider"></div>
    <a href="php/logout.php" class="dropdown-item">
        <i class="fa fa-sign-out mr-2"></i>
        Logout
    </a>
</div>

</body>
</html>
<?php
}
else
{
    header("location:login.php");
}