<?php
    include("keselamatan.php");
    include("penjual_menu.php");
?>
<head>
    <link rel="stylesheet" href="ahome.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">


</head>
<body>
	<!-- ------------home start---------------------- -->

    <section class="home" id="home">
        <div class="home-text">
            <center><h1>HI,SELAMAT DATANG</h1></center>
            <!-- <h2>Snapdragon 888<br>7000mah</h2> -->
            <!-- <center><a href="" class="btn">BELI</a></center> -->
            
        </div>

        <div class="about-img">
            <div id="carouselExampleRide" class="carousel slide" data-bs-ride="true">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                        <img src="imej/G01.png" class="d-block w-100" alt="...">
                        </div>
                        <div class="carousel-item">
                        <img src="imej/G02.png" class="d-block w-100" alt="...">
                        </div>
                        <div class="carousel-item">
                        <img src="imej/G03.png" class="d-block w-100" alt="...">
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleRide" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleRide" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
            </div>
        </div>

    </section>

    <?php 
    include("globalback.php");
    ?>

    <!-- ------------about start---------------------- -->
    <section class="menu" id="menu">
        <div class="heading">
            <span>TABLET KELUARAN 2023</span>
            <br>
            <h1><spam>PROMOSI HARI RAYA</spam></h1>
        </div>
        <div class="menu-container">
            <div class="box">
                <div class="box-img">
                    <img src="imej/g01.png" alt="">
                </div>
                <span><h1>INFINIX</h1></span>
                <h3>RAM : 16GB <br>
                    ROM : 512GB <br>
                    CPU : HELIO 25</h3>
                <span>RM240.00</span>
                <box-icon name='cart-alt' ></box-icon>
                <br>

            </div>
            <div class="box">
                <div class="box-img">
                    <img src="imej/tab2.png" alt="">
                </div>
                <span><h1>REALME</h1></span>
                <h3>RAM : 4GB <br> 
                    ROM : 64GB <br>
                    CPU : SNAPDRAGON 256 </h3>
                <span>RM 315.00</span>
                <box-icon name='cart-alt' ></box-icon>
                <br>

            </div>
            <div class="box">
                <div class="box-img">
                <img src="imej/p01.png" alt="">
                </div>
                <span><h1 class="h2">ASUS </h1></span>
                <h3>RAM : 16GB <br>
                    ROM : 128GB <br>
                    CPU : SNAPDRAGON 35</h3>
                <span>RM 257.00</span>
                <box-icon name='cart-alt' ></box-icon>
                <br>

            </div>
            <div class="box">
                <div class="box-img">
                <img src="imej/G03.png" alt="">
                </div>
                <span><h1 class="h2">INFINIX 2.0</h1></span>
                <h3>RAM : 16GB <br> 
                    ROM : 512GB <br> 
                    CPU : HELIO 76</h3>
                <span>RM 350.00</span>
                <box-icon name='cart-alt' ></box-icon>
                <br>

            </div>            
            <div class="box">
                <div class="box-img">
                <img src="imej/G04.png" alt="">
                </div>
                <span><h1 class="h2">REALME PRO</h1></span>
                <h3>RAM : 16GB <br> 
                    ROM : 128GB <br>
                    CPU : SNAPDRAGON 45</h3>
                <span>RM 500</span>
                <box-icon name='cart-alt' ></box-icon>
                <br>

            </div>            
            <div class="box">
                <div class="box-img">
                <img src="imej/G05.png" alt="">
                </div>
                <span><h1 class="h2">ASUS PRIME</h1></span>
                <h3>RAM : 16GB <br>
                    ROM : 64GB <br>
                    CPU : HELIO 32</h3>
                <span>RM 237.00</span>
                <box-icon name='cart-alt' ></box-icon>
                <br>

            </div>
        </div>
    </section>

</body>
</html>
<?php
include("footer_penjual.php");
