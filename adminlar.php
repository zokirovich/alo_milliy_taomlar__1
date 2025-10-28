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

<?php
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    if (isset($_POST['addAdmin']))
    {
        $Admin_ismi=$_POST['Admin_ismi'];
        $Admin_familiyasi=$_POST['Admin_familiyasi'];
        $tel_nomer=$_POST['tel_nomer'];
        $login=$_POST['login'];
        $parol=$_POST['parol'];
        $type=$_POST['type'];
        $sql="INSERT INTO adminlar(Admin_ismi,Admin_familiyasi,Tel_nomer,login,parol,type)
        VALUES('$Admin_ismi','$Admin_familiyasi','$tel_nomer','$login','$parol','$type')";
        if ($conn->query($sql) === TRUE) {
            echo '<h4 class="informatsiya"> Muvaffaqiyatli qo`shildi </h4>';
        } 
        else{
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
    $conn->close();
?>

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
                    <a href="adminlar.php"  class="faol">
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
                <div class="page-name"><h2>Adminlar</h2></div>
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
                <div class="admin-page">
                    <?php if($_SESSION['type']==1):?>
                    <div class="Addbutton">
                        <div class="add_btn">
                            <button type="button" id="Btn1"><i class="fa fa-plus" aria-hidden="true" style="padding-right:5px;"></i>Admin qo'shish</button>
                        </div>
                        <div class="search">
                            <input type="text" id="myInput" class="form-control" placeholder="Qidirish">
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php
                        $conn=mysqli_connect('localhost','root','','alo_base');
                        $query="SELECT * FROM adminlar";
                        $query_run=mysqli_query($conn, $query);
                    ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Ism</th>
                                <th>Familiya</th>
                                <th>Telefon nomer</th>
                                <th>Login</th>
                                <th>Parol</th>
                                <th>Roli</th>
                                <th colspan="2">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($query_run)>0) 
                            {
                                while ($row = mysqli_fetch_assoc($query_run)) 
                                {
                                    ?>
                                    <tr>
                                        <td><?php echo $row['Admin_ismi'];?></td>
                                        <td><?php echo $row['Admin_familiyasi'];?></td>
                                        <td><?php echo $row['Tel_nomer'];?></td>
                                        <?php if($_SESSION['type']==1):?>
                                            <td><?php echo $row['login'];?></td>
                                            <td><?php echo $row['parol'];?></td>
                                            <td>
                                                <?php if($row['type']==1):?>
                                                    Super admin
                                                <?php else:?>
                                                    Admin
                                                <?php endif;?>
                                            </td>
                                            <td>
                                                <form action="php/edit.php" method="post">
                                                    <input type="hidden" name="edit_id" value="<?php echo $row['ID'];?>">
                                                    <button type="submit" name="edit_btn" class="btn btn-outline-primary">
                                                        <i class="fa fa-pencil" aria-hidden="true"></i>
                                                    </button>	
                                                </form>
                                            </td>
                                            <td>
                                                <form action="php/delete.php" method="post">
                                                    <input type="hidden" name="delete_id" value="<?php echo $row['ID'];?>">
                                                    <button type="submit" name="delete_btn" class="btn btn-outline-danger">
                                                        <i class="fa fa-trash-o" aria-hidden="true"></i>
                                                    </button>	
                                                </form>
                                            </td>
                                        <?php else:?>
                                            <td colspan="4" style="color: red;">Siz super admin emassiz</td>	
                                        <?php endif; ?>
                                    </tr>

                                    <?php
                                }
                            }
                            else{echo '<h4 style="color: red; padding-top: 15px;"> Hech nima topilmadi </h4>';}
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


<div class="modal fade" id="addAdminpage">
    <div class="modal-dialog">
        <div class="modal-content" style="padding: 10px;">
            <div class="modal-header">
                <h2><font color="blue"> <b> Admin qo'shish </b> </font></h2>
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='fa fa-times x-size'></i></button>
            </div>
            <form method="post" enctype="multipart/form-data">
                <div class="container1">                    
                    <fieldset>
                        <div class="inputbox">
                            <input type="text" class="form-control" name="Admin_ismi" id="Admin_ismi" placeholder="Ism">
                        </div>
                        <div class="inputbox">
                            <input type="text" class="form-control" name="Admin_familiyasi" id="Admin_familiyasi" placeholder="Familiya">
                        </div>
                        <div class="inputbox">
                            <input type="text" class="form-control" name="tel_nomer" id="login" placeholder="Telefon nomer">
                        </div>
                        <div class="inputbox">
                            <input type="text" class="form-control" name="login" id="login" placeholder="Username">
                        </div>
                        <div class="inputbox">
                            <input type="text" class="form-control" name="parol" id="parol" placeholder="Password">
                        </div>
                        <div class="input-group">
                            <select class="form-control" name="type">
                                <option value="1">Super Admin</option>  
                                <option value="2">Admin</option>
                            </select>
                        </div> 
                        <div class="clr"></div>
                        <br>
                        <input type="submit" class="btn add-btn" value="Qo'shish" name="addAdmin">
                    </fieldset>                    
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    $(document).ready(function(){
        $("#Btn1").click(function(){
            $("#addAdminpage").modal();
        });
    });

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


<form action="profile.php" method="post">
    <div class="infoadmin">
        <input type="hidden" name="User-ID" value="<?php echo $_SESSION['USERID']?>">
        <button class="dropdown-item" name="Profile"> 
            <i class="fa fa-user mr-2"></i>
            Profile 
        </button>
        <div class="dropdown-divider"></div>
        <a href="php/logout.php" class="dropdown-item">
            <i class="fa fa-sign-out mr-2"></i>
            Logout
        </a>
    </div>
</form>


</body>
</html>
<?php
}
else
{
    header("location:login.php");
}