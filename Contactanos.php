<?php
include "includes/templates/navbar.php"
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/TicketXPress/build/css/contactanos.css?v=1.6"> <!-- Archivo de estilos -->
</head>

<body>

    <div class="container">
        <h1>- - - CONTACTANOS - - - </h1>
        <!-- Sección de Facebook -->
        <div class="contact-section">
            <div id="carouselFacebook" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="./build/img/face1.png" class="d-block w-100" alt="Facebook Image 1">
                    </div>
                    <div class="carousel-item">
                        <img src="./build/img/face2.jpg" class="d-block w-100" alt="Facebook Image 2">
                    </div>
                    <div class="carousel-item">
                        <img src="./build/img/staff.jpg" class="d-block w-100" alt="Facebook Image 3">
                    </div>
                </div>
            </div>
            <div class="contact-text">
    <h2>Facebook</h2>
    <p>Encuéntranos en Facebook y mantente al día con nuestros nuevos lanzamientos y tips de cuidado personal. 💄</p>
    <p>Interacciona con nuestra comunidad y descubre recomendaciones de productos según tus necesidades.</p>
    <p>Forma parte de una red que comparte belleza, bienestar y experiencias reales en Bolivia. 📲</p>
</div>
</div>

<!-- Sección de Instagram -->
<div class="contact-section reverse">
    <div class="contact-text">
        <h2>Instagram</h2>
        <p>Síguenos en Instagram para ver fotos y videos de nuestros productos en acción. 📸</p>
        <p>Descubre contenido exclusivo, rutinas de skincare y demostraciones de maquillaje.</p>
        <p>¡Etiqueta a tus amigos y comparte tu experiencia con Beauty X Care usando #BeautyXCare! 🌟</p>
    </div>
    <div id="carouselInstagram" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="./build/img/insta1.png" class="d-block w-100" alt="Instagram Image 1">
            </div>
        </div>
    </div>
</div>

<!-- Sección de YouTube -->
<div class="contact-section">
    <div id="carouselYouTube" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="./build/img/ytb1.png" class="d-block w-100" alt="YouTube Image 1">
            </div>
        </div>
    </div>
    <div class="contact-text">
        <h2>YouTube</h2>
        <p>Suscríbete a nuestro canal para ver tutoriales, reseñas y contenido educativo sobre cuidado personal. 🎥</p>
        <p>Aprende más sobre cómo usar cada producto y descubre consejos para mejorar tu rutina diaria.</p>
        <p>Explora demostraciones, comparativas y contenido exclusivo de Beauty X Care. 🚀</p>
    </div>
</div>

<!-- Sección de Comunidad -->
<h1> - - - COMUNIDAD - - - </h1>
<div class="comment-box">
    <p>"Los productos de Beauty X Care transformaron mi rutina de skincare. ¡Resultados increíbles desde la primera semana!"</p>
    <p>- Carla Rodríguez</p>
</div>
<div class="comment-box">
    <p>"Amo la calidad de sus productos. Siempre compro mis cremas y serums aquí. ¡Totalmente recomendados!"</p>
    <p>- Andrea Salinas</p>
</div>
<div class="comment-box">
    <p>"El servicio al cliente es excelente. Me ayudaron a elegir el producto ideal para mi tipo de piel."</p>
    <p>- Diego Morales</p>
</div>

<br><br>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php
include "includes/templates/footer.php"
?>
