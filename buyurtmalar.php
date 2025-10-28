<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="css/buyurtma12.css">
	<link href='https://unpkg.com/boxicons@2.1.1/css/boxicons.min.css' rel='stylesheet'>
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<title>buyurtmalar</title>
</head>
<body>




<!----------------------------------------------->



<!-- <div class="row">
	<div class="col-lg-2">
	<div class="container-nav">
		<div class="vertical-nav">
			<div class="logo1">
				<img src="images/logo2.png" alt="">
			</div>
			<ul>
				<li>
					<a href="">
						<span class="icon1"><ion-icon class='bx bx-cart-download'></ion-icon></span>
						<span class="title1">Buyurtmalar</span>
					</a>
				</li>
				<li>
					<a href="">
						<span class="icon1"><ion-icon class='bx bx-cart-download'></ion-icon></span>
						<span class="title1">Buyurtmalar</span>
					</a>
				</li>
				<li>
					<a href="">
						<span class="icon1"><ion-icon class='bx bx-cart'></ion-icon></span>
						<span class="title1">Ovqatlar</span>
					</a>
				</li>
				<li>
					<a href="">
						<span class="icon1"><ion-icon class='bx bx-user'></ion-icon></span>
						<span class="title1">Admin</span>
					</a>
				</li>
			</ul>
		</div>
	</div>
	</div>


	<div class="col-lg-10">
		<div class="main">
			<h1>Buyurtmalar</h1>
			<hr>
			<?php
				$connection=mysqli_connect('localhost','root','','buyurtma');
				$query="SELECT * FROM base";
				$query_run=mysqli_query($connection, $query);
			?>
			<table class="content-table">
				<thead>
					<tr>
						<th>ID</th>
						<th>Ism</th>
						<th>Familiya</th>
						<th>Tel_nomer</th>
						<th>Mahalla</th>
						<th>Manzil</th>
						<th>Sana</th>
						<th>Yetkazib berish vaqti</th>
						<th colspan="1">Delete</th>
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
								<td><?php echo $row['ID'];?></td>
								<td><?php echo $row['ism'];?></td>
								<td><?php echo $row['familiya'];?></td>
								<td><?php echo $row['tel_nomer'];?></td>
								<td><?php echo $row['mahalla'];?></td>
								<td><?php echo $row['manzil'];?></td>
								<td><?php echo $row['sana'];?></td>
								<td><?php echo $row['time1'];?> - <?php echo $row['time2'];?></td>
								<td>
									<form method="post">
										<input type="hidden" name="delete_id" value="<?php echo $row['ID'];?>">
										<button type="submit" name="delete_btn" class="btn_delete">Delete</button>	
									</form>
								</td>
							</tr>

							<?php
						}
					}
					else
					{
						echo "No Record found";
					}
					?>
				</tbody>
			</table>
	</div>
	</div>
</div> -->

<!-- <div class="bx-30">
	<div class="container-nav">
		<div class="vertical-nav">
			<div class="logo1">
				<img src="images/logo2.png" alt="">
			</div>
			<ul>
				<li>
					<a href="">
						<span class="icon1"><ion-icon class='bx bx-cart-download'></ion-icon></span>
						<span class="title1">Buyurtmalar</span>
					</a>
				</li>
				<li>
					<a href="">
						<span class="icon1"><ion-icon class='bx bx-cart-download'></ion-icon></span>
						<span class="title1">Buyurtmalar</span>
					</a>
				</li>
				<li>
					<a href="">
						<span class="icon1"><ion-icon class='bx bx-cart'></ion-icon></span>
						<span class="title1">Ovqatlar</span>
					</a>
				</li>
				<li>
					<a href="">
						<span class="icon1"><ion-icon class='bx bx-user'></ion-icon></span>
						<span class="title1">Admin</span>
					</a>
				</li>
			</ul>
		</div>
	</div>
</div>

<div class="bx-70">
	<div class="main">
			<h1>Buyurtmalar</h1>
			<hr>
			<?php
				$connection=mysqli_connect('localhost','root','','buyurtma');
				$query="SELECT * FROM base";
				$query_run=mysqli_query($connection, $query);
			?>
			<table class="content-table">
				<thead>
					<tr>
						<th>ID</th>
						<th>Ism</th>
						<th>Familiya</th>
						<th>Tel_nomer</th>
						<th>Mahalla</th>
						<th>Manzil</th>
						<th>Sana</th>
						<th>Yetkazib berish vaqti</th>
						<th>Miqdori</th>
						<th colspan="1">Delete</th>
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
								<td><?php echo $row['ID'];?></td>
								<td><?php echo $row['ism'];?></td>
								<td><?php echo $row['familiya'];?></td>
								<td><?php echo $row['tel_nomer'];?></td>
								<td><?php echo $row['mahalla'];?></td>
								<td><?php echo $row['manzil'];?></td>
								<td><?php echo $row['sana'];?></td>
								<td><?php echo $row['time1'];?> - <?php echo $row['time2'];?></td>
								<td><?php echo $row['miqdori'];?></td>
								<td>
									<form method="post">
										<input type="hidden" name="delete_id" value="<?php echo $row['ID'];?>">
										<button type="submit" name="delete_btn" class="btn_delete">Delete</button>	
									</form>
								</td>
							</tr>

							<?php
						}
					}
					else
					{
						echo "No Record found";
					}
					?>
				</tbody>
			</table>
	</div>
</div> -->








<!----------------------------------------------->

<h1>Buyurtmalar</h1>
<hr>
<?php
	$connection=mysqli_connect('localhost','root','','buyurtma');
	$query="SELECT * FROM base";
	$query_run=mysqli_query($connection, $query);
?>
<table class="content-table">
	<thead>
		<tr>
			<th>ID</th>
			<th>Ism</th>
			<th>Familiya</th>
			<th>Tel_nomer</th>
			<th>Mahalla</th>
			<th>Manzil</th>
			<th>Sana</th>
			<th>Yetkazib berish vaqti</th>
			<th>Miqdori</th>
			<th colspan="1">Delete</th>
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
					<td><?php echo $row['ID'];?></td>
					<td><?php echo $row['ism'];?></td>
					<td><?php echo $row['familiya'];?></td>
					<td><?php echo $row['tel_nomer'];?></td>
					<td><?php echo $row['mahalla'];?></td>
					<td><?php echo $row['manzil'];?></td>
					<td><?php echo $row['sana'];?></td>
					<td><?php echo $row['time1'];?> - <?php echo $row['time2'];?></td>
					<td><?php echo $row['miqdori'];?></td>
					<td>
						<form method="post">
							<input type="hidden" name="delete_id" value="<?php echo $row['ID'];?>">
							<button type="submit" name="delete_btn" class="btn_delete">Delete</button>	
						</form>
					</td>
				</tr>

				<?php
			}
		}
		else
		{
			echo "No Record found";
		}
		?>
	</tbody>
</table>


<?php
if (isset($_SESSION['success']) && $_SESSION['seccess'] !='') {
	echo '<h2> '.$_SESSION['seccess'].' </h2>';
	unset($_SESSION['success']);
}

if (isset($_SESSION['status']) && $_SESSION['status'] !='') {
	echo '<h2> '.$_SESSION['status'].' </h2>';
	unset($_SESSION['status']);
}
?>


<?php
if (isset($_POST['delete_btn'])) 
{
	$id=$_POST['delete_id'];

	$query = "DELETE FROM base WHERE ID='$id' ";
	$query_run=mysqli_query($connection, $query);

	if ($query_run) 
	{
		$_SESSION['success']= "Your date is DELETED";
		header('Location: buyurtmalar.php');
	}
	else
	{
		$_SESSION['status']= "Your date is NOT DELETED";
		header('Location: buyurtmalar.php');		
	}
}
?>


<div id="menu-section" class="back-color" >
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

                    <div class="filters-content products">
                        <div class="row grid">
                        
                            <div class="col-md-6 all baliq">
                                <div class="product-box">
                                    <div class="food-menu-box">
                                        <div class="food-menu-img">
                                            <img src="images/food/baliq1.jpg" alt="" class="img-responsive img-curve product-img">
                                        </div>

                                        <div class="food-menu-desc">
                                            <h4 class="product-name">Qovurilgan baliq</h4>
                                            <p class="price"><b>20000 so`m</b></p>
                                            <a href="#" class="btn btn-primary add-cart">
                                                Savatga qo'shish
                                            </a>
                                        </div>
                                    </div>                  
                              </div>                                         
                            </div>
                            
                            <div class="col-md-6 all baliq">
                                <div class="product-box">
                                    <div class="food-menu-box">
                                        <div class="food-menu-img">
                                            <img src="images/food/baliq2.jpg" alt="" class="img-responsive img-curve product-img">
                                        </div>

                                        <div class="food-menu-desc">
                                            <h4 class="product-name">Dimlangan baliq</h4>
                                            <p class="price"><b>30000 so`m</b></p>
                                            <a href="#" class="btn btn-primary add-cart">Savatga qo'shish</a>
                                        </div>
                                    </div>                  
                              </div>                                         
                            </div>

                            <div class="col-md-6 all baliq">
                                <div class="product-box">
                                    <div class="food-menu-box">
                                        <div class="food-menu-img">
                                            <img src="images/food/baliq3.jpg" alt="" class="img-responsive img-curve product-img">
                                        </div>

                                        <div class="food-menu-desc">
                                            <h4 class="product-name">Setka baliq</h4>
                                            <p class="price"><b>40000 so`m</b></p>
                                            <a href="#" class="btn btn-primary add-cart">Savatga qo'shish</a>
                                        </div>
                                    </div>                  
                              </div>                                         
                            </div>

                            <!-------------- Xorazm taomlari ---------------->
                            <div class="col-md-6 all xorazm">
                                <div class="product-box">
                                    <div class="food-menu-box">
                                        <div class="food-menu-img">
                                            <img src="images/food/barak1.jpg" alt="" class="img-responsive img-curve product-img">
                                        </div>

                                        <div class="food-menu-desc">
                                            <h4 class="product-name">Tuxum barak</h4>
                                            <p class="price"><b>15000 so`m</b></p>
                                            <a href="#" class="btn btn-primary add-cart">
                                                Savatga qo'shish
                                            </a>
                                        </div>
                                    </div>                  
                              </div>                                         
                            </div>

                            <div class="col-md-6 all xorazm">
                                <div class="product-box">
                                    <div class="food-menu-box">
                                        <div class="food-menu-img">
                                            <img src="images/food/barak2.jpg" alt="" class="img-responsive img-curve product-img">
                                        </div>

                                        <div class="food-menu-desc">
                                            <h4 class="product-name">Ushoq barak</h4>
                                            <p class="price"><b>15000 so`m</b></p>
                                            <a href="#" class="btn btn-primary add-cart">
                                                Savatga qo'shish
                                            </a>
                                        </div>
                                    </div>                  
                              </div>                                         
                            </div>

                            <div class="col-md-6 all xorazm">
                                <div class="product-box">
                                    <div class="food-menu-box">
                                        <div class="food-menu-img">
                                            <img src="images/food/gumma.jpg" alt="" class="img-responsive img-curve product-img">
                                        </div>

                                        <div class="food-menu-desc">
                                            <h4 class="product-name">Gumma</h4>
                                            <p class="price"><b>20000 so`m</b></p>
                                            <a href="#" class="btn btn-primary add-cart">
                                                Savatga qo'shish
                                            </a>
                                        </div>
                                    </div>                  
                              </div>                                         
                            </div>


                            <!-------------- Kaboblar ---------------->
                            <div class="col-md-6 all kabob">
                                <div class="product-box">
                                    <div class="food-menu-box">
                                        <div class="food-menu-img">
                                            <img src="images/food/kabob1.jpg" alt="" class="img-responsive img-curve product-img">
                                        </div>

                                        <div class="food-menu-desc">
                                            <h4 class="product-name">Ijjon shashlik</h4>
                                            <p class="price"><b>8000 so`m</b></p>
                                            <a href="#" class="btn btn-primary add-cart">
                                                Savatga qo'shish
                                            </a>
                                        </div>
                                    </div>                  
                              </div>                                         
                            </div>

                            <div class="col-md-6 all kabob">
                                <div class="product-box">
                                    <div class="food-menu-box">
                                        <div class="food-menu-img">
                                            <img src="images/food/kabob2.jpg" alt="" class="img-responsive img-curve product-img">
                                        </div>

                                        <div class="food-menu-desc">
                                            <h4 class="product-name">Qsochni shashlik</h4>
                                            <p class="price"><b>10000 so`m</b></p>
                                            <a href="#" class="btn btn-primary add-cart">
                                                Savatga qo'shish
                                            </a>
                                        </div>
                                    </div>                  
                              </div>                                         
                            </div>

                            <!------------------Salatlar------------------>
                            <div class="col-md-6 all salatlar">
                                <div class="product-box">
                                    <div class="food-menu-box">
                                        <div class="food-menu-img">
                                            <img src="images/food/salat1.jpg" alt="" class="img-responsive img-curve product-img">
                                        </div>

                                        <div class="food-menu-desc">
                                            <h4 class="product-name">Salat1</h4>
                                            <p class="price"><b>2000 so`m</b></p>
                                            <a href="#" class="btn btn-primary add-cart">
                                                Savatga qo'shish
                                            </a>
                                        </div>
                                    </div>                  
                              </div>                                         
                            </div>

                            <div class="col-md-6 all salatlar">
                                <div class="product-box">
                                    <div class="food-menu-box">
                                        <div class="food-menu-img">
                                            <img src="images/food/salat2.jpg" alt="" class="img-responsive img-curve product-img">
                                        </div>

                                        <div class="food-menu-desc">
                                            <h4 class="product-name">Salat2</h4>
                                            <p class="price"><b>2000 so`m</b></p>
                                            <a href="#" class="btn btn-primary add-cart">
                                                Savatga qo'shish
                                            </a>
                                        </div>
                                    </div>                  
                              </div>                                         
                            </div>

                            <div class="col-md-6 all salatlar">
                                <div class="product-box">
                                    <div class="food-menu-box">
                                        <div class="food-menu-img">
                                            <img src="images/food/salat3.jpg" alt="" class="img-responsive img-curve product-img">
                                        </div>

                                        <div class="food-menu-desc">
                                            <h4 class="product-name">Salat3</h4>
                                            <p class="price"><b>2000 so`m</b></p>
                                            <a href="#" class="btn btn-primary add-cart">
                                                Savatga qo'shish
                                            </a>
                                        </div>
                                    </div>                  
                              </div>                                         
                            </div>

                            <div class="col-md-6 all salatlar">
                                <div class="product-box">
                                    <div class="food-menu-box">
                                        <div class="food-menu-img">
                                            <img src="images/food/salat4.jpg" alt="" class="img-responsive img-curve product-img">
                                        </div>

                                        <div class="food-menu-desc">
                                            <h4 class="product-name">Salat4</h4>
                                            <p class="price"><b>2000 so`m</b></p>
                                            <a href="#" class="btn btn-primary add-cart">Savatga qo'shish</a>
                                        </div>
                                    </div>                  
                              </div>                                         
                            </div>

                            <div class="col-md-6 all salatlar">
                                <div class="product-box">
                                    <div class="food-menu-box">
                                        <div class="food-menu-img">
                                            <img src="images/food/salat5.jpg" alt="" class="img-responsive img-curve product-img">
                                        </div>

                                        <div class="food-menu-desc">
                                            <h4 class="product-name">Salat5</h4>
                                            <p class="price"><b>2000 so`m</b></p>
                                            <a href="#" class="btn btn-primary add-cart">Savatga qo'shish</a>
                                        </div>
                                    </div>                  
                              </div>                                         
                            </div>

                            <div class="col-md-6 all salatlar">
                                <div class="product-box">
                                    <div class="food-menu-box">
                                        <div class="food-menu-img">
                                            <img src="images/food/salat6.jpg" alt="" class="img-responsive img-curve product-img">
                                        </div>

                                        <div class="food-menu-desc">
                                            <h4 class="product-name">Salat6</h4>
                                            <p class="price"><b>2000 so`m</b></p>
                                            <a href="#" class="btn btn-primary add-cart">Savatga qo'shish</a>
                                        </div>
                                    </div>                  
                              </div>                                         
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>