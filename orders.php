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
                    <a href="orders.php" class="faol">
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
                <div class="page-name"><h2>Buyurtmalar</h2></div>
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
                    <div class="search1" style="margin-right: 15px;">
                        <input type="text" id="myInput" class="form-control" placeholder="Qidirish">
                    </div>
                <table class="admin-table">
                    <?php
                        $query="SELECT * FROM orders ORDER BY `orders`.`date_time` DESC";
                        $query_run=mysqli_query($conn, $query);
                    ?>
                    <thead>
                        <tr>
                            <th>№</th>
                            <th>Ism</th>
                            <th>Familiya</th>
                            <th>Telefon nomer</th>
                            <th>Vaqt</th>
                            <th>Holati</th>
                            <th colspan="2">Action</th>
                        </tr>
                    </thead>
                    <tbody id="myTable">
                    <?php
                    if (mysqli_num_rows($query_run)>0) 
                    {
                        $count=0;
                        while ($row = mysqli_fetch_assoc($query_run)) 
                        {
                            if($row['status']==0 or $row['status']==1 or $row['status']==2)
                            {
                                $count=$count+1;
                                $orderId = $row['ID'];
                                ?>
                                <tr>
                                    <td><?php echo $count;?></td>
                                    <td><?php echo $row['ism'];?></td>
                                    <td><?php echo $row['familiya'];?></td>
                                    <td><?php echo $row['tel_nomer'];?></td>
                                    <td><?php echo $row['date_time'];?></td>
                                    <?php if($row['status'] == 0): ?>
                                    <td style="color: red;"><b>Tasdiqlanmagan</b></td>
                                    <?php elseif($row['status'] == 1): ?>
                                    <td style="color: green;"><b>Tasdiqlangan</b></td>
                                    <?php else: ?>
                                    <td style="color: red;"><b>Bekor qilingan</b></td>
                                    <?php endif; ?>
                                    <td>
                                        <a href="#" data-toggle="modal" data-target="#orderItem<?php echo $orderId?>" class="btn btn-outline-info">
                                            <i class="fa fa-eye" id="view_order" aria-hidden="true"></i>
                                        </a>
                                    </td>
                                    <td>
                                        <form action="php/code.php" method="post">
                                            <input type="hidden" name="check_id" value="<?php echo $orderId?>">
                                            <button type="submit" class="btn btn-outline-success" name="check">
                                                <i class="fa fa-check" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php
                            }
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
<?php 
    include 'php/view_order.php';
?>

<script>
    $(document).ready(function(){
        $("#view_order").click(function(){
            $("#viewOrder").modal();
        });
    });
    $(document).ready(function(){
        $("#myInput").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#myTable tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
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