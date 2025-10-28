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
    <link href="https://fonts.googleapis.com/css2?family=Cookie&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/admin.css">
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
                    <a href="admin.php" class="faol">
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
                <div class="page-name"><h2>Asosiy menu</h2></div>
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
                <div class="cards">

                    <!-- card Ushbu oydagi buyurtmalar -->
                    <div class="card-single">
                        <?php
                            $date=date("Y-m");
                            $order1="SELECT * FROM orders WHERE moonth='$date'";
                            $query_run_order1=mysqli_query($conn, $order1);
                            $order1_num=mysqli_num_rows($query_run_order1);
                        ?>
                        <div>
                            <div class="number"><?php echo $order1_num;?></div>
                            <div class="cardname">Ushbu oydagi buyurtmalar</div>
                        </div>
                        <div class="iconBox">
                            <i class="fa fa-cart-arrow-down" aria-hidden="true"></i>
                        </div>
                    </div>

                    <!-- card Jami buyurtma -->
                    <div class="card-single">
                        <?php
                            $order2="SELECT ID FROM orders ORDER BY ID";
                            $query_run_order2=mysqli_query($conn, $order2);
                            $order2_num=mysqli_num_rows($query_run_order2);
                        ?>
                        <div>
                            <div class="number"><?php echo $order2_num;?></div>
                            <div class="cardname">Jami buyurtmalar</div>
                        </div>
                        <div class="iconBox">
                            <i class="fa fa-cart-arrow-down" aria-hidden="true"></i>
                        </div>
                    </div>

                    <!-- card Ovqatlar -->
                    <div class="card-single">
                        <?php
                            $food="SELECT ID FROM ovqatlar ORDER BY ID";
                            $query_run_food=mysqli_query($conn, $food);
                            $food_num=mysqli_num_rows($query_run_food);
                        ?>
                        <div>
                            <div class="number"><?php echo $food_num;?></div>
                            <div class="cardname">Ovqatlar</div>
                        </div>
                        <div class="iconBox">
                            <i class="fa fa-cutlery" aria-hidden="true"></i>
                        </div>
                    </div>

                    <!-- card Ushbu oydagi tushim -->
                    <div class="card-single">
                        <?php
                            $delevr1="SELECT * FROM orders WHERE status=3 and moonth='$date'";
                            $query_run_delevr1=mysqli_query($conn, $delevr1);
                            $summa1=0;
                            if(mysqli_num_rows($query_run_delevr1)>0)
                            {
                                while ($ok1 = mysqli_fetch_assoc($query_run_delevr1)) 
                                {
                                    $idd1=$ok1['ID'];
                                    $tl1="SELECT * FROM order_list WHERE user_id=$idd1";
                                    $query_run_tl1=mysqli_query($conn, $tl1);
                                    if (mysqli_num_rows($query_run_tl1)>0) 
                                    {
                                        while ($tl = mysqli_fetch_assoc($query_run_tl1)) 
                                        {
                                            $summa1+=$tl['qtn']*$tl['total'];
                                        }
                                    }
                                                                                
                                }
                            }
                        ?>
                        <div>
                            <div class="number"><?php echo $summa1?> so`m</div>
                            <div class="cardname">Ushbu oydagi tushum</div>
                        </div>
                        <div class="iconBox">
                            <i class="fa fa-usd" aria-hidden="true"></i>
                        </div>
                    </div>

                    <!-- card Jami tushim -->
                    <div class="card-single">
                        <?php
                            $delevr2="SELECT * FROM orders WHERE status=3";
                            $query_run_delevr2=mysqli_query($conn, $delevr2);
                            $summa2=0;
                            if(mysqli_num_rows($query_run_delevr2)>0)
                            {
                                while ($ok2 = mysqli_fetch_assoc($query_run_delevr2)) 
                                {
                                    $idd2=$ok2['ID'];
                                    $tl2="SELECT * FROM order_list WHERE user_id=$idd2";
                                    $query_run_tl2=mysqli_query($conn, $tl2);
                                    if (mysqli_num_rows($query_run_tl2)>0) 
                                    {
                                        while ($tl2 = mysqli_fetch_assoc($query_run_tl2)) 
                                        {
                                            $summa2+=$tl2['qtn']*$tl2['total'];
                                        }
                                    }
                                                                                
                                }
                            }
                        ?>
                        <div>
                            <div class="number"><?php echo $summa2?> so`m</div>
                            <div class="cardname">Jami tushum</div>
                        </div>
                        <div class="iconBox">
                            <i class="fa fa-usd" aria-hidden="true"></i>
                        </div>
                    </div>

                    <!-- card Admin -->
                    <div class="card-single">
                        <?php
                            $admin="SELECT ID FROM adminlar ORDER BY ID";
                            $query_run_admin=mysqli_query($conn, $admin);
                            $admin_num=mysqli_num_rows($query_run_admin);
                        ?>
                        <div>
                            <div class="number"><?php echo $admin_num;?></div>
                            <div class="cardname">Adminlar</div>
                        </div>
                        <div class="iconBox">
                            <i class="fa fa-user-o" aria-hidden="true"></i>
                        </div>
                    </div>

                    <!-- card Ushbu oydagi YB -->
                    <div class="card-single">
                        <?php
                            $delev1="SELECT * FROM orders WHERE status=3 and moonth='$date'";
                            $query_run_delev1=mysqli_query($conn, $delev1);
                            $delev1_num=mysqli_num_rows($query_run_delev1);
                        ?>
                        <div>
                            <div class="number"><?php echo $delev1_num?></div>
                            <div class="cardname">Ushbu oydagi yetkazib berilganlar</div>
                        </div>
                        <div class="iconBox">
                            <i class="fa fa-cart-plus" aria-hidden="true"></i>
                        </div>
                    </div>

                    <!-- card Jami YB -->
                    <div class="card-single">
                        <?php
                            $delev="SELECT * FROM orders WHERE status=3";
                            $query_run_delev=mysqli_query($conn, $delev);
                            $delev_num=mysqli_num_rows($query_run_delev);
                        ?>
                        <div>
                            <div class="number"><?php echo $delev_num?></div>
                            <div class="cardname">Jami yetkazib berilganlar</div>
                        </div>
                        <div class="iconBox">
                            <i class="fa fa-cart-plus" aria-hidden="true"></i>
                        </div>
                    </div>

                    <!-- card mijoz -->
                    <div class="card-single">
                        <?php
                            $custom="SELECT ID FROM users ORDER BY ID";
                            $query_run_custom=mysqli_query($conn, $custom);
                            $custom_num=mysqli_num_rows($query_run_custom);
                        ?>
                        <div>
                            <div class="number"><?php echo $custom_num;?></div>
                            <div class="cardname">Mijozlar</div>
                        </div>
                        <div class="iconBox">
                            <i class="fa fa-users" aria-hidden="true"></i>
                        </div>
                    </div>
                    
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