<?php

/*

type: layout
content_type: static
name: Home
position: 2
description: Home layout

*/

?>
<!DOCTYPE html>
<html lang="en" prefix="og: http://ogp.me/ns#">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {!! meta_tags_head() !!}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Titillium+Web:wght@300;400;600;700&family=Lato:wght@300;400;700&display=swap">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}">
    <link rel="stylesheet" href="{{ template_asset('css/darock.css') }}?v=1">
</head>
<body class="Darock">
<div id="main-container">

    <header id="header">
        <div class="container">
            <div class="text-center">
                <div class="darock-logo">
                    <module type="logo" id="logo"/>
                </div>
                <div class="edit darock-under-logo" rel="global" field="darock_under_logo"><!-- DRAG HERE --></div>
                <hr>
                <span id="mobile-menu"><span></span><span></span><span></span><span></span></span>
                <span id="mobilemenuclose"><span class="mw-icon-close">&times;</span></span>
                <nav id="header-main-menu" aria-label="Primary">
                    <module type="menu" template="default" id="darock-header-menu"/>
                </nav>
                <div id="header-cart">
                    <module type="shop/cart" template="small" id="darock-header-cart"/>
                </div>
            </div>
        </div>
    </header>

    <main id="content-holder">
        <div class="edit main-content" data-layout-container rel="content" field="content">
            <module type="layouts" template="skin-1"/>
        </div>
    </main>

    <footer id="footer">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6" id="copyright">
                    <div class="edit darock-copyright" rel="global" field="darock_copyright">
                        <span>&copy; All Rights Reserved.</span>
                    </div>
                </div>
                <div class="col-md-6 text-md-end" id="powered">
                    <a href="{{ site_url('admin') }}" class="admin-login">Admin Login</a>
                </div>
            </div>
        </div>
    </footer>

</div>

<script>
    (function () {
        var body = document.body;
        var open = document.getElementById('mobile-menu');
        var close = document.getElementById('mobilemenuclose');
        if (open) {
            open.addEventListener('click', function () {
                body.classList.add('mobile-visible');
            });
        }
        if (close) {
            close.addEventListener('click', function () {
                body.classList.remove('mobile-visible');
            });
        }
        var menu = document.getElementById('header-main-menu');
        if (menu) {
            menu.addEventListener('click', function (event) {
                if (event.target.closest('a')) {
                    body.classList.remove('mobile-visible');
                }
            });
        }
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                body.classList.remove('mobile-visible');
            }
        });
    })();
</script>

</body>
</html>
