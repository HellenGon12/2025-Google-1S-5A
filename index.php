<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Comercio Universitario Transacción Interna</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        header {
            width: 100%;
            text-align: center;
            margin-bottom: 20px;
        }

        h1 {
            color: #333;
            font-size: 2.5em;
        }
        
        nav {
            background-color: #333;
            width: 100%;
            display: flex;
            justify-content: center;
            padding: 10px 0;
            border-radius: 8px;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            padding: 10px 20px;
            margin: 0 10px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        nav a:hover {
            background-color: #575757;
        }
        
        /* Contenido de la pagina */
        .content-section {
            width: 90%;
            max-width: 1200px;
            margin-top: 20px;
        }

        .content-section h2 {
            text-align: center;
            color: #555;
            font-size: 2em;
            margin-bottom: 20px;
        }

        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }
        
        /* Estilos específicos para historias de usuario */
        .card-user-story .card-header {
            font-size: 1.2em;
            font-weight: bold;
            color: #555;
            margin-bottom: 10px;
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
        }
        
        .card-user-story .card-body p {
            margin: 5px 0;
            line-height: 1.5;
        }
        
        .card-user-story .card-body .keyword {
            font-weight: bold;
            color: #007BFF;
        }

        /* Estilos específicos para diseño de interfaces */
        .card-design-interface {
            text-align: center;
        }

        .card-design-interface img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        
        .card-design-interface .card-description {
            font-style: italic;
            color: #777;
            margin-bottom: 5px;
        }

        .card-design-interface .card-author {
            font-weight: bold;
            color: #333;
        }

    </style>
</head>
<body>

    <header>
        <h1>Sistema de Comercio Universitario Transacción Interna</h1>
        <nav>
            <a href="#" onclick="showSection('user-stories')">Historias de usuario</a>
            <a href="#" onclick="showSection('interfaces')">Diseño de interfaces</a>
        </nav>
    </header>

    <main class="content-section" id="main-content">
        </main>
    
    <script>
        const userStoriesHTML = `
            <h2>Historias de usuario</h2>
            <div class="cards-grid">
                <div class="card card-user-story" style="background-color: lightblue;">
                    <div class="card-header">Gonzales Olarte Hellen</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> administrador del proyecto,</p>
                        <p><span class="keyword">Quiero</span> recopilar requerimientos de los usuarios,</p>
                        <p><span class="keyword">Para</span> definir correctamente el alcance del e-commerce.</p>
                    </div>
                </div>

                <div class="card card-user-story">
                    <div class="card-header">Gonzales Olarte Hellen</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> diseñador de sistemas,</p>
                        <p><span class="keyword">Quiero</span> modelar la base de datos,</p>
                        <p><span class="keyword">Para</span> organizar la información de productos, usuarios y compras.</p>
                    </div>
                </div>

                <div class="card card-user-story">
                    <div class="card-header">Gonzales Olarte Hellen</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante</p>
                        <p><span class="keyword">Quiero</span> poder registrarme con mi correo institucional,</p>
                        <p><span class="keyword">Para</span>acceder a los beneficios de la tienda universitaria.</p>
                    </div>
                </div>
                
                <div class="card card-user-story">
                    <div class="card-header">Gonzales Olarte Hellen</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> poder iniciar sesión con mis credenciales,</p>
                        <p><span class="keyword">Para</span> entrar a la aplicación de manera segura.</p>
                    </div>
                </div>

                <div class="card card-user-story">
                    <div class="card-header">Gonzales Olarte Hellen</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> usuario,</p>
                        <p><span class="keyword">Quiero</span> poder recuperar mi contraseña,</p>
                        <p><span class="keyword">Para</span> no perder el acceso a mi cuenta.</p>
                    </div>
                </div>
                
                <div class="card card-user-story">
                    <div class="card-header">Canga Valencia Bianka</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> administrador,</p>
                        <p><span class="keyword">Quiero</span> registrar productos en la base de datos,</p>
                        <p><span class="keyword">Para</span> ofrecerlos en la tienda.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Canga Valencia Bianka</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> administrador,</p>
                        <p><span class="keyword">Quiero</span> poder actualizar o eliminar productos,</p>
                        <p><span class="keyword">Para</span> mantener el catálogo al día.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Canga Valencia Bianka</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> ver el catálogo de productos,</p>
                        <p><span class="keyword">Para</span> conocer la oferta disponible.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Canga Valencia Bianka</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> filtrar productos por categoría (libros, ropa, útiles),</p>
                        <p><span class="keyword">Para</span> encontrar lo que necesito más rápido.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Canga Valencia Bianka</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> añadir productos al carrito,</p>
                        <p><span class="keyword">Para</span> organizar mis compras antes de pagar.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Vasquez Cortes Vianka</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> ver un resumen de mi carrito,</p>
                        <p><span class="keyword">Para</span> revisar el costo total y cantidades.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Vasquez Cortes Vianka</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> eliminar productos de mi carrito,</p>
                        <p><span class="keyword">Para</span> ajustar mi compra antes del pago.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Vasquez Cortes Vianka</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span>poder pagar con tarjeta, transferencia o efectivo,</p>
                        <p><span class="keyword">Para</span> elegir el método más conveniente.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Vasquez Cortes Vianka</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> recibir una confirmación de compra,</p>
                        <p><span class="keyword">Para</span> asegurarme de que mi pedido fue registrado.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Vasquez Cortes Vianka</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> hacer seguimiento de mi pedido,</p>
                        <p><span class="keyword">Para</span> saber en qué estado se encuentra.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Vargas Toral Josué</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> Como estudiante,</p>
                        <p><span class="keyword">Quiero</span> ver mi historial de compras,</p>
                        <p><span class="keyword">Para</span> llevar control de mis gastos.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Vargas Toral Josué</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> recibir notificaciones de descuentos o promociones,</p>
                        <p><span class="keyword">Para</span> aprovechar las ofertas.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Vargas Toral Josué</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> acumular puntos por cada compra,</p>
                        <p><span class="keyword">Para</span> canjearlos por beneficios en la tienda.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Vargas Toral Josué</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> estudiante,</p>
                        <p><span class="keyword">Quiero</span> tener un chat de soporte,</p>
                        <p><span class="keyword">Para</span> resolver dudas sobre mis compras.</p>
                    </div>
                </div>
                 <div class="card card-user-story">
                    <div class="card-header">Vargas Toral Josué</div>
                    <div class="card-body">
                        <p><span class="keyword">Como</span> administrador,</p>
                        <p><span class="keyword">Quiero</span> recibir comentarios de los usuarios,</p>
                        <p><span class="keyword">Para</span> mejorar el servicio de la tienda.</p>
                    </div>
                </div>
           
            </div>
        `;

        const interfacesHTML = `
            <h2>Diseño de interfaces</h2>
            <div class="cards-grid">
                <div class="card card-design-interface" style="background-color: lightblue;">
                    <img src="img/1.png" alt="">
                    <div class="card-description"></div>
                    <div class="card-author">Autor: Gonzales Olarte Hellen</div>
                </div>
                
                <div class="card card-design-interface">
                    <img src="img/2.jpg" alt="">
                    <div class="card-description"></div>
                    <div class="card-author">Autor: Gonzales Olarte Hellen</div>
                </div>
                
                <div class="card card-design-interface">
                    <img src="img/3.png" alt="">
                    <div class="card-description"></div>
                    <div class="card-author">Autor:Gonzales Olarte Hellen</div>
                </div>

                <div class="card card-design-interface">
                    <img src="img/4.jpg" alt="">
                    <div class="card-description"></div>
                    <div class="card-author">Autor:Gonzales Olarte Hellen</div>
                </div>

                <div class="card card-design-interface">
                    <img src="img/5.jpg" alt="">
                    <div class="card-description"></div>
                    <div class="card-author">Autor: Gonzales Olarte Hellen</div>
                </div>

                <div class="card card-design-interface">
                    <img src="img/6.jpg" alt=".">
                    <div class="card-description"></div>
                    <div class="card-author">Autor: Canga Valencia Bianka</div>
                </div>
                <div class="card card-design-interface">
                    <img src="img/7.jpg" alt=".">
                    <div class="card-description"></div>
                    <div class="card-author">Autor: Canga Valencia Bianka</div>
                </div>
                <div class="card card-design-interface">
                    <img src="img/8.jpg" alt=".">
                    <div class="card-description">.</div>
                    <div class="card-author">Autor: Canga Valencia Bianka</div>
                </div>
                <div class="card card-design-interface">
                    <img src="img/9.jpg" alt=".">
                    <div class="card-description">.</div>
                    <div class="card-author">Autor: Canga Valencia Bianka</div>
                </div>
                <div class="card card-design-interface">
                    <img src="img/10.jpg" alt=".">
                    <div class="card-description">..</div>
                    <div class="card-author">Autor: Canga Valencia Bianka</div>
                </div>
                <div class="card card-design-interface">
                    <img src="img/11.jpg" alt=".">
                    <div class="card-description">.</div>
                    <div class="card-author">Autor: Vasquez Cortes Vianka</div>
                </div>
                <div class="card card-design-interface">
                    <img src="img/12.jpg" alt=".">
                    <div class="card-description">.</div>
                    <div class="card-author">Autor: Vasquez Cortes Vianka</div>
                </div>
                <div class="card card-design-interface">
                    <img src="img/13.jpg" alt=".">
                    <div class="card-description">.</div>
                    <div class="card-author">Autor: Vasquez Cortes Vianka</div>
                </div>
                <div class="card card-design-interface">
                    <img src="img/14.jpg" alt=".">
                    <div class="card-description">.</div>
                    <div class="card-author">Autor: Vasquez Cortes Vianka</div>
                </div>
                <div class="card card-design-interface">
                    <img src="img/15.jpg" alt=".">
                    <div class="card-description">.</div>
                    <div class="card-author">Autor: Vasquez Cortes Vianka</div>
                </div>
                <div class="card card-design-interface">
                    <img src="img/16.jpg" alt=".">
                    <div class="card-description">.</div>
                    <div class="card-author">Autor: Vargas Toral Josué</div>
                </div>
                <div class="card card-design-interface">
                    <img src="img/17.jpg" alt=".">
                    <div class="card-description">.</div>
                    <div class="card-author">Autor: Vargas Toral Josué</div>
                </div>
                <div class="card card-design-interface">
                    <img src="img/18.jpg" alt=".">
                    <div class="card-description">.</div>
                    <div class="card-author">Autor: Vargas Toral Josué</div>
                </div>
                <div class="card card-design-interface">
                    <img src="img/19.jpg" alt=".">
                    <div class="card-description">.</div>
                    <div class="card-author">Autor: Vargas Toral Josué</div>
                </div>
                <div class="card card-design-interface">
                    <img src="img/20.jpg" alt=".">
                    <div class="card-description">.</div>
                    <div class="card-author">Autor: Vargas Toral Josué</div>
                </div>
                
            </div>
        `;
        
        // Función para mostrar la sección correcta
        function showSection(section) {
            const mainContent = document.getElementById('main-content');
            if (section === 'user-stories') {
                mainContent.innerHTML = userStoriesHTML;
            } else if (section === 'interfaces') {
                mainContent.innerHTML = interfacesHTML;
            }
        }
        
        // Muestra las historias de usuario por defecto al cargar la página
        document.addEventListener('DOMContentLoaded', () => {
            showSection('user-stories');
        });

    </script>
</body>
</html>
