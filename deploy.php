<?php
namespace Deployer;

require 'recipe/laravel.php';

// Config

set('repository', 'git@81.177.139.208:/home/git/belet-yg.git');

add('shared_files', []);
add('shared_dirs', []);
add('writable_dirs', []);

// Hosts

host('8cbd5b106bc5.vps.myjino.ru')
    ->set('port', 49272)
    ->set('remote_user', 'deployer')
    ->set('deploy_path', '~/BELET-YG');

// Hooks

after('deploy:failed', 'deploy:unlock');
