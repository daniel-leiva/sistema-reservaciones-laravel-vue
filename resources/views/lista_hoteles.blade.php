<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS Bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">
    
    <!-- Icons Bootstrap-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <title>Inicio</title>

    <!-- Vue js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vue/3.2.37/vue.global.min.js"></script>

    <style>
        .row{
            margin-bottom: 10px;
        }
    </style>

    <title>Hoteles</title>
</head>
<body>

    <!--Fin Barra de Navegación -->
    <nav class="navbar sticky top navbar-light bg-light">
        <div class="container-fluid">
            <button class="navbar-toggler"  type="button" data-bs-toggle="collapse" data-bs-target="#navbarToggleExternalContent" aria-controls="navbarToggleExternalContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
            <div class="d-flex flex-row-reverse">
                <div class="p-2">
                    <img src="/imagenes/logoavion.png" alt="" style="width: 50px; height:50px;">
                </div>
            </div>
        </div>
        <div class="collapse" id="navbarToggleExternalContent">
            <div class="p-4">
                <button class="btn btn-secondary" id="navbarToggleExternalContent">
                    <a href="/login" style="color: white; text-decoration:none;">Inicio de Sesión</a>
                </button>
                <button class="btn btn-secondary" id="navbarToggleExternalContent">
                    <a href="/login" style="color: white; text-decoration:none;">Lista de Hoteles</a>
                </button>
                <button class="btn btn-secondary" id="navbarToggleExternalContent">
                    <a href="/login" style="color: white; text-decoration:none;">Hoteles Registrados</a>
                </button>
            </div>
        </div>
    </nav>
    <!--Fin Barra de Navegación -->

    <div id="app"> <!--DIV VUE JS-->
        <nav class="navbar navbar-expand-lg bg-light">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span<i class="bi bi-arrow-down-short"></i<i class="bi bi-arrow-up-short"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <ul class="navbar-nav">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Filtrar
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <button class="dropdown-item" value="tarifaASC" @click="filtroHotel('tarifaASC')">
                                    Tarifa <i class="bi bi-arrow-up-short"></i>
                                    </button>
                                </li>
                                <li>
                                    <button class="dropdown-item" value="tarifaDESC" @click="filtroHotel('tarifaDESC')">
                                    Tarifa <i class="bi bi-arrow-down-short"></i>
                                    </button>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <button class="dropdown-item" value="calificacionASC" @click="filtroHotel('calificacionASC')">
                                    Calificación <i class="bi bi-arrow-up-short"></i>
                                    </button>
                                </li>
                                <li>
                                    <button class="dropdown-item" value="calificacionDESC" @click="filtroHotel('calificacionDESC')">
                                    Calificación <i class="bi bi-arrow-down-short"></i>
                                    </button>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <button class="dropdown-item" value="nombreASC" @click="filtroHotel('nombreASC')">
                                    Nombre <i class="bi bi-arrow-up-short"></i>
                                    </button>
                                </li>
                                <li>
                                    <button class="dropdown-item" value="nombreDESC" @click="filtroHotel('nombreDESC')">
                                    Nombre <i class="bi bi-arrow-down-short"></i>
                                    </button>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <table class="table table-striped">
            <thead>
            <tr>
                <th>id</th>
                <th>Hotel</th>
                <th>Tipos de Habitación</th>
                <th>Tarifa</th>
                <th>Calificación</th>
                <th>Seleccionar</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="x in hoteles.data" :key="x.id">
                <td> [[ x.id ]] </td>
                <td> [[ x.nombre ]] </td>
                <td v-if="x.tipo_habitacion[0]">
                    <ul v-for="y in x.tipo_habitacion">
                        <li>[[ y.nombre ]]</li>
                    </ul>
                </td>
                <td> 
                    <ul v-for="y2 in x.tipo_habitacion">
                        <li>
                            [[ y2.precio ]]
                        </li>
                    </ul>
                </td>
                <td> [[ x.calificacion ]] </td>
                <td>
                    <button class="btn btn-primary">
                        <a :href="'reserva_hotel/'+x.id" style="text-decoration: none; color:white;"> Seleccionar </a>
                    </button>
                </td>
            </tr>
            </tbody>
        </table>

        <!-- Barra de Páginación -->
        <nav aria-label="Page navigation example">
            <ul class="pagination justify-content-center">
                <li class="page-item" v-for="(links, index) in hoteles.links" :key="links.label">

                    <a href="#" class="page-link" @click="cambiarUrl(links.url)" v-if="index==0">Anterior</a>
                    <a href="#" class="page-link" @click="cambiarUrl(links.url)" v-else-if="index !== 0 && index !== hoteles.links.length - 1">[[ links.label ]]</a>
                    <a href="#" class="page-link" @click="cambiarUrl(links.url)" v-else-if="index == hoteles.links.length - 1">Siguiente</a>

                </li>
            </ul>
        </nav>
    </div> <!--Fin DIV VUE JS-->

    <!--Footer -->
    <footer class="footer mt-auto py-3 bg-light sticky-bottom">
        <div class="container">
            <div class="row">
                <div class="col-8">
                    <span class="text-muted">
                        Derechos de Autor: Daniel Leiva
                    </span>
                </div>
                <div class="col-4">
                    Redes Sociales:
                    <a href="https://www.facebook.com/profile.php?id=100027605796498" target="_blank"><i class="bi bi-facebook"></i></a>

                    <a href="https://www.instagram.com/daniel.leiva/?hl=es" target="_blank"><i class="bi bi-instagram"></i></a>

                    <a href="https://www.facebook.com/profile.php?id=100027605796498" target="_blank"><i class="bi bi-twitter"></i></a>
                </div>
            </div>
        </div>
    </footer>
    <!--Fin Footer -->

<!-- JavaScript Bootstrap-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous"></script>

<!-- Vue js -->
<script>
    Vue.createApp({
        delimiters: ['[[', ']]'],
        data() {
            return{
                hoteles: [],
                url: 'http://127.0.0.1:8000/api/hotel/lista/0?page=1',
                filtroUrl: '0',
                detalles_hotel: [],

            }
        },
        watch: {
            url: function () {
                this.getHoteles();
            }
        },
        methods:{
            async reservarHotel(){
                
            },
            async getHoteles(){
                const response = await fetch(this.url);
                this.hoteles = await response.json();
            },
            async cambiarUrl(link){
                this.url = link;
            },
            async filtroHotel(filtro){
                console.log(filtro);
                const response = await fetch('http://127.0.0.1:8000/api/hotel/lista/'+filtro+'');
                this.hoteles = await response.json();
            },

        },
        created(){
            this.getHoteles();
        },
    }).mount("#app");
</script>
</body>
</html>