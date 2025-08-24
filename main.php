<html lang="en">

<head>

  <title> Social mate login and signup</title>

  <meta charset="utf-8">

  <meta name="viewport" content="width=device-width, initial-scale=1">

  
	<link rel="stylesheet" type="text/css" href="./style/css/bootstrap.css">
	<script src="./style/js/jquery.js.js"></script>
	<script src="./style/js/bootstrap.js"></script>
</head>

<style>

  body{

    overflow-x: hidden;

  }

  #centered1{

    position: absolute;

    font-size: 10vw;

    top:20%;

    left: 31%;

    transform: translate(-50%, 50%);

  }

  #centered2{

    position: absolute;

    font-size: 10vw;

    top:40%;

    left: 29%;

    transform: translate(-50%, 50%);

  }

  #centered3{

    position: absolute;

    font-size: 10vw;

    top:60%;

    left: 28%;

    transform: translate(-50%, 50%);

  }

  #signup

  {

    width: 60%;

    border-radius: 30px;

  }

  #login

  {

    width: 60%;

    background-color: #fff;

    border: 1px solid #1da1f2;

    color: #1da1f2;

    border-radius: 30px;

  }

  #login:hover{

    width: 60%;

    background-color: #fff;

    border: 2px solid #1da1f2;

    color: #1da1f2;

    border-radius: 30px;

  }

  .well{

   background-image: radial-gradient(#da0303,#893062,#f2ba06);

  }

  .gallery-cell {

  width: 100%;

}





}

</style>

<body>

  <div class="row">

    <div class="col-sm-12">

      <div class="well ">

        <center>

           <img src="images/header_logo1.png" class="img-rounded" style="padding-left: 5px;margin-top:-60px" title="Social mate" width="420px" height="160px">



        </center>

        

      </div>

      

 





  <div id="myCarousel" class="carousel slide" data-ride="carousel">

    <!-- Indicators -->

    <ol class="carousel-indicators">

      <li data-target="#myCarousel" data-slide-to="0" class="active"></li>

      <li data-target="#myCarousel" data-slide-to="1"></li>

      <li data-target="#myCarousel" data-slide-to="2"></li>

    </ol>



    <!-- Wrapper for slides -->

    <div class="carousel-inner">



      <div class="item active">

        <img src="images/header.jpg" alt="Los Angeles"  style="width:100%;height: 40%">

        <div class="carousel-caption">

          <h3 style="color: #05dc05;font-weight: 800;">SocialMate</h3>

           <h4 style="color: red;font-weight: 650;">Welcome to Tech era!</h4>

        </div>

      </div>



      <div class="item">

        <img src="images/img_b1.jpg" alt="Chicago" style="width:100%; height: 40%" >

        <div class="carousel-caption">

          <h3 style="color: orange;font-weight: 800;">Explore the World..</h3>

          <h4 style="color: red;font-weight: 650;">keep in touch with Your Friends and family ..!</h4>

        </div>

      </div>

    

      <div class="item">

        <img src="images/img15.png" alt="New York" style="width:100%;height: 40%">

        <div class="carousel-caption">

          <h3>Join Socialmate Now..</h3>

          <p>Hurry up..!</p>

        </div>

      </div>

  

    </div>



    <!-- Left and right controls -->

    <a class="left carousel-control" href="#myCarousel" data-slide="prev">

      <span class="glyphicon glyphicon-chevron-left"></span>

      <span class="sr-only">Previous</span>

    </a>

    <a class="right carousel-control" href="#myCarousel" data-slide="next">

      <span class="glyphicon glyphicon-chevron-right"></span>

      <span class="sr-only">Next</span>

    </a>

  </div>





<div class="row">

    <div class="col-sm-6" style="left: 5%;"> 

      <h4><strong>Join Social mate Today.</strong></h4>

      <form method="post" action="">

        <button id="signup" class="btn btn-info btn-lg" name="signup">Sign up</button><br><br>

        <?php

          if(isset($_POST['signup']))

          {

            echo " <script>window.open('signup.php','_self')</script>";

          }

        ?>

        <button id="login" class="btn btn-info btn-lg" name="signin">Login</button><br><br>

        <?php

          if(isset($_POST['signin']))

          {

            echo " <script>window.open('signin.php','_self')</script>";

          }

        ?>

      </form>

    </div>

    <img src="images/header_logo1.png" class="img-rounded" style="padding-left: 5px;margin-top: -120px" title="Social mate" width="420px" height="320px">



  </div>



   </div>

  </div>

