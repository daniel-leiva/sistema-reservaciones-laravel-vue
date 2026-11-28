# Sistema de Reservaciones (Laravel + Vue.js)

Aplicación web académica desarrollada con Laravel 9 y Vue.js 3 para la búsqueda y reservación de vuelos y hoteles, consulta de habitaciones disponibles, validación básica de usuarios y registro de transacciones de pago sobre MySQL.

## Características principales

- **Interfaz web multipágina:** vistas construidas con Blade, Bootstrap 5 y Vue.js 3 (CDN) para portada (`/inicio`), listado y filtrado de vuelos (`/lista_vuelos`), catálogo y filtrado de hoteles (`/lista_hoteles`), reservación de vuelos (`/reserva_vuelo/{id}`), reservación de hoteles (`/reserva_hotel/{id}`) y consulta de reservas (`/lista_reservas`).
- **Módulo de aerolíneas y vuelos:** endpoints internos en `routes/web.php` para gestión de aerolíneas, listado y búsqueda de vuelos, filtrado por rango de fechas (`/api/filtrar_vuelos/{filtro_fecha1}/{filtro_fecha2}`), creación, actualización y eliminación.
- **Módulo de hoteles y habitaciones:** gestión de hoteles (con calificación, reseña, tipos de habitación e imágenes), listado de habitaciones disponibles por hotel (`/api/habitaciones_disponibles/{hotel}`) y filtrado de habitaciones (`/api/filtrar_habitaciones/{hotel}`).
- **Reservaciones y transacciones de pago:** registro de reservas de vuelos y hoteles con detalle de huéspedes, habitaciones y transacciones asociadas a métodos de pago (`metodo_pagos`), incluyendo registro de tarjetas en `tarjeta_clientes` y `tarjeta_cliente_hotels`.
- **Validación básica de usuario:** endpoint `/api/validar_usuario` en `UsuarioController` para verificar credenciales contra la tabla `usuarios`.

## Tecnologías utilizadas

- **Backend:** PHP (`^8.0.2`), Laravel (`^9.19`), Laravel Sanctum (`^3.0`)
- **Frontend:** Blade, Vue.js 3 (CDN), Bootstrap 5, Vite (`^3.0.0`), Axios
- **Base de datos:** MySQL (24 migraciones Eloquent)

## Contexto y estado del proyecto

Proyecto académico de integración web full stack con Laravel y Vue.js; **no está preparado para uso en producción ni para procesar pagos reales**.

Relación y diferencias frente a otros proyectos de reservaciones del portafolio:
- **Frente a `api-reservaciones-laravel`:** `sistema-reservaciones-laravel-vue` amplía el alcance hacia una aplicación web completa con 6 vistas Blade/Vue funcionales, validación de usuarios, calificación de hoteles y módulos de métodos de pago y transacciones.
- **Frente a `sistema-aerolinea-laravel-vue`:** incorpora vistas y flujos específicos para catálogo y reserva de hoteles (`/lista_hoteles`, `/reserva_hotel/{id}`), consulta unificada de reservas (`/lista_reservas`), disponibilidad/filtrado de habitaciones y validación de usuario (`/api/validar_usuario`), a diferencia de `sistema-aerolinea-laravel-vue` que centra su interfaz en vuelos (`/reservar_vuelo/{id}` y `/vuelos_reservados`).

Limitaciones de seguridad y funcionalidades incompletas comprobadas en el código:
- **Autenticación y CSRF:** los endpoints `/api/...` en `routes/web.php` carecen de middleware de autenticación o autorización, `VerifyCsrfToken` excluye todas las rutas (`*`), y `UsuarioController::validar_usuario` compara contraseñas en texto plano sin hash ni emisión de sesión o token.
- **Datos financieros y de pago:** `TransaccionController` y `TransaccionHotelController` almacenan números de tarjeta y códigos `ccv` en columnas numéricas planas (`tarjeta_clientes` y `tarjeta_cliente_hotels`) sin tokenización ni cumplimiento PCI-DSS, y los endpoints de consulta devuelven dicha relación en JSON.
- **Validación y configuración:** los controladores asignan parámetros sin `$request->validate(...)`, las vistas Blade consumen URLs fijas a `http://127.0.0.1:8000/api/...`, no existe ruta raíz (`/`) definida ni seeders con datos iniciales.
- **Métodos sin implementar:** en `UsuarioController` (`store`, `show`, `update`, `destroy`) y `TransaccionHotelController::index` permanecen como plantillas vacías.

## Autor y colaboradores

- **Daniel Alejandro Arita Leiva** — Desarrollo del proyecto (único contribuyente registrado en el historial Git).
