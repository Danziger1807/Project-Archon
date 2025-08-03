<?php
use Slim\App;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\Twig;

return function (App $app, Twig $twig) {

    $app->get('/about', function (Request $request, Response $response) use ($twig) {
        return $twig->render($response, 'pages/about.twig');
    });

    $app->get('/contact', function (Request $request, Response $response) use ($twig) {
        return $twig->render($response, 'pages/contact.twig');
    });

    $app->get('/news', function (Request $request, Response $response) use ($twig) {
        return $twig->render($response, 'pages/news.twig');
    });

    $app->get('/stories', function (Request $request, Response $response) use ($twig) {
        return $twig->render($response, 'pages/stories.twig');
    });

}; 
