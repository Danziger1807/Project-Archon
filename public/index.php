<?php 
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Slim\Factory\AppFactory;
use Slim\Views\Twig;
use Slim\Views\TwigMiddleware;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

$app = AppFactory::create();

$app->setBasePath('/Project-Archon/public');

$twig = Twig::create(__DIR__ . '/../templates', ['cache' => false]);
$twig->getEnvironment()->addGlobal('base_path', '/Project-Archon/public');
$app->add(TwigMiddleware::create($app, $twig));

$app->get('/', function (Request $request, Response $response) use ($twig) {
    return $twig->render($response, 'home.twig', [
        'title' => 'Welcome to Project Archon',
        'message' => 'This is a sample application using Slim and Twig.'
    ]);    
});

(require __DIR__ . '/../routes/pages.php')($app, $twig);

$app->run();