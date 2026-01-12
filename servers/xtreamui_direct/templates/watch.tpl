<!-- <link href="modules/servers/xtreamui_direct/templates/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet"> -->
<!-- Custom fonts for this template-->
<!-- <link href="modules/servers/xtreamui_direct/templates/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css"> -->
<!-- Custom styles for this template-->
<link href="modules/servers/xtreamui_direct/templates/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
<link href="modules/servers/xtreamui_direct/templates/css/osahan.css" rel="stylesheet">
<link href="modules/servers/xtreamui_direct/templates/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
<!-- Owl Carousel -->
<link rel="stylesheet" href="modules/servers/xtreamui_direct/templates/vendor/owl-carousel/owl.carousel.css">
<link rel="stylesheet" href="modules/servers/xtreamui_direct/templates/vendor/owl-carousel/owl.theme.css">

<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/clappr@latest/dist/clappr.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/clappr.chromecast-plugin/latest/clappr-chromecast-plugin.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/gh/clappr/clappr-level-selector-plugin@latest/dist/level-selector.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/gh/mokoshalb/clappr-ads/ads.js"></script>
<script type="text/javascript" src="modules/servers/xtreamui_direct/templates/js/player-error.js"></script>

<nav id="watch-nav" class="navbar navbar-expand navbar-light bg-white static-top osahan-nav sticky-top" style="margin-bottom:0px;">
    &nbsp;&nbsp;
    <button class="btn btn-link btn-sm text-secondary order-1 order-sm-0" id="sidebarToggle">
    <i class="fas fa-bars"></i>
    </button> &nbsp;&nbsp;
    <!--<a class="navbar-brand mr-1" href="/"><img class="img-fluid" alt="" src="img/logo.png"></a>-->
     <!--Navbar Search -->
    <div class="d-none d-md-inline-block form-inline ml-auto mr-0 mr-md-5 my-2 my-md-0 osahan-navbar-search" style="z-index:9999">
       <div class="input-group">
          <input type="text" class="form-control search" onkeyup="bait(this)" placeholder="Search for...">
          <div class="input-group-append">
            <button class="btn btn-light sort" type="button">
            <i class="fas fa-search"></i>
            </button>
          </div>
       </div>
    </div>
    <!-- Navbar -->
    <!-- <ul class="navbar-nav ml-auto ml-md-0 osahan-right-navbar">
       <li class="nav-item mx-1">
          <a class="nav-link" href="">
          <i class="fas fa-plus-circle fa-fw"></i>
          Upload New Playlist
          </a>
       </li>
    </ul> -->
 </nav>


<div id="wrapper">
<div id="lists">
  <ul id="list" class="sidebar navbar-nav list">
    {foreach from=$items item=item}
    <li class="nav-item">
      <a
        class="channel nav-link"
        data-value="{$item['tvmedia']}"
        href="javascript:void(0);"
        >{$item['tvtitle']}</a
      >
    </li>
    {/foreach}
  </ul>
</div>
<div id="content-wrapper">
  <div class="container-fluid pb-0" style="padding-top:0px !important;">

    <div class="top-mobile-search">
      <div class="row">
        <div class="col-md-12">
          <form class="mobile-search">
            <div class="input-group">
              <input
                type="text"
                placeholder="Search for..."
                class="form-control"
              />
              <div class="input-group-append">
                <button type="button" class="btn btn-dark">
                  <i class="fas fa-search"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="video-block section-padding">
      <div class="row">
        <div class="col-md-12" style="padding-left: 0px; padding-right: 0px;">
          <div id="moko"></div>
          <script>
            var playerElement = document.getElementById("moko");
            var player = new Clappr.Player({
              source: "{$item['tvmedia']}",
              //mimeType: 'application/x-mpegURL',
              width: "100%",
              height: "calc(100vh - 50px)",
              autoPlay: false,
              watermark: "",
              watermarkLink: "",
              position: "bottom-right",
              mediacontrol: { seekbar: "#00FF00", buttons: "#FFFFFF" },
              mute: false,
              gaAccount: "",
              disableErrorScreen: true, // Disable the internal error screen plugin
              plugins: [
                ChromecastPlugin,
                ErrorPlugin,
                LevelSelector,
                ClapprAds
              ],
              chromecast: {
                appId: "9DFB77C0",
                contentType: "video/m3u8",
                media: {
                  type: ChromecastPlugin.None,
                  title: "IPTV",
                  subtitle: "IPTV Streaming Service"
                }
              },
              errorPlugin: {
                onRetry: function(e) {}
              },
              // ads: {
              //   preRoll: {
              //     src: "",
              //     skip: true,
              //     timeout: 0,
              //     link: ""
              //   },
              //   text: {
              //     wait: "Wait % seconds...",
              //     skip: "Skip >>>"
              //   }
              // },
              disableVideoTagContextMenu: true,
              playbackNotSupportedMessage: "Your browser is not supported."
            });
            player.attachTo(playerElement);
          </script>
        </div>
      </div>
    </div>
  </div>
</div>
</div>

<script src="modules/servers/xtreamui_direct/templates/vendor/jquery/jquery.min.js"></script>
<script src="modules/servers/xtreamui_direct/templates/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- Core plugin JavaScript-->
<script src="modules/servers/xtreamui_direct/templates/vendor/jquery-easing/jquery.easing.min.js"></script>
<!-- Owl Carousel -->
<script src="modules/servers/xtreamui_direct/templates/vendor/owl-carousel/owl.carousel.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/list.js/1.5.0/list.min.js"></script>
<!-- Custom scripts for all pages-->
<script src="modules/servers/xtreamui_direct/templates/js/custom.js"></script>

<script>
$(document).ready(function() {
  $('#watch-nav').appendTo('body');
  $('#wrapper').appendTo('body');
  $('body').attr('id','page-top');
})
</script>
