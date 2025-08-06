<?php
use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\Twig;

return function(App $app, Twig $twig) {

$app->group('/admin', function (RouteCollectorProxy $group) {

    // Dashboard
    $group->get('/dashboard', function (Request $request, Response $response) {
        $view = Twig::fromRequest($request);
        return $view->render($response, 'admin/dashboard.twig');
    });

    // Lista użytkowników
    $group->get('/users', function (Request $request, Response $response) {
        $view = Twig::fromRequest($request);
        return $view->render($response, 'admin/users.twig');
    });

    // Formularz dodawania użytkownika
    $group->get('/users/add', function (Request $request, Response $response) {
        $view = Twig::fromRequest($request);
        return $view->render($response, 'admin/add_user.twig');
    });

    // Zarządzanie wirtualnym archiwum
    $group->get('/archive', function (Request $request, Response $response) {
        $view = Twig::fromRequest($request);
        return $view->render($response, 'admin/archive.twig');
    });

});

};