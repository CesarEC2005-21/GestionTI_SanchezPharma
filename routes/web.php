<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileAdminController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SedeController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Cliente\CartController;
use App\Http\Controllers\Cliente\CheckoutController;
use App\Http\Controllers\Cliente\OrderController;
use App\Http\Controllers\Cliente\ProfileController;
use App\Http\Controllers\Cliente\ValoracionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\LoginAdminController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SearchProductController;
use Illuminate\Support\Facades\Route;


//RUTAS - VISTAS PÚBLICAS
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/nosotros', [PageController::class, 'nosotros'])->name('nosotros');
Route::get('/contacto', [ContactController::class, 'create'])->name('contacto');
Route::post('/contacto', [ContactController::class, 'store'])->name('contacto.store');
Route::get('/servicios', [PageController::class, 'servicios'])->name('servicios');
Route::get('/sedes', [PageController::class, 'sedes'])->name('sedes');
Route::get('/catalogo', [PageController::class, 'catalogo'])->name('catalogo'); // Catálogo general
Route::get('/catalogo/{categoria}', [PageController::class, 'catalogoCategoria'])->name('catalogo.categoria'); // Catálogo por categoría
Route::get('/catalogo/{categoria}/{slug}', [PageController::class, 'detalleProducto'])->name('detalleProducto'); // Detalle de producto


//RUTAS DE AUTENTICACIÓN PARA CLIENTES
// RUTAS DE AUTENTICACIÓN PARA CLIENTES (solo invitados)
Route::middleware('guest')->group(function () {

    Route::get('/register', [RegisterController::class, 'index'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});


Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

//Login para administrador
Route::get('/loginAdmin', [LoginAdminController::class, 'index'])->name('loginAdmin');
Route::post('/loginAdmin', [LoginAdminController::class, 'login'])->name('loginAdmin.login');

// Verificación de código de administrador
Route::get('/verifyAdmin', [LoginAdminController::class, 'showVerificationForm'])->name('verifyAdmin');
Route::post('/verifyAdmin', [LoginAdminController::class, 'verifyCode'])->name('verifyAdmin');

Route::get('/products/search', [SearchProductController::class, 'search'])->name('products.search');

Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/content', [CartController::class, 'content'])->name('cart.content');
Route::post('/cart/update/{item}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/remove/{item}', [CartController::class, 'remove'])->name('cart.remove');

//RUTAS PARA EL CLIENTE AUTENTICADO
// Grupo de rutas para clientes autenticados
Route::middleware(['auth', 'cliente'])->prefix('cliente')->group(function () {
    Route::get('/home', [PageController::class, 'indexClient'])->name('homeClient');
    Route::get('/profile', [ProfileController::class, 'profile'])->name('profile');
    Route::put('/profile/actualizar', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/contrasena', [ProfileController::class, 'password'])->name('profile.password');
    Route::resource('orders', OrderController::class)
        ->only(['index', 'show'])
        ->names([
            'index' => 'client.orders',         // GET  /cliente/orders      named "orders"
            'show' => 'client.orders.show',    // GET  /cliente/orders/{id} named "orders.show"
        ]);
    // Nueva ruta para cancelar órdenes
    Route::put('/orders/{order}/cancel', [OrderController::class, 'cancel'])
        ->name('client.orders.cancel');

    Route::get('/mycart', [CartController::class, 'mycart'])->name('mycart');
    Route::get('/mycart/partial', [CartController::class, 'partial'])->name('mycart.partial');
    Route::get('/checkout', [CheckoutController::class, 'showCheckout'])->name('checkout');
    Route::get('/checkout/shipping', [CheckoutController::class, 'showShipping'])->name('checkout.shipping.form');
    Route::post('/checkout/shipping', [CheckoutController::class, 'saveShipping'])->name('checkout.shipping');
    Route::get('/checkout/payment', [CheckoutController::class, 'showPayment'])->name('checkout.payment');
    Route::post('/checkout/process', [CheckoutController::class, 'processPayment'])->name('checkout.process');
    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/checkout/cancel', [CheckoutController::class, 'cancel'])->name('checkout.cancel');

    // Ruta para valoraciones de productos
    Route::post('/productos/{producto}/valorar', [ValoracionController::class, 'store'])->name('productos.valorar');
    Route::put('/valoraciones/{valoracion}', [ValoracionController::class, 'update'])->name('valoraciones.update');
    Route::delete('/valoraciones/{valoracion}', [ValoracionController::class, 'destroy'])->name('valoraciones.destroy');
    // ... otras rutas de cliente
});

//RUTAS PARA EL ADMIN AUTENTICADO
// Grupo de rutas para administradores autenticados
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/homeAdmin', [PageController::class, 'indexAdmin'])->name('homeAdmin');
    Route::get('/profileAdmin', [ProfileAdminController::class, 'profileAdmin'])->name('profileAdmin');
    Route::put('/profileAdmin', [ProfileAdminController::class, 'update'])->name('profileAdmin.update');
    Route::put('/profileAdmin/password', [ProfileAdminController::class, 'updatePassword'])->name('profileAdmin.password');

    Route::get('/settings', [PageController::class, 'settings'])->name('settings');
    // Mensajes de contacto
    Route::get('/messageContact', [MessageController::class, 'messageContact'])->name('messageContact');
    Route::get('/messages/{id}', [MessageController::class, 'showMessage'])->name('admin.messages.show');
    Route::delete('/messages/{id}', [MessageController::class, 'destroyMessage'])->name('admin.messages.destroy');

    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    Route::delete('/valoraciones/{valoracion}', [ValoracionController::class, 'destroy'])->name('admin.valoraciones.destroy');
    Route::resource('sedes', SedeController::class);
    Route::resource('users', UserController::class);
    Route::resource('orders', AdminOrderController::class);

    Route::patch('/admin/messages/{id}/show', [MessageController::class, 'showPublic'])->name('admin.messages.show');
    Route::patch('/admin/messages/{id}/hide', [MessageController::class, 'hidePublic'])->name('admin.messages.hide');

    Route::get('/reportes/ventas', [ReportController::class, 'salesReports'])->name('admin.reports.sales');
    Route::get('/reportes/ventas/periodo', [ReportController::class, 'salesByPeriod'])->name('admin.reports.sales.period');
    Route::get('/reportes/ventas/exportar', [ReportController::class, 'exportSales'])->name('admin.reports.export');

    Route::post('/mark-notifications-as-read', [NotificationController::class, 'markAsRead'])->name('markNotificationsAsRead');
});

// ⚠️ RUTA TEMPORAL PARA FORZAR INICIO DE SESIÓN COMO ADMINISTRADOR EN PRODUCCIÓN
// Una vez que logres entrar, recuerda borrar esta ruta para proteger tu sistema.
Route::get('/forzar-login-admin-temp', function () {
    $user = App\Models\User::where('email', 'cesarAEC1234@gmail.com')->first();
    if (!$user) {
        $user = App\Models\User::create([
            'name' => 'Cesar AEC',
            'username' => 'cesaraec',
            'email' => 'cesarAEC1234@gmail.com',
            'password' => 'Cesar123*',
            'telefono' => '999999999',
            'dni' => '00000000',
            'rol' => 'admin',
            'email_verified_at' => now(),
        ]);
    } else {
        $user->update([
            'password' => 'Cesar123*',
            'rol' => 'admin',
            'email_verified_at' => now(),
        ]);
    }

    // Iniciar sesión directamente en el navegador
    Illuminate\Support\Facades\Auth::login($user);

    return "<h1>¡Usuario '{$user->email}' configurado y logueado con exito!</h1><p>Intenta entrar al panel de administracion en otra pestana: <a href='/admin/homeAdmin' target='_blank'>/admin/homeAdmin</a></p><p>O bien, intenta iniciar sesion de forma normal con la contrasena: <strong>Cesar123*</strong> en <a href='/loginAdmin'>/loginAdmin</a></p>";
});