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


<!-- Id app Vue js -->
<div id="app">
    <div class="container" id="app" style="font-size: 15px;">
        <!-- Fila 1 -->
        <div class="row">
            <div class="col-2">
            Tipo de Vuelo:
            </div>
            <div class="col-4">
            <div class="form-check">
                <input class="form-check-input" value="1" v-model="ida_vuelta" type="radio" name="tipo_vuelo" id="tipo_vuelo1" checked>
                <label class="form-check-label" for="flexRadioDefault1">
                    Ida
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" value="2" v-model="ida_vuelta" type="radio" name="tipo_vuelo" id="tipo_vuelo2">
                <label class="form-check-label" for="flexRadioDefault2">
                    Ida / Vuelta
                </label>
            </div>
            </div>
            <div class="col-2">
            Ciudad de Salida
            </div>
            <div class="col-4">
                <input type="text" name="ciudad_salida" readonly :value="vueloIda.ciudad_salida" class="form-control" placeholder="Ciudad de Salida">
            </div>
        </div>

        <!-- Fila 1 -->
        <div class="row">
            <div class="col-2">
            Ciudad de Destino
            </div>
            <div class="col-4">
                <input type="text" name="ciudad_destino" readonly :value="vueloIda.ciudad_destino" class="form-control" placeholder="Ciudad de Destino">
            </div>
            <div class="col-2">
            Fecha de Salida
            </div>
            <div class="col-4">
                <input type="text" name="fecha_salida" readonly :value="vueloIda.fecha" class="form-control" placeholder="Fecha de Salida">
            </div>
        </div>

        <!-- Fila 2 -->
        <div class="row">
            <div class="col-2">
            Fecha de Retorno
            </div>
            <div class="col-4">
                <input v-if="ida_vuelta == 1" type="text" readonly class="form-control" placeholder="Solo para viajes con Retorno">
                <input v-else type="date" name="fecha_retorno" class="form-control" placeholder="Fecha de Retorno">
            </div>
            <div class="col-2">
            Adultos
            </div>
            <div class="col-4">
                <input v-model="total_adultos" type="text" name="adultos" class="form-control" placeholder="Adultos">
            </div>
        </div>

        <!-- Fila 3 -->
        <div class="row">
            <div class="col-2">
            Niños
            </div>
            <div class="col-4">
                <input v-model="total_niños" type="text" name="niños" class="form-control" placeholder="Niños">
            </div>
            <div class="col-2">
            Clase de Vuelo
            </div>
            <div class="col-4">
                <select v-model="clase_vuelo" class="form-select">
                    <option value="Ejectutivo">Ejecutivo</option>
                    <option value="Turista">Turista</option>
                </select>
            </div>
        </div>

        <!-- Fila 4 -->
        <div class="row" style="margin-top: 20px; margin-bottom:20px;">
            <div class="col-2"></div>
            <div class="col-4"></div>
            <div class="col-2"></div>
            <div class="col-4">
                <button type="button" class="btn btn-primary" style="width: 100%;" data-bs-toggle="modal" data-bs-target="#confirmarModal" :disabled="total_niños == 0 || total_adultos == 0 || clase_vuelo == 0">
                    Aceptar
                </button>

                <!-- Modal Confirmar -->
                <div class="modal fade" data-bs-backdrop="static" id="confirmarModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" style="position:fixed; margin-right:25px; right:0px; width:100%;">
                    <div class="modal-content" style="background-color: #eeeee4;">
                    <div class="modal-body">
                        <div class="row" style="margin-bottom:40px;">
                            <h5 class="modal-title" style="font-size:30px; text-align:center;" id="exampleModalLabel">Confirmar?</h5>
                        </div>
                        <div class="row" style="margin-bottom: 40px;">
                            <div class="col-lg-6">
                                <button type="button" data-bs-toggle="modal" data-bs-target="#pagoModal" class="btn btn-success" style="width: 100%;">
                                Si
                                </button>
                            </div>
                            <div class="col-lg-6">
                                <button type="button" class="btn btn-danger" data-bs-dismiss="" style="width: 100%;">
                                No
                                </button>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
                </div>
                <!-- Fin Modal -->

                <!-- Modal Pagar -->
                <div class="modal fade modal-xl" id="pagoModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content" style="background-color: #eeeee4;">
                    <div class="modal-body">

                        <!-- Fila 1 -->
                        <div class="row">
                            <div class="col-2">
                                Forma de Pago
                            </div>
                            <div class="col-4">
                                <div class="form-check">
                                    <input class="form-check-input" value="1" v-model="metodo_pago" type="radio" name="metodo_pago" id="metodo_pago1">
                                    <label class="form-check-label" for="flexRadioDefault2">
                                        PayPal
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" value="2" v-model="metodo_pago" type="radio" name="metodo_pago" id="metodo_pago2">
                                    <label class="form-check-label" for="flexRadioDefault2">
                                        Transferencia
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" value="3" v-model="metodo_pago" type="radio" name="metodo_pago" id="metodo_pago3">
                                    <label class="form-check-label" for="flexRadioDefault2">
                                        Tarjeta de Crédito
                                    </label>
                                </div>
                            </div>
                            <div class="col-2">
                                Título de Contacto
                            </div>
                            <div class="col-4">
                                <input type="text" class="form-control" v-model="titulo_usuario" placeholder="Ingreser su título de contacto">
                            </div>
                        </div>

                        <!-- Fila 2 -->
                        <div class="row">
                            <div class="col-2">
                                Nombre del Contacto
                            </div>
                            <div class="col-4">
                                <input type="text" class="form-control" v-model="nombres" placeholder="Ingreser su nombre de contacto">
                            </div>
                            <div class="col-2">
                                Apellido del Contacto
                            </div>
                            <div class="col-4">
                                <input type="text" class="form-control" v-model="apellidos" placeholder="Ingrese su apellido de contacto">
                            </div>
                        </div>

                        <!-- Fila 3 -->
                        <div class="row">
                            <div class="col-2">
                                Correo Electrónico
                            </div>
                            <div class="col-4">
                                <input type="email" class="form-control" v-model="email" placeholder="Ingrese su correo electrónico">
                            </div>
                            <div class="col-2">
                                Número de Telefóno
                            </div>
                            <div class="col-4">
                                <input type="tel" class="form-control" v-model="telefono" placeholder="Ingrese su número de teléfono">
                            </div>
                        </div>

                        <div style="border-top: 3px solid black; margin-top:30px;">
                        <!-- Fila 4 -->
                            <div class="row" style="margin-top: 20px;">
                                <div class="col-2">
                                    <label v-if="metodo_pago == 3">
                                    Número de Tarjeta
                                    </label>
                                </div>
                                <div class="col-4">
                                    <input v-if="metodo_pago == 3" type="number" v-model="numero_tarjeta" class="form-control" placeholder="Ingrese el número de tarjeta">
                                </div>
                                <div class="col-2">
                                    <label v-if="metodo_pago == 3">
                                        Nombre del Titular
                                    </label>
                                </div>
                                <div class="col-4">
                                    <input v-if="metodo_pago == 3" type="text" class="form-control" v-model="nombre_tarjeta" placeholder="Ingrese el nombre de titular">
                                </div> 
                            </div>

                            <!-- Fila 5 -->
                            <div class="row">
                                <div class="col-2">
                                    <label v-if="metodo_pago == 3">Código CCV</label>
                                </div>
                                <div class="col-4">
                                    <input v-if="metodo_pago == 3" type="number" class="form-control" v-model="ccv_tarjeta" placeholder="Ingrese el código CCV">
                                </div>
                                <div class="col-2"></div>
                                <div class="col-4">
                                    <!-- validar campos con tarjeta -->
                                    <button type="button" v-if="metodo_pago == 3" @click="reservarVuelo()" style="width: 100%;" class="btn btn-primary" :disabled="metodo_pago == 0 || nombres == 0 || apellidos == 0 || titulo_usuario == 0 || email == 0 || telefono == 0 || numero_tarjeta == 0 || nombre_tarjeta == 0 || ccv_tarjeta == 0" data-bs-toggle="modal" data-bs-target="#detalleModal">
                                    Aceptar
                                    </button>
                                    <!-- validar campos sin tarjeta -->
                                    <button type="button" v-else @click="reservarVuelo()" style="width: 100%;" class="btn btn-primary" :disabled="metodo_pago == 0 || nombres == 0 || apellidos == 0 || titulo_usuario == 0 || email == 0 || telefono == 0" data-bs-toggle="modal" data-bs-target="#detalleModal">
                                    Aceptar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
                </div>
                <!-- Fin Modal 2 -->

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
                        <tr v-if="resultado_reserva">
                        <td scope="row"> [[ resultado_reserva[0].numero_reserva ]] </td>
                        <td scope="row"> [[ resultado_reserva[0].fecha ]] </td>
                        <td scope="row"> [[ resultado_reserva[0].clase_vuelo ]] </td>
                        <td scope="row"> [[ resultado_reserva[0].total_adultos ]] </td>
                        <td scope="row"> [[ resultado_reserva[0].total_niños ]] </td>
                        </tr>
                    </tbody>
                    </table>

                    <h6 style="text-decoration: underline;">Datos del Vuelo</h6>
                    <table class="table">
                    <thead>
                        <tr>
                        <th scope="col">Vuelo</th>
                        <th scope="col">Tipo de Vuelo</th>
                        <th scope="col">Hora de Llegada</th>
                        <th scope="col">Hora de Salida</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="resultado_reserva">
                        <td scope="row"> [[ resultado_reserva[0].codigo ]] </td>
                        <td scope="row"> [[ resultado_reserva[0].tipo_vuelo ]] </td>
                        <td scope="row"> [[ resultado_reserva[0].hora_llegada ]] </td>
                        <td scope="row"> [[ resultado_reserva[0].hora_salida ]] </td>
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
                        <tr v-if="resultado_transaccion">
                        <td> [[ resultado_transaccion[0].titulo_usuario]] [[ resultado_transaccion[0].nombres]] [[ resultado_transaccion[0].apellidos]] </td>
                        <td> [[ resultado_transaccion[0].email ]] </td>
                        <td> [[ resultado_transaccion[0].telefono ]] </td>
                        </tr>
                    </tbody>
                    </table>

                    <h6 style="text-decoration: underline;">Datos del Pago</h6>
                    <table class="table">
                    <thead>
                        <tr v-if="resultado_transaccion">
                        <th v-if="resultado_transaccion[0].tarjeta_cliente[0]" scope="col">Método de Pago</th>
                        <th v-if="resultado_transaccion[0].tarjeta_cliente[0]" scope="col">Nombre de la Tarjeta</th>
                        <th v-if="resultado_transaccion[0].tarjeta_cliente[0]" scope="col">Número de la Tarjeta</th>
                        <th v-if="resultado_transaccion[0].tarjeta_cliente[0]" scope="col">Código CCV</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="resultado_transaccion">
                        <td v-if="resultado_transaccion[0].tarjeta_cliente[0]"> [[ resultado_transaccion[0].metodo_pago ]] </td>
                        <td v-if="resultado_transaccion[0].tarjeta_cliente[0]"> [[ resultado_transaccion[0].tarjeta_cliente[0].nombre ]] </td>
                        <td v-if="resultado_transaccion[0].tarjeta_cliente[0]"> [[ resultado_transaccion[0].tarjeta_cliente[0].numero ]] </td>
                        <td v-if="resultado_transaccion[0].tarjeta_cliente[0]"> [[ resultado_transaccion[0].tarjeta_cliente[0].ccv ]] </td>
                        </tr>
                    </tbody>
                    </table>

                    <div class="row">
                        <div class="col-lg-10"></div>
                        <div class="col-lg-2">
                            <a href="/lista_reservas" class="btn btn-warning" role="button">Ver Reservas</a>
                        </div>
                    </div>

                    </div>
                    </div>
                </div>
                </div>
                <!-- Fin Modal 3 -->
            </div>
        </div>
    </div>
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
                //Resultado a mostrar
                resultado_reserva: null,
                resultado_transaccion: null,
                //Datos para tipo vuelo
                ida_vuelta: "1",
                vueloIda:[],
                //Datos de Reserva para ingresar api
                vuelo: {!! json_encode($id) !!},
                tipo_vuelo: "Ida",
                clase_vuelo: "",
                total_adultos: 0,
                total_niños: 0,
                //Datos para Transacción
                metodo_pago: 0,
                titulo_usuario: "",
                nombres: "",
                apellidos: "",
                email: "",
                telefono: "",
                nombre_tarjeta: "",
                numero_tarjeta: null,
                ccv_tarjeta: null,
                reserva: null
            }
        },  
        methods: {
            async getVueloIda() {
            const response = await fetch('http://127.0.0.1:8000/api/vuelo/'+this.vuelo+'');
                this.vueloIda = await response.json();
            },
            async reservarVuelo(){
                if(this.metodo_pago.toString() == "3"){
                console.log("Número de pago")
                //Validación de tarjeta (13-19 digitos) y ccv (3-4 digitos)
                    if(this.numero_tarjeta.toString().length < 13 || this.numero_tarjeta.toString().length > 19 || this.ccv_tarjeta.toString().length < 3 || this.ccv_tarjeta.toString().length > 4){
                        alert("Los datos ingresados son Inválidos");
                        return console.log("error")
                    }
                }

                try{
                const formData = new FormData();
                formData.append("vuelo", this.vuelo);
                formData.append("tipo_vuelo", this.tipo_vuelo);
                formData.append("clase_vuelo", this.clase_vuelo);
                formData.append("total_adultos", this.total_adultos);
                formData.append("total_niños", this.total_niños);

                await fetch('http://127.0.0.1:8000/api/reserva',{
                    method: 'post',
                    headers:{
                    },body: formData
                })
                .then(response => response.json()).then(json => this.resultado_reserva = json).catch(err => console.log(err));
                }catch(error){
                    console.log(error);
                }
                this.reserva = this.resultado_reserva[0].id;

                try{
                    const transData = new FormData();
                    transData.append("reserva", this.reserva);
                    transData.append("metodo_pago", this.metodo_pago);
                    transData.append("titulo_usuario", this.titulo_usuario);
                    transData.append("nombres", this.nombres);
                    transData.append("apellidos", this.apellidos);
                    transData.append("email", this.email);
                    transData.append("telefono", this.telefono);
                    transData.append("nombre_tarjeta", this.nombre_tarjeta);
                    transData.append("numero_tarjeta", this.numero_tarjeta);
                    transData.append("ccv_tarjeta", this.ccv_tarjeta);
                    await fetch('http://127.0.0.1:8000/api/transaccion',{
                        method: 'post',
                        headers:{
                        },body: transData
                    })
                    .then(response => response.json()).then(json => this.resultado_transaccion = json).catch(err => console.log(err));
                }catch{
                console.log(error);
                }
            },
        },
        created() {
            this.getVueloIda();
        },
    }).mount("#app");
</script>
</body>
</html>
