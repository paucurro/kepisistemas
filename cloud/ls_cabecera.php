<!-- Header -->
<header id="header" class="clearfix"> 
  <!-- Logo --> 
  <a href="index.php" class="logo shadowed"> <img src="img/LogoKepiBco.png" class="img-responsive" height="80" style="max-height:80px;" alt=""/> </a> 
  
  <!-- <div class="dropdown profile-menu shadowed">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                         <img src="img/profile-pics/profile-pic.png" alt="" class="profile-pic">
                    </a>
                    <ul class="dropdown-menu pull-right text-right">
                         <li><a href="">Update Profile</a></li>
                         <li><a href="">Notifications & Updates</a></li>
                         <li><a href="">Settings</a></li>
                         <li class="divider"></li>
                         <li><a href="">Sign-Out</a></li>
                    </ul>
               </div> -->
  
  <div class="nav nav-pills pull-right shadowed margin_right" id="top-menu">

      <div class="btn-group">
        <button type="button" class="btn btn-dark dropdown-toggle" data-toggle="dropdown">
            Opciones de Usuario <span class="caret"></span>
        </button>
        <ul class="dropdown-menu" role="menu">
          <li><a href="">Ajustes</a></li>
          <li><a href="">Seguridad</a></li>
          <li class="divider"></li>
          <li><a href="logout.php">Salir / Logout</a></li>
        </ul>
      </div>
      
      <div class="btn-group">
      </div>
 </div>
  
  <!-- <form class="form-inline top-search shadowed">
                    <input type="text" class="form-control" placeholder="Search for anything...">
                    <button type="submit"><i class="icon-search"></i></button>
               </form> -->
  
  <div class="updates shadowed pull-right">
    <ul class="list-unstyled list-inline">
      <li class="dropdown"> <a href="" data-toggle="dropdown" class="messages ttips" title="Mensajes" data-placement="bottom"> <img src="img/message.png" alt=""> </a>
        <div class="dropdown-menu">
          <div class="updates-header"> <span class="pull-left">Buzon de mensajes <a href="#">(0)</a></span> 
          	<?php /* <span class="pull-right"><a href="">Send new</a></span> */?>
            <div class="clearfix"></div>
          </div>
          <?php /* <div class="listview overflow"> <a class="media" href=""> <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
            <div class="media-body"> David Villa <span class="date">2 Hrs ago</span><br>
              <span class="shortline">Lorem ipsum dolor sit amet, per cu sole...</span> </div>
            </a> <a class="media" href=""> <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
            <div class="media-body"> Jason Statom <span class="date">5 Hrs ago</span><br>
              <span class="shortline" class="shortline">Vandy come to ipsum seen tuooth ya so...</span> </div>
            </a> <a class="media" href=""> <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
            <div class="media-body"> Lilly Jackson <span class="date">9 Hrs ago</span><br>
              <span class="shortline" class="shortline">Far schools wen smoothness prope soom...</span> </div>
            </a> <a class="media" href=""> <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
            <div class="media-body"> Vin Diesal <span class="date">06 Nov</span><br>
              <span class="shortline" class="shortline">Dolor boom with your cool sindims to the...</span> </div>
            </a> <a class="media" href=""> <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
            <div class="media-body"> Jason Statom <span class="date">5 Hrs ago</span><br>
              <span class="shortline" class="shortline">Vandy come to ipsum seen tuooth ya so...</span> </div>
            </a> <a class="media" href=""> <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
            <div class="media-body"> Lilly Jackson <span class="date">9 Hrs ago</span><br>
              <span class="shortline" class="shortline">Far schools wen smoothness prope soom...</span> </div>
            </a> <a class="media" href=""> <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
            <div class="media-body"> Vin Diesal <span class="date">06 Nov</span><br>
              <span class="shortline" class="shortline">Dolor boom with your cool sindims to the...</span> </div>
            </a> </div>
          <div class="updates-footer"> <a href="">See All</a> </div> */?>
        </div>
      </li>
      <?php /* <li class="dropdown"> <a href="" class="notifications ttips" data-toggle="dropdown" title="Notifications" data-placement="bottom"> <img src="img/updates.png" alt=""> </a>
        <div class="dropdown-menu">
          <div class="updates-header"> <span class="pull-left">Notifications</span> <span class="pull-right"><a href="">Settings</a></span>
            <div class="clearfix"></div>
          </div>
          <div class="listview overflow"> <a class="media" href=""> <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
            <div class="media-body"> David Villa <span class="date">2 Hrs ago</span><br>
              <span class="shortline">Lorem ipsum dolor sit amet, per cu sole...</span> </div>
            </a> <a class="media" href=""> <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
            <div class="media-body"> Jason Statom <span class="date">5 Hrs ago</span><br>
              <span class="shortline" class="shortline">Vandy come to ipsum seen tuooth ya so...</span> </div>
            </a> <a class="media" href=""> <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
            <div class="media-body"> Lilly Jackson <span class="date">9 Hrs ago</span><br>
              <span class="shortline" class="shortline">Far schools wen smoothness prope soom...</span> </div>
            </a> <a class="media" href=""> <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
            <div class="media-body"> Vin Diesal <span class="date">06 Nov</span><br>
              <span class="shortline" class="shortline">Dolor boom with your cool sindims to the...</span> </div>
            </a> <a class="media" href=""> <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
            <div class="media-body"> Jason Statom <span class="date">5 Hrs ago</span><br>
              <span class="shortline" class="shortline">Vandy come to ipsum seen tuooth ya so...</span> </div>
            </a> <a class="media" href=""> <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
            <div class="media-body"> Lilly Jackson <span class="date">9 Hrs ago</span><br>
              <span class="shortline" class="shortline">Far schools wen smoothness prope soom...</span> </div>
            </a> <a class="media" href=""> <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
            <div class="media-body"> Vin Diesal <span class="date">06 Nov</span><br>
              <span class="shortline" class="shortline">Dolor boom with your cool sindims to the...</span> </div>
            </a> </div>
          <div class="updates-footer"> <a href="">See All</a> </div>
        </div>
      </li> */?>
    </ul>
  </div>
</header>
