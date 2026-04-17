<?php


$router->get('/', [HomeController::class, 'index']);
$router->get('/about', [HomeController::class, 'about']);


$router->get('/projects', [ProjectController::class, 'index']);
$router->get('/projects/create', [ProjectController::class, 'create']); //Afficher le formulaire de création
$router->post('/projects/store', [ProjectController::class, 'store']); //Ajouter le projet en BDD
$router->get('/projects/{id}/edit', [ProjectController::class, 'edit']);
$router->post('/projects/{id}/update', [ProjectController::class, 'update']);
$router->post('/projects/{id}/delete', [ProjectController::class, 'destroy']);
$router->get('/projects/{id}', [ProjectController::class, 'show']);


$router->get('/projects/{id}/updates', [UpdateController::class, 'index']);
$router->get('/projects/{id}/updates/create', [UpdateController::class, 'create']);
$router->post('/projects/{id}/updates/store', [UpdateController::class, 'store']);


$router->get('/projects/{id}/decisions', [DecisionController::class, 'index']);
$router->get('/projects/{id}/decisions/create', [DecisionController::class, 'create']);
$router->post('/projects/{id}/decisions/store', [DecisionController::class, 'store']);
$router->get('/projects/{id}/decisions/{decisionId}', [DecisionController::class, 'show']);
$router->post('/projects/{id}/decisions/{decisionId}/update', [DecisionController::class, 'update']);
$router->post('/projects/{id}/decisions/{decisionId}/transition', [DecisionController::class, 'transition']);


$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/account', [AuthController::class, 'account']);

$router->post('/media/store', [MediaController::class, 'store']);
$router->post('/media/{id}/delete', [MediaController::class, 'destroy']);