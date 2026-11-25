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
    <title>Reservar</title>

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

<div id="app"> <!--DIV VUE JS-->
    <div class="container">

        <div class="row">
            <div class="col-4" v-if="detalles_hotel[0]">
                <h3 style="text-decoration: underline;">
                [[detalles_hotel[0].nombre]]
                </h3>
            </div>
            <div class="col-4"></div>
            <div class="col-4"></div>
        </div>

        <div class="row">
            <div class="col-12" v-if="detalles_hotel[0]">
                [[ detalles_hotel[0].descripcion ]]
            </div>
        </div>

        <div class="row">
            <div class="col-4">
                <h6>Tipos de Habitación</h6>
            </div>
            <div class="col-4"></div>
            <div class="col-4"></div>
        </div>

        <div class="row" >
            <div class="col-4" v-if="detalles_hotel[0]">
                <ul v-for="y1 in detalles_hotel[0].tipo_habitacion">
                    <li>
                        [[ y1.nombre ]]
                    </li>
                </ul>
            </div>
            <div class="col-4" v-if="detalles_hotel[0]">
                <ul v-for="y2 in detalles_hotel[0].tipo_habitacion">
                    <li>
                        [[ y2.precio ]]
                    </li>
                </ul>
            </div>
        </div>

        <div class="row">
            <div class="col-4">
                <h6>Calificación</h6>
            </div>
            <div class="col-4"></div>
            <div class="col-4"></div>
        </div>

        <div class="row">
            <div class="col-4" v-if="detalles_hotel[0]">
                [[ detalles_hotel[0].calificacion / 10 ]]
            </div>
            <div class="col-4"></div>
            <div class="col-4"></div>
        </div>

        <div class="row">
            <div class="col-4">
                <h6>Revisión</h6>
            </div>
            <div class="col-4"></div>
            <div class="col-4"></div>
        </div>

        <div class="row">
            <div class="col-12" v-if="detalles_hotel[0]">
                [[ detalles_hotel[0].revision ]]
            </div>
        </div>

        <div class="row">
            <div class="col-4"></div>
            <div class="col-4"></div>
            <div class="col-2"></div>
            <div class="col-2">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#modalConfirmar" style="width: 100%;">Reservar</button>
            </div>
        </div>

    </div>

<!-- Modal Confirmar -->
<div class="modal fade" id="modalConfirmar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog" style="position: fixed; margin-right:25px; right:0px; width:100%;">
    <div class="modal-content" style="background-color: #eeeee4;">
    <div class="modal-body">

        <div class="row" style="margin-bottom:40px;">
            <h5 class="modal-title" id="exampleModalLabel" style="font-size: 30px; text-align:center;"> Confirmar? </h5>
        </div>
        <div class="row" style="margin-bottom:40px;">
            <div class="col-lg-6">
                <button class="btn btn-success" type="button" data-bs-toggle="modal" data-bs-target="#modalSeleccionarDetalles" style="width: 100%;">
                    Si
                </button>
            </div>
            <div class="col-lg-6">
                <button class="btn btn-danger" type="button" data-bs-dismiss="modal" style="width: 100%;">
                    No
                </button>
            </div>
        </div>
        
    </div>
    </div>
</div>
</div>
<!-- Fin Modal Confirmar -->



<!-- Modal Pago -->
<div class="modal fade" id="modalReservar" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-xl">
    <div class="modal-content" style="background-color: #eeeee4;">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel"> Detalles del Pago </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
    <div class="modal-body">

        <div class="row">
            <div class="col-3">
                <h5>Pago</h5>
            </div>
            <div class="col-3"></div>
            <div class="col-3"></div>
            <div class="col-3"></div>
        </div>

        <div class="row">
            <div class="col-2">
                Forma de Pago
            </div>
            <div class="col-4">

                <div class="form-check">
                    <input class="form-check-input" type="radio" v-model="metodo_pago" value="1" id="metodo_pago1">
                    <label class="form-check-label" for="flexRadioDefault2">
                        Paypal
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" v-model="metodo_pago" value="2" id="metodo_pago2">
                    <label class="form-check-label" for="flexRadioDefault2">
                        Tranferencia
                    </label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" v-model="metodo_pago" value="3" id="metodo_pago3">
                    <label class="form-check-label" for="flexRadioDefault2">
                        Tarjeta de Crédito
                    </label>
                </div>

            </div>
            <div class="col-2">
                Título del Contacto
            </div>
            <div class="col-4">
                <input type="text" class="form-control" v-model="titulo_contacto" placeholder="Ingrese su título de contacto">
            </div>
        </div>

        <div class="row">
            <div class="col-2">
                Nombre del Contacto
            </div>
            <div class="col-4">
                <input type="text" class="form-control" v-model="nombre_contacto" placeholder="Ingrese su nombre">
            </div>
            <div class="col-2">
                Apellido del Contacto
            </div>
            <div class="col-4">
                <input type="text" class="form-control" v-model="apellido_contacto" placeholder="Ingrese su apellido">
            </div>
        </div>

        <div class="row">
            <div class="col-2">
                Correo Electrónico
            </div>
            <div class="col-4">
                <input type="text" class="form-control" v-model="email" placeholder="Ingrese su correo electrónico">
            </div>
            <div class="col-2">
                Número de Teléfono
            </div>
            <div class="col-4">
                <input type="number" class="form-control" v-model="telefono" placeholder="Ingreser su número de teléfono">
            </div>
        </div>

        <div style="border-top: solid black 3px; margin-top:30px; ">
            <div class="row" style="margin-top: 20px;" v-if="metodo_pago==3">
                <div class="col-2" >
                    Número de Tarjeta
                </div>
                <div class="col-4">
                    <input type="number" class="form-control" v-model="numero_tarjeta" placeholder="Ingrese el número de la tarjeta">
                </div>
                <div class="col-2">
                    Nombre del Titular
                </div>
                <div class="col-4">
                    <input type="text" class="form-control" v-model="nombre_tarjeta" placeholder="Ingrese el nombre del titular">
                </div>
            </div>

            <div class="row">
                <div class="col-2">
                    <label for="" v-if="metodo_pago==3">Código CCV</label>
                </div>
                <div class="col-4">
                    <input v-if="metodo_pago==3" type="number" class="form-control" v-model="ccv_tarjeta" placeholder="Ingrese el código ccv">
                </div>
                <div class="col-2"></div>
                <div class="col-4">
                    <!-- validar campos con tarjeta -->
                    <button v-if="metodo_pago == 3" @click="confirmarPagoHotel()" data-bs-toggle="modal" data-bs-target="#modalReporteReserva" class="btn btn-primary" style="width: 100%; margin-top: 10px;" :disabled="metodo_pago == 0 || titulo_contacto == 0 || nombre_contacto == 0 || apellido_contacto == 0 || email == 0 || telefono == 0 || numero_tarjeta == 0 || nombre_tarjeta == 0 || ccv_tarjeta == 0">
                        Aceptar
                    </button>
                    <!-- validar campos sin tarjeta -->
                    <button v-else @click="confirmarPagoHotel()" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalReporteReserva" style="width: 100%; margin-top: 10px;" :disabled="metodo_pago == 0 || titulo_contacto == 0 || nombre_contacto == 0 || apellido_contacto == 0 || email == 0 || telefono == 0">
                        Aceptar
                    </button>
                </div>
            </div>
        </div>
        
    </div>
    </div>
</div>
</div>
<!-- Fin Modal Pago -->

<!-- Modal Seleccionar Detalles -->
<div class="modal fade" id="modalSeleccionarDetalles" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-xl">
    <div class="modal-content" style="background-color: #eeeee4;">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"> Reservación </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">

        <div class="row">
            <div class="col-3">
                <h5>Fecha</h5>
            </div>
            <div class="col-3"></div>
            <div class="col-3"></div>
            <div class="col-3"></div>
        </div>

        <div class="row">
            <div class="col-2">
                    Fecha Checkin
            </div>
            <div class="col-4">
                <input type="date" class="form-control" v-model="fecha_checkin">
            </div>
            <div class="col-2">
                Fecha Checkout
            </div>
            <div class="col-4">
                <input type="date" class="form-control" v-model="fecha_checkout">
            </div>
        </div>

        <div class="row">
            <div class="col-2">
                Total Huespedes
            </div>
            <div class="col-4">
                <input type="number" class="form-control" v-model="total_huespedes" placeholder="Ingrese el total de huespedes">
            </div>
            <div class="col-2">
                Total Habitaciones
            </div>
            <div class="col-4">
                <input type="number" class="form-control" v-model="total_habitaciones" placeholder="Ingrese el total de habitaciones">
            </div>
        </div>

        <div class="row">
            <div class="col-4">
                <h5>Huespedes</h5>
            </div>
            <div class="col-4"></div>
            <div class="col-4"></div>
        </div>

        <div class="row">
            <div class="col-2">
                Nombre
            </div>
            <div class="col-4">
                <input type="text" class="form-control" v-model="nombre_huesped" placeholder="Ingrese un nombre">
            </div>
            <div class="col-2">
                Apellido
            </div>
            <div class="col-4">
                <input type="text" class="form-control" v-model="apellido_huesped" placeholder="Ingrese un apellido">
            </div>
        </div>

        <div class="row">
            <div class="col-3">
                <h5>Habitaciones</h5>
            </div>
            <div class="col-3"></div>
            <div class="col-3"></div>
            <div class="col-3"></div>
        </div>

        <div class="row">
            <div class="col-4" v-if="detalles_hotel[0]">
                    <select class="form-select" aria-label="Default select example" v-model="tipo_habitacion">
                        <option v-for="b in detalles_hotel[0].tipo_habitacion" :value="b.id" id="metodo_pago"> [[ b.nombre ]] </option>
                    </select>
            </div>
        </div>
        
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        <button @click="reservarHotel()" type="button" class="btn btn-warning" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#modalReservar" :disabled="fecha_checkin == 0 || fecha_checkout == 0 || total_huespedes == 0 || total_habitaciones == 0 || nombre_huesped == 0 || apellido_huesped == 0 || tipo_habitacion == 0">
            Reservar
        </button>
    </div>
    </div>
</div>
</div>
<!-- Fin Modal Seleccionar Detalles -->

<!-- Modal Reporte Reserva -->
<div class="modal fade" id="modalReporteReserva" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog modal-xl">
    <div class="modal-content" style="background-color: #eeeee4;">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel"> Datos de la Reserva </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
    <div class="modal-body">

        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Fecha Checkin</th>
                    <th scope="col">Fecha Checkout</th>
                    <th scope="col">Total Huespedes</th>
                    <th scope="col">Total Habitaciones</th>
                </tr>
            </thead>
            <tbody>
                <tr scope="row" v-if="resultado_reserva">
                    <td scope="col">
                        [[ resultado_reserva[0].fecha_checkin ]]
                    </td>
                    <td scope="col">
                        [[ resultado_reserva[0].fecha_checkout ]]
                    </td>
                    <td scope="col">
                        [[ resultado_reserva[0].total_huespedes ]]
                    </td>
                    <td scope="col">
                        [[ resultado_reserva[0].total_habitaciones ]]
                    </td>
                </tr>
            </tbody>
        </table>

        <h6 style="text-decoration: underline;">Datos del Cliente</h6>
        <table class="table">
            <thead>
                <tr scope="row">
                    <th>Nombre Completo</th>
                    <th>Correo Electrónico</th>
                    <th>Número Telefónico</th>
                </tr>
            </thead>
            <tbody>
                <tr scope="row" v-if="resultado_transaccion">
                    <td scope="col">
                        [[resultado_transaccion[0].titulo_usuario]] [[resultado_transaccion[0].nombres]] [[resultado_transaccion[0].apellidos]]
                    </td>
                    <td scope="col">
                        [[resultado_transaccion[0].email]]
                    </td>
                    <td scope="col">
                        [[resultado_transaccion[0].telefono]]
                    </td>
                </tr>
            </tbody>
        </table>

        <h6 style="text-decoration: underline;">Datos del Pago</h6>
        <table class="table">
            <thead>
                <tr scope="row" v-if="resultado_transaccion">
                    <th scope="col">Metodo de Pago</th>
                    <th scope="col" v-if="resultado_transaccion[0].tarjeta_cliente">Número de la tarjeta</th>
                    <th scope="col" v-if="resultado_transaccion[0].tarjeta_cliente">Nombre de la tarjeta</th>
                    <th scope="col" v-if="resultado_transaccion[0].tarjeta_cliente">CCV de la tarjeta</th>
                </tr>
            </thead>
            <tbody>
                <tr v-if="resultado_transaccion">
                    <td scope="col" v-if="resultado_transaccion[0].tarjeta_cliente[0]">
                        [[resultado_transaccion[0].metodo_pago]]
                    </td>
                    <td scope="col" v-if="resultado_transaccion[0].tarjeta_cliente[0]">
                        [[resultado_transaccion[0].tarjeta_cliente[0].numero]]
                    </td>
                    <td scope="col" v-if="resultado_transaccion[0].tarjeta_cliente[0]">
                        [[resultado_transaccion[0].tarjeta_cliente[0].nombre]]
                    </td>
                    <td scope="col" v-if="resultado_transaccion[0].tarjeta_cliente[0]">
                        [[resultado_transaccion[0].tarjeta_cliente[0].ccv]]
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    </div>
</div>
</div>
<!-- Fin Modal Reporte Reserva -->

</div><!--DIV VUE JS-->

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
            hotel: {!! json_encode($id) !!},
            detalles_hotel: [],
            //Datos para la Transaccion
            metodo_pago: 0,
            nombre_huesped: "",
            apellido_huesped: "",
            nombre_contacto: "",
            apellido_contacto: "",
            titulo_contacto: "",
            email: "",
            telefono: 0,
            numero_tarjeta: null,
            nombre_tarjeta: null,
            ccv_tarjeta: null,
            reserva: null,
            fecha_checkin: "",
            fecha_checkout: "",
            total_huespedes: 0,
            total_habitaciones: 0,
            tipo_habitacion: 0,
            resultado_reserva: null,
            resultado_transaccion: null,

        }
    },
    methods:{
        async getDetallesHotel(){
            console.log('ID');
            console.log(this.hotel);
            const response = await fetch('http://127.0.0.1:8000/api/hotel/'+this.hotel+'');
            console.log(response);
            this.detalles_hotel = await response.json(); 
        },
        async reservarHotel(){
            try{
                const formData = new FormData();
                formData.append("fecha_checkin", this.fecha_checkin);
                formData.append("fecha_checkout", this.fecha_checkout);
                formData.append("hotel", this.hotel);
                formData.append("total_huespedes", this.total_huespedes);
                formData.append("total_habitaciones", this.total_habitaciones);
                formData.append("nombre_huesped", this.nombre_huesped);
                formData.append("apellido_huesped", this.apellido_huesped);
                formData.append("tipo_habitacion", this.tipo_habitacion);

                await fetch('http://127.0.0.1:8000/api/reserva_hotel', {
                    method: 'post',
                    headers:{
                    }, body: formData})
                    .then(response => response.json()).then(json => this.resultado_reserva = json).catch(err => console.log(err));
            }catch(error){
                console.log(error);
            }
            console.log("reserva nueva");
            console.log(this.resultado_reserva[0].id);
        },
        async confirmarPagoHotel(){
            if(this.metodo_pago.toString() == "3"){
                console.log("Número de Pago");
                if(this.numero_tarjeta.toString().length < 13 || this.numero_tarjeta.toString().length > 19 || this.ccv_tarjeta.toString().length < 3 || this.ccv_tarjeta.toString().length > 4){
                    alert("Los datos ingresados son Inválidos");
                    return console.log("error")
                }
            }

            try{
                const transData = new FormData();
                transData.append("metodo_pago", this.metodo_pago);
                transData.append("titulo_contacto", this.titulo_contacto);
                transData.append("nombre_contacto", this.nombre_contacto);
                transData.append("apellido_contacto", this.apellido_contacto);
                transData.append("email", this.email);
                transData.append("telefono", this.telefono);
                transData.append("numero_tarjeta", this.numero_tarjeta);
                transData.append("nombre_tarjeta", this.nombre_tarjeta);
                transData.append("ccv_tarjeta", this.ccv_tarjeta);
                transData.append("reserva", this.resultado_reserva[0].id);

                await fetch('http://127.0.0.1:8000/api/transaccion_hotel', {
                    method: 'post',
                    headers:{
                    }, body: transData
                })
                .then(response => response.json()).then(json => this.resultado_transaccion = json).catch(err => console.log(err));
            }catch(error){
                console.log(error);
            }
            console.log("transaccion nueva");
            console.log(this.resultado_transaccion);
        },

    },
    created() {
        this.getDetallesHotel();
    }
    }).mount("#app");
</script>
</body>
</html>
