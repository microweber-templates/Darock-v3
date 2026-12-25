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
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Darock</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Titillium+Web:wght@300;400;600;700&family=Lato:wght@300;400;700&display=swap">
    <link rel="stylesheet" href="{{ asset('packages/microweber-css-framework-bootstrap/css/mw-framework.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ template_asset('css/darock.css') }}?v=rock2">
    <link rel="stylesheet" href="{{ template_asset('design-styles/design-vars.css') }}" id="mw-template-design-vars-child" media="all">
</head>
<body class="Darock">
<div class="darock-shell">

    <header class="darock-header">
        <a class="darock-brand" href="{{ site_url() }}">
            <svg class="darock-brand-mark" viewBox="0 0 100 62" aria-hidden="true" focusable="false">
                <path fill="#d9d9d9" d="M0 50a50 50 0 0 1 100 0v12l-14-13-8 7-16-22-10 12-9-9-12 16-8-6-23 15z"/>
            </svg>
            <span class="darock-brand-word">Rock</span>
        </a>
        <div class="edit" rel="global" field="darock-under-logo"></div>
        <hr>
        <nav class="darock-nav" aria-label="Primary">
            <module type="menu" name="header_menu" template="simple" id="header-main-menu"/>
        </nav>
    </header>

    <main class="darock-content">
        <div class="edit" rel="content" field="content">

            <section class="darock-gallery row">
                <article class="darock-card col-md-4 col-sm-6">
                    <span class="darock-card-image" style="background-image:url('{{ template_asset('img/gallery-1.jpg') }}')"></span>
                    <span class="darock-card-title">The Rock</span>
                </article>
                <article class="darock-card col-md-4 col-sm-6">
                    <span class="darock-card-image" style="background-image:url('{{ template_asset('img/gallery-wide.jpg') }}')"></span>
                    <span class="darock-card-title">Pure Nature</span>
                </article>
                <article class="darock-card col-md-4 col-sm-6">
                    <span class="darock-card-image" style="background-image:url('{{ template_asset('img/gallery-1.jpg') }}')"></span>
                    <span class="darock-card-title">Wild Animals</span>
                </article>
                <article class="darock-card col-md-4 col-sm-6">
                    <span class="darock-card-image" style="background-image:url('{{ template_asset('img/gallery-wide.jpg') }}')"></span>
                    <span class="darock-card-title">Art</span>
                </article>
                <article class="darock-card col-md-4 col-sm-6">
                    <span class="darock-card-image" style="background-image:url('{{ template_asset('img/gallery-1.jpg') }}')"></span>
                    <span class="darock-card-title">Design</span>
                </article>
                <article class="darock-card col-md-4 col-sm-6">
                    <span class="darock-card-image" style="background-image:url('{{ template_asset('img/gallery-wide.jpg') }}')"></span>
                    <span class="darock-card-title">Cool Stuff</span>
                </article>
            </section>

        </div>
    </main>

    <footer class="darock-footer">
        <div class="edit" rel="global" field="darock-footer">
            <div class="darock-footer-row">
                <span>Create Website with Microweber</span>
                <a href="{{ site_url('admin') }}" class="admin-login">Admin Login</a>
            </div>
        </div>
    </footer>

</div>
<script>
/* darock-nav active state: flag the link that matches the current URL */
(function () {
    var here = window.location.href.replace(/\/+$/, '');
    document.querySelectorAll('.darock-nav a').forEach(function (link) {
        var href = (link.getAttribute('href') || '').replace(/\/+$/, '');
        if (href && href === here) {
            link.classList.add('active');
        }
    });
})();
</script>
</body>
</html>
