<?php
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;

require __DIR__ . '/vendor/autoload.php';

$app = AppFactory::create();

// Adiciona o middleware de roteamento e de erro do Slim
$app->addRoutingMiddleware();
$app->addErrorMiddleware(true, true, true);

// Método GET
$app->get('/api', function (Request $request, Response $response, $args) {
    $payload = json_encode(['mensagem' => 'Método GET executado com sucesso. TDE 04 concluído!']);
    $response->getBody()->write($payload);
    return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
});

// Método POST
$app->post('/api', function (Request $request, Response $response, $args) {
    $payload = json_encode(['mensagem' => 'Método POST: Recurso criado com sucesso.']);
    $response->getBody()->write($payload);
    return $response->withHeader('Content-Type', 'application/json')->withStatus(201);
});

// Método PUT
$app->put('/api/{id}', function (Request $request, Response $response, array $args) {
    $id = $args['id'];
    $payload = json_encode(['mensagem' => "Método PUT: Recurso de ID $id atualizado com sucesso."]);
    $response->getBody()->write($payload);
    return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
});

// Método DELETE
$app->delete('/api/{id}', function (Request $request, Response $response, array $args) {
    $id = $args['id'];
    $payload = json_encode(['mensagem' => "Método DELETE: Recurso de ID $id removido com sucesso."]);
    $response->getBody()->write($payload);
    return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
});

$app->run();