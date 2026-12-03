<?php

namespace Deployer;

require 'recipe/laravel.php';

// Proyecto y repositorio de Lucas.
set('application', 'todo');
set('repository', 'https://github.com/lucsolpic/todo.git');
set('branch', 'main');
set('keep_releases', 5);

// Laravel comparte .env y storage entre las versiones desplegadas.
// La receta tambien da permisos de escritura a storage y bootstrap/cache.
set('http_user', 'www-data');
set('writable_mode', 'acl');
set('ssh_multiplexing', true);

host('practica')
    ->set('hostname', '172.16.211.119')
    ->set('remote_user', 'sa04-deployer')
    ->set('identity_file', __DIR__ . '/.deploy/id_ed25519')
    ->set('ssh_control_path', __DIR__ . '/.deploy/control')
    ->set('ssh_arguments', ['-o UserKnownHostsFile=' . __DIR__ . '/.deploy/known_hosts', '-o StrictHostKeyChecking=yes'])
    ->set('deploy_path', '/var/www/es-cipfpbatoi-deployer/html');

after('deploy:failed', 'deploy:unlock');

// Al publicar una version, reiniciamos PHP-FPM para renovar OPcache.
task('reload:php-fpm', function () {
    run('sudo /etc/init.d/php8.4-fpm restart');
});

after('deploy', 'reload:php-fpm');
