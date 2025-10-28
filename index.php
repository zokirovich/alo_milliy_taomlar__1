<?php
include 'php/connect.php';
?>
<!DOCTYPE html>
<html>
    <head>
        <title>A'lo milliy taomlari</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <!-- text style -->
        <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@500&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Cookie&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,700" rel="stylesheet">
        <!-- icons -->
        <link href='https://unpkg.com/boxicons@2.1.1/css/boxicons.min.css' rel='stylesheet'>
        <!-- animate -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
        <!-- owl corausel -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.css" rel="stylesheet"/>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.js"></script>

        <link rel="stylesheet" href="font-awesome.min.css">
        <link rel="stylesheet" href="css/bootstrap.min.css">
        <link rel="stylesheet" href="css/style2105.css">
        <link rel="stylesheet" href="css/main2.css">
        <link rel="stylesheet" href="css/animate.css">    
        <script src="jquery.min.js"></script>
    </head>

    <body data-spy="scroll" data-offset="300">
   
  
    <!--------------- Cart ----------------->
    <div class="cart">
            <i class='bx bx-x' id="close-cart"></i>
            <h2 class="cart-title">Sizning savatingiz</h2>
            <?php
                $total=0; 
                if(isset($_SESSION['food-menu-box']))
                {
                    foreach($_SESSION['food-menu-box'] as $key=>$value)
                    {
                        $total=$total+$value['Price']*$value['Quantity'];
                        $total2=$value['Price']*$value['Quantity'];
                        echo"
                        <div class='cart-content'>
                            <div class='cart-box'>
                                <img src=$value[Image] class='cart-img'>
                                <div class='detail-box'>
                                    <div class='cart-product-title'>$value[Item_Name]</div>
                                    <div class='cart-price'>$total2 so`m</div>
                                    <form action='php/manage_cart.php' method='POST'>
                                        <input type='number' name='Mod_Quantity' onchange='this.form.submit();' value='$value[Quantity]' min='1' max='10' class='text-center' style='width:50px; height: 20px; font-size: 0.7rem;'>
                                        <input type='hidden' name='Item_Name' value='$value[Item_Name]'>
                                    </form> 
                                </div>
                                <form action='php/manage_cart.php' method='POST'>
                                    <button name='Remove_Item' type='submit' class='btn btn-outline-danger' style='width:40px;'><i class='fa fa-trash-o' aria-hidden='true'></i></button>
                                    <input type='hidden' name='Item_Name' value='$value[Item_Name]'>
                                </form>    
                            </div>
                        </div>
                        ";
                    }
                }    
            ?>
            <div class='total'>
                <div class='total-title'>Umumiy summa: </div>
                <div class='total-price'><?php echo $total?> so`m</div>     
            </div>

            <?php if( !empty($_SESSION['food-menu-box'])):?>
                <button type="button" class="btn-buy" id="Btn">Buyurtma berish</button>
            <?php else:?>
                <center>
                    <br>
                    <h3>Savat bo'sh</h3>
                </center>
            <?php endif;?>
    </div>
    <!---------------- End Cart ------------>

    
    <!-------------------------- Navbar ---------------------------------->
    <div class="site-navbar header site-navbar-target bg-black">
        <div class="container-navbar">
            <nav>
                <div class="nav-bar">
                    <a href="index.php"><img src="images/logo2.png"></a>
                    <input type="checkbox" name="check" id="check">
                    <label for="check">
                        <i class='bx bx-menu' id="menu"></i>
                        <i class='bx bx-x' id="back"></i>
                    </label>

                    <ul class="site-menu main-menu">
                        <li><a href="#menu-section" class="nav-link">Menu</a></li>
                        <li><a href="#gallery-section" class="nav-link">Galereya</a></li>
                        <li><a href="#about-section" class="nav-link">Biz haqimizda</a></li>
                        <li><a href="#manzil-section" class="nav-link">Manzil</a></li>                        
                        <li><a href="#contact-section" class="nav-link">Aloqa</a></li>
                        <?php if(isset($_SESSION['user_id'])): ?>
                        <li>
                            <a href="#" class="nav-link" id="Btn_user_info" name="Profile">
                                <span style="color: red;"><b><?php echo $_SESSION['user_name']?></b></span>
                            </a>
                        </li>
                        <?php else: ?>
                            <li><a href="#" class="nav-link" id="Btn_signin">
                            <i class="fa fa-sign-in" aria-hidden="true"></i>
                            <span>Kirish</span></a>
                        </li>
                        <?php endif; ?>
                    </ul>
                    <div id="cart-btn" class=iconcart>
                        <?php
                            $count=0;
                            if(isset($_SESSION['food-menu-box']))
                            {
                                $count=count($_SESSION['food-menu-box']);
                            }
                        ?>
                        <i class='bx bxs-cart nav-link' id="cart-icon"></i>
                        <span id="cart-count-info"><?php echo $count?></span>
                    </div>
                </div>
            </nav>
        </div>
        <section class="style-bottom"></section>
    </div>
    <!-------------------------- end Navbar ------------------------------>


    <!-------------------------- Banner ---------------------------------->
    <div id="demo" class="carousel slide" data-ride="carousel">
        <ul class="carousel-indicators">
            <li data-target="#demo" data-slide-to="0" class="active"></li>
            <li data-target="#demo" data-slide-to="1"></li>
            <li data-target="#demo" data-slide-to="2"></li>
        </ul>
        
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div id="banner1">
                    <div class="container-banner">
                        <h1 class="animate__animated animate__bounceInLeft text-alo" style="animation-delay: 0.5s;">A'lo</h1>
                        <h2 class="animate__animated animate__flipInY" style="animation-delay: 1.5s;">Milliy taomlari</h2>
                        <p class="animate__animated animate__zoomIn" style="animation-delay: 2s;">Xush kelibsiz</p>
                    </div>
                </div>   
            </div>

            <div class="carousel-item">
                <div id="banner2">
                    <div class="container-banner">
                        <h1 class="animate__animated animate__fadeInLeft  text-alo" style="animation-delay: 0.5s;">A'lo</h1>
                        <h2 class="animate__animated animate__fadeInRightBig" style="animation-delay: 1.5s;">Milliy taomlari</h2>
                        <p class="animate__animated animate__fadeInUpBig" style="animation-delay: 2s;">Haqiqiy ta'mni his qiling</p>
                    </div>
                </div> 
            </div>

            <div class="carousel-item">
                <div id="banner3">
                    <div class="container-banner">
                        <h1 class="animate__animated animate__zoomInDown  text-alo" style="animation-delay: 0.5s;">A'lo</h1>
                        <h2 class="animate__animated animate__zoomInUp" style="animation-delay: 1.5s;">Milliy taomlari</h2>
                        <p class="animate__animated animate__bounceIn" style="animation-delay: 2.5s;">Yanada totli</p>
                    </div>
                </div>   
            </div>
        </div>
        <a class="carousel-control-prev" href="#demo" data-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </a>
        <a class="carousel-control-next" href="#demo" data-slide="next">
            <span class="carousel-control-next-icon"></span>
        </a>
    </div>
    <!------------------------ end Banner -------------------------------->


    <!-------------------------- Menu ------------------------------------>
    <div id="menu-section">
        <div class="site-section">
            <h1 align="center"><span class="text-contact">Menu</span></h1>
            <div class="container-divider" style="margin-bottom: 20px;">
                <img src="images/divider.png">
            </div>
            <div class="menu-area section-gap" id="menu">
                <div class="container">
                    
                    <ul class="filter-wrap filters col-lg-12 no-padding">
                      <li class="active" data-filter="*"><b>All Menu</b></li>
                      <li data-filter=".baliq"><b>Baliq taomlar</b></li>
                      <li data-filter=".xorazm"><b>Xorazmcha taomlar</b></li>
                      <li data-filter=".kabob"><b>Kabob</b></li>
                      <li data-filter=".salatlar"><b>Salatlar</b></li>
                    </ul>
                    <?php
                        $query="SELECT * FROM ovqatlar";
                        $query_run=mysqli_query($conn, $query);
			        ?>
                    
                    <div class="filters-content products">
                        <div class="row grid">

                        <?php
                            if(mysqli_num_rows($query_run)>0)
                            {
                                while ($row = mysqli_fetch_assoc($query_run)) {
                                    ?>
                                    <div class="col-md-6 all <?php echo $row['turi'];?>">
                                        
                                        <div class="product-box">
                                            <form action="php/manage_cart.php" method="POST">
                                                <div class="food-menu-box">
                                                
                                                    <div class="food-menu-img">
                                                        <img src="<?php echo $row['rasm'];?>" alt="" class="img-responsive">
                                                    </div>

                                                    <div class="food-menu-desc">
                                                        <h4 class="product-name"><?php echo $row['ovqat_nomi'];?></h4>
                                                        <p class="price"><b><?php echo $row['ovqat_narxi'];?> so`m</b></p>
                                                        <button type="submit" name="Add_To_Cart"class="btn btn-primary">Savatga qo`shish</button>
                                                        <input type="hidden" name="Image" value="<?php echo $row['rasm'];?>">
                                                        <input type="hidden" name="Item_Name" value="<?php echo $row['ovqat_nomi'];?>">
                                                        <input type="hidden" name="Price" value="<?php echo $row['ovqat_narxi'];?>">
                                                    </div>
                                                </div> 
                                            </form>                 
                                        </div>                                         
                                    </div>
                                    <?php
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-------------------------- end Menu -------------------------------->
    
    <hr>

    <!-------------------------- Gallereya ------------------------------->
    <div id="gallery-section">
        <div class="site-section">
            <h1 align="center"><span class="text-contact">Gallereya</span></h1>  
            <div class="container-divider">
                <img src="images/divider.png">
            </div>
            <br>
            <?php
                $query_rasm="SELECT * FROM settings_rasmlar";
                $query_run_rasm=mysqli_query($conn, $query_rasm);
			?>
            <div class="cont">
                <div class="owl-carousel">
                    <?php
                    if (mysqli_num_rows($query_run_rasm)>0) 
                    {
                        while ($row_rasm = mysqli_fetch_assoc($query_run_rasm)) 
                        {
                            ?>
                            <div class="item">
                                <img src="<?php echo $row_rasm['Rasmlar'];?>" alt="image"/>
                            </div>
                            <?php
                        }
                    }
                    ?>
                    <!-- <div class="item">
                        <img src="images/food/alo1.jpg" alt="image"/>
                    </div>
                    <div class="item">
                        <img src="images/food/alo2.jpg" alt="image"/>
                    </div>
                    <div class="item">
                        <img src="images/food/alo1.jpg" alt="image"/>
                    </div>
                    <div class="item">
                        <img src="images/food/alo2.jpg" alt="image"/>
                    </div>
                    <div class="item">
                        <img src="images/food/alo1.jpg" alt="image"/>
                    </div>
                    <div class="item">
                        <img src="images/food/alo2.jpg" alt="image"/>
                    </div> -->
                </div>                           
            </div>
        </div>
        <div class="clr"></div>
        <section class="ss-style-bottom"></section>
    </div>
    <!-------------------------- end Gallereya --------------------------->


    <!-------------------------- about us -------------------------------->
    <div class="parallax" id="about-section">
        <div class="site-section dark-overley">
            <h1 align="center"><span class="text-contact"><font color="white">Biz haqimizda</font></span></h1>
            <div class="container-divider">
                <img src="images/divider.png">
            </div>
            <div class="about-us">
                <p>
                    Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim. Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor
                </p>
                <p>
                    Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim. Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor
                </p>
            </div>
        </div>
    </div>
    <!-------------------------- end about us----------------------------->
    

    <!-------------------------- Manzil ---------------------------------->
    <div id="manzil-section">
        <section class="ss-style-top"></section>
        <div class="site-section">
            <h1 align="center"><span class="text-contact">Manzil</span></h1>
            <div class="container-divider">
                <img src="images/divider.png">
            </div>
            <br>
            <div class="container-manzil">
                <div class="box-30">
                    <center class="text-contact">
                        <h1>Xorazm viloyati Xonqa tumani <br> Xalqlar Do`stligi ko`chasi 19 uy</h1>
                    </center>
                </div>
                
                <div class="box-30 map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d344.65820561612855!2d60.77409855636614!3d41.47063798931165!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x41dfc3a7896857e5%3A0xc5c5b7110abd59b2!2sA&#39;lo%20Milliy%20Taomlar!5e1!3m2!1suz!2s!4v1643814834723!5m2!1suz!2s" width="100%" height="450" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0" loading="lazy"></iframe>
                </div>
            </div>
            <div class="clr"></div>
        </div>
    </div>
    <!-------------------------- end Manzil ------------------------------>


    <!-------------------------- Contact --------------------------------->
    <div id="contact-section">
        <footer class="site-footer">
          <div class="container-info">
            <div class="footer-logo">
                <img src="images/logo2.png">
            </div>
            <br>
            <?php
                    $query1="SELECT * FROM settings_tel_nomer";
                    $query_run1=mysqli_query($conn, $query1);
			?>
            <div class="footer-info">
                <p>
                    Xorazm viloyati, Xonqa tumani, Xojihon Boltoyev <br> hiyoboni yon tamoni.
                </p>
                <?php
                    if (mysqli_num_rows($query_run1)>0) 
                    {
                        while ($row = mysqli_fetch_assoc($query_run1)) 
                        {
                            ?>
                            <p style="color: red;"><?php echo $row['Telefon_nomer'];?></p>
                            <?php
                        }
                    }
                ?>
            </div>
            <div class="footer-social">
                <ul>
                    <li><a href=""><i class="fa fa-facebook"></i></a></li>
                    <li><a href="http:/t.me//@Xursandbek_Qalandarov"><i class="fa fa-telegram"></i></a></li>
                    <li><a href="https://www.instagram.com/alo_milliy_taomlar"><i class="fa fa-instagram"></i></a></li>                
                </ul>
            </div>
            <hr style="border-color: white;">
          </div>
          <br>
          <div class="footer-info2">
              <h5 style="color: white;"><p class="fa fa-copyright"> 2022 <font style="color: red;">A'lo milliy taomlar</font> Barcha huquqlar himoyalangan.</h5>
          </div>
        </footer>
    </div>
    <!-------------------------- end Contact ----------------------------->

    <!------------------------------------------------------------------------------------------------------------------->

    <!---------------------------- order window ------------------------------>
    <div class="modal fade" id="order">
        <div class="modal-dialog">
            <div class="modal-content" style="padding: 10px;">

                <div class="modal-header">
                    <h2><font color="blue"> <b> Buyurtma berish </b> </font></h2>
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='bx bx-x x-size'></i></button>
                </div>
                <form method="post" enctype="multipart/form-data">
                    <div class="container-order">                    
                        <fieldset>
                            <div class="box-order">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="ism" value="<?php echo $_SESSION['user_name']?>" require>
                                </div>
                            </div>

                            <div class="box-order">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="familiya" value="<?php echo $_SESSION['user_fam']?>" require>
                                </div>
                            </div>

                            <div class="box-order">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="tel" value="<?php echo $_SESSION['user_tel']?>" require>
                                </div>
                            </div>

                            <div class="box-order">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="mahalla" value="<?php echo $_SESSION['user_mah']?>" require>
                                </div>
                            </div>

                            <div class="input-group pdg-l-r">
                                <input type="text" class="form-control" name="manzil" value="<?php echo $_SESSION['user_man']?>" require>
                            </div>

                            <hr>
                            <h5>Yetkazib berish sanasi va vaqtini kiriting:</h5>
                            <div class="box-order">
                                <h5><font color="blue">Sana:</font></h5>
                                <input type="date" class="form-control" name="sana" id="sana" require>
                            </div>
                            <div class="box-order">
                                <h5><font color="blue">Vaqti</font></h5>
                                <div class="box-order2">
                                    <input type="time" class="form-control" name="time1" id="time1" require>
                                </div>
                                <div class="box-order3">
                                    <label>-</label>
                                </div>
                                <div class="box-order2">
                                    <input type="time" class="form-control" name="time2" id="time2" require>                            
                                </div>
                            </div>
                            <div class="clr"></div>
                            <br>
                            <input type="submit" class="btn order-btn" value="Buyurtma berish" name="send">
                        </fieldset>                    
                    </div>
                </form>
                <hr>
                <h1 class="eslatma">
                    <font>Eslatma!</font> Bizda faqat Xonqa tumani bo'yicha yetkazib berish mavjud.
                </h1>
            </div>
        </div>
    </div>
    <div class="modal fade" id="sign_in">
        <div class="modal-dialog">
            <div class="modal-content" style="padding: 10px;">

                <div class="modal-header">
                    <h2><font color="blue"> <b> Kirish </b> </font></h2>
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='bx bx-x x-size'></i></button>
                </div>
                <form action="php/router.php" method="post" enctype="multipart/form-data">
                    <div class="container-order">                    
                        <fieldset>
                        <?php
                            if(isset($_GET['error'])){
                                ?>
                                <p class="error"><?php echo $_GET['error'];?></p>
                                <?php
                            }
                        ?>
                            <div class="input-group pdg-l-r" style="padding-bottom: 10px">
                                <input type="text" class="form-control" name="s_username" placeholder="Foydalanuvchi ismi" required>
                            </div>
                            <div class="input-group pdg-l-r">
                                <input type="text" class="form-control" name="s_parol" placeholder="Parol" required>
                            </div>                        
                            <br>
                            <input type="submit" class="btn order-btn" value="Kirish" name="btn_sign_in">
                        </fieldset>                    
                    </div>
                </form>
                <hr>
                <div class="sign_up">
                    <a href="#" id="Btnsignup"> Ro`yhatdan o`tish </a>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="sign_up">
        <div class="modal-dialog">
            <div class="modal-content" style="padding: 10px;">

                <div class="modal-header">
                    <h2><font color="blue"> <b> Ro`yhatdan o`tish </b> </font></h2>
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='bx bx-x x-size'></i></button>
                </div>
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
                                    <option value="Yangi yer">Paxtakor</option>
                                    <option value="Yangi yer">Madaniy yer</option>
                                    <option value="Yangi yer">Gulg`uncha</option>
                                    <option value="Yangi yer">Ehtirom</option>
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
                                <input type="submit" class="btn order-btn" value="Ro`yhatdan o`tish" name="addUser">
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
    <div class="modal fade" id="user_info">
        <div class="modal-dialog">
            <div class="modal-content" style="padding: 10px;">

                <div class="modal-header">
                    <h2><font color="blue"> <b> Mening profilim </b> </font></h2>
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class='bx bx-x x-size'></i></button>
                </div>
                <?php
                    $user_ID=$_SESSION['user_id'];
                    $query_user="SELECT * FROM users WHERE id=$user_ID";
                    $query_run_user=mysqli_query($conn, $query_user);
                ?>
                    <div class="container-order">                    
                        <fieldset>
                            <?php
                                if (mysqli_num_rows($query_run_user)>0) 
                                {
                                    while ($row_user = mysqli_fetch_assoc($query_run_user)) 
                                    {
                                        ?>
                                        <form action="php/code.php" method="post">
                                            <input type="hidden" name="edit_users_id" value="<?php echo $row_user['ID']?>">
                                            <div class="box-order">
                                                <small>Ism:</small>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" name="edit_users_ism" value="<?php echo $row_user['user_ism']?>">
                                                </div>
                                            </div>

                                            <div class="box-order">
                                                <small>Familiya:</small>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" name="edit_users_familiya" value="<?php echo $row_user['user_familiya']?>">
                                                </div>
                                            </div>

                                            <div class="box-order">
                                                <small>Telefon nomer:</small>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" name="edit_users_tel_nomer" value="<?php echo $row_user['user_tel_nomer']?>">
                                                </div>
                                            </div>

                                            <div class="box-order">
                                                <small>Mahalla:</small>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" name="edit_users_mahalla" value="<?php echo $row_user['user_mahalla']?>">
                                                </div>
                                            </div>

                                            <div class="box-order">
                                                <small>Manzil:</small>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" name="edit_users_manzil" value="<?php echo $row_user['user_manzil']?>">
                                                </div>
                                            </div>

                                            <div class="box-order">
                                                <small>Parol:</small>
                                                <div class="input-group">
                                                    <input type="text" class="form-control" name="edit_users_parol" value="<?php echo $row_user['user_parol']?>">
                                                </div>
                                            </div>

                                            <div class="clr"></div>
                                            <div style="padding: 15px 5px 2px 2px;">
                                                <input type="submit" class="btn order-btn" name="update_users_btn" value="Saqlash">
                                            </div>
                                        </form>
                                        <?php
                                    }
                                }
                            ?>
                        </fieldset>                    
                    </div>
                <hr>
                <div class="sign_up">
                    <a href="php/chiqish.php">
                        <i class="fa fa-sign-in" aria-hidden="true"></i>
                        <span>Profildan chiqish</span> 
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-------------------------- end order window ---------------------------->

    <!--Javascript-->
    <script>
        $("#Btn").click(function(){
			if('<?php echo isset($_SESSION['user_id']) ?>' >= 1){
				$("#order").modal();
			}else{
				$("#sign_in").modal();
			}
		});
        $(document).ready(function(){
            $("#Btn_signin").click(function(){
                $("#sign_in").modal();
            });
        });
        $(document).ready(function(){
            $("#Btnsignup").click(function(){
                $("#sign_up").modal();
            });
        });
        $(document).ready(function(){
            $("#Btn_user_info").click(function(){
                $("#user_info").modal();
            });
        });


        $(document).ready(function(){
            $(window).scroll(function(){
                if($(document).scrollTop()>50){
                    $(".site-navbar").addClass("shrink")
                }
                else
                {
                    $(".site-navbar").removeClass("shrink")
                }  
            });     
        });

        $(document).ready(function() {
        
            $(".owl-carousel").owlCarousel({

                autoPlay: 3000,
                items : 4,
                itemsDesktop : [1199,3],
                itemsDesktopSmall : [979,3],
                center: true,
                nav:false,
                loop:true,
                responsive: {
                    0:{
                        items:1,
                        center: true
                    },
                    600:{
                        items:3,
                        center: true
                    },
                    1000:{
                        items:5,
                        center: true
                    }
                }
            });
        });
        
    </script>
    <!--end Javascript-->

    <script src="js/owl.carousel.min.js"></script>
    <script src="js/jquery.countdown.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/jquery.sticky.js"></script>
    <script src="js/aos.js"></script>
    <script src="js/main.js"></script>

    <script src="js/superfish.min.js"></script> 
    <script src="js/jquery.magnific-popup.min.js"></script>           
    <script src="js/isotope.pkgd.min.js"></script>
    <script src="js/main3.js"></script>
    <script src="js/bootstrap.min.js"></script>
    
    <!-- cart show and hide -->
    <script src="js/app2703.js"></script>


<?php
    $connect=mysqli_connect('localhost','root','','alo_base');

    if (isset($_POST['addUser']))
    {
        $user_ism=$_POST['user_ism'];
        $user_familiya=$_POST['user_familiya'];
        $user_tel_nomer=$_POST['user_tel'];
        $user_parol=$_POST['user_parol'];
        $user_mahalla=$_POST['user_mahalla'];
        $user_manzil=$_POST['user_manzil'];
        $sql="INSERT INTO users(user_ism,user_familiya,user_tel_nomer,user_mahalla,user_manzil,user_parol)
        VALUES('$user_ism','$user_familiya','$user_tel_nomer','$user_mahalla','$user_manzil','$user_parol')";
        if ($conn->query($sql) === TRUE) {
            echo 'Muvaffaqiyatli qo`shildi';
        } 
        else{
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }

    if (isset($_POST['send'])){    
        $ism=$_POST['ism'];
        $familiya=$_POST['familiya'];
        $tel=$_POST['tel'];
        $mahalla=$_POST['mahalla'];
        $manzil=$_POST['manzil'];
        $sana=$_POST['sana'];
        $time1=$_POST['time1'];
        $time2=$_POST['time2'];
        $date=date("Y-m-d H-i-s");
        $moonth=date("Y-m");

        $sql="INSERT INTO orders(ism,familiya,tel_nomer,mahalla,manzil,sana,time1,time2,date_time,moonth)
        VALUES('$ism','$familiya','$tel','$mahalla','$manzil','$sana','$time1','$time2','$date','$moonth')";
        $result = mysqli_query($connect, $sql);
        $orderID=$connect->insert_id;
        if($result){
            if(is_array($_SESSION["food-menu-box"]))
            {
                foreach($_SESSION["food-menu-box"] as $key=>$value)
                {
                    $is_inserted = false;

                    $nomi=$value['Item_Name'];
                    $qtn=$value['Quantity'];
                    $tl=$value['Price'];
                    $sql2="INSERT INTO order_list(user_id,nomi,qtn,total) VALUES('".$orderID."',' ".$nomi." ', ' ".$qtn." ', ' ".$tl." ')";
                    if(mysqli_query($conn,$sql2))
                        $is_inserted = true;
                }
                if($is_inserted)
                {
                    foreach($_SESSION["food-menu-box"] as $key => $value )
                    { 
                        unset($_SESSION["food-menu-box"][$key]);
                        echo "<script>
                            alert('Buyurtmangiz qabul qilindi. Haridingiz uchun rahmat!');
                            window.location.href='index.php';
                            </script>";
                    }
                } 
                else
                {
                    echo '-------';
                }
            }
        }
        else
        {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    }
?>
</body>
</html>