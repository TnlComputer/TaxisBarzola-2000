<?php
include "Connections/conexionNew.php";
session_start();

$consM0km = $conexionNew->query("SELECT * FROM Muestro0km WHERE idM0km=1");
$filasM0km = mysqli_fetch_array($consM0km);
$posicion1      = $filasM0km['posicion1'];

$st0kP1 = $conexionNew->prepare("SELECT * FROM 0km WHERE id_0km=?");
$p_posicion1 = (string)$posicion1;
$st0kP1->bind_param('s', $p_posicion1);
$st0kP1->execute();
$cons0kP1 = $st0kP1->get_result();
$filasP1 = mysqli_fetch_array($cons0kP1);
$foto1P1      = $filasP1['foto1_0km'];

$consMusa = $conexionNew->query("SELECT * FROM MuestroUsados WHERE idMUsado=1");
$filasMUsa = mysqli_fetch_array($consMusa);
$posicion2      = $filasMUsa['posicion1'];

$stUsP1 = $conexionNew->prepare("SELECT * FROM usados WHERE id_usado=?");
$p_posicion2 = (string)$posicion2;
$stUsP1->bind_param('s', $p_posicion2);
$stUsP1->execute();
$consUsP1 = $stUsP1->get_result();
$filaP1 = mysqli_fetch_array($consUsP1);
$foto1P2      = $filaP1['foto1_usado'];


?>
<!DOCTYPE html>
<html lang="en-US">
<head>
	<meta http-equiv="content-type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<meta http-equiv="X-UA-Compatible" content="ie=edge" />
	<meta name="Keywords"
		content="taxi, taxis, coches, autos, venta, compra, Barzola, taxis barzola, barzola, licencias, consignacion" />
	<title>TAXIS BARZOLA desde 1970 junto al gremio</title>
	<link rel="alternate" href="https://taxisbarzola.com.ar" hreflang="es-ar" />		
	<link rel="author" 	href="humans.txt" type="text/plain"/>
	<link rel="sitemap" type="aplication/xml" title="Sitemap" href="sitemap.xml" />
	<link href="/img/favicon.ico" rel="shortcut icon" type="image/vnd.microsoft.icon" />
	<link rel="apple-touch-icon" sizes="120x120" href="/img/cuadrado-banner-new2-120-min.png" /> 
	<link rel="apple-touch-icon" sizes="152x152" href="/img/cuadrado-banner-new2-152-min.png" />	
    <link rel="stylesheet" href="/css/style.css">
	<link rel="stylesheet" href="/css/bootstrap.css" />
	<link rel="stylesheet" href="/css/floating-wpp.css" />
	<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.css" />	
	<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.2/animate.min.css">
	<script src="/js/jquery.validate.js"></script>
	<script src="/js/formulario.js"></script>
	<!-- <script src="//code.jquery.com/jquery-3.4.1.slim.min.js"
		integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous">
	</script> -->
	<script src="//code.jquery.com/jquery-3.4.1.slim.min.js" >
	</script>
	<script src="/js/floating-wpp.min.js"></script>	
	<script src="//cdnjs.cloudflare.com/ajax/libs/jquery.lazyload/1.9.1/jquery.lazyload.min.js"></script>
	<script src="//cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>
	<link rel="stylesheet" type="text/css" href="/css/39cb7.css" media="all" />
	<style id='rs-plugin-settings-inline-css' type='text/css'>#rs-demo-id {}</style>
	<link rel="stylesheet" type="text/css" href="/css/cffcb.css" media="all" />
	<link rel='stylesheet' id='zyxbtn-font-exo-css'  href='//fonts.googleapis.com/css?family=Exo%3A400%2C100%2C100italic%2C400italic%2C600%2C800&#038;ver=4.9.14' type='text/css' media='all' />
	<link rel='stylesheet' id='zyxbtn-font-lato-css'  href='//fonts.googleapis.com/css?family=Lato%3A400%2C400italic%2C700%2C900%2C100&#038;ver=4.9.14' type='text/css' media='all' />
	<link rel='stylesheet' id='zyxbtn-font-oxygen-css'  href='//fonts.googleapis.com/css?family=Oxygen%3A400%2C300%2C700&#038;ver=4.9.14' type='text/css' media='all' />
	<link rel='stylesheet' id='zyxbtn-fa5-css'  href='//use.fontawesome.com/releases/v5.0.13/css/all.css?ver=5.0.13' type='text/css' media='all' />
	<link rel="stylesheet" type="text/css" href="/css/0da83.css" media="all" />
	<script type="text/javascript" src="/js/sliderJquery1_1_12.js"></script>
	<style type="text/css">
body{ font: 400 14px Open Sans, Arial, Helvetica, sans-serif; color: #777777; line-height: 1.9;} .wrapall, .boxed-layout{ background-color: #ffffff; } body.page-template-page-blank-php{ background: #ffffff !important; } h1, .title-h1{ font: 400 28px Open Sans, Arial, Helvetica, sans-serif; color: #333333; } h2{ font: 400 24px Open Sans, Arial, Helvetica, sans-serif; color: #333333; } h3{ font: 400 18px Open Sans, Arial, Helvetica, sans-serif; color: #333333; } h4{ font: 400 16px Open Sans, Arial, Helvetica, sans-serif; color: #333333; } h5{ font: 400 16px Open Sans, Arial, Helvetica, sans-serif; color: #333333; } h6{ font: 400 16px Open Sans, Arial, Helvetica, sans-serif; color: #333333; } .title{ font-family: 'Open Sans', Arial, Helvetica, sans-serif; } h1 a, h2 a, h3 a, h4 a, h5 a, h6 a { font-weight: inherit; color: inherit; } h1 a:hover, h2 a:hover, h3 a:hover, h4 a:hover, h5 a:hover, h6 a:hover, a:hover h1, a:hover h2, a:hover h3, a:hover h4, a:hover h5, a:hover h6 { color: #333333; } a{ color: #ff1931; } a:hover{ color: #333333; } input[type='text'], input[type='password'], input[type='email'], input[type='tel'], textarea, select { font-family: Open Sans, Arial, Helvetica, sans-serif; font-size: 14px; } #sidebar .widget h3{ font: 700 14px Montserrat, Arial, Helvetica, sans-serif; color: #444444; } .container .twelve.alt.sidebar-right, .container .twelve.alt.sidebar-left, #sidebar.sidebar-right #sidebar-widgets, #sidebar.sidebar-left #sidebar-widgets{ border-color: #efefef;} #topbar{ background: #f5f5f5; color: #777777; } #topbar a{ color: #777777; } #topbar a:hover{ color: #333333; } @media only screen and (max-width: 767px) { #topbar .topbar-col1{ background: #f5f5f5; } } /* Navigation */ #navigation > ul > li > a{ font: 400 13px Montserrat, Arial, Helvetica, sans-serif; color: #777777; } #navigation > ul > li:hover > a, #navigation > ul > li > a:hover { color: #ff1931; } #navigation li.current-menu-item > a:hover, #navigation li.current-page-ancestor > a:hover, #navigation li.current-menu-ancestor > a:hover, #navigation li.current-menu-parent > a:hover, #navigation li.current_page_ancestor > a:hover, #navigation > ul > li.sfHover > a { color: #ff1931; } #navigation li.current-menu-item > a, #navigation li.current-page-ancestor > a, #navigation li.current-menu-ancestor > a, #navigation li.current-menu-parent > a, #navigation li.current_page_ancestor > a { color: #ff1931; } #navigation ul li:hover{ border-color: #ff1931; } #navigation li.current-menu-item, #navigation li.current-page-ancestor, #navigation li.current-menu-ancestor, #navigation li.current-menu-parent, #navigation li.current_page_ancestor{ border-color: #ff1931; } #navigation .sub-menu{ background: #262626; } #navigation .sub-menu li a{ font: 400 13px Open Sans, Arial, Helvetica, sans-serif; color: #bbbbbb; } #navigation .sub-menu li a:hover{ color: #ffffff; } #navigation .sub-menu li.current_page_item > a, #navigation .sub-menu li.current_page_item > a:hover, #navigation .sub-menu li.current-menu-item > a, #navigation .sub-menu li.current-menu-item > a:hover, #navigation .sub-menu li.current-page-ancestor > a, #navigation .sub-menu li.current-page-ancestor > a:hover, #navigation .sub-menu li.current-menu-ancestor > a, #navigation .sub-menu li.current-menu-ancestor > a:hover, #navigation .sub-menu li.current-menu-parent > a, #navigation .sub-menu li.current-menu-parent > a:hover, #navigation .sub-menu li.current_page_ancestor > a, #navigation .sub-menu li.current_page_ancestor > a:hover{ color: #ffffff; } #navigation .sub-menu li a, #navigation .sub-menu ul li a{ border-color: #333333; } #navigation > ul > li.megamenu > ul.sub-menu{ background: #262626; border-color: #ff1931; } #navigation > ul > li.megamenu > ul > li { border-right-color: #333333 !important; } #navigation > ul > li.megamenu ul li a{ color:#bbbbbb; } #navigation > ul > li.megamenu > ul > li > a { color:#ffffff; } #navigation > ul > li.megamenu > ul ul li a:hover, #header #navigation > ul > li.megamenu > ul ul li.current-menu-item a { color: #ffffff !important; background-color: #333333 !important; } /* Header General */ #search-btn, #shopping-btn, #close-search-btn { color: #bbbbbb; } #search-btn:hover, #shopping-btn:hover, #close-search-btn:hover { color: #666666; } #slogan{ font: 400 20px Open Sans, Arial, Helvetica, sans-serif; color: #777777; margin-top: 34px; } /* Mobile Header */ #mobile-navigation{ background: #262626; } #mobile-navigation ul li a{ font: 400 13px Open Sans, Arial, Helvetica, sans-serif; color: #bbbbbb; border-bottom-color: #333333 !important; } #mobile-navigation ul li a:hover, #mobile-navigation ul li a:hover [class^='fa-'], #mobile-navigation li.open > a, #mobile-navigation ul li.current-menu-item > a, #mobile-navigation ul li.current-menu-ancestor > a{ color: #ffffff; } body #mobile-navigation li.open > a [class^='fa-']{ color: #ffffff; } #mobile-navigation form, #mobile-navigation form input{ background: #444444; color: #cccccc; } #mobile-navigation form:before{ color: #cccccc; } #mobile-header{ background: #ffffff; height: 95px; } #mobile-navigation-btn, #mobile-cart-btn, #mobile-shopping-btn{ color: #bbbbbb; line-height: 95px; } #mobile-navigation-btn:hover, #mobile-cart-btn:hover, #mobile-shopping-btn:hover { color: #666666; } #mobile-header .logo{ margin-top: 25px; } /* Header V1 */ #header.header-v1 { height: 95px; background: #ffffff; } .header-v1 .logo{ margin-top: 25px; } .header-v1 #navigation > ul > li{ height: 95px; padding-top: 30px; } .header-v1 #navigation .sub-menu{ top: 95px; } .header-v1 .header-icons-divider{ line-height: 95px; background: #efefef; } #header.header-v1 .widget_shopping_cart{ top: 95px; } .header-v1 #search-btn, .header-v1 #close-search-btn, .header-v1 #shopping-btn{ line-height: 95px; } .header-v1 #search-top, .header-v1 #search-top input{ height: 95px; } .header-v1 #search-top input{ color: #666666; font-family: Open Sans, Arial, Helvetica, sans-serif; } /* Header V3 */ #header.header-v3 { background: #ffffff; } .header-v3 .navigation-wrap{ background: #ffffff; border-top: 1px solid #efefef; } .header-v3 .logo { margin-top: 20px; margin-bottom: 20px; } /* Header V4 */ #header.header-v4 { background: #ffffff; } .header-v4 .navigation-wrap{ background: #ffffff; border-top: 1px solid #efefef; } .header-v4 .logo { margin-top: 20px; margin-bottom: 20px; } /* Transparent Header */ #transparentimage{ padding: 95px 0 0 0; } .header-is-transparent #mobile-navigation{ top: 95px; } /* Stuck */ .stuck{ background: #ffffff; } /* Titlebars */ .titlebar h1, .title-h1{ font: 400 22px Open Sans, Arial, Helvetica, sans-serif; color: #777777; } #fulltitle{ background: #f9f9f9; border-bottom: 0px none #efefef; } #breadcrumbs{ margin-top: 6px; } #breadcrumbs, #breadcrumbs a{ font: 400 13px Open Sans, Arial, Helvetica, sans-serif; color: #999999; } #breadcrumbs a:hover{ color: #666666; } #fullimagecenter h1, #transparentimage h1, #fullimagecenter .title-h1, #transparentimage .title-h1{ font: 700 42px Montserrat, Arial, Helvetica, sans-serif; color: #ffffff; text-transform: uppercase; letter-spacing: 1px; text-align: center; } /* Footer */ #footer .widget h3{ font: 700 13px Montserrat, Arial, Helvetica, sans-serif; color: #ffffff; } #footer{ color: #888888; border-top: 10px none #dd3333; } #footer{ background-color: #262626; } #footer a, #footer .widget ul li:after { color: #888888; } #footer a:hover, #footer .widget ul li:hover:after { color: #ffffff; } #footer .widget ul li{ border-bottom-color: #333333; } /* Copyright */ #copyright{ background: #333333; color: #aaaaaa; } #copyright a { color: #cccccc; } #copyright a:hover { color: #efefef; } /* Color Accent */ .highlight{color:#ff1931 !important;} ::selection{ background: #ff1931; } ::-moz-selection { background: #ff1931; } #shopping-btn span{background:#ff1931;} .blog-page .post h1 a:hover,.blog-page .post h2 a:hover{color:#ff1931;} .entry-image .entry-overlay{background:#ff1931;} .entry-quote a:hover{background:#ff1931;} .entry-link a:hover{background:#ff1931;} .blog-single .entry-tags a:hover{color:#ff1931;} .sharebox ul li a:hover{color:#ff1931;} #pagination .current a{background:#ff1931;} #filters ul li a:hover{color:#ff1931;} #filters ul li a.active{color:#ff1931;} #back-to-top a:hover{background-color:#ff1931;} #sidebar .widget ul li a:hover{color:#ff1931;} #sidebar .widget ul li:hover:after{color:#ff1931;} .widget_tag_cloud a:hover,.widget_product_tag_cloud a:hover{background:#ff1931;border-color:#ff1931;} .widget_portfolio .portfolio-widget-item .portfolio-overlay{background:#ff1931;} #sidebar .widget_nav_menu ul li a:hover{color:#ff1931;} #footer .widget_tag_cloud a:hover,#footer .widget_product_tag_cloud a:hover{background:#ff1931;border-color:#ff1931;} /* Shortcodes */ .box.style-2{border-top-color:#ff1931;} .box.style-4{border-color:#ff1931;} .box.style-6{background:#ff1931;} a.button,input[type=submit],button,.minti_button{background:#ff1931;border-color:#ff1931;} a.button.color-2{color:#ff1931;border-color:#ff1931;} a.button.color-3{background:#ff1931;border-color:#ff1931;} a.button.color-9{color:#ff1931;} a.button.color-6:hover{background:#ff1931;border-color:#ff1931;} a.button.color-7:hover{background:#ff1931;border-color:#ff1931;} .counter-number{color:#ff1931;} .divider-title.align-center:after, .divider-title.align-left:after { background-color:#ff1931 } .divider5{border-bottom-color:#ff1931;} .dropcap.dropcap-circle{background-color:#ff1931;} .dropcap.dropcap-box{background-color:#ff1931;} .dropcap.dropcap-color{color:#ff1931;} .toggle .toggle-title.active, .color-light .toggle .toggle-title.active{ background:#ff1931; border-color: #ff1931;} .iconbox-style-1.icon-color-accent i.boxicon,.iconbox-style-2.icon-color-accent i.boxicon,.iconbox-style-3.icon-color-accent i.boxicon,.iconbox-style-8.icon-color-accent i.boxicon,.iconbox-style-9.icon-color-accent i.boxicon{color:#ff1931!important;} .iconbox-style-4.icon-color-accent i.boxicon,.iconbox-style-5.icon-color-accent i.boxicon,.iconbox-style-6.icon-color-accent i.boxicon,.iconbox-style-7.icon-color-accent i.boxicon,.flip .icon-color-accent.card .back{background:#ff1931;} .latest-blog .blog-item .blog-overlay{background:#ff1931;} .latest-blog .blog-item .blog-pic i{color:#ff1931;} .latest-blog .blog-item h4 a:hover{color:#ff1931;} .progressbar .progress-percentage{background:#ff1931;} .wpb_widgetised_column .widget ul li a:hover{color:#ff1931;} .wpb_widgetised_column .widget ul li:hover:after{color:#ff1931;} .wpb_accordion .wpb_accordion_wrapper .ui-state-active .ui-icon{background-color:#ff1931;} .wpb_accordion .wpb_accordion_wrapper .ui-state-active.wpb_accordion_header a{color:#ff1931;} .wpb_accordion .wpb_accordion_wrapper .wpb_accordion_header a:hover,.wpb_accordion .wpb_accordion_wrapper .wpb_accordion_header a:hover .ui-state-default .ui-icon{color:#ff1931;} .wpb_accordion .wpb_accordion_wrapper .wpb_accordion_header:hover .ui-icon{background-color:#ff1931!important;} .wpb_content_element.wpb_tabs .wpb_tabs_nav li.ui-tabs-active{border-bottom-color:#ff1931;} .portfolio-item h4 a:hover{ color: #ff1931; } .portfolio-filters ul li a:hover { color: #ff1931; } .portfolio-filters ul li a.active { color: #ff1931; } .portfolio-overlay-icon .portfolio-overlay{ background: #ff1931; } .portfolio-overlay-icon i{ color: #ff1931; } .portfolio-overlay-effect .portfolio-overlay{ background: #ff1931; } .portfolio-overlay-name .portfolio-overlay{ background: #ff1931; } .portfolio-detail-attributes ul li a:hover{ color: #ff1931; } a.catimage:hover .catimage-text{ background: #ff1931; } /* WooCommerce */ .products li h3{font: 400 14px Open Sans, Arial, Helvetica, sans-serif; color: #777777;} .woocommerce .button.checkout-button{background:#ff1931;border-color:#ff1931;} .woocommerce .products .onsale{background:#ff1931;} .product .onsale{background:#ff1931;} button.single_add_to_cart_button:hover{background:#ff1931;} .woocommerce-tabs > ul > li.active a{color:#ff1931;border-bottom-color:#ff1931;} p.stars a:hover{background:#ff1931;} p.stars a.active,p.stars a.active:after{background:#ff1931;} .product_list_widget a{color:#ff1931;} .woocommerce .widget_layered_nav li.chosen a{color:#ff1931!important;} .woocommerce .widget_product_categories > ul > li.current-cat > a{color:#ff1931!important;} .woocommerce .widget_product_categories > ul > li.current-cat:after{color:#ff1931!important;} .woocommerce-message{ background: #ff1931; } .bbp-topics-front ul.super-sticky .bbp-topic-title:before, .bbp-topics ul.super-sticky .bbp-topic-title:before, .bbp-topics ul.sticky .bbp-topic-title:before, .bbp-forum-content ul.sticky .bbp-topic-title:before{color: #ff1931!important; } #subscription-toggle a:hover{ background: #ff1931; } .bbp-pagination-links span.current{ background: #ff1931; } div.wpcf7-mail-sent-ok,div.wpcf7-mail-sent-ng,div.wpcf7-spam-blocked,div.wpcf7-validation-errors{ background: #ff1931; } .wpcf7-not-valid{ border-color: #ff1931 !important;} .products .button.add_to_cart_button{ color: #ff1931!important; } .minti_list.color-accent li:before{ color: #ff1931!important; } .blogslider_text .post-categories li a{ background-color: #ff1931; } .minti_zooming_slider .flex-control-nav li .minti_zooming_slider_ghost { background-color: #ff1931; } .minti_carousel.pagination_numbers .owl-dots .owl-dot.active{ background-color: #ff1931; } .wpb_content_element.wpb_tour .wpb_tabs_nav li.ui-tabs-active, .color-light .wpb_content_element.wpb_tour .wpb_tabs_nav li.ui-tabs-active{ background-color: #ff1931; } .masonry_icon i{ color: #ff1931; } .woocommerce-MyAccount-navigation-link.is-active a{ color: #ff1931;} /* Special Font */ .font-special, .button, .counter-title, h6, .wpb_accordion .wpb_accordion_wrapper .wpb_accordion_header a, .pricing-plan .pricing-plan-head h3, a.catimage, .divider-title, button, input[type='submit'], input[type='reset'], input[type='button'], .vc_pie_chart h4, .page-404 h3, .minti_masonrygrid_item h4{ font-family: 'Montserrat', Arial, Helvetica, sans-serif; /*letter-spacing: 0px; font-weight: 400;*/} .ui-helper-reset{ line-height: 1.9; } /* User CSS from Theme Options */ #header #navigation > ul > li > a{ text-transform: uppercase; } #footer .widget h3{ text-transform: uppercase; letter-spacing: 1px; } #sidebar .widget h3{ text-transform: uppercase; letter-spacing: 1px; } #header #navigation > ul > li.megamenu > ul > li > a{ letter-spacing: 1px; font-size: 14px; } #header #navigation > li > a{ text-transform: uppercase; letter-spacing: 1px; } .postid-4815 .portfolio-detail-title, .postid-4770 .portfolio-detail-title{ display: none; } h6{ font-weight: 700; letter-spacing: 1px; text-transform: uppercase; } .font-special{ text-transform:uppercase; } .wpb_accordion .wpb_accordion_wrapper .wpb_accordion_header a{ text-transform: uppercase; } .pricing-plan .pricing-plan-head h3{ text-transform: uppercase; font-size: 16px; } .pricing-plan .pricing-price span.pricing-amount{ font-size:42px; font-weight: 300; } .customclass1 .social-icon a{ background: #efefef; color: #333333; } .customclass1 .social-icon a:hover{ background: #1cbac8; color: #ffffff; } @media only screen and (max-width: 959px) { @media only screen and (-webkit-min-device-pixel-ratio: 1), only screen and (min-device-pixel-ratio: 1) { .fontweight-300{ font-weight: 400 !important; } } } @media (max-width: 768px) { .hideundertablet{ display: none; } } .features-box img{ border-radius: 4px; box-shadow: 0 2px 0 0 rgba(0,0,0,.03); margin-bottom: -20px; } .borderbutton a{ border:1px solid #1cbac8 !important; padding: 10px 20px !important; margin-top: -11px !important; border-radius: 3px; margin-right: 15px !important; margin-left: 5px !important; color: #1cbac8 !important; } .borderbutton a:hover{ background: #333333 !important; border-color:#333333 !important; color:#ffffff !important; } #header.header-transparent .borderbutton a{ border: 1px solid rgba(255,255,255,0.5) !important; color: #ffffff !important; } .tp-caption a { color: #222222; border-bottom: 4px solid #1cbac8; } .tp-caption a:hover { color: #1cbac8; border-bottom-color: transparent; } .no-transform{ text-transform: none; } .copyright-text.copyright-col1 a img { vertical-align: middle; margin-left: 5px; } @media only screen and (max-width: 959px) { #header, .sticky-wrapper{display:none;} #mobile-header{display:inherit} }
</style>
	<meta name="generator" content="Powered by Slider Revolution 5.4.6.2 - responsive, Mobile-Friendly Slider Plugin for WordPress with comfortable drag and drop interface." />
	<script type="text/javascript">function setREVStartSize(e){
				try{ var i=jQuery(window).width(),t=9999,r=0,n=0,l=0,f=0,s=0,h=0;					
					if(e.responsiveLevels&&(jQuery.each(e.responsiveLevels,function(e,f){f>i&&(t=r=f,l=e),i>f&&f>r&&(r=f,n=e)}),t>r&&(l=n)),f=e.gridheight[l]||e.gridheight[0]||e.gridheight,s=e.gridwidth[l]||e.gridwidth[0]||e.gridwidth,h=i/s,h=h>1?1:h,f=Math.round(h*f),"fullscreen"==e.sliderLayout){var u=(e.c.width(),jQuery(window).height());if(void 0!=e.fullScreenOffsetContainer){var c=e.fullScreenOffsetContainer.split(",");if (c) jQuery.each(c,function(e,i){u=jQuery(i).length>0?u-jQuery(i).outerHeight(!0):u}),e.fullScreenOffset.split("%").length>1&&void 0!=e.fullScreenOffset&&e.fullScreenOffset.length>0?u-=jQuery(window).height()*parseInt(e.fullScreenOffset,0)/100:void 0!=e.fullScreenOffset&&e.fullScreenOffset.length>0&&(u-=parseInt(e.fullScreenOffset,0))}f=u}else void 0!=e.minHeight&&f<e.minHeight&&(f=e.minHeight);e.c.closest(".rev_slider_wrapper").css({height:f})					
				}catch(d){console.log("Failure at Presize of Slider:"+d)}
			};
	</script>
	<style type="text/css" data-type="vc_custom-css">.custom-hover-bg .minti_masonrygrid_item_overlay{
    background-color:rgba(255,25,47,0.88); }
	</style>
	<noscript><style type="text/css"> .wpb_animate_when_almost_visible { opacity: 1; }</style></noscript>
	
</head>
<body>
<!--	<div id="wspButton"></div>-->
	<?php include "menuLogo.html"; ?>
	<?php include "sec-Inicio.php"; ?>
	<?php include "sec-Compra-Venta.php"; ?>
	<?php include "sec-0km.php"; ?>
	<?php include "sec-Usados.php"; ?>
	<?php include "sec-Licencias.php"; ?>
	<?php include "sec-Contactos.php"; ?>
	<?php include "sec-Fotos.php"; ?>
	<?php include "sec-Footer.php"; ?>
	<?php include "sec-Menu3.php"; ?>
	<script src="/js/popper.min.js" >
	</script>
	<script src="/js/bootstrap.min.js" >
	</script>
	<script type="text/javascript">
	$(function() {
		$('#wspButton').floatingWhatsApp({
			phone: '5491125314698',
			popupMessage: 'Hola, en que podemos ayudarte?',
			message: '',
			showPopup: false,
			showOnIE: false,
			headerTitle: 'Bienvenido a Taxis Bazola!',
			headerColor: '#59d600',
			backgroundColor: '#59d600',
			buttonImage: '<img src="/img/whatsapp.svg" />',
			position: 'right', //Position: left | right,
		});
	});
	</script>
	<script type="text/javascript">
	$("[data-fancybox]").fancybox({});
	</script>	
	<script>
		$(function() {
			$("img.lazy").lazyload();
		});
	</script>		
</body>
</html>