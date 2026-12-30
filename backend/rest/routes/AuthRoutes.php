<?php
/**
 * PRESENTATION LAYER – authentication  (Lab 7)
 * register and login are PUBLIC; /auth/me and /auth/session need a valid token (route-level middleware).
 * The OpenAPI (Swagger) documentation of these routes is in public/v1/docs/paths/AuthPaths.php.
 */

Flight::route('POST /auth/register', function () {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::auth_service()->register($data), 201);
});

Flight::route('POST /auth/login', function () {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::auth_service()->login($data));
});

Flight::route('GET /auth/me', function () {
    Flight::json(Flight::auth_service()->get_profile(Flight::get('user')['id']));
})->addMiddleware(new AuthMiddleware());

Flight::route('PUT /auth/me', function () {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::auth_service()->update_profile(Flight::get('user')['id'], $data));
})->addMiddleware(new AuthMiddleware());

/*
 * Lab 7 – Task 4.2 – GET /auth/session: who is logged in and how long the token is still valid.
 *   {"user": {...}, "expires_at": "2026-11-13 10:15:03", "expires_in": 86395}
 */
Flight::route('GET /auth/session', function () {
    $expires = Flight::get('token_exp');
    Flight::json([
        'user' => Flight::get('user'),
        'expires_at' => date('Y-m-d H:i:s', $expires),
        'expires_in' => $expires - time()
    ]);
})->addMiddleware(new AuthMiddleware());
