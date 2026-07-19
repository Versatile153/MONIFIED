
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Dashboard</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
        <link rel="shortcut icon" type="image/ico" href="https://i.imgur.com/dLt9ZmI.jpeg" />
        <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css"
        integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">
    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <meta name="verification" content="045857b10d2eb7f386210a70cad77e" />
<!--prime:5c2e00fb-->

<meta name="cryptomus" content="b497b8a1" />

<script src="https://browser.sentry-cdn.com/5.6.2/bundle.min.js" integrity="sha384-H4chu/XQ3ztniOYTpWo+kwec6yx3KQutpNkHiKyeY05XCZwCSap7KSwahg16pzJo" crossorigin="anonymous"></script>

<script>Sentry.init({ dsn: 'https://294a44a1147a468c88270ee2dd6ecde9@sentry.io/4504813329711104' });</script>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-160377200-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-160377200-1');
</script>




        <script type="text/javascript">
                (function(d, t) {
                        var g = d.createElement(t),
                        s = d.getElementsByTagName(t)[0];
                        g.src = "https://cdn.pushalert.co/integrate_a047fd84e5624c3db6344aff81dbda4b.js";
                        s.parentNode.insertBefore(g, s);
                }(document, "script"));
        </script>

    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700|Material+Icons&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/hover.css/2.3.1/css/hover-min.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet"
        href="https://res.cloudinary.com/vinasmm/raw/upload/v1588996423/panel/css/css-animations_bcrik8.css" />
        <link rel="stylesheet" type="text/css" href="https://storage.perfectcdn.com/a7f52f/bya14wg3qpglum8a.css">
        <link rel="stylesheet" type="text/css" href="https://storage.perfectcdn.com/a7f52f/f5gu75rcj51xid1l.css">
        <link rel="stylesheet" type="text/css" href="https://storage.perfectcdn.com/libs/bootstrap-datetimepicker/4.17.47/bootstrap-datetimepicker.min.css">
        <link rel="stylesheet" type="text/css" href="https://storage.perfectcdn.com/css/font-awesome/css/all.min.css">
        <link rel="stylesheet" type="text/css" href="https://storage.perfectcdn.com/global/p2cyrrx43gji3ayu.css">
        <link rel="stylesheet" type="text/css" href="https://storage.perfectcdn.com/global/a37aujlswm9sjdso.css">
         <link rel="shortcut icon" type="image/ico" href="https://i.imgur.com/dLt9ZmI.jpeg"/>
    </head>

<body class="auth">
    <script>
        if (localStorage) { 
            if (localStorage.getItem("darkMode") == "true") { 
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        }
    </script>
    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar"
        aria-expanded="false" aria-controls="navbar" style="border: none; background: transparent;">
    <span class="sr-only">Toggle navigation</span>
    <span class="icon-bar" style="background-color: black;"></span>
    <span class="icon-bar" style="background-color: black;"></span>
    <span class="icon-bar" style="background-color: black;"></span>
</button>

     
            <div id="wrapper" class="toggled">
            <nav class="navbar navbar-default navbar-static-top">
                <div class="container-fluid">
                    <div class="navbar-header">
                        <a type="button" onclick="abc()" class="nav-btn">Digital Product
                        </a>
                        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar"
                            aria-expanded="false" aria-controls="navbar">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <div class="show-in-mob">
                            <div class="sideBarLogo">
                                  <a href="/" class="ftr-logo">
  Digital Product
</a>
                            </div>
                            <div class="sidebar-pinner">
                                <a id="menu-toggle" class="btn btn-secondary" href="#menu-toggle">
                                    <span class="sr-only">Toggle navigation</span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                </a>
                            </div>
                        </div>
                        <span class="pull-right mob-show"><a href="/deposit"><span
                                    class="badge blnceBadge">N {{ number_format(App\Models\Deposit::where('user_id', auth()->id())->sum('amount'), 2) }}<span>+</span></span>
                            </a>
                        </span>
                    </div>
                    <div id="navbar" class="collapse navbar-collapse">
                        <ul class="nav navbar-nav navbar-right navbar-right-block">
                            <li>
                                <a class="nav-link" href="#">
                                    <div class="toggle-btn dark-mode-toggler"  style="zoom: .3">
                                        <input type="checkbox" name="dark_mode_toggler">
                                        <span></span>
                                    </div>
                                </a>
                            </li>
                            <li>
                                <a href="/deposit"><span
                                        class="badge blnceBadge blnceBadge-desktop">N{{ number_format(App\Models\Deposit::where('user_id', auth()->id())->sum('amount'), 2) }}<span><i
                                                class="fal fa-plus"></i></span></span></a>
                            </li>
                            <li>
                                <a href="/news/instapadi" data-trigger="hover" data-toggle="popover" data-content="News announcement"
                                    data-placement="bottom" data-original-title="" title=""><span class="drop-icon"><i
                                            class="fal fa-bell"></i></span></a>
                            </li>
                            
                            <li>
                                <a href="/tickets/instapadi"><span class="drop-icon"><i class="fal fa-comments-alt"></i><span
                                            class="ticket-count"></span></span></a>
                            </li>

                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button"
                                    aria-haspopup="true" aria-expanded="false"><span class="drop-icon"><i
                                            class="fal fa-user"></i></span><span class="caret"></span></a>
                                <ul class="dropdown-menu">
                                    <li><a href="/instapadi/profile">Account</a></li>
                                    <li role="separator" class="divider"></li>
                                    <li>
    <a href="{{ route('logout') }}" 
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
       Logout
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</li>

                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
            <nav class="navbar navbar-inverse">
                <div class="navbar-collapse navbar-ex1-collapse">
                    <div id="sidebar-wrapper" class="sidebar-toggle">
                        <div class="side-back">
                            <ul class="sideBarUtilities">
                                <li>
                                    <a id="menu-toggle2" class="btn btn-secondary" href="#menu-toggle">
                                        <i class="fal fa-times"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="/instapadi/profile">
                                        <i class="fal fa-user"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="/tickets/instapadi">
                                        <i class="fal fa-comments-alt"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fal fa-sign-out"></i>
                                         <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
                                    </a>
                                </li>
                            </ul>
                            <div class="sideBarLogo">
                                <a href="/" class="ftr-logo">
    <img src="https://i.imgur.com/QKqsb3r.png" alt="Instapadi Logo" class="img-fluid" style="max-height: 50px;">
</a>
                            </div>
                            <div class="profileBox">
                                <div class="profilePic"><img src="https://i.postimg.cc/L6GCK21j/profile-Pic.png"
                                        alt="profile pic" data-toggle="tooltip" data-placement="right" title=""
                                        data-original-title="Hi! {{ auth()->user()->name }}"></div>
                               <h5 class="username">Hi! {{ auth()->user()->name }}</h5>

                                <p><img src="//i.imgur.com/65AKxWJ.png" alt="online icon"> <span>Online</span></p>
                            </div>
                            <span class="mob-show">
                                <a href="/deposit">
                                    <span class="badge blnceBadge">N{{ number_format(App\Models\Deposit::where('user_id', auth()->id())->sum('amount'), 2) }}<span>+</span></span>
                                </a>
                            </span>

                            <ul class="sidebar-nav">
                                <li class="showOnMobile">
                                    <a href="/instapadi/profile" data-toggle="tooltip" data-placement="right" title=""
                                        data-original-title="Account"><i class="fal fa-user"></i><span
                                            class="menu-title">Account</span></a>
                                </li>
                                                                                                <li  class="active"  data-toggle="tooltip"
                                    data-placement="right" title="" data-original-title="New order">
                                    <a href="/home" >
                                        <i class="menu-icon fal fa-cart-arrow-down"></i>
                                        <span class="menu-title">Dashboard</span>
                                    </a>
                                </li>
                                                                                                                                        <li  data-toggle="tooltip"
                                        data-placement="right" title="" data-original-title="Services">
                                        <a href="/instapadi/profile" >
                                            <i class="menu-icon fal fa-list-ul"></i>
                                            <span class="menu-title">Setting</span></a>
                                    </li>
                                             
                                                                                        <li  data-toggle="tooltip"
                                        data-placement="right" title="" data-original-title="Services">
                                        <a href="/myservices" >
                                            <i class="menu-icon fal fa-list-ul"></i>
                                            <span class="menu-title">Product Sale</span></a>
                                    </li>                                                                                           <li data-toggle="tooltip"
                                    data-placement="right" title="" data-original-title="Orders">
                                    <a href="/orders" >
                                        <i class="menu-icon fal fa-history"></i>
                                        <span class="menu-title">Wallets</span>
                                    </a>
                                    </li>
                                                                                                                                        <li  data-toggle="tooltip"
                                    data-placement="right" title="" data-original-title="Mass order">
                                    <a href="/massorder" >
                                        <i class="menu-icon fal fa-check-double"></i>
                                        <span class="menu-title">Withdrawal</span>
                                    </a>
                                </li>
                                                                                                                                        <li  data-toggle="tooltip"
                                        data-placement="right" title="" data-original-title="Add funds">
                                        <a href="/deposit" >
                                            <i class="menu-icon fal fa-donate"></i>
                                            <span class="menu-title">Add funds</span>
                                        </a>
                                    </li>

                                                                                                                                            <li  data-toggle="tooltip"
                                        data-placement="right" title="Tickets">
                                        <a href="/tickets/instapadi" >
                                            <i class="menu-icon fal fa-comments-alt"></i>
                                            <span class="menu-title" id="tickets">Tickets</span>
                                        </a>
                                    </li>
                                    
                                     <li  data-toggle="tooltip"
                                        data-placement="right" title="Tickets">
                                        <a href="/settings/instapadi" >
                                            <i class="menu-icon fal fa-comments-alt"></i>
                                            <span class="menu-title" id="tickets"> Settings</span>
                                        </a>
                                    </li>

                                        <li  data-toggle="tooltip"
                                        data-placement="right" title="Tickets">
                                        <a href="/affiliates/instapadi" >
                                            <i class="menu-icon fal fa-comments-alt"></i>
                                            <span class="menu-title" id="tickets">Affilates</span>
                                        </a>
                                    </li>
                                               
                                                <li  data-toggle="tooltip"
                                        data-placement="right" title="Tickets">
                                        <a href="/mydeposits" >
                                            <i class="menu-icon fal fa-comments-alt"></i>
                                            <span class="menu-title" id="tickets">My Deposits</span>
                                        </a>
                                    </li>                                                                                             <li  data-toggle="tooltip"
                                        data-placement="right" title="" data-original-title="Affiliates">
                                        <a href="#" >
                                            <i class="menu-icon fab fa-affiliatetheme"></i>
                                            <span class="menu-title">Advertise</span>
                                        </a>
                                    </li>

                                                                                                                                            <li  data-toggle="tooltip"
                                        data-placement="right" title="" data-original-title="Child panel">
                                        <a href="/child-panel" >
                                            <i class="menu-icon fal fa-boxes-alt"></i>
                                            <span class="menu-title">Child panel</span>
                                        </a>
                                    </li>
                                                                                                                                            <li  data-toggle="tooltip"
                                        data-placement="right" title="" data-original-title="FAQ">
                                        <a href="/agents" >
                                            <i class="menu-icon fal fa-question-circle"></i>
                                            <span class="menu-title">Agents</span>
                                        </a>
                                    </li>
                                                                                                                                            <li  data-toggle="tooltip"
                                        data-placement="right" title="" data-original-title="Updates">
                                        <a href="/updates" >
                                            <i class="menu-icon fal fa-cart-arrow-down"></i>
                                            <span class="menu-title">Announcements</span>
                                        </a>
                                    </li>
                                                                                                   
                                    <li data-toggle="tooltip" data-placement="right" title="Logout">
    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
        <i class="menu-icon fal fa-sign-out"></i>
        <span class="menu-title">Logout</span>
    </a>
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
</li>

                                                                                                            <li class="showOnMobile"><a href="/logout" data-toggle="tooltip" data-placement="right"
                                            title="" data-original-title="Logout"><i class="fa fa-sign-out"></i><span
                                                class="menu-title">Logout</span></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
            
    
    
     <main class="py-4">
            @yield('content')
        </main>
    
      <footer class="auth-mode">
                    <div class="container-fluid">
                        <div class="row ftr-bottom">
                            <div class="col-sm-6">
                                <p>Digital Online Product © Copyright 2023. All Rights Reserved.</p>
                            </div>
                            <div class="col-sm-6">
                                <ul class="ftr-bottom-nav pull-right">
                                    <li><a href="/terms/instapadi">Terms Of Use</a></li>
                                    <li><a href="/terms/instapadi">Privacy Policy</a></li>
                                    <li><a href="/services/instapadi">Services</a></li>
                                    <li><a href="/faqs/instapadi">Faqs</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        
        
        
        
        
    			<script type="text/javascript"  src="https://storage.perfectcdn.com/libs/jquery/1.12.4/jquery.min.js" >
							</script>
					<script type="text/javascript"  src="https://storage.perfectcdn.com/global/pco8i4n9s0y0addm.js" >
							</script>
					<script type="text/javascript"  src="https://storage.perfectcdn.com/global/390i9ajd15jigwjb.js" >
							</script>
					<script type="text/javascript"  src="https://storage.perfectcdn.com/global/qkirq6l56lrgfzy9.js" >
							</script>
					<script type="text/javascript"  src="https://storage.perfectcdn.com/global/wao9zyzlls7zzfps.js" >
							</script>
					<script type="text/javascript"  src="https://storage.perfectcdn.com/a7f52f/782smoartsa7cjty.js" >
							</script>
					<script type="text/javascript"  src="https://storage.perfectcdn.com/a7f52f/4iu5h77xc0qn955m.js" >
							</script>
							
							 <script>
            $(function () { $('[data-toggle="popover"]').popover() });

            $(document).ready(function () {
                var str = $('#tickets .badge').text();
                $("span.ticket-count").text(str);
                if ($("span.ticket-count").text(str) < 1 || str == "") {
                    $("span.ticket-count").addClass('hide');
                }

                $(".nav-btn").click(function () {
                    $('#wrapper').toggleClass("toggled");
                });
            });

            $("#menu-toggle, #menu-toggle2").click(function (e) {
                e.preventDefault();
                $("#wrapper").toggleClass("toggled");
            });
            if ($(window).width() < 991) {
                $('#wrapper').removeClass('toggled');
            } else {
                $('#wrapper').addClass('toggled');
            }
            $(function () {
                $('[data-toggle="tooltip"]').tooltip()
            });
        </script>
        <script>
            if (localStorage) { 
                if (localStorage.getItem("darkMode") == "true") { 
                    $(".dark-mode-toggler input[name=dark_mode_toggler]").prop('checked', true); 
                }
            }
            setTimeout(function () {
                $(document).on("change", '.dark-mode-toggler input[type="checkbox"]', function (event) {
                    $(this).is(":checked")
                        ? (console.log("dark"),
                            document.documentElement.setAttribute("data-theme", "dark"),
                            localStorage && localStorage.setItem("darkMode", "true"))
                        : (console.log("light"),
                            document.documentElement.removeAttribute("data-theme"),
                            localStorage && localStorage.setItem("darkMode", "false"));
                }
                ),
                    $(".collapse").on("show.bs.collapse", function () {
                        $(this).parent().find(".card-header").addClass("bordered");
                    }),
                    $(".collapse").on("hidden.bs.collapse", function () {
                        $(this).parent().find(".card-header").removeClass("bordered");
                    });
            }, 100)
        </script>

    
    
</body>

</html>
    