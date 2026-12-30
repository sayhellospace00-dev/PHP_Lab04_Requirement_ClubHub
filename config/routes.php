<?php
// BẢNG ROUTE — ClubHub (bản khung)
// Router duyệt từ trên xuống: route cụ thể (/events/create) phải đứng TRƯỚC route có tham số (/events/{id}).

$router->get('/',                              [HomeController::class, 'index']);

$router->get('/events',                        [EventController::class, 'index']);
$router->get('/events/create',                 [EventController::class, 'create']);
$router->post('/events',                       [EventController::class, 'store']);
$router->get('/events/{id}',                   [EventController::class, 'show']);
$router->get('/events/{id}/edit',              [EventController::class, 'edit']);
$router->post('/events/{id}',                  [EventController::class, 'update']);
$router->post('/events/{id}/delete',           [EventController::class, 'destroy']);

// TODO-01: khai báo 7 route còn lại theo bảng "Route / endpoint" trong Requirement:
//   GET  /events/{id}/attendees       → EventController@attendees
//   POST /events/{id}/register        → RegistrationController@store
//   GET  /my-events                   → RegistrationController@index
//   POST /registrations/{id}/cancel   → RegistrationController@cancel
// Kiểm tra: GET /events/1/delete phải trả 405 (route chỉ có POST), không phải 404.


$router->get('/register',                      [AuthController::class, 'registerForm']);
$router->post('/register',                     [AuthController::class, 'register']);
$router->get('/login',                         [AuthController::class, 'loginForm']);
$router->post('/login',                        [AuthController::class, 'login']);
$router->post('/logout',                       [AuthController::class, 'logout']);
