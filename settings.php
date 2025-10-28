<?php
include 'php/connect.php';
if($_SESSION['admin_sid']==session_id())
{
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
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

    if (isset($_POST['AddNomer']))
    {
        $nomer=$_POST['Telefon_nomer'];
        $query="INSERT INTO settings_tel_nomer(Telefon_nomer) VALUES('$nomer')";
        $res = mysqli_query($conn,$query);
        if ($res) {
            echo '<h4 class="informatsiya"> Muvaffaqiyatli qo`shildi </h4>';
        } 
        else{
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }

    if(isset($_POST['AddFoto'])){
        $foto1 = $_FILES['foto1']['name'];

        $query = "INSERT INTO settings_rasmlar(Rasmlar) VALUES('$foto1')";

        $res = mysqli_query($conn,$query);
        if($res) {
            move_uploaded_file($_FILES['foto1']['tmp_name'],"$foto1");
            echo '<h4 class="informatsiya"> Muvaffaqiyatli qo`shildi </h4>';
        }
    }

    if(isset($_POST['AddBanner'])){
        $foto2 = $_FILES['foto2']['name'];

        $query = "INSERT INTO settings_bannerlar(Banner_rasm) VALUES('$foto2')";

        $res = mysqli_query($conn,$query);
        if($res) {
            move_uploaded_file($_FILES['foto2']['tmp_name'],"$foto2");
            echo '<h4 class="informatsiya"> Muvaffaqiyatli qo`shildi </h4>';
        }
    }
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
                    <a href="users.php">
                        <span class="icon"><i class="fa fa-users" aria-hidden="true"></i></span>
                        <span class="title">Foydalanuvchilar</span>
                    </a>
                </li>
                <li>
                    <a href="adminlar.php" class="faol">
                        <span class="icon"><i class="fa fa-cog" aria-hidden="true"></i></span>
                        <span class="title">Settings</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="main">
            <div class="topbar">
                <div class="toogle" onclick="toggleMenu();"></div>
                <div class="page-name"><h2>Settings</h2></div>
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
                <div class="aloqa">
                    <h4>Aloqa</h4>
                    <hr>
                    <form method="post" enctype="multipart/form-data">
                        <div class="inputbox">
                            <span>Telefon nomer qo`shish: </span>
                            <input type="text" name="Telefon_nomer" class="input-tel-nomer" placeholder="Telefon nomer">
                            <input type="submit" value="Qo'shish" class="qoshish" name="AddNomer">
                        </div>
                    </form>
                    <?php
                        $query="SELECT * FROM settings_tel_nomer";
                        $query_run=mysqli_query($conn, $query);
			        ?>
                    <table class="aloqa-table">
                        <thead>
                            <tr>
                                <th>Telefon nomer</th>
                                <th>Delete</th>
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
                                            <td><?php echo $row['Telefon_nomer'];?></td>
                                            <td>
                                                <form action="php/delete.php" method="post">
                                                    <input type="hidden" name="setting_delete_id1" value="<?php echo $row['ID'];?>">
                                                    <button type="submit" name="setting_delete_btn1" class="setting-btn_delete">
                                                        <i class="fa fa-trash-o" aria-hidden="true"></i>
                                                        <span>Delete</span>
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

                <div class="rasm">
                    <h4>Rasmlar</h4>
                    <hr>
                    <form method="post" enctype="multipart/form-data">
                        <div class="inputbox">
                            <span>Rasm qo'shish: </span>
                            <input type="file" name="foto1">
                            <input type="submit" value="Qo'shish" class="qoshish" name="AddFoto">
                        </div>
                    </form>
                    <?php
                        // $connection=mysqli_connect('localhost','root','','alo_base');
                        $query="SELECT * FROM settings_rasmlar";
                        $query_run=mysqli_query($conn, $query);
			        ?>
                    <div class="rasmlarBox">
                    <?php
                        if (mysqli_num_rows($query_run)>0) 
                        {
                            while ($row = mysqli_fetch_assoc($query_run)) 
                            {
                                ?>
                                <div class="rasmBox">
                                    <img src="<?php echo $row['Rasmlar'];?>" alt="">
                                    <form action="php/delete.php" method="post">
                                        <input type="hidden" name="setting_delete_id2" value="<?php echo $row['ID'];?>">
                                        <button type="submit" name="setting_delete_btn2">
                                            <i class="fa fa-trash-o" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                                <?php
                            }
                        }
                        else
                        {
                            echo "Hech nima topilmadi";
                        }
                        ?>
                    </div>
                </div>

                <div class="rasm">
                    <h4>Bazani tozalash</h4>
                    <hr>
                    <div class="inputbox">
                        <h5><span style="color: red;">Eslatma!</span> Buyurtma berganlar va yetkazib berilganlar jadvalidan oxirgi 1 oydagi ma'lumotlar o`chiriladi.</h5>
                        <br>
                        <button type="button" class="btn btn-danger" id="clear_btn">Bazasini tozalash</button>
                    </div>
                </div>
                <!-- <div class="rasm">
                    <h4>Banner</h4>
                    <hr>
                    <form method="post" enctype="multipart/form-data">
                        <div class="inputbox">
                            <span>Rasm qo'shish: </span>
                            <input type="file" name="foto2">
                            <input type="submit" value="Qo'shish" class="qoshish" name="AddBanner">
                        </div>
                    </form>
                    <?php
                        // $connection=mysqli_connect('localhost','root','','alo_base');
                        $query="SELECT * FROM settings_bannerlar";
                        $query_run=mysqli_query($conn, $query);
			        ?>
                    <div class="rasmlarBox">
                    <?php
                        if (mysqli_num_rows($query_run)>0) 
                        {
                            while ($row = mysqli_fetch_assoc($query_run)) 
                            {
                                ?>
                                <div class="rasmBox">
                                    <img src="<?php echo $row['Banner_rasm'];?>" alt="">
                                    <form action="php/delete.php" method="post">
                                        <input type="hidden" name="setting_delete_id3" value="<?php echo $row['ID'];?>">
                                        <button type="submit" name="setting_delete_btn3">
                                            <i class="fa fa-trash-o" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                                <?php
                            }
                        }
                        else
                        {
                            echo "Hech nima topilmadi";
                        }
                        ?>
                    </div>
                </div> -->
            </div>
        </div>
    </div>
    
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

<div class="modal fade" id="Clearpage">
    <div class="modal-dialog">
        <div class="modal-content" style="padding: 10px;">
        <br>
            <h5>Siz haqiqatdan ham bazani tozalamoqchimisiz?</h5>
            <br>
            <div style="text-align: right;">
                <form action="php/code.php" method="post">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Yo'q</i></button>
                    <input type="submit" value="Ha" class="btn btn-success" name="clear_base">
                </form>
            </div>
        </div>
    </div>
</div>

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
    $(document).ready(function(){
        $("#clear_btn").click(function(){
            $("#Clearpage").modal();
        });
    });
</script>

<?php
}
else
{
    header("location:login.php");
}