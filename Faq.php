<?php
include "includes/templates/navbar.php"
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <!-- <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> -->

    <link rel="stylesheet" href="/TicketXPress/build/css/faq.css?v=1.15" />
    <title>FAQ - TicketXPress</title>
</head>

<body>
    <h1>- - - PREGUNTAS FRECUENTES - - - </h1>
    <div class="container-fluid">
        
        <div class="faq-container">
            <div class="faq-image">
                <img src="/TicketXPress/build/img/faq.png" alt="FAQ"> <!--CAMBIAR EL COLOR DE LA IMAGEN EL SIGNO DE INTERROGACION-->
            </div>
            
            <div class="container">

                <div class="tab">
                    <input type="radio" name="acc" id="acc1">
                    <label for="acc1">
                        <h2>01</h2>
                        <h3>¿Cómo puedo comprar productos en Beauty X Care?</h3>
                    </label>
                    <div class="content">
                        <p>Para realizar una compra, simplemente elige los productos que deseas, agrégalos al carrito, completa tus datos y finaliza el pago de manera segura. Una vez confirmado el pedido, recibirás un correo con los detalles de tu compra.</p>
                    </div>
                </div>

                <div class="tab">
                    <input type="radio" name="acc" id="acc2">
                    <label for="acc2">
                        <h2>02</h2>
                        <h3>¿Los productos de Beauty X Care son seguros y originales?</h3>
                    </label>
                    <div class="content">
                        <p>Sí, todos nuestros productos son 100% originales y están fabricados bajo estrictos estándares de calidad. Además, trabajamos con proveedores certificados para garantizar la seguridad y autenticidad de cada artículo.</p>
                    </div>
                </div>

                <div class="tab">
                    <input type="radio" name="acc" id="acc3">
                    <label for="acc3">
                        <h2>03</h2>
                        <h3>¿Qué hago si mi pedido no llega o presenta un problema?</h3>
                    </label>
                    <div class="content">
                        <p>Si tu pedido no llega en el tiempo indicado o presenta algún inconveniente, revisa el correo con la confirmación de envío. Si aún no tienes novedades, contáctanos a través del formulario de soporte y te ayudaremos lo antes posible.</p>
                    </div>
                </div>

                <div class="tab">
                    <input type="radio" name="acc" id="acc4">
                    <label for="acc4">
                        <h2>04</h2>
                        <h3>¿Puedo solicitar un cambio o devolución de un producto?</h3>
                    </label>
                    <div class="content">
                        <p>Los cambios o devoluciones pueden realizarse siempre que el producto esté sin uso y en su empaque original. Las políticas dependen del tipo de artículo. Para más información, revisa nuestra sección de términos y condiciones o comunícate con nuestro equipo de atención.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>


    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap JS and dependencies -->
    <?php
    include "includes/templates/footer.php"
    ?>