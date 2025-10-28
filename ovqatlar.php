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
    if(isset($_POST['addFood'])){
        $file = $_FILES['image']['name'];
        $ovqat_nomi=$_POST['ovqat_nomi'];
        $ovqat_narxi=$_POST['ovqat_narxi'];
        $turi=$_POST['turi'];

        $query = "INSERT INTO ovqatlar(rasm,ovqat_nomi,ovqat_narxi,turi) 
        VALUES('$file','$ovqat_nomi','$ovqat_narxi','$turi')";

        $res = mysqli_query($conn,$query);
        if($res) {
            move_uploaded_file($_FILES['image']['tmp_name'],"$file");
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
                    <a href="ovqatlar.php" class="faol">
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
                <div class="page-name"><h2>Ovqatlar</h2></div>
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
                    <div class="Addbutton">
                            <div class="add_btn">
                                <button type="button" id="Btn2"><i class="fa fa-plus" aria-hidden="true" style="padding-right:5px;"></i> Ovqat qo'shish</button>
                            </div>
                            <div class="search">
                                <input type="text" id="myInput" class="form-control" placeholder="Qidirish">
                            </div>
                    </div>
                    <?php
                        $query="SELECT * FROM ovqatlar";
                        $query_run=mysqli_query($conn, $query);
                    ?>
                    <table class="ovqat-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Nomi</th>
                                <th>Narxi</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody id="myTable">
                            <?php
                            if (mysqli_num_rows($query_run)>0) 
                            {
                                while ($row = mysqli_fetch_assoc($query_run)) 
                                {
                                    ?>
                                    <tr>
                                        <td><img src="<?php echo $row['rasm'];?>" alt=""></td>
                                        <td><?php echo $row['ovqat_nomi'];?></td>
                                        <td><?php echo $row['ovqat_narxi'];?></td>
                                        <td>
                                            <form action="php/editfood.php" method="post">
                                                <input type="hidden" name="edit_food_id" value="<?php echo $row['ID'];?>">
                                                <button type="submit" name="edit_food_btn" class="btn btn-outline-info">
                                                    <i class="fa fa-pencil" aria-hidden="true"></i>
                                                    <span> Edit</span>
                                                </button>	
                                            </form>
                                        </td>
                                        <td>
                                            <form action="php/delete.php" method="post">
                                                <input type="hidden" name="delete_id2" value="<?php echo $row['ID'];?>">
                                                <button type="submit" name="delete_btn2" class="btn btn-outline-danger">
                                                    <i class="fa fa-trash-o" aria-hidden="true" style="padding-right: 3px;"></i>
                                                    <span> Delete</span>
                                                </button>	
                                            </form>
                                        </td>			
                                    </tr>

                                    <?php
                                }
                            }
                            else
                            {
                                echo "Hech nima topilmadi";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>



    <div class="modal fade" id="addFoodpage">
        <div class="modal-dialog">
            <div class="modal-content" style="padding: 10px;">
                <div class="modal-header">
                    <h2><font color="blue"> <b> Ovqat qo'shish </b> </font></h2>
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='fa fa-times x-size'></i></button>
                </div>
                <form method="post" enctype="multipart/form-data">
                    <div class="container1">
                        <fieldset>
                            <div class="inputbox">
                                <input type="file" name="image" id="image">
                            </div>
                            <div class="inputbox">
                                <input type="text" class="form-control" name="ovqat_nomi" id="ovqat_nomi" placeholder="Nomi">
                            </div>
                            <div class="inputbox">
                                <input type="text" class="form-control" name="ovqat_narxi" id="ovqat_narxi" placeholder="Narxi">
                            </div>
                            <div class="inputbox">
                                <select class="form-control" name="turi" id="mahalla">
                                  <option value="Turi">Turi</option>  
                                  <option value="baliq">Baliq taomlari</option>
                                  <option value="xorazm">Xorazm taomlari</option>
                                  <option value="kabob">Kabob</option>
                                  <option value="salatlar">Salat</option>
                                </select>
                            </div>  
                            <div class="clr"></div>
                            <br>
                            <input type="submit" class="btn add-btn" value="Qo'shish" name="addFood">
                        </fieldset>                    
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        
    </script>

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
        $("#Btn2").click(function(){
            $("#addFoodpage").modal();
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