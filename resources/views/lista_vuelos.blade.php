<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- CSS Bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-gH2yIJqKdNHPEq0n4Mqa/HGKIhSkIHeL5AyhkYV8i59U5AR6csBvApHHNl/vI1Bx" crossorigin="anonymous">

    <!-- Icons Bootstrap-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <title>Vuelos</title>

    <!-- Vue js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vue/3.2.37/vue.global.min.js"></script>
</head>

<body>

    <!-- Barra de Navegación -->
    <nav class="navbar sticky-top navbar-light bg-light">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarToggleExternalContent" aria-controls="navbarToggleExternalContent"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="d-flex flex-row-reverse">
                <div class="p-2">
                    <img src="/imagenes/logoavion.png" alt="" style="width: 50px; height:50px;">
                </div>
            </div>
        </div>
        <div class="collapse" id="navbarToggleExternalContent">
            <div class="p-4">
                <button class="btn btn-secondary">
                    <a href="/login" style="color: white; text-decoration:none;"> Inicio de Sesión </a>
                </button>
                <button class="btn btn-secondary">
                    <a href="/lista_vuelos" style="color: white; text-decoration:none;"> Lista de Vuelos </a>
                </button>
                <button class="btn btn-secondary">
                    <a href="/vuelos_registrados" style="color: white; text-decoration:none;"> Vuelos Registrados </a>
                </button>
            </div>
        </div>
    </nav>
    <!-- Barra de Navegación -->


    <!-- Id app Vue js -->
    <div id="app">
        <!-- Tabla Lista Vuelos -->
            <div class="row">
                <div class="col-2">
                    <input class="form-control" v-model="filtro_fecha1" style="width: 100%;" type="date">
                </div>
                <div class="col-2">
                    <input class="form-control" v-model="filtro_fecha2" style="width: 100%;" type="date">
                </div>
                <div class="col-1">
                    <button class="btn btn-primary" style="width: 100%;" @click="filtrarFechasVuelo()">
                        Filtrar
                    </button>
                </div>
                <div class="col-7"></div>
            </div>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">Número del Vuelo</th>
                    <th scope="col">Fecha del Vuelo</th>
                    <th scope="col">Tiempo de Vuelo</th>
                    <th scope="col">Hora de Salida</th>
                    <th scope="col">Hora de Llegada</th>
                    <th scope="col">Ciudad de Salida</th>
                    <th scope="col">Ciudad de Destino</th>
                    <th scope="col">Aerolinea</th>
                    <th scope="col">Precio</th>
                    <th scope="col">Acción</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="x in lista_vuelos.data" :key="x.id">
                    <th scope="row"> [[ x.codigo ]] </th>
                    <td> [[ x.fecha ]] </td>
                    <td> [[ x.tiempo_vuelo ]] </td>
                    <td> [[ x.hora_salida ]] </td>
                    <td> [[ x.hora_llegada ]] </td>
                    <td> [[ x.ciudad_salida ]] </td>
                    <td> [[ x.ciudad_destino ]] </td>
                    <td> [[ x.aerolinea ]] </td>
                    <td> [[ x.precio_tarifa ]] </td>
                    <td>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalInicioSesion"
                            @click="seleccionarVuelo(x.id)"> Seleccionar </button>

                        <!-- Modal -->
                        <div class="modal fade" id="modalInicioSesion" tabindex="-1" aria-labelledby="exampleModalLabel"
                            aria-hidden="true">
                            <div class="modal-dialog modal-fullscreen">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Iniciar Sesión</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <!-- Modal Body -->

                                        <div class="container h-100"><!-- Contenedor -->
                                            <div class="row align-items-center h-100"><!-- Fila Global -->
                                                <div class="col-4"></div><!-- Primera Columna -->

                                                <div class="col-4"><!-- Segunda Columna -->
                                                    <div class="mb-3"><!-- Fila 2.1  -->
                                                        <div class="row g-3 align-items-center">
                                                            <div class="col-4">
                                                                <label class="col-form-label">Correo</label>
                                                            </div>
                                                            <div class="col-8">
                                                                <input class="form-control" v-model="correo_iniciar"
                                                                    type="text">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="mb3">
                                                        <div class="row g-3 align-items-center">
                                                            <div class="col-4">
                                                                <label class="col-form-label">Contraseña</label>
                                                            </div>
                                                            <div class="col-8">
                                                                <input class="form-control" v-model="contrasena_iniciar"
                                                                    type="password">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="mb3">
                                                        <div class="row g-3 align-items-center"
                                                            style="margin-top: 10px;">
                                                            <div class="col-3"></div>
                                                            <div class="col-6">
                                                                <button type="button" class="btn btn-primary"
                                                                    @click="verificarUsuario()"
                                                                    style="width:100%;">Aceptar</button>
                                                            </div>
                                                            <div class="col-3"></div>
                                                        </div>
                                                    </div>

                                                </div>

                                                <div class="col-4"></div><!-- Tercera Columna -->

                                            </div><!-- Final Fila Global -->
                                        </div><!-- Final Contenedor -->

                                    </div><!-- Final Modal Body -->
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
        <!-- Tabla Lista Vuelos -->


        <!-- Barra Paginación -->
        <nav aria-label="Page navigation example">
            <ul class="pagination justify-content-center">
                <li class="page-item" v-for="(links, index) in lista_vuelos.links" :key="links.label">

                    <a class="page-link" href="#" @click="cambiarUrl(links.url)" v-if="index == 0">Anterior</a>

                    <a class="page-link" href="#" @click="cambiarUrl(links.url)"
                        v-else-if="index !== 0 && index !== lista_vuelos.links.length - 1"> [[ links.label ]] </a>

                    <a class="page-link" href="#" @click="cambiarUrl(links.url)"
                        v-else-if="index == lista_vuelos.links.length - 1">Siguiente</a>
                </li>
            </ul>
        </nav>
        <!-- Barra Paginación -->
    </div>


    <!-- Footer Página -->
    <footer class="footer mt-auto py-3 bg-light sticky-bottom">
        <div class="container">
            <div class="row">
                <div class="col-8">
                    <span class="text-mute">
                        Derechos de Autor: Daniel Leiva
                    </span>
                </div>
                <div class="col-4">
                    Redes Sociales:
                    <a href="https://www.facebook.com/profile.php?id=100027605796498" target="_blank"><i
                            class="bi bi-facebook"></i></a>
                    <a href="https://www.instagram.com/daniel.leiva/?hl=es" target="_blank"><i
                            class="bi bi-instagram"></i></a>
                    <a href="https://www.facebook.com/profile.php?id=100027605796498" target="_blank"><i
                            class="bi bi-twitter"></i></a>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer Página -->


    <!-- JavaScript Bootstrap-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous">
    </script>

    <!-- Vue js -->
    <script>
    Vue.createApp({
        delimiters: ['[[', ']]'],
        data() {
            return {
                lista_vuelos: [],
                url: 'http://127.0.0.1:8000/api/vuelo/lista?page=1',
                correo_iniciar: null,
                contrasena_iniciar: null,
                id_vuelo: null,
                resultadoValidarUsuario: null,
                filtro_fecha1: null,
                filtro_fecha2: null
            }
        },
        watch: {
            url: function() {
                this.getListaVuelos();
            }
        },
        methods: {
            async cambiarUrl(link) {
                this.url = link;
            },
            async getListaVuelos() {
                const response = await fetch(this.url);
                this.lista_vuelos = await response.json();
            },
            async seleccionarVuelo(id){
                this.id_vuelo = id;
            },
            async verificarUsuario(){
                const transData = new FormData();
                transData.append("correo", this.correo_iniciar);
                transData.append("contrasena", this.contrasena_iniciar);
                await fetch('http://127.0.0.1:8000/api/validar_usuario',{
                    method: 'post',
                    headers:{},
                    body: transData
                })
                .then(response => response.json()).then(json => this.resultadoValidarUsuario = json).catch(err => console.log(err));
                console.log(this.resultadoValidarUsuario);
                if(this.resultadoValidarUsuario.length > 0){
                    console.log(':href=reserva_vuelo/+x.id');
                    window.location.href = 'reserva_vuelo/' + this.id_vuelo + '';
                }else{
                    alert('Datos incorrectos, vuelva a intentar');
                }
            },
            async filtrarFechasVuelo(){
                const response = await fetch('http://127.0.0.1:8000/api/filtrar_vuelos/'+this.filtro_fecha1+'/'+this.filtro_fecha2+'');
                this.lista_vuelos = await response.json();
            }
        },
        created() {
            this.getListaVuelos();
        },
    }).mount("#app");
    </script>
</body>
</html>
