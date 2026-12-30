<?php
/**
 * PRESENTATION LAYER – club announcements  (Lab 5, protected in Lab 7, authorization in Lab 8)
 * The OpenAPI (Swagger) documentation of these routes is in public/v1/docs/paths/AnnouncementPaths.php.
 *
 * This file is loaded OUTSIDE the protected group in index.php: everybody may READ the announcements board.
 * Lab 7 – writing needs a valid token (AuthMiddleware) and every change is written to logs/info.log.
 *
 * Lab 8 – who may do what with announcements:
 *   action                      student                         admin
 *   read                        yes (also without a token)      yes
 *   create                      yes – as the author, unpinned   yes – as the author, may pin
 *   edit / delete               only OWN announcements          every announcement
 *   pin / unpin                 no                              yes
 *   GET /announcements/mine     own announcements               own announcements
 */

Flight::route('GET /announcements', function () {
    $limit = Flight::request()->query['limit'] ?? null;
    if ($limit !== null) {
        Flight::json(Flight::announcement_service()->get_latest($limit));
    } else {
        Flight::json(Flight::announcement_service()->get_all());
    }
});

Flight::route('GET /announcements/@id:[0-9]+', function ($id) {
    Flight::json(Flight::announcement_service()->get_by_id($id));
});

Flight::route('GET /clubs/@id:[0-9]+/announcements', function ($id) {
    Flight::json(Flight::announcement_service()->get_by_club($id));
});

/*
 * Lab 8 – Task 5.3 – GET /announcements/mine: the announcements of the logged-in user.
 *   The id comes from the token – a ?user_id= in the URL is ignored.
 */
Flight::route('GET /announcements/mine', function () {
    Flight::json(Flight::announcement_service()->get_by_user(Flight::get('user')['id']));
})->addMiddleware(new AuthMiddleware());

/** Body: { "club_id": 4, "title": "Debate on Friday", "body": "Room B-103 at 18:00 ...", "is_pinned": true } */
Flight::route('POST /announcements', function () {
    $data = Flight::request()->data->getData();
    // Lab 8 – Task 3.1: the service needs the logged-in user
    $announcement = Flight::announcement_service()->add($data, Flight::get('user'));
    Logger::info("ANNOUNCEMENT CREATED id={$announcement['id']} user=" . Flight::get('user')['id']);
    Flight::json($announcement, 201);
})->addMiddleware(new AuthMiddleware());

Flight::route('PUT /announcements/@id:[0-9]+', function ($id) {
    $data = Flight::request()->data->getData();
    // Lab 8 – Task 3.2: the service needs the logged-in user
    $announcement = Flight::announcement_service()->update($data, $id, Flight::get('user'));
    Logger::info("ANNOUNCEMENT UPDATED id=$id user=" . Flight::get('user')['id']);
    Flight::json($announcement);
})->addMiddleware(new AuthMiddleware());

Flight::route('DELETE /announcements/@id:[0-9]+', function ($id) {
    // Lab 8 – Task 4.2: the service needs the logged-in user
    Flight::announcement_service()->delete($id, Flight::get('user'));
    Logger::info("ANNOUNCEMENT DELETED id=$id user=" . Flight::get('user')['id']);
    Flight::json(['message' => 'Announcement deleted.']);
})->addMiddleware(new AuthMiddleware());

/*
 * Lab 8 – Task 2 – PUT /announcements/{id}/pin   (admins only)
 *   Body: { "is_pinned": true }  or  { "is_pinned": false }
 *   AuthMiddleware FIRST (401), RoleMiddleware SECOND (403).
 */
Flight::route('PUT /announcements/@id:[0-9]+/pin', function ($id) {
    $data = Flight::request()->data->getData();
    $announcement = Flight::announcement_service()->set_pinned($id, $data['is_pinned'] ?? false);
    $action = $announcement['is_pinned'] ? 'PINNED' : 'UNPINNED';
    Logger::info("ANNOUNCEMENT $action id=$id user=" . Flight::get('user')['id']);
    Flight::json($announcement);
})->addMiddleware(new AuthMiddleware())->addMiddleware(new RoleMiddleware([Roles::ADMIN]));
