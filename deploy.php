<?php
namespace Deployer;

require 'recipe/laravel.php';
require 'contrib/npm.php';

// Config

set('repository', 'git@81.177.139.208:/home/git/belet-yg.git');

add('shared_files', []);
add('shared_dirs', [
    'lang-custom',
]);
add('writable_dirs', [
    'lang-custom',
]);

// Tasks
task('npm:build', function () {
    run("cd {{release_path}} && {{bin/npm}} run build");
});

// Hosts
host('8cbd5b106bc5.vps.myjino.ru')
    ->set('port', 49272)
    ->set('remote_user', 'deployer')
    ->set('deploy_path', '~/BELET-YG');

// Hooks

// NPM
after('deploy:update_code', 'npm:install');
after('deploy:update_code', 'npm:build');

after('deploy:failed', 'deploy:unlock');
