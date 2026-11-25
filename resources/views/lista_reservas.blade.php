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
    <title>Mis Reservas</title>

    <!-- Vue js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vue/3.2.37/vue.global.min.js"></script>

    <style>
        .row{
            margin-bottom: 10px;
        }
    </style>

</head>
<body>

<!-- Barra de Navegación -->
<nav class="navbar sticky-top navbar-light bg-light">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarToggleExternalContent" aria-controls="navbarToggleExternalContent" aria-expanded="false" aria-label="Toggle navigation">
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
            <button>
                <a href="/login"> Inicio de Sesión </a>
            </button>
            <button>
                <a href="/lista_vuelos"> Lista de Vuelos </a>
            </button>
            <button>
                <a href="/vuelos_registrados"> Vuelos Registrados </a>
            </button>
        </div>
    </div>
</nav>
<!-- Barra de Navegación -->


<!-- Id app Vue js -->
<div id="app">
    <div class="container" id="app" style="font-size: 15px;">

        <table class="table">
        <thead>
            <tr>
            <th scope="col">No. Reserva</th>
            <th scope="col">Fecha</th>
            <th scope="col">Tipo de Vuelo</th>
            <th scope="col">Clase de Vuelo</th>
            <th scope="col">Adultos</th>
            <th scope="col">Niños</th>
            <th scope="col">Detalle</th>
            </tr>
        </thead>
        <tbody>
            <tr v-if="reservas" v-for="x in reservas.data">
            <th scope="row"> [[ x.numero_reserva ]] </th>
            <td> [[x.fecha]] </td>
            <td v-if="x.detalle_reserva[0]"> [[x.detalle_reserva[0].tipo_vuelo]] </td>
            <td v-if="x.detalle_reserva[0]"> [[x.detalle_reserva[0].clase_vuelo]] </td>
            <td v-if="x.detalle_reserva[0]"> [[x.detalle_reserva[0].total_adultos]] </td>
            <td v-if="x.detalle_reserva[0]"> [[x.detalle_reserva[0].total_niños]] </td>
            <td v-if="x.detalle_reserva[0]">
                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#detalleModal" @click="getReservaCompleta(x.id)">
                    Ver Detalles
                </button>
            </td>
            </tr>
        </tbody>
        </table>

        <!-- Barra Paginación -->
        <nav aria-label="Page navigation example">
            <ul class="pagination justify-content-center">
                <li class="page-item" v-for="(links2, index) in reservas.links" :key="links2.label">
                    <a class="page-link" href="#" @click="cambiarUrl(links2.url)" v-if="index == 0">Anterior</a>
                    
                    <a class="page-link" href="#" @click="cambiarUrl(links2.url)" v-else-if="index !== 0 && index !== reservas.links.length - 1"> [[ links2.label ]] </a>
                    
                    <a class="page-link" href="#" @click="cambiarUrl(links2.url)" v-else-if="index == reservas.links.length - 1">Siguiente</a>
                </li>
            </ul>
        </nav>
        <!-- Barra Paginación -->


        <!-- Modal Reporte Reserva -->
        <div class="modal fade modal-xl" id="detalleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content" style="background-color: #eeeee4;">
                    <div class="modal-body">

                    <h6 style="text-decoration: underline;">Datos de la Reserva</h6>
                    <table class="table">
                    <thead>
                        <tr>
                        <th scope="col">No. Reserva</th>
                        <th scope="col">Fecha</th>
                        <th scope="col">Clase de Vuelo</th>
                        <th scope="col">Total Adultos</th>
                        <th scope="col">Total Niños</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="reserva_completa[0]">
                        <td scope="row"> [[ reserva_completa[0].numero_reserva ]] </td>
                        <td scope="row"> [[ reserva_completa[0].fecha ]] </td>
                        <td scope="row"> [[ reserva_completa[0].detalle_reserva[0].clase_vuelo ]] </td>
                        <td scope="row"> [[ reserva_completa[0].detalle_reserva[0].total_adultos ]] </td>
                        <td scope="row"> [[ reserva_completa[0].detalle_reserva[0].total_niños ]] </td>
                        </tr>
                    </tbody>
                    </table>

                    <h6 style="text-decoration: underline;">Datos del Vuelo</h6>
                    <table class="table">
                    <thead>
                        <tr>
                        <th scope="col">Vuelo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="reserva_completa[0]">
                        <td scope="row"> [[ reserva_completa[0].detalle_reserva[0].vuelo ]] </td>
                        </tr>
                    </tbody>
                    </table>

                    <h6 style="text-decoration: underline;">Datos del Cliente</h6>
                    <table class="table">
                    <thead>
                        <tr>
                        <th scope="col">Nombre Completo</th>
                        <th scope="col">Email</th>
                        <th scope="col">Teléfono</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="reserva_completa[0]">
                        <td> [[ reserva_completa[0].transaccion[0].titulo_usuario]] [[ reserva_completa[0].transaccion[0].nombres]] [[ reserva_completa[0].transaccion[0].apellidos]] </td>
                        <td> [[ reserva_completa[0].transaccion[0].email ]] </td>
                        <td> [[ reserva_completa[0].transaccion[0].telefono ]] </td>
                        </tr>
                    </tbody>
                    </table>

                    <h6 style="text-decoration: underline;">Datos del Pago</h6>
                    <table class="table">
                    <thead>
                        <tr v-if="reserva_completa[0]">
                        <th v-if="reserva_completa[0].transaccion[0].tarjeta_cliente[0]" scope="col">Método de Pago</th>
                        <th v-if="reserva_completa[0].transaccion[0].tarjeta_cliente[0]" scope="col">Nombre de la Tarjeta</th>
                        <th v-if="reserva_completa[0].transaccion[0].tarjeta_cliente[0]" scope="col">Número de la Tarjeta</th>
                        <th v-if="reserva_completa[0].transaccion[0].tarjeta_cliente[0]" scope="col">Código CCV</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="reserva_completa[0]">
                        <td> [[ reserva_completa[0].transaccion[0].metodo_pago ]] </td>
                        <td v-if="reserva_completa[0].transaccion[0].tarjeta_cliente[0]"> [[ reserva_completa[0].transaccion[0].tarjeta_cliente[0].nombre ]] </td>
                        <td v-if="reserva_completa[0].transaccion[0].tarjeta_cliente[0]"> [[ reserva_completa[0].transaccion[0].tarjeta_cliente[0].numero ]] </td>
                        <td v-if="reserva_completa[0].transaccion[0].tarjeta_cliente[0]"> [[ reserva_completa[0].transaccion[0].tarjeta_cliente[0].ccv ]] </td>
                        </tr>
                    </tbody>
                    </table>

                    </div>
                    </div>
                </div>
                </div>
                <!-- Fin Modal 3 -->
    </div>
</div>


<!-- Footer Página -->
<footer class="footer mt-auto py-3 bg-dark fixed-bottom" style="background-color: #212529; color: white;">
    <div class="container">
        <div class="row">
            <div class="col-8">
                <span class="text-mute">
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
<!-- Footer Página -->


<!-- JavaScript Bootstrap-->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-A3rJD856KowSb7dwlZdYEkO39Gagi7vIsF0jrRAoQmDKKtQBHUuLZ9AsSv4jD4Xa" crossorigin="anonymous"></script>

<!-- Vue js -->
<script>
    Vue.createApp({
        delimiters:['[[', ']]'],
        data() {
            return{
                //Lista Reservas
                reservas: [],
                url: 'http://127.0.0.1:8000/api/listado_reservas?page=1',
                reserva_completa: [],
            }
        },
        watch: {
            url: function () {
                this.getListaReservas();
            },
        },
        methods: {
            async getListaReservas() {
                const response = await fetch(this.url);
                this.reservas = await response.json();
            },
            
            async getReservaCompleta(id_reserva) {
                console.log('ID');
                console.log(id_reserva);
                const response = await fetch('http://127.0.0.1:8000/api/reserva/'+id_reserva+'');
                console.log(response);
                this.reserva_completa = await response.json();
            },

            async cambiarUrl(link){
                this.url = link;
            },

        },
        created() {
            this.getListaReservas();
            this.getReservaCompleta();
        },
    }).mount("#app");
</script>
</body>
</html>
