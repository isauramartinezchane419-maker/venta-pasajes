<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PasajeController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\RutaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ReporteController;
use Illuminate\Support\Facades\Route;

// Rutas de Invitados (Login)
Route::middleware("guest")->group(function () {
    Route::get("/", [LoginController::class, "index"])->name("login");
    Route::post("/", [LoginController::class, "login"]);
});

// Rutas Autenticadas (Dashboard, Ventas, Rutas, Salidas, Buses y Clientes)
Route::middleware("auth")->group(function () {
    Route::get("/home", [HomeController::class, "index"])->name("home");
    Route::post("/logout", [LoginController::class, "logout"])->name("logout");

    // Módulo Ventas
    Route::get("/ventas", [VentaController::class, "index"])->name("admin.ventas");
    Route::get("/ventas/listado", [VentaController::class, "listado"])->name("admin.ventas.listado");
    Route::get("/ventas/index", [VentaController::class, "index"])->name("admin.ventas.index");
    Route::get("/ventas/list", [VentaController::class, "listado"]);
    Route::get("/ventas/{id}/ticket", [VentaController::class, "imprimirTicket"])->where("id", "[0-9]+")->name("admin.ventas.ticket");
    Route::get("/ventas/salida/{id}", [VentaController::class, "getSalidaData"])->where("id", "[0-9]+")->name("admin.ventas.salida_data");
    Route::post("/ventas", [VentaController::class, "store"])->name("admin.ventas.store");
    Route::post("/ventas/finalizar/{id}", [VentaController::class, "finalizarVenta"])->where("id", "[0-9]+")->name("admin.ventas.finalizar");
    Route::put("/ventas/{id}", [VentaController::class, "update"])->where("id", "[0-9]+")->name("admin.ventas.update");
    Route::delete("/ventas/{id}", [VentaController::class, "destroy"])->where("id", "[0-9]+")->name("admin.ventas.destroy");

    // Módulo Reportes de Ventas
    Route::get("/reportes/ventas", [ReporteController::class, "ventas"])->name("admin.reportes.ventas");
    Route::get("/reportes/ventas/pdf", [ReporteController::class, "exportarPdf"])->name("admin.reportes.ventas.pdf");
    Route::get("/reportes/ventas/excel", [ReporteController::class, "exportarExcel"])->name("admin.reportes.ventas.excel");

    // CARPETA 1: SALIDAS PROGRAMADAS (resources/views/admin/salidas/)
    Route::get("/salidas", [RutaController::class, "salidas"])->name("admin.salidas.index");
    Route::get("/salidas/create", [RutaController::class, "createSalida"])->name("admin.salidas.create");
    Route::post("/salidas", [RutaController::class, "storeSalida"])->name("admin.salidas.store");
    Route::get("/salidas/{id}", [RutaController::class, "showSalida"])->where("id", "[0-9]+")->name("admin.salidas.show");
    Route::get("/salidas/{id}/edit", [RutaController::class, "editSalida"])->where("id", "[0-9]+")->name("admin.salidas.edit");
    Route::put("/salidas/{id}", [RutaController::class, "updateSalida"])->where("id", "[0-9]+")->name("admin.salidas.update");
    Route::delete("/salidas/{id}", [RutaController::class, "destroySalida"])->where("id", "[0-9]+")->name("admin.salidas.destroy");

    // CARPETA 2: RUTAS INTERPROVINCIALES (resources/views/admin/rutas/)
    Route::get("/rutas", [RutaController::class, "rutas"])->name("admin.rutas.index");
    Route::get("/rutas/lista", [RutaController::class, "rutas"])->name("admin.rutas.lista");
    Route::get("/rutas/create", [RutaController::class, "createRuta"])->name("admin.rutas.create");
    Route::post("/rutas", [RutaController::class, "storeRuta"])->name("admin.rutas.store");
    Route::get("/rutas/{id}", [RutaController::class, "showRuta"])->where("id", "[0-9]+")->name("admin.rutas.show");
    Route::get("/rutas/{id}/edit", [RutaController::class, "editRuta"])->where("id", "[0-9]+")->name("admin.rutas.edit");
    Route::put("/rutas/{id}", [RutaController::class, "updateRuta"])->where("id", "[0-9]+")->name("admin.rutas.update");
    Route::delete("/rutas/{id}", [RutaController::class, "destroyRuta"])->where("id", "[0-9]+")->name("admin.rutas.destroy");

    // CARPETA 3: AUTOMÓVILES (resources/views/admin/buses/)
    Route::get("/buses", [RutaController::class, "buses"])->name("admin.buses.index");
    Route::get("/buses/create", [RutaController::class, "createBus"])->name("admin.buses.create");
    Route::post("/buses", [RutaController::class, "storeBus"])->name("admin.buses.store");
    Route::get("/buses/{id}", [RutaController::class, "showBus"])->where("id", "[0-9]+")->name("admin.buses.show");
    Route::get("/buses/{id}/edit", [RutaController::class, "editBus"])->where("id", "[0-9]+")->name("admin.buses.edit");
    Route::put("/buses/{id}", [RutaController::class, "updateBus"])->where("id", "[0-9]+")->name("admin.buses.update");
    Route::delete("/buses/{id}", [RutaController::class, "destroyBus"])->where("id", "[0-9]+")->name("admin.buses.destroy");

    // CARPETA 4: CLIENTES / PASAJEROS (resources/views/admin/clientes/)
    Route::get("/clientes", [ClienteController::class, "index"])->name("admin.clientes.index");
    Route::get("/clientes/create", [ClienteController::class, "create"])->name("admin.clientes.create");
    Route::post("/clientes", [ClienteController::class, "store"])->name("admin.clientes.store");
    Route::get("/clientes/buscar", [ClienteController::class, "buscarPorDocumento"])->name("admin.clientes.buscar");
    Route::get("/clientes/{id}", [ClienteController::class, "show"])->where("id", "[0-9]+")->name("admin.clientes.show");
    Route::get("/clientes/{id}/edit", [ClienteController::class, "edit"])->where("id", "[0-9]+")->name("admin.clientes.edit");
    Route::put("/clientes/{id}", [ClienteController::class, "update"])->where("id", "[0-9]+")->name("admin.clientes.update");
    Route::delete("/clientes/{id}", [ClienteController::class, "destroy"])->where("id", "[0-9]+")->name("admin.clientes.destroy");

    // Alias para retrocompatibilidad
    Route::get("/rutas/salida/create", [RutaController::class, "createSalida"])->name("admin.rutas.salida.create");
    Route::post("/rutas/salida", [RutaController::class, "storeSalida"])->name("admin.rutas.salida.store");
    Route::post("/rutas/ruta", [RutaController::class, "storeRuta"])->name("admin.rutas.ruta.store");
    Route::post("/rutas/bus", [RutaController::class, "storeBus"])->name("admin.rutas.bus.store");
    Route::delete("/rutas/salida/{id}", [RutaController::class, "destroySalida"])->where("id", "[0-9]+")->name("admin.rutas.salida.destroy");

    // SECCIÓN 1: GESTIÓN DE USUARIOS (resources/views/admin/usuarios/)
    Route::get("/usuarios", [UsuarioController::class, "index"])->name("admin.usuarios.index");
    Route::get("/get-users", [UsuarioController::class, "get"])->name("admin.get_users");
    Route::post("/save-user", [UsuarioController::class, "save"])->name("admin.save_user");
    Route::post("/detail-user", [UsuarioController::class, "detail"])->name("admin.detail_user");
    Route::post("/store-user", [UsuarioController::class, "storeModal"])->name("admin.store_user");
    Route::post("/delete-user", [UsuarioController::class, "delete"])->name("admin.delete_user");
    Route::post("/view-role", [UsuarioController::class, "viewRole"])->name("admin.view_role");
    Route::post("/update-role", [UsuarioController::class, "updateRole"])->name("admin.update_role");
    Route::get("/usuarios/create", [UsuarioController::class, "create"])->name("admin.usuarios.create");
    Route::post("/usuarios", [UsuarioController::class, "store"])->name("admin.usuarios.store");
    Route::get("/usuarios/{id}/edit", [UsuarioController::class, "edit"])->where("id", "[0-9]+")->name("admin.usuarios.edit");
    Route::get("/usuarios/{id}", [UsuarioController::class, "detail"])->where("id", "[0-9]+")->name("admin.usuarios.detail");
    Route::put("/usuarios/{id}", [UsuarioController::class, "update"])->where("id", "[0-9]+")->name("admin.usuarios.update");
    Route::delete("/usuarios/{id}", [UsuarioController::class, "destroy"])->where("id", "[0-9]+")->name("admin.usuarios.destroy");
    Route::post("/usuarios/{id}/toggle-status", [UsuarioController::class, "toggleStatus"])->where("id", "[0-9]+")->name("admin.usuarios.toggle_status");
    Route::post("/usuarios/{id}/assign-role", [UsuarioController::class, "assignRole"])->where("id", "[0-9]+")->name("admin.usuarios.assign_role");

    // SECCIÓN 2: GESTIÓN DE ROLES Y PERMISOS (resources/views/admin/roles/)
    Route::get("/roles", [RoleController::class, "index"])->name("admin.roles.index");
    Route::get("/get-roles", [RoleController::class, "get"])->name("admin.get_roles");
    Route::post("/save-role", [RoleController::class, "save"])->name("admin.save_role");
    Route::post("/detail-role", [RoleController::class, "detail"])->name("admin.detail_role");
    Route::post("/store-role", [RoleController::class, "store"])->name("admin.store_role");
    Route::post("/delete-role", [RoleController::class, "delete"])->name("admin.delete_role");
    // Rutas estándar y complementarias
    Route::get("/roles/create", [RoleController::class, "create"])->name("admin.roles.create");
    Route::post("/roles", [RoleController::class, "store"])->name("admin.roles.store");
    Route::get("/roles/{id}/edit", [RoleController::class, "edit"])->where("id", "[0-9]+")->name("admin.roles.edit");
    Route::get("/roles/{id}", [RoleController::class, "detail"])->where("id", "[0-9]+")->name("admin.roles.show");
    Route::get("/roles/{id}/detail", [RoleController::class, "detail"])->where("id", "[0-9]+")->name("admin.roles.detail");
    Route::put("/roles/{id}", [RoleController::class, "update"])->where("id", "[0-9]+")->name("admin.roles.update");
    Route::delete("/roles/{id}", [RoleController::class, "destroy"])->where("id", "[0-9]+")->name("admin.roles.destroy");

    // AJAX Asientos
    Route::post("/load-asientos", [PasajeController::class, "load_asientos"])->name("admin.load_asientos");
});