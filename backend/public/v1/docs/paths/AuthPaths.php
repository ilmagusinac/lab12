<?php
use OpenApi\Attributes as OA;

/*
 * OpenAPI documentation of rest/routes/AuthRoutes.php.
 * swagger-php reads the #[OA\...] attributes; the methods are empty – they only carry the documentation.
 * Keep it in sync with the routes: one method per endpoint.
 */
class AuthPaths
{
    #[OA\Post(
        path: '/auth/register',
        tags: ['auth'],
        summary: 'Create a student account (role is always student)',
        security: [],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['first_name', 'last_name', 'email', 'password'],
                properties: [
                    new OA\Property(property: 'first_name', type: 'string', example: 'Amar'),
                    new OA\Property(property: 'last_name', type: 'string', example: 'Hodžić'),
                    new OA\Property(property: 'email', type: 'string', example: 'amar@campusevents.ba'),
                    new OA\Property(
                        property: 'faculty',
                        type: 'string',
                        enum: ['FENS', 'FASS', 'FBA', 'FEDU'],
                        example: 'FENS'
                    ),
                    new OA\Property(property: 'password', type: 'string', example: 'Secret123'),
                    new OA\Property(property: 'password_confirm', type: 'string', example: 'Secret123')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'User and JWT',
                content: new OA\JsonContent(ref: '#/components/schemas/AuthResponse')
            ),
            new OA\Response(
                response: 400,
                description: 'Invalid data or email taken',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            )
        ]
    )]
    public function postAuthRegister() {}

    #[OA\Post(
        path: '/auth/login',
        tags: ['auth'],
        summary: 'Log in with email and password',
        security: [],
        description: 'Copy the token from the answer and click Authorize – Swagger then sends it with every request.',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', example: 'admin@campusevents.ba'),
                    new OA\Property(property: 'password', type: 'string', example: 'Admin123!')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'User and JWT',
                content: new OA\JsonContent(ref: '#/components/schemas/AuthResponse')
            ),
            new OA\Response(
                response: 401,
                description: 'Invalid email or password',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            )
        ]
    )]
    public function postAuthLogin() {}

    #[OA\Get(
        path: '/auth/me',
        tags: ['auth'],
        summary: 'The logged-in user',
        responses: [
            new OA\Response(
                response: 200,
                description: 'Current user',
                content: new OA\JsonContent(ref: '#/components/schemas/User')
            ),
            new OA\Response(
                response: 401,
                description: 'Missing or invalid token',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            )
        ]
    )]
    public function getAuthMe() {}

    #[OA\Put(
        path: '/auth/me',
        tags: ['auth'],
        summary: 'Update my name or password',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'first_name', type: 'string', example: 'Lejla'),
                    new OA\Property(property: 'last_name', type: 'string', example: 'Hadžić'),
                    new OA\Property(
                        property: 'password',
                        type: 'string',
                        example: 'NewSecret123',
                        description: 'Optional'
                    ),
                    new OA\Property(property: 'password_confirm', type: 'string', example: 'NewSecret123')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Updated user',
                content: new OA\JsonContent(ref: '#/components/schemas/User')
            ),
            new OA\Response(
                response: 400,
                description: 'Invalid data',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            ),
            new OA\Response(
                response: 401,
                description: 'Missing or invalid token',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            )
        ]
    )]
    public function putAuthMe() {}

    /*
     * Lab 7 – Task 6.2 – GET /auth/session (Task 4): needs the token, answers 200 with the Session schema or 401.
     */
    #[OA\Get(
        path: '/auth/session',
        tags: ['auth'],
        summary: 'Who is logged in and how long the token is still valid',
        responses: [
            new OA\Response(
                response: 200,
                description: 'The user from the token and its expiry time',
                content: new OA\JsonContent(ref: '#/components/schemas/Session')
            ),
            new OA\Response(
                response: 401,
                description: 'Missing, invalid or expired token',
                content: new OA\JsonContent(ref: '#/components/schemas/Error')
            )
        ]
    )]
    public function getAuthSession() {}
}
