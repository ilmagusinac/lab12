<?php
use OpenApi\Attributes as OA;

/*
 * OpenAPI documentation of rest/routes/AnnouncementRoutes.php.
 * swagger-php reads the #[OA\...] attributes; the methods are empty – they only carry the documentation.
 * Keep it in sync with the routes: one method per endpoint.
 */

/*
 * Lab 6 – Task 5 – document the six announcement routes from Lab 5 (Task 5). ClubPaths.php is the example.
 * Every endpoint gets tags: ['announcements'] and uses the schemas from Task 2.2 and the Error / Message schemas.
 *
 *   Method   Path                          Method name                  Parameters                      Responses
 *   GET      /announcements                getAnnouncements()           limit (query, integer, 1–20)    200 Announcement[], 400
 *   GET      /announcements/{id}           getAnnouncementsById()       id (path)                       200 Announcement, 404
 *   GET      /clubs/{id}/announcements     getClubsByIdAnnouncements()  id (path)                       200 Announcement[], 404
 *   POST     /announcements                postAnnouncements()          body AnnouncementInput          201 Announcement, 400
 *   PUT      /announcements/{id}           putAnnouncementsById()       id (path) + AnnouncementInput   200 Announcement, 400, 404
 *   DELETE   /announcements/{id}           deleteAnnouncementsById()    id (path)                       200 Message, 404
 *
 * GET /clubs/{id}/announcements gets the tags ['clubs', 'announcements'].
 */
/*
 * Lab 8 – Task 6
 *   6.1  PUT and DELETE /announcements/{id}: + 403 'Not your announcement' (Error), before the 404
 *   6.2  putAnnouncementsByIdPin():  PUT /announcements/{id}/pin – admins only
 *          id (path), body { "is_pinned": true }, responses 200 Announcement, 400, 401, 403, 404
 *   6.3  getAnnouncementsMine():     GET /announcements/mine – responses 200 Announcement[], 401
 */
/*
 * Lab 7 – Task 6.1 – the announcements board is public, writing needs a token (Task 2):
 *   the three GET endpoints say  security: []  (no Authorize needed),
 *   POST, PUT and DELETE get one more answer:  401 – Missing, invalid or expired token (Error).
 */
class AnnouncementPaths
{
    #[OA\Get(
        path: '/announcements',
        tags: ['announcements'],
        security: [],
        summary: 'List all announcements, or only the newest ones',
        description: 'Pinned announcements come first. With ?limit= only the newest announcements, pinned or not.',
        parameters: [
            new OA\Parameter(
                name: 'limit',
                in: 'query',
                required: false,
                description: 'Only the newest announcements (1–20)',
                example: 3,
                schema: new OA\Schema(type: 'integer', minimum: 1, maximum: 20)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of announcements',
                content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Announcement'))
            ),
            new OA\Response(
                response: 400,
                description: 'limit is not a number from 1 to 20',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            )
        ]
    )]
    public function getAnnouncements() {}

    #[OA\Get(
        path: '/announcements/{id}',
        tags: ['announcements'],
        security: [],
        summary: 'Get one announcement',
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                example: 1,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'The announcement',
                content: new OA\JsonContent(ref: '#/components/schemas/Announcement')
            ),
            new OA\Response(
                response: 404,
                description: 'Announcement not found',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            )
        ]
    )]
    public function getAnnouncementsById() {}

    #[OA\Get(
        path: '/clubs/{id}/announcements',
        tags: ['clubs', 'announcements'],
        security: [],
        summary: 'All announcements of one club',
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                example: 1,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Announcements of the club',
                content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Announcement'))
            ),
            new OA\Response(
                response: 404,
                description: 'Club not found',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            )
        ]
    )]
    public function getClubsByIdAnnouncements() {}

    #[OA\Post(
        path: '/announcements',
        tags: ['announcements'],
        summary: 'Create an announcement as the logged-in user',
        description: 'The author is taken from the token – user_id in the body is ignored. Only admins can pin (students: is_pinned is always false). Rule: a club can have only one pinned announcement.',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/AnnouncementInput')
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Created announcement',
                content: new OA\JsonContent(ref: '#/components/schemas/Announcement')
            ),
            new OA\Response(
                response: 400,
                description: 'Invalid data or a second pinned announcement',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            ),
            new OA\Response(
                response: 401,
                description: 'Missing, invalid or expired token',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            )
        ]
    )]
    public function postAnnouncements() {}

    #[OA\Put(
        path: '/announcements/{id}',
        tags: ['announcements'],
        summary: 'Update an announcement (students: only their own)',
        description: 'The author never changes. Only admins can change is_pinned – for students it stays as it is.',
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                example: 1,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/AnnouncementInput')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Updated announcement',
                content: new OA\JsonContent(ref: '#/components/schemas/Announcement')
            ),
            new OA\Response(
                response: 400,
                description: 'Invalid data or a second pinned announcement',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            ),
            new OA\Response(
                response: 401,
                description: 'Missing, invalid or expired token',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            ),
            new OA\Response(
                response: 403,
                description: 'Not your announcement',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            ),
            new OA\Response(
                response: 404,
                description: 'Announcement not found',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            )
        ]
    )]
    public function putAnnouncementsById() {}

    #[OA\Delete(
        path: '/announcements/{id}',
        tags: ['announcements'],
        summary: 'Delete an announcement (students: only their own)',
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                example: 1,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Deleted',
                content: new OA\JsonContent(ref: '#/components/schemas/Message')
            ),
            new OA\Response(
                response: 401,
                description: 'Missing, invalid or expired token',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            ),
            new OA\Response(
                response: 403,
                description: 'Not your announcement',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            ),
            new OA\Response(
                response: 404,
                description: 'Announcement not found',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            )
        ]
    )]
    public function deleteAnnouncementsById() {}

    #[OA\Get(
        path: '/announcements/mine',
        tags: ['announcements'],
        summary: 'The announcements of the logged-in user',
        description: 'The user comes from the token – there is no user_id parameter.',
        responses: [
            new OA\Response(
                response: 200,
                description: 'My announcements, the newest first',
                content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Announcement'))
            ),
            new OA\Response(
                response: 401,
                description: 'Missing, invalid or expired token',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            )
        ]
    )]
    public function getAnnouncementsMine() {}

    #[OA\Put(
        path: '/announcements/{id}/pin',
        tags: ['announcements'],
        summary: 'Pin or unpin an announcement (admins only)',
        description: 'Rule: a club can have only one pinned announcement.',
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                example: 2,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['is_pinned'],
                properties: [new OA\Property(property: 'is_pinned', type: 'boolean', example: true)]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'The pinned or unpinned announcement',
                content: new OA\JsonContent(ref: '#/components/schemas/Announcement')
            ),
            new OA\Response(
                response: 400,
                description: 'The club already has a pinned announcement',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            ),
            new OA\Response(
                response: 401,
                description: 'Missing, invalid or expired token',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            ),
            new OA\Response(
                response: 403,
                description: 'Admins only',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            ),
            new OA\Response(
                response: 404,
                description: 'Announcement not found',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            )
        ]
    )]
    public function putAnnouncementsByIdPin() {}
}
