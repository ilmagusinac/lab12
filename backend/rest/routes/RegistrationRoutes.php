<?php
/**
 * PRESENTATION LAYER – registrations  (Lab 5 – finished; Lab 8: authorization)
 *
 * Authorization:
 *  - admins: everything (register anybody, check in, delete)
 *  - students: see/cancel ONLY their own registrations, register only themselves
 *  The ownership checks are business rules -> they live in RegistrationService (check_owner).
 * The OpenAPI (Swagger) documentation of these routes is in public/v1/docs/paths/RegistrationPaths.php.
 */

Flight::route('GET /registrations', function () {
    $user_id = Flight::request()->query['user_id'] ?? null;
    Flight::json(Flight::registration_service()->get_for_user(Flight::get('user'), $user_id));
});

Flight::route('GET /registrations/@id:[0-9]+', function ($id) {
    Flight::json(Flight::registration_service()->get_by_id_for($id, Flight::get('user')));
});

/** Register for an event. Body: { "event_id": 12 }  (students always register themselves, admins may send user_id) */
Flight::route('POST /registrations', function () {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::registration_service()->add($data, Flight::get('user')), 201);
});

Flight::route('PUT /registrations/@id:[0-9]+/cancel', function ($id) {
    Flight::json(Flight::registration_service()->cancel($id, Flight::get('user')));
});

Flight::route('PUT /registrations/@id:[0-9]+/attend', function ($id) {
    Flight::json(Flight::registration_service()->mark_attended($id));
})->addMiddleware(new RoleMiddleware([Roles::ADMIN]));

/** Deleting an active registration gives the seat back (RegistrationService::delete()). */
Flight::route('DELETE /registrations/@id:[0-9]+', function ($id) {
    Flight::registration_service()->delete($id);
    Flight::json(['message' => 'Registration deleted.']);
})->addMiddleware(new RoleMiddleware([Roles::ADMIN]));
