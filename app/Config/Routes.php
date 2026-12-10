<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('cadastrar', 'Home::cadastrar');
$routes->post('salvar', 'Home::salvar');
//VENDEDOR LOGIN
$routes->get('login', 'Login::login');
$routes->post('logar', 'Login::logar');
$routes->get('sair', 'Login::sair');

// PAINEL 
$routes->get('painel', 'Painel::index');