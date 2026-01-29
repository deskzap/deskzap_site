<?php

use App\Controllers\HomeController;
use App\Controllers\AuthController;
use App\Controllers\AdminController;

// Define Routes
$router->get('', [HomeController::class, 'index']);
$router->get('solucoes', [HomeController::class, 'solucoes']);
$router->get('sobre', [HomeController::class, 'sobre']);
$router->get('aplicacoes', [HomeController::class, 'aplicacoes']);
$router->get('terms', [HomeController::class, 'terms']);
$router->get('privacy', [HomeController::class, 'privacy']);
$router->get('deletion', [HomeController::class, 'deletion']);
$router->get('login', [AuthController::class, 'loginForm']);
$router->post('login', [AuthController::class, 'login']);
$router->get('logout', [AuthController::class, 'logout']);

// Admin Routes
$router->get('admin', [AdminController::class, 'index']);
$router->get('admin/pages', [AdminController::class, 'listPages']);
$router->get('admin/pages/edit', [AdminController::class, 'editPage']);
$router->post('admin/pages/update', [AdminController::class, 'updatePage']);
$router->get('admin/settings', [AdminController::class, 'settings']);
$router->post('admin/settings/update', [AdminController::class, 'updateSettings']);

// Public
$router->get('setup-chat', [HomeController::class, 'setupChat']);
$router->get('contato', [HomeController::class, 'contato']);
$router->post('chat-proxy', [HomeController::class, 'chatProxy']);

// Facebook Embedded Signup (WhatsApp API)
$router->get('redirect', [HomeController::class, 'facebookCallback']);
$router->post('facebook-token-exchange', [HomeController::class, 'facebookTokenExchange']);
