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

// EDITAR E EXCLUIR
$routes->get('painel/editar/(:num)', 'Painel::editar/$1');
$routes->post('painel/atualizar/(:num)', 'Painel::atualizar/$1');
$routes->post('painel/excluir/(:num)', 'Painel::excluir/$1');

// CADASTRO DO VENDEDOR
$routes->get('cadastro-vendedor', 'Login::cadastro');
$routes->post('cadastro-vendedor', 'Login::registrar');