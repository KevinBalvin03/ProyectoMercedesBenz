<?php

    session_start();

    if(!isset($_SESSION['usuario'])){
        echo '
        <script>
            alert("Por favor debes iniciar sesion");
            window.location = "index.php";

        </script>
        ';
    //   header("location: index.php");
        session_destroy();
      die();
    }

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MERCESDES BENZ</title>
    <link rel="shortcut icon" href="./images/Mercedes-Logo.svg.png" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/normalize.css">
    <link rel="stylesheet" href="assets/css/estilos.css">
    <meta name="theme-color" content="#2091F9">
    <meta name="title" content="Aprende CSS desde cero">
    <meta name="description"
        content="Hola, soy una descripción que verás cuando busques algo de mi temática en Google.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://alexcgdesign.github.io">
    <meta property="og:title" content="Aprende CSS desde cero">
    <meta property="og:description"
        content="Hola, soy una descripción que verás cuando busques algo de mi temática en Google.">
    <meta property="og:image" content="https://alexcgdesign.github.io/images/css.jpg">
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://www.jordanalex.com/">
    <meta property="twitter:title" content="Aprende CSS desde cero">
    <meta property="twitter:description"
        content="Hola, soy una descripción que verás cuando busques algo de mi temática en Google.">
    <meta property="twitter:image" content="https://alexcgdesign.github.io/images/css.jpg">
</head>

<body>
<?php echo "<!-- Estoy en MERCEDES.PHP -->"; ?>
    <header class="hero">
        <nav class="nav container">
            <div class="nav__logo">
                <h2 class="nav__title">MERCEDES BENZ</h2>
            </div>

            <ul class="nav__link nav__link--menu">
                <li class="nav__items">
                    <a href="/mercedesIndex.php" class="nav__links">Inicio</a>
                </li>
                <li class="nav__items">
                    <a href="https://www.mercedes-benz.com.co/nuestra-historia" class="nav__links" target="_blank">Acerca de</a>
                </li>
                <li class="nav__items">
                    <a href="https://www.mboflaredo.com/contact-us/" class="nav__links" target="_blank">Contacto</a>
                </li>
                <li class="nav__items">
                    <a href="https://www.mercedes-benz.com.co/comerciales" class="nav__links" target="_blank">Comercio</a>
                </li>
                <li class="nav__items">
                    <a href="php/cerrar_sesion.php" class="nav__links">Cerrar Sesion</a>
                </li>

                <img src="./images/close.svg" class="nav__close">
            </ul>
    </header>

    </nav>

    <div class="contenedorHeaderSegundo">
        <section class="hero__container container">
            <h1 class="hero__title">Innovación, lujo y excelencia en cada detalle.</h1>
            <p class="hero__paragraph">Descubre el lujo, diseño y confort que la Estrella Alemana tiene para ti</p>
            <a href="https://www.mercedes-benz.com.co/" target="_blank" class="cta">Conoce mas</a>
        </section>
    </div>

    <main>
        <section class="container about">
            <h2 class="subtitle">¿Qué encontrarás en Mercedes-Benz?</h2>
            <p class="about__paragraph">El lujo, la innovación y la seguridad alemana que marcan la diferencia en cada
                modelo.</p>

            <div class="about__main">
                <article class="about__icons">

                    <img src="assets/images/diseñoIcon.png" class="about__icon">
                    <h3 class="about__title">Diseño Vanguardista</h3>
                    <p class="about__paragrah">Líneas elegantes, interiores premium y acabados que reflejan
                        exclusividad.</p>
                </article>

                <article class="about__icons">
                    <img src="assets/images/tecnologiaIcon.jpg" class="about__icon">
                    <h3 class="about__title">Tecnología e Innovación</h3>
                    <p class="about__paragrah">Sistemas inteligentes de asistencia, conectividad avanzada y eficiencia
                        en cada detalle.</p>
                </article>

                <article class="about__icons">
                    <img src="assets/images/SeguridadIcon.png" class="about__icon">
                    <h3 class="about__title">Seguridad de Referencia</h3>
                    <p class="about__paragrah">Reconocida mundialmente por integrar los más altos estándares y premios
                        en protección al conductor y pasajeros.</p>
                </article>
            </div>
        </section>

        <section class="knowledge">
            <div class="knowledge__container container">
                <div class="knowledege__texts">
                    <h2 class="subtitle">¡Nuevo! Mercedes-AMG GT: prezzo</h2>
                    <p class="knowledge__paragraph">Vive la experiencia de conducir un auténtico deportivo de élite. El
                        AMG GT combina la ingeniería alemana con un diseño imponente y un rendimiento que acelera el
                        corazón.</p>
                    <a href="https://www.mercedes-benz.com.co/amg" target="_blank" class="cta">Mira mas de cerca </a>

                </div>

                <figure class="knowledge__picture">
                    <img src="assets/images/mercedesprezzo.jpg" class="knowledge__img">
                </figure>
            </div>
        </section>

        <section class="price container">
            <h2 class="subtitle">Los mas vendidos</h2>

            <div class="price__table">
                <div class="price__element">
                    <p class="price__name">~57,933 unidades</p>
                    <h3 class="price__price">Mercedes-Benz GLE</h3>
                    <div class="price_img_container">
                        <img class="price_img_mercedes" src="assets/images/MercedesBenzGLE.webp" alt="">
                    </div>
                    <div class="price__items">
                        <p class="price__features">SUV mediano de lujo.</p>
                        <p class="price__features">Confort, tracción en las cuatro ruedas, opciones híbridas y
                            deportivas AMG.</p>
                    </div>

                    <a href="https://www.mercedes-benz.com.co/gle" class="price__cta" target="_blank">Conoce mas</a>
                </div>

                <div class="price__element price__element--best">
                    <p class="price__name">~238,000 unidades</p>
                    <h3 class="price__price">Mercedes-Benz GLC</h3>
                    <div class="price_img_container">
                        <img class="price_img_mercedes" src="assets/images/MercedesBenzGLC.jpeg" alt="">
                    </div>
                    <div class="price__items">
                        <p class="price__features">SUV compacto de lujo</p>
                        <p class="price__features">Diseño elegante, tecnología avanzada, eficiencia de combustible.</p>
                    </div>

                    <a href="https://www.mercedes-benz.com.co/glc" class="price__cta" target="_blank">Conoce mas</a>
                </div>


                <div class="price__element">
                    <p class="price__name">~40,322 unidades</p>
                    <h3 class="price__price">Mercedes-Benz G-Class</h3>
                    <div class="price_img_container">
                        <img class="price_img_mercedes" src="assets/images/MercedesBenzClassG.jpg" alt="">
                    </div>
                    <div class="price__items">
                        <p class="price__features">SUV de lujo todoterreno</p>
                        <p class="price__features">Diseño icónico, capacidades off-road excepcionales, versiones AMG de
                            alto rendimiento.</p>
                    </div>

                    <a href="https://www.mercedes-benz.com.co/clase-g" class="price__cta" target="_blank">Conoce mas</a>
                </div>


            </div>
        </section>

        <section class="testimony">
            <div class="testimony__container container">
                <img src="assets/images/leftarrow.svg" class="testimony__arrow" id="before">

                <section class="testimony__body testimony__body--show" data-id="1">
                    <div class="testimony__texts">
                        <h2 class="subtitle">Mi nombre es Ana Alexander, <span class="testimony__course">cliente desde
                                2018</span></h2>
                        <p class="testimony__review">" Mi Mercedes-Benz es más que un simple auto, es una extensión de
                            mi hogar y mi oficina. La tecnología y el confort son de otro nivel, y me hacen sentir
                            segura y tranquila en cada uno de mis viajes. La calidad de los materiales y la atención a
                            cada detalle reflejan la excelencia de la marca. No podría estar más satisfecha con mi
                            decisión. "</p>
                    </div>

                    <figure class="testimony__picture">
                        <img src="assets/images/face.jpg" class="testimony__img">
                    </figure>
                </section>

                <section class="testimony__body" data-id="2">
                    <div class="testimony__texts">
                        <h2 class="subtitle">Mi nombre es Alejandra Perez, <span class="testimony__course">cliente desde
                                2020.</span></h2>
                        <p class="testimony__review">" Comprar mi Mercedes-Benz ha sido una de las mejores inversiones
                            que he hecho. Es la combinación perfecta entre un diseño de lujo y una conducción potente y
                            suave. Cada vez que lo enciendo, siento la calidad y la ingeniería alemana que lo distingue.
                            La experiencia en el concesionario fue increíble, y el seguimiento post-venta me ha
                            demostrado que, más que un cliente, soy parte de una familia. Estoy completamente enamorada
                            de mi vehículo "</p>
                    </div>

                    <figure class="testimony__picture">
                        <img src="assets/images/face2.jpg" class="testimony__img">
                    </figure>
                </section>

                <section class="testimony__body" data-id="3">
                    <div class="testimony__texts">
                        <h2 class="subtitle">Mi nombre es Daniel Arteaga, <span class="testimony__course">cliente desde
                                2020.</span></h2>
                        <p class="testimony__review">" Llevo más de 4 años confiando en Mercedes-Benz y la razón es
                            simple: la calidad y el servicio son inigualables. Cada modelo que he tenido ha superado mis
                            expectativas en desempeño y elegancia. La atención en el servicio técnico es impecable y
                            siempre me hacen sentir como una prioridad. Para mí, no hay otra marca en el mercado que
                            ofrezca este nivel de prestigio y confianza. "</p>
                    </div>

                    <figure class="testimony__picture">
                        <img src="assets/images/face3.jpg" class="testimony__img">
                    </figure>
                </section>

                <section class="testimony__body" data-id="4">
                    <div class="testimony__texts">
                        <h2 class="subtitle">Mi nombre es Kevin Ramirez, <span class="testimony__course">cliente desde
                                2015.</span></h2>
                        <p class="testimony__review">" Mi experiencia con Mercedes-Benz ha superado todas las
                            expectativas. Desde la primera vez que entré al concesionario, el servicio al cliente fue
                            excepcional y la calidad de los vehículos es inigualable. Cada viaje es una muestra de
                            elegancia, innovación y seguridad. La confiabilidad y el desempeño de mi vehículo me han
                            convencido de que tomé la mejor decisión. Simplemente no hay comparación. "</p>
                    </div>

                    <figure class="testimony__picture">
                        <img src="assets/images/face4.jpg" class="testimony__img">
                    </figure>
                </section>


                <img src="assets/images/rightarrow.svg" class="testimony__arrow" id="next">
            </div>
        </section>

        <section class="questions container">
            <h2 class="subtitle">Preguntas frecuentes</h2>

            <section class="questions__container">
                <article class="questions__padding">
                    <div class="questions__answer">
                        <h3 class="questions__title">¿Por qué elegir Mercedes-Benz en lugar de otras marcas de lujo?
                            <span class="questions__arrow">
                                <img src="assets/images/arrow.svg" class="questions__img">
                            </span>
                        </h3>

                        <p class="questions__show">Mercedes-Benz es sinónimo de prestigio, innovación y confiabilidad.
                            Cada vehículo está diseñado para ofrecer una experiencia de conducción única, donde el
                            confort y la seguridad van de la mano con la última tecnología automotriz. A diferencia de
                            otras marcas, Mercedes-Benz no solo entrega un automóvil, sino un estilo de vida que refleja
                            elegancia, alto rendimiento y durabilidad.</p>
                    </div>
                </article>

                <article class="questions__padding">
                    <div class="questions__answer">
                        <h3 class="questions__title">¿Qué tecnologías de seguridad incluye cada modelo?
                            <span class="questions__arrow">
                                <img src="assets/images/arrow.svg" class="questions__img">
                            </span>
                        </h3>

                        <p class="questions__show">La seguridad es un pilar fundamental en Mercedes-Benz. Por eso, sus
                            vehículos cuentan con sistemas de asistencia inteligentes como frenado automático de
                            emergencia, control de ángulo muerto, asistente de mantenimiento de carril y cámaras de
                            visión 360°. Además, la marca incorpora el innovador sistema PRE-SAFE®, que detecta
                            situaciones de riesgo antes de que ocurran y prepara el vehículo para proteger a los
                            ocupantes, brindando una tranquilidad incomparable en cada viaje.</p>
                    </div>
                </article>

                <article class="questions__padding">
                    <div class="questions__answer">
                        <h3 class="questions__title">¿Qué servicios postventa y garantías ofrece la marca?
                            <span class="questions__arrow">
                                <img src="assets/images/arrow.svg" class="questions__img">
                            </span>
                        </h3>

                        <p class="questions__show">Al adquirir un Mercedes-Benz, el cliente obtiene mucho más que un
                            vehículo. La marca ofrece un completo respaldo con programas de mantenimiento en talleres
                            autorizados, repuestos originales, garantía extendida y asistencia en carretera disponible
                            24/7. Todo esto garantiza que la experiencia de conducir un Mercedes-Benz se mantenga
                            intacta con el paso de los años, protegiendo la inversión y asegurando que el vehículo
                            conserve su rendimiento, valor y exclusividad</p>
                    </div>
                </article>
            </section>

            <section class="questions__offer">
                <h2 class="subtitle">¿Estás listo para obtener tu Mercedes?</h2>
                <p class="questions__copy">
                    Te esperamos para asesorarte en cada detalle, resolver tus dudas y acompañarte en la elección del
                    Mercedes-Benz perfecto para ti.
                </p>

                <a href="https://www.mercedes-benz.com.co/pasajeros" class="cta" target="_blank">Adelante</a>
            </section>
        </section>
    </main>

    <button id="btnTop" title="Volver arriba">⬆</button>

    <footer class="footer">
        <section class="footer__container container">
            <nav class="nav nav--footer">
                <h2 class="footer__title">MERCEDES BENZ</h2>

                <ul class="nav__link nav__link--footer">
                    <li class="nav__items">
                        <a href="/mercedesIndex.php" class="nav__links">Inicio</a>
                    </li>
                    <li class="nav__items">
                        <a href="https://www.mercedes-benz.com.co/nuestra-historia" class="nav__links" target="_blank">Acerca de</a>
                    </li>
                    <li class="nav__items">
                        <a href="https://www.mboflaredo.com/contact-us/" class="nav__links" target="_blank">Contacto</a>
                    </li>
                    <li class="nav__items">
                        <a href="https://www.mercedes-benz.com.co/comerciales" class="nav__links" target="_blank">Comercio</a>
                    </li>
                </ul>
            </nav>

            <form class="footer__form">
            <!-- action="https://formspree.io/f/mknkkrkj" method="POST" -->
                <h2 class="footer__newsletter">Suscribete a la newsletter</h2>

                <div class="footer__inputs">
                    <label class="footer__label" for="nombre">Nombre: </label>
                    <input type="text" id="nombre" name="nombre" placeholder="Nombre" class="footer__input">
                </div>

                <div class="footer__inputs">
                    <label class="footer__label" for="correo">  Correo: </label>
                    <input type="text" id="correo" name="correo" placeholder="Email" class="footer__input">
                </div>

                <div class="footer__inputs">
                    <label class="footer__label" for="telefono">Numero: </label>
                    <input type="number" id="telefono" name="telefono" placeholder="Numero" class="footer__input">
                </div>

                <div class="footer__inputs">
                    <label class="footer__label" for="direccion">Direccion: </label>
                    <input type="text" id="direccion" name="direccion" placeholder="Direccion" class="footer__input">
                </div>
                
                <div class="footer__inputs">
                    <button type="submit" class="footer__submit">Regístrate</button>
                </div>

            </form>
        </section>

        <section class="footer__copy container">
            <div class="footer__social">
                <a target="_blank" href="https://web.facebook.com/MercedesBenzColombia?_rdc=1&_rdr#"
                    class="footer__icons"  target="_blank" ><img src="assets/images/facebook.svg" class="footer__img"></a>
                <a target="_blank" href="https://x.com/mercedesbenzcol?lang=es" class="footer__icons"  target="_blank" ><img
                        src="assets/images/twitter.svg" class="footer__img"></a>
                <a target="_blank" href="https://www.youtube.com/channel/UCXSqRExr_FsEpABn5a3iATg"
                    class="footer__icons"  target="_blank" ><img src="assets/images/youtube.svg" class="footer__img"></a>
            </div>

            <h3 class="footer__copyright">Derechos reservados &copy; Copyright 2025</h3>
        </section>
    </footer>   
    <script src="assets/js/slider.js"></script>
    <script src="assets/js/questions.js"></script>
    <script src="assets/js/menu.js"></script>
    <script src="assets/js/botonUp.js"></script>
</body>

</html>