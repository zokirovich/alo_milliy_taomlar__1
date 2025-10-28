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
        $sql="INSERT INTO adminlar(Admin_ismi,Admin_familiyasi,Tel_nomer,login,parol)
        VALUES('$Admin_ismi','$Admin_familiyasi','$tel_nomer','$login','$parol')";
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
                    <a href="adminlar.php">
                        <span class="icon"><i class="fa fa-user-o" aria-hidden="true"></i></span>
                        <span class="title">Adminlar</span>
                    </a>
                </li>
                
                <li>
                    <a href="users.php" class="faol">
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
                <div class="page-name"><h2>Foydalanuvchilar</h2></div>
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
                <div class="users-page">
                    <div class="Addbutton">
                        <div class="add_btn">
                            <button type="button" id="Btn1"><i class="fa fa-plus" aria-hidden="true" style="padding-right:5px;"></i>Add user</button>
                        </div>
                        <div class="search">
                            <input type="text" id="myInput" class="form-control" placeholder="Qidirish">
                        </div>
                    </div>
                    <?php
                        $conn=mysqli_connect('localhost','root','','alo_base');
                        $query="SELECT * FROM users";
                        $query_run=mysqli_query($conn, $query);
                    ?>
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>№</th>
                                <th>Ism</th>
                                <th>Familiya</th>
                                <th>Telefon nomer</th>
                                <th>Mahalla</th>
                                <th>Manzil</th>
                                <th>Parol</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody id="myTable">
                            <?php
                            if (mysqli_num_rows($query_run)>0) 
                            {
                                $count=0;
                                while ($row = mysqli_fetch_assoc($query_run)) 
                                {
                                    $count=$count+1;
                                    ?>
                                    <tr>
                                        <td><?php echo $count;?></td>
                                        <td><?php echo $row['user_ism'];?></td>
                                        <td><?php echo $row['user_familiya'];?></td>
                                        <td><?php echo $row['user_tel_nomer'];?></td>
                                        <td><?php echo $row['user_mahalla'];?></td>
                                        <td><?php echo $row['user_manzil'];?></td>
                                        <td><?php echo $row['user_parol'];?></td>
                                        <td>
                                            <form action="php/edit_users.php" method="post">
                                                <input type="hidden" name="edit_user_id" value="<?php echo $row['ID'];?>">
                                                <button type="submit" name="edit_user_btn" class="btn btn-outline-primary">
                                                    <i class="fa fa-pencil" aria-hidden="true"></i>
                                                    <span>  </span>
                                                </button>	
                                            </form>
                                        </td>
                                        <td>
                                            <form action="php/delete.php" method="post">
                                                <input type="hidden" name="delete_user_id" value="<?php echo $row['ID'];?>">
                                                <button type="submit" name="delete_user_btn" class="btn btn-outline-danger">
                                                    <i class="fa fa-trash-o" aria-hidden="true"></i>
                                                    <span> </span>
                                                </button>	
                                            </form>
                                        </td>			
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
                <h2><font color="blue"> <b> Add user </b> </font></h2>
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='fa fa-times x-size'></i></button>            </div>
            <form method="post" enctype="multipart/form-data">
                <div class="container-order">                    
                    <fieldset>
                        <div class="box-order">
                            <div class="input-group">
                                <input type="text" class="form-control" name="user_ism" placeholder="Ism">
                            </div>
                        </div>

                        <div class="box-order">
                            <div class="input-group">
                                <input type="text" class="form-control" name="user_familiya" placeholder="Familiya">
                            </div>
                        </div>

                        <div class="box-order">
                            <div class="input-group">
                                <input type="text" class="form-control" name="user_parol" placeholder="Parol">
                            </div>
                        </div>

                        <div class="box-order">
                            <div class="input-group">
                                <input type="text" class="form-control" name="user_tel" placeholder="Telefon nomer">
                            </div>
                        </div>

                        <div class="box-order">
                            <div class="input-group">
                                <select class="form-control" name="user_mahalla">
                                  <option value="Mahalla">Mahalla</option>  
                                  <option value="Muqaddas">Muqaddas</option>
                                  <option value="Yangilanish">Yangilanish</option>
                                  <option value="Parloq">Parloq</option>
                                  <option value="Yangi yer">Yangi yer</option>
                                </select>
                            </div>    
                        </div>

                        <div class="box-order">
                            <div class="input-group">
                                <input type="text" class="form-control" name="user_manzil" placeholder="Uy manzili">
                            </div>
                        </div>
                        <div class="clr"></div>
                        <div style="padding: 15px 5px 2px 2px;">
                            <input type="submit" class="btn order-btn" value="Qo`shish" name="addUser">
                        </div>
                    </fieldset>                    
                </div>
            </form>
              <hr>
            <h1 class="eslatma">
                <font>Eslatma!</font> Iltimos hamma malumotni to'liq va bexato kiriting.
            </h1>
        </div>
    </div>
</div>


<script>
    $(document).ready(function(){
        $("#myInput").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#myTable tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
    });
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