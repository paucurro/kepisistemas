<!DOCTYPE html>
<html>
     <head>
         <title>Black Pearl Responsive Admin Template</title>
          <meta name="viewport" content="width=device-width, initial-scale=1.0">
          <meta name="description" content="Black Pearl Responsive Admin Template">
          <meta name="keywords" content="Black Pearl, Admin, Template, Bootstrap">
          <meta charset="UTF-8">
         
          <!-- CSS -->
          <link href="css/bootstrap.min.css" rel="stylesheet" media="screen">
          <link href="css/calendar.min.css" rel="stylesheet">
          <link href="css/icomoon.min.css" rel="stylesheet">
          <link href="css/media-player.min.css" rel="stylesheet">
          <link href="css/file-manager.min.css" rel="stylesheet">
          <link href="css/form.min.css" rel="stylesheet">
          <link href="css/style.min.css" rel="stylesheet">
               
          <!-- The following CSS codes are used to display the template customization in this page. You can remove these codes anytime -->
          <style type="text/css">
               .template-customize {
                    position: fixed;
                    bottom: 0;
                    right: 35px;
                    background: #000;
                    background: rgba(0,0,0,0.9);
                    width: 154px;
                    z-index: 10000;
                    border: 2px solid #B6B6B6;
                    border-bottom: 0;
                    border-radius: 1px;
                    box-shadow: 0 0 10px #000;
                    height: 0;
               }
               
               .template-customize i {
                    font-size: 30px;
                    position: absolute;
                    color: #000;
                    top: -46px;
                    left: 49px;
                    padding: 10px 10px 4px 10px;
                    border-radius: 100% 100% 0 0;
                    background: #fff;
                    background-image: -webkit-gradient(linear,left top,left bottom,color-stop(0, #FFFFFF),color-stop(1, #B6B6B6));
                    background-image: -o-linear-gradient(bottom, #FFFFFF 0%, #B6B6B6 100%);
                    background-image: -moz-linear-gradient(bottom, #FFFFFF 0%, #B6B6B6 100%);
                    background-image: -webkit-linear-gradient(bottom, #FFFFFF 0%, #B6B6B6 100%);
                    background-image: -ms-linear-gradient(bottom, #FFFFFF 0%, #B6B6B6 100%);
                    background-image: linear-gradient(to bottom, #FFFFFF 0%, #B6B6B6 100%);
               }
               
               .template-customize i:hover {
                    cursor: pointer;
                    color: #3748d4;
               }
               
               .template-customize ul {
                    list-style: none;
                    float: left;
                    margin: 10px 0 10px 20px;
                    padding: 0;
               }
               
               .template-customize ul li {
                    width: 45px;
                    height: 30px;
                    overflow: hidden;
                    margin-bottom: 2px;
               }
               
               .template-customize ul li:hover {
                    cursor: pointer;
                    opacity: 0.8;
               }
          </style>
    </head>
    <body>
          <!-- Header -->
          <header id="header" class="clearfix">
               <!-- Logo -->
               <a href="index.php" class="logo shadowed">
               		<img src="img/LogoKepiBco.png" class="img-responsive" height="80" style="max-height:80px;" alt=""/>
               </a>
               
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
               
               <ul class="nav nav-pills pull-right shadowed" id="top-menu">
                    <li><a href="#">Portada</a></li>
                    <li class="dropdown">
                         <a class="dropdown-toggle" data-toggle="dropdown" href="#">Opciones<b class="caret"></b></a>
                         <ul class="dropdown-menu">
                              <li><a href="">Action</a></li>
                              <li><a href="">Another action</a></li>
                              <li><a href="">Something else here</a></li>
                              <li class="divider"></li>
                              <li><a href="">Separated link</a></li>
                         </ul>
                    </li>
                    <li><a href="#">Perfil de usuario</a></li>
               </ul>
               
               <!-- <form class="form-inline top-search shadowed">
                    <input type="text" class="form-control" placeholder="Search for anything...">
                    <button type="submit"><i class="icon-search"></i></button>
               </form> -->
               
               <div class="updates shadowed pull-right">
                    <ul class="list-unstyled list-inline">
                         <li class="dropdown">
                              <a href="" data-toggle="dropdown" class="messages ttips" title="Messages" data-placement="bottom">
                                   <img src="img/message.png" alt="">
                              </a>
                              <div class="dropdown-menu">
                                   <div class="updates-header">
                                        <span class="pull-left">Inbox <a href="#">(45)</a></span>
                                        <span class="pull-right"><a href="">Send new</a></span>
                                        <div class="clearfix"></div>
                                   </div>
                                   <div class="listview overflow">
                                        <a class="media" href="">
                                             <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
                                             <div class="media-body">
                                                 David Villa <span class="date">2 Hrs ago</span><br>
                                                 <span class="shortline">Lorem ipsum dolor sit amet, per cu sole...</span>
                                             </div>
                                        </a>
                                        <a class="media" href="">
                                             <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
                                             <div class="media-body">
                                                 Jason Statom <span class="date">5 Hrs ago</span><br>
                                                 <span class="shortline" class="shortline">Vandy come to ipsum seen tuooth ya so...</span>
                                             </div>
                                        </a>
                                        <a class="media" href="">
                                             <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
                                             <div class="media-body">
                                                 Lilly Jackson <span class="date">9 Hrs ago</span><br>
                                                 <span class="shortline" class="shortline">Far schools wen smoothness prope soom...</span>
                                             </div>
                                        </a>
                                        <a class="media" href="">
                                             <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
                                             <div class="media-body">
                                                 Vin Diesal <span class="date">06 Nov</span><br>
                                                 <span class="shortline" class="shortline">Dolor boom with your cool sindims to the...</span>
                                             </div>
                                        </a>
                                        <a class="media" href="">
                                             <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
                                             <div class="media-body">
                                                 Jason Statom <span class="date">5 Hrs ago</span><br>
                                                 <span class="shortline" class="shortline">Vandy come to ipsum seen tuooth ya so...</span>
                                             </div>
                                        </a>
                                        <a class="media" href="">
                                             <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
                                             <div class="media-body">
                                                 Lilly Jackson <span class="date">9 Hrs ago</span><br>
                                                 <span class="shortline" class="shortline">Far schools wen smoothness prope soom...</span>
                                             </div>
                                        </a>
                                        <a class="media" href="">
                                             <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
                                             <div class="media-body">
                                                 Vin Diesal <span class="date">06 Nov</span><br>
                                                 <span class="shortline" class="shortline">Dolor boom with your cool sindims to the...</span>
                                             </div>
                                        </a>
                                   </div>

                                   <div class="updates-footer">
                                        <a href="">See All</a>
                                   </div>
                              </div>
                         </li>
                         <li class="dropdown">
                              <a href="" class="notifications ttips" data-toggle="dropdown" title="Notifications" data-placement="bottom">
                                   <img src="img/updates.png" alt="">
                              </a>
                              <div class="dropdown-menu">
                                   <div class="updates-header">
                                        <span class="pull-left">Notifications</span>
                                        <span class="pull-right"><a href="">Settings</a></span>
                                        <div class="clearfix"></div>
                                   </div>
                                   
                                   <div class="listview overflow">
                                        <a class="media" href="">
                                             <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
                                             <div class="media-body">
                                                 David Villa <span class="date">2 Hrs ago</span><br>
                                                 <span class="shortline">Lorem ipsum dolor sit amet, per cu sole...</span>
                                             </div>
                                        </a>
                                        <a class="media" href="">
                                             <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
                                             <div class="media-body">
                                                 Jason Statom <span class="date">5 Hrs ago</span><br>
                                                 <span class="shortline" class="shortline">Vandy come to ipsum seen tuooth ya so...</span>
                                             </div>
                                        </a>
                                        <a class="media" href="">
                                             <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
                                             <div class="media-body">
                                                 Lilly Jackson <span class="date">9 Hrs ago</span><br>
                                                 <span class="shortline" class="shortline">Far schools wen smoothness prope soom...</span>
                                             </div>
                                        </a>
                                        <a class="media" href="">
                                             <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
                                             <div class="media-body">
                                                 Vin Diesal <span class="date">06 Nov</span><br>
                                                 <span class="shortline" class="shortline">Dolor boom with your cool sindims to the...</span>
                                             </div>
                                        </a>
                                        <a class="media" href="">
                                             <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
                                             <div class="media-body">
                                                 Jason Statom <span class="date">5 Hrs ago</span><br>
                                                 <span class="shortline" class="shortline">Vandy come to ipsum seen tuooth ya so...</span>
                                             </div>
                                        </a>
                                        <a class="media" href="">
                                             <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
                                             <div class="media-body">
                                                 Lilly Jackson <span class="date">9 Hrs ago</span><br>
                                                 <span class="shortline" class="shortline">Far schools wen smoothness prope soom...</span>
                                             </div>
                                        </a>
                                        <a class="media" href="">
                                             <img class="media-object pull-left" src="img/profile-pics/1.jpg" alt="">
                                             <div class="media-body">
                                                 Vin Diesal <span class="date">06 Nov</span><br>
                                                 <span class="shortline" class="shortline">Dolor boom with your cool sindims to the...</span>
                                             </div>
                                        </a>
                                   </div>

                                   <div class="updates-footer">
                                        <a href="">See All</a>
                                   </div>
                              </div>
                         </li>
                    </ul>
               </div>
               
          </header>
          
          <section id="main" role="main">
               
               <!-- Left Sidebar -->
               <aside id="leftbar" class="pull-left">
                    <div class="sidebar-container">
                         <!-- Main Menu -->
                         <ul class="side-menu shadowed">
                              <li>
                                  <a class="active" href="index.php"><i class="icon-home"></i>Portada</a>
                              </li>
                              <li class="submenu">
                                   <a href=""><i class="icon-cog"></i>Opciones</a>
                                   <ul>
                                       <li><a href="sidebar-widgets.php">Sidebar</a></li>
                                       <li><a href="content-widgets.php">Content</a></li>
                                       <li><a href="shortcut-widgets.php">Shortcuts</a></li>
                                   </ul>
                              </li>
                              <li class="submenu">
                                   <a href=""><i class="icon-table-2"></i>Datos en tabla</a>
                                   <ul>
                                       <li><a href="tables.php">Normal Tables</a></li>
                                       <li><a href="data-table.php">Data Table</a></li>
                                   </ul>
                              </li>
                              <li>
                                  <a href="charts.php"><i class="icon-bars"></i>Graficas</a>
                              </li>
                              <li>
                                  <a href="file-manager.php"><i class="icon-folder"></i>Control PDF</a>
                              </li>
                              <li>
                                  <a href="calendar.php"><i class="icon-calendar"></i>Histórico</a>
                              </li>
                              <li class="submenu">
                                   <a href=""><i class="icon-stack"></i>Exportación</a>
                                   <ul>
                                       <li><a href="list-view.php">List View</a></li>
                                       <li><a href="profile-page.php">Profile Page</a></li>
                                       <li><a href="messages.php">Messages</a></li>
                                       <li><a href="login.php">Login</a></li>
                                       <li><a href="404.php">404 Error</a></li>
                                   </ul>
                              </li>
                         </ul>
                    </div>
                    <span id="leftbar-toggle" class="visible-xs sidebar-toggle">
                         <i class="icon-angle-right"></i>
                    </span>
               </aside>
               
               <!-- Right Sidebar -->
               <aside id="rightbar" class="pull-right">
                    <div class="sidebar-container">
                         <!-- Date + Clock -->
                         <div class="clock shadowed">
                              <div id="date"></div>
                              <div id="time">
                                   <span id="hours"></span>
                                   :
                                   <span id="min"></span>
                                   :
                                   <span id="sec"></span>
                              </div>
                         </div>
                         
                         <!-- Calendar -->
                         <div class="shadowed side-calendar">
                              <div id="sidebar-calendar"></div>
                         </div>
                         
                         <!-- Progress bar -->
                         <div class="shadowed side-progress">
                              <h3 class="title">Niveles algibes y gasoil</h3>
                              <div class="side-border">
                                   Nivel de algibe principal
                                   <div class="progress">
                                        <a href="#" data-toggle="tooltip" title="60%" class="yellow progress-bar ttips" style="width: 70%;">
                                             <span class="sr-only">70% </span>
                                        </a>
                                   </div>
                              </div>
                              <div class="side-border">
                                   Nivel de algibe secundario
                                   <div class="progress">
                                        <a href="#" data-toggle="tooltip" title="43%" class="green ttips progress-bar" style="width: 43%;">
                                             <span class="sr-only">43% </span>
                                        </a>
                                   </div>
                              </div>
                              <div class="side-border">
                                   Nivel deposito GASOIL 1
                                   <div class="progress">
                                        <a href="#" data-toggle="tooltip" title="81%" class="blue ttips progress-bar" style="width: 81%;">
                                             <span class="sr-only">81% </span>
                                        </a>
                                   </div>
                              </div>
                              <div class="side-border">
                                   Nivel deposito GASOIL 2
                                   <div class="progress">
                                        <a href="#" data-toggle="tooltip" title="10%" class="yellow ttips progress-bar" style="width: 10%;">
                                             <span class="sr-only">10% </span>
                                        </a>
                                   </div>
                              </div>
                              <div class="side-border">
                                   Nivel fecales
                                   <div class="progress">
                                        <a href="#" data-toggle="tooltip" title="95%" class="ttips progress-bar red" style="width: 65%;">
                                             <span class="sr-only">65% </span>
                                        </a>
                                   </div>
                              </div>
                         </div>
               
                         <!-- Counts -->
                         <ul class="counts shadowed">
                              <li>
                                  <span class="big-text">23500+</span>
                                  <span class="sub-text">Contador LUZ actual</span>
                              </li>
                              <li>
                                  <span class="big-text">125600+</span>
                                  <span class="sub-text">Contador GAS actual</span>
                              </li>
                              <li>
                                  <span class="big-text">362</span>
                                  <span class="sub-text">Caudal consumo agua</span>
                              </li>
                         </ul>
                         
                    
                    <span id="rightbar-toggle" class="hidden-lg sidebar-toggle">
                         <i class="icon-angle-left"></i>
                    </span>
               </aside>
               
               <!-- Content -->
               <section id="content" class="container">
                    <!-- Shortcuts -->
                    <div class="shortcut-area"><h2>Instalación principal</h2></div>
                    
                    <!-- Main Graph -->
                    <div class="block">
                         <h2>Consumo actual</h2>
                         <div class="config">                        
                              <a href="" data-toggle="tooltip" data-original-title="Refresh" class="ttips">
                                   <i class="icon-loop-2"></i>
                              </a>
                              
                              <a href="" data-toggle="tooltip" data-original-title="Settings" class="ttips">
                                   <i class="icon-wrench"></i>
                              </a>
                         </div>
                         <div class="media">
                              <div class="pull-left sub-graph hidden-xs">
                                   <div class="sub-item">
                                        <div id="site-impressions" class="tiny-charts"></div>
                                        <small class="small">Progesión mensual</small>
                                   </div>
                                   
                                   <div class="sub-item">
                                        <div id="site-bandwith" class="tiny-charts"></div>
                                        <small class="small">Conumo medio</small>
                                   </div>
                                   
                                   <div class="sub-item">
                                        <div id="side-pie2" class="tiny-charts side-pie-tiny"></div>
                                        <div id="side-pie3" class="tiny-charts side-pie-tiny"></div>
                                        <small class="small">Porcentajes comparativos</small>
                                   </div>
                              </div>
                              <div id="areaChart" class="main-graph media-body"></div>
                         </div>
                         
                    </div>
                    
                    <div class="divider"></div>

                    <!-- Column Chart -->
                    <div class="c-block" id="columnChartdemo">
                         <h3 class="block-title">COMPARATIVA CONSUMOS DE GRUPOS</h3>
     
                         <div class="block">
                              <h2>RESUMEN ANUAL</h2>
                              <div id="columnChart"></div>
                         </div>
                    </div>
                    
                    <div class="divider"></div>
                    
                    <!-- Line Chart -->
                    <div class="c-block" id="lineChartdemo">
                         <h3 class="block-title">PROMEDIO TEMPERATURAS EN ZONAS</h3>
     
                         <div class="block">
                              <h2>RESUMEN ANUAL</h2>
                              <div id="lineChart"></div>
                         </div>
                    </div>
                    
                    <div class="divider"></div>
                    
                    
               </section>
          </section>
          
          <footer id="footer">
               <p>Copyright (c) 2012-2015, Kepi Sistemas - Reservados todos los derechos.</p>
          </footer>
          
          <!-- Older IE Message -->
          <!--[if lt IE 9]>
               <div class="ie-block">
                   <h1 class="Ops">Ooops!</h1>
                   <p>You are using an outdated version of Internet Explorer, upgrade to any of the following web browser in order to access the maximum functionality of this website. </p>
                   <ul class="browsers">
                       <li>
                           <a href="https://www.google.com/intl/en/chrome/browser/">
                               <img src="img/browsers/chrome.png" alt="">
                               <div>Google Chrome</div>
                           </a>
                       </li>
                       <li>
                           <a href="http://www.mozilla.org/en-US/firefox/new/">
                               <img src="img/browsers/firefox.png" alt="">
                               <div>Mozilla Firefox</div>
                           </a>
                       </li>
                       <li>
                           <a href="http://www.opera.com/computer/windows">
                               <img src="img/browsers/opera.png" alt="">
                               <div>Opera</div>
                           </a>
                       </li>
                       <li>
                           <a href="http://safari.en.softonic.com/">
                               <img src="img/browsers/safari.png" alt="">
                               <div>Safari</div>
                           </a>
                       </li>
                       <li>
                           <a href="http://windows.microsoft.com/en-us/internet-explorer/downloads/ie-10/worldwide-languages">
                               <img src="img/browsers/ie.png" alt="">
                               <div>Internet Explorer(New)</div>
                           </a>
                       </li>
                   </ul>
                   <p>Upgrade your browser for a Safer and Faster web experience. <br/>Thank you for your patience...</p>
               </div>   
          <![endif]-->
          
          <!-- Template skin customize(you can remove this anytime) -->
          <!-- <div class="template-customize hidden-xs">
               <i class="icon-cogs" id="tc-toggle"></i>
               <ul data-elem="body">
                    <li class="header">Body</li>
                    <li><img src="img/body-bg/cloth.png" alt=""></li>
                    <li><img src="img/body-bg/stripes.png" alt=""></li>
                    <li><img src="img/body-bg/bluetec.png" alt=""></li>
                    <li><img src="img/body-bg/cement.png" alt=""></li>
                    <li><img src="img/body-bg/fabric.png" alt=""></li>
                    <li><img src="img/body-bg/fabric-2.png" alt=""></li>
                    <li><img src="img/body-bg/floor.png" alt=""></li>
                    <li><img src="img/body-bg/leather.png" alt=""></li>
                    <li><img src="img/body-bg/pixel.png" alt=""></li>
                    <li><img src="img/body-bg/tactile.png" alt=""></li>
               </ul>
               <ul data-elem="content">
                    <li class="header">Content</li>
                    <li><img src="img/content-bg/content-bg.jpg" alt=""></li>
                    <li><img src="img/content-bg/lines.png" alt=""></li>
                    <li><img src="img/content-bg/cloth.png" alt=""></li>
                    <li><img src="img/content-bg/grid.png" alt=""></li>
                    <li><img src="img/content-bg/gray-leather.png" alt=""></li>
                    <li><img src="img/content-bg/jean.png" alt=""></li>
                    <li><img src="img/content-bg/light.png" alt=""></li>
                    <li><img src="img/content-bg/subtle.png" alt=""></li>
               </ul>
          </div> -->
          
          <!-- Javascipt -->
          <script src="js/jquery-1.10.2.min.js"></script>
          <script src='js/jquery-ui-1.10.3.min.js'></script>
          <script src="js/chart/highcharts.js"></script>
          <script src="js/chart/modules/exporting.js"></script>
          <script src="js/bootstrap.min.js"></script>
          <script src="js/feeds.js"></script>
          <script src="js/chosen.js"></script>
          <script src="js/shadowbox.js"></script>
          <script src="js/sparkline.min.js"></script>
          <script src="js/masonry.min.js"></script>
          <script src="js/enscroll.min.js"></script>
          <script src='js/calendar.min.js'></script>
          <script src='js/datatables.min.js'></script>
          <script src='js/autosize.min.js'></script>
          <script src='js/select.min.js'></script>
          <script src="js/toggler.min.js"></script>
          <script src="js/datetimepicker.min.js"></script>
          <script src="js/colorpicker.min.js"></script>
          <script src="js/fileupload.min.js"></script>
          <script src="js/media-player.js"></script>
          <script src="js/validation/validate.min.js"></script>
          <script src="js/validation/validationEngine.min.js"></script>
          <script src="js/functions.js"></script>
          
          <script type="text/javascript">
               $(document).ready(function(){
                    $('.template-customize ul li').click(function(){
                         var getElem = $(this).closest('ul').attr('data-elem');
                         var target = (getElem == "body") ? "body, #leftbar, #rightbar" : "#content";
                         
                         var src = $(this).find('img').attr('src');
                         var bg = 'url('+src+')';
                         $(target).css('background', bg)
                    });
                    
                    $('#tc-toggle').click(function(){
                         $('.template-customize').css('height','auto');
                    });
                    
                    $(document).mouseup(function (e) {
                         var container = $(".template-customize");
                         if (container.has(e.target).length === 0) {
                               container.height(0);
                         }
                    });
               });
               
               // Area Chart
               $(function () {
                    $('#areaChart').highcharts({
                         chart: {
                              type: 'area',
                              backgroundColor:'rgba(255, 255, 255, 0.01)',
                              height: 300
                         },
                         title: {
                              text: '',
                         },
                         subtitle: {
                              text: ''
                         },
                         xAxis: {
                              labels: {
                                   
                              }
                         },
                         yAxis: {
                              title: {
                                   text: ''
                              },
                              labels: {
                                   formatter: function() {
                                        return this.value / 1000 +'k';
                                   }
                              },
                              gridLineWidth: 1,
                              gridLineColor: '#eaeaea'
                         },
                         tooltip: {
                              pointFormat: '{series.name} produced <b>{point.y:,.0f}</b><br/>warheads in {point.x}'
                         },
                         plotOptions: {
                              area: {
                                   pointStart: 1,
                                   marker: {
                                        enabled: false,
                                        symbol: 'circle',
                                        radius: 2,
                                        states: {
                                             hover: {
                                                  enabled: true
                                             }
                                        }
                                   }
                              }
                         },
                         series: [{
                              name: 'Bing',
                              data: [0, 1060, 1605, 2471, 3322,
                                   4238, 5221, 6129, 7089, 8339, 9399, 10538, 11643, 13092, 14478,
                                   15915, 17385, 19055, 21205, 23044, 25393, 27935, 30062, 32049,
                                   33952, 35804, 37431, 39197, 45000, 43000, 41000, 39000, 37000,
                                   35000, 33000, 31000, 29000, 27000, 25000, 24000, 23000, 22000,
                                   21000, 20000, 19000, 18000, 18000, 17000, 16000, 15000, 14000,
                                   13000, 12000, 11000, 10000, 9000, 7000, 6000, 4000, 2000, 1000, 0]
                         }, {
                              name: 'Bing',
                              data: [null, null , null , null ,null,
                                   5, 25, 50, 120, 150, 200, 426, 660, 869, 1060, 1605, 2471, 3322,
                                   4238, 5221, 6129, 7089, 8339, 9399, 10538, 11643, 13092, 14478,
                                   15915, 17385, 19055, 21205, 23044, 25393, 27935, 30062, 32049,
                                   33952, 35804, 37431, 39197, 45000, 43000, 41000, 39000, 37000,
                                   35000, 33000, 31000, 29000, 27000, 25000, 24000, 23000, 22000,
                                   21000, 20000, 19000, 18000, 18000, 17000, 16000]
                         }],
                         exporting: {
                              enabled: false    
                         },
                         credits: {
                              enabled: false
                         },
                         colors: [
                              '#FFA206', 
                              '#09AD30', 
                         ],
                         legend: {
                              borderRadius: 0,
                              borderColor: '#e3e3e3',
                              enabled: false
                         }
                    });
               });
     
               //Masonry for widgets
               $(window).load(function(){
                    $('.m-container').masonry({
                         itemSelector: '.masonry'
                    });  
               });
            
               // Column Chart 
               $(function () {
                    $('#columnChart').highcharts({
                         chart: {
                              type: 'column',
                              backgroundColor:'rgba(255, 255, 255, 0.01)',
                              height: 300
                         },
                         title: {
                              text: 'COMPARATIVA CONSUMO Kw'
                         },
                         subtitle: {
                              text: ''
                         },
                         xAxis: {
                              categories: [
                                  'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
                              ],

                         },
                         yAxis: {
                              min: 0,
                              max: 200,
                             
                              title: {
                                   text: ''
                              },
                              tickInterval: 40,
                              gridLineWidth: 1,
                              gridLineColor: '#eaeaea'
                              
                         },
                         tooltip: {
                              headerFormat: '<span style="font-size:10px; font-family:inherit">{point.key}</span><table>',
                              pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                                   '<td style="padding:0"><b>{point.y:.1f}</b></td></tr>',
                              footerFormat: '</table>',
                              shared: true,
                              useHTML: true
                         },
                         legend: {
                              borderRadius: 0,
                              borderColor: '#e3e3e3'
                         },
                         plotOptions: {
                              column: {
                                   pointPadding: 0.2,
                                   borderWidth: 0
                              }
                         },
                         credits: {
                              enabled: false
                         },
                         exporting: {
                              enabled: false    
                         },
                         series: [
                              {
                                   name: 'Grupo 1',
                                   data: [49.9, 71.5, 106.4, 129.2, 144.0, 176.0, 135.6, 148.5, 160.2, 194.1, 95.6, 54.4]
                              }, {
                                   name: 'Grupo 2',
                                   data: [83.6, 78.8, 98.5, 93.4, 106.0, 84.5, 105.0, 104.3, 91.2, 83.5, 106.6, 92.3]
                              }, {
                                   name: 'Grupo piscinas',
                                   data: [48.9, 38.8, 39.3, 41.4, 47.0, 48.3, 59.0, 59.6, 52.4, 65.2, 59.3, 51.2]
                              }, {
                                   name: 'Grupo impulsión',
                                   data: [42.4, 33.2, 34.5, 39.7, 52.6, 75.5, 57.4, 60.4, 47.6, 39.1, 46.8, 51.1]
                              }
                         ],
                         colors: [
                              '#e33e3e', 
                              '#0671c7', 
                              '#049025', 
                              '#FFA206', 
                         ]
                    });
               });
               
               //Line Chart
               $(function () {
                    $('#lineChart').highcharts({
                         chart: {
                              backgroundColor:'rgba(255, 255, 255, 0.01)',
                              height: 300
                         },
                         
                         title: {
                              text: 'Media de temperaturas por meses',
                         },
                         subtitle: {
                              text: '',
                         },
                         xAxis: {
                              categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
                         },
                         yAxis: {
                              title: {
                                   text: 'Temperatura'
                              },
                              plotLines: [{
                                   value: 0,
                                   width: 1,
                                   color: '#808080'
                              }],
                              gridLineWidth: 1,
                              gridLineColor: '#eaeaea'
                         },
                         tooltip: {
                              valueSuffix: 'C'
                         },
                         legend: {
                              borderRadius: 0,
                              borderColor: '#e3e3e3'
                         },
                         series: [{
                              name: 'Exterior',
                              data: [7.0, 9.6, 10.5, 12.5, 18.2, 21.5, 25.2, 31.5, 23.3, 22.3, 17.9, 10.6]
                         }, {
                              name: 'Zona Comedor',
                              data: [15.5, 16.8, 17.2, 20, 22.5, 24.2, 23.8, 19.1, 20.1, 16.1, 14.6, 12.5]
                         }, {
                              name: 'Zona cafetería',
                              data: [14, 15.5, 16.5, 18.4, 23.5, 24.0, 22.6, 17.9, 18.3, 19.0, 14.9, 13.0]
                         }],
                         exporting: {
                              enabled: false    
                         },
                         credits: {
                              enabled: false
                         }
                    });
               });
               
               // Area Chart
               $(function () {
                    $('#areaChart').highcharts({
                         chart: {
                              type: 'area',
                              backgroundColor:'rgba(255, 255, 255, 0.01)',
                              height: 300
                         },
                         title: {
                              text: 'Consumo electrico',
                         },
                         subtitle: {
                              text: 'Consumo de GAS'
                         },
                         xAxis: {
                              labels: {
                                   formatter: function() {
                                        return this.value; // clean, unformatted number for year
                                   }
                              }
                         },
                         yAxis: {
                              title: {
                                   text: '<span style="font-weight:normal">Potencia en Kw/total</span>'
                              },
                              labels: {
                                   formatter: function() {
                                        return this.value / 1000 +'k';
                                   }
                              },
                              gridLineWidth: 1,
                              gridLineColor: '#eaeaea'
                         },
                         tooltip: {
                              pointFormat: '{series.name} produced <b>{point.y:,.0f}</b><br/>warheads in {point.x}'
                         },
                         plotOptions: {
                              area: {
                                   pointStart: 1940,
                                   marker: {
                                        enabled: false,
                                        symbol: 'circle',
                                        radius: 2,
                                        states: {
                                             hover: {
                                                  enabled: true
                                             }
                                        }
                                   }
                              }
                         },
                         series: [{
                              name: 'Eléctrico',
                              data: [null, null, null, null, null, 6 , 11, 32, 110, 235, 369, 640,
                                   1005, 1436, 2063, 3057, 4618, 6444, 9822, 15468, 20434, 24126,
                                   27387, 29459, 31056, 31982, 32040, 31233, 29224, 27342, 26662,
                                   26956, 27912, 28999, 28965, 27826, 25579, 25722, 24826, 24605,
                                   24304, 23464, 23708, 24099, 24357, 24237, 24401, 24344, 23586,
                                   22380, 21004, 17287, 14747, 13076, 12555, 12144, 11009, 10950,
                                   10871, 10824, 10577, 10527, 10475, 10421, 10358, 10295, 10104 ]
                         }, {
                              name: 'GAS',
                              data: [null, null, null, null, null, null, null , null , null ,null,
                              5, 25, 50, 120, 150, 200, 426, 660, 869, 1060, 1605, 2471, 3322,
                              4238, 5221, 6129, 7089, 8339, 9399, 10538, 11643, 13092, 14478,
                              15915, 17385, 19055, 21205, 23044, 25393, 27935, 30062, 32049,
                              33952, 35804, 37431, 39197, 45000, 43000, 41000, 39000, 37000,
                              35000, 33000, 31000, 29000, 27000, 25000, 24000, 23000, 22000,
                              21000, 20000, 19000, 18000, 18000, 17000, 16000]
                         }],
                         exporting: {
                              enabled: false    
                         },
                         credits: {
                              enabled: false
                         },
                         colors: [
                              '#FFA206', 
                              '#049025', 
                         ],
                         legend: {
                              borderRadius: 0,
                              borderColor: '#e3e3e3'
                         }
                    });
               });
    
               // Bar Chart
               $(function () {
                    $('#barChart').highcharts({
                         chart: {
                              type: 'bar',
                              backgroundColor:'rgba(255, 255, 255, 0.01)',
                              height: 330
                         },
                         title: {
                              text: 'World Population'
                         },
                         subtitle: {
                              text: 'Year: 1800, 1900, 2008'
                         },
                         xAxis: {
                              categories: ['Africa', 'America', 'Asia', 'Europe', 'Oceania'],
                              title: {
                                   text: null
                              },
                         },
                         yAxis: {
                              min: 0,
                              title: {
                                   text: 'Population (millions)',
                                   align: 'middle'
                              },
                              labels: {
                                   overflow: 'justify'
                              },
                              gridLineWidth: 1,
                              gridLineColor: '#eaeaea'
                         },
                         tooltip: {
                              valueSuffix: ' millions'
                         },
                         plotOptions: {
                              bar: {
                                   dataLabels: {
                                        enabled: true
                                   }
                              }
                         },
                         legend: {
                              enabled: false
                         },
                         credits: {
                              enabled: false
                         },
                         series: [{
                              name: '1800',
                              data: [107, 31, 635, 203, 39]
                         }, {
                              name: '1900',
                              data: [133, 156, 947, 408, 45]
                         }, {
                              name: '2008',
                              data: [973, 914, 4054, 732, 55]
                         }],
                         exporting: {
                              enabled: false    
                         },
                         credits: {
                              enabled: false
                         },
                         colors: [
                              '#FFA206', 
                              '#049025',
                              '#0671c7', 
                         ]
                    });
                    
                    //Basic Pie Chart
                    $(function () {
                         $('#pieChart').highcharts({
                              chart: {
                                   plotBackgroundColor: null,
                                   plotBorderWidth: null,
                                   plotShadow: false,
                                   backgroundColor:'rgba(255, 255, 255, 0.01)',
                              },
                              title: {
                                   text: ''
                              },
                              subtitle: {
                                   text: ''
                              },
                              tooltip: {
                                   pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
                              },
                              plotOptions: {
                                   pie: {
                                        allowPointSelect: true,
                                        cursor: 'pointer',
                                        dataLabels: {
                                             enabled: false
                                        },
                                        showInLegend: true
                                   }
                              },
                              series: [{
                                   type: 'pie',
                                   name: 'Browser share',
                                   data: [
                                        ['Firefox',   27.0],
                                        ['IE',       12.1],
                                        {
                                             name: 'Chrome',
                                             y: 53.2,
                                             sliced: true,
                                             selected: true
                                        }
                                   ]
                              }],
                              exporting: {
                                   enabled: false    
                              },
                              credits: {
                                   enabled: false
                              },
                              colors: [
                                   '#FFA206', 
                                   '#049025',
                                   '#0671c7',
                              ],
                              legend: {
                                   borderRadius: 0,
                                   borderColor: '#e3e3e3'
                              },
                         });
                    });
                    
                    //Gradient Pie Chart
                    $(function () {
    	
                         // Radialize the colors
                         Highcharts.getOptions().colors = Highcharts.map(Highcharts.getOptions().colors, function(color) {
                              return {
                              radialGradient: { cx: 0.5, cy: 0.3, r: 0.7 },
                                   stops: [
                                        [0, color],
                                        [1, Highcharts.Color(color).brighten(-0.3).get('rgb')] // darken
                                   ]
                              };
                         });
                                 
                         // Build the chart
                         $('#pieChartgr').highcharts({
                              chart: {
                                   plotBackgroundColor: null,
                                   plotBorderWidth: null,
                                   plotShadow: false,
                                   backgroundColor:'rgba(255, 255, 255, 0.01)',
                              },
                              title: {
                                   text: ''
                              },
                              subtitle: {
                                   text: ''
                              },
                              tooltip: {
                                   pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
                              },
                              plotOptions: {
                                   pie: {
                                        allowPointSelect: true,
                                        cursor: 'pointer',
                                        dataLabels: {
                                             enabled: false
                                        },
                                        showInLegend: true
                                   }
                              },
                              series: [{
                                   type: 'pie',
                                   name: 'Browser share',
                                   data: [
                                        ['Firefox',   45.0],
                                        ['IE',       26.8],
                                        {
                                             name: 'Chrome',
                                             y: 12.8,
                                             sliced: true,
                                             selected: true
                                        },
                                   ]
                              }],
                              exporting: {
                                   enabled: false    
                              },
                              credits: {
                                   enabled: false
                              },
                              legend: {
                                   borderRadius: 0,
                                   borderColor: '#e3e3e3'
                              },
                         });
                    });
    
    
               });
    
               
               //Dynamic chart
               $(function () {
                    Highcharts.setOptions({
                         global: {
                              useUTC: false
                         }
                    });
               
                    var chart;
                    $('#dynamicChart').highcharts({
                         chart: {
                              type: 'spline',
                              animation: Highcharts.svg, // don't animate in old IE
                              marginRight: 10,
                              height: 215,
                              events: {
                                   load: function() {
                
                                        // set up the updating of the chart each second
                                        var series = this.series[0];
                                        setInterval(function() {
                                            var x = (new Date()).getTime(), // current time
                                                y = Math.random();
                                            series.addPoint([x, y], true, true);
                                        }, 1000);
                                   }
                              },
                              backgroundColor:'rgba(255, 255, 255, 0.01)',
                              height: 200
                         },
                         title: {
                              text: ''
                         },
                         xAxis: {
                              type: 'datetime',
                              tickPixelInterval: 150,
                              gridLineWidth: 1,
                              gridLineColor: '#eaeaea'
                         },
                         yAxis: {
                              title: {
                                   text: ''
                              },
                              plotLines: [{
                                   value: 0,
                                   width: 1,
                                   color: '#808080'
                              }],
                              gridLineWidth: 1,
                              gridLineColor: '#eaeaea'
                         },
                         tooltip: {
                              formatter: function() {
                                   return '<b>'+ this.series.name +'</b><br/>'+
                                   Highcharts.dateFormat('%Y-%m-%d %H:%M:%S', this.x) +'<br/>'+
                                   Highcharts.numberFormat(this.y, 2);
                              }
                         },
                         legend: {
                              enabled: false
                         },
                         credits: {
                              enabled: false  
                         },
                         exporting: {
                              enabled: false
                         },
                         series: [{
                              name: 'Random data',
                              data: (function() {
                                   // generate an array of random data
                                   var data = [],
                                        time = (new Date()).getTime(),
                                        i;
                  
                                   for (i = -19; i <= 0; i++) {
                                        data.push({
                                             x: time + i * 1000,
                                             y: Math.random()
                                   });
                              }
                                   return data;
                              })()
                         }]
                    });
               });
          </script>
     </body>
</html>
               