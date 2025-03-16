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
host('xn--90aeflp7b6e.xn--p1ai')
    ->set('port', 22)
    ->set('remote_user', 'deployer')
    ->set('deploy_path', '~/BELET-YG');

// Hooks

// NPM
after('deploy:update_code', 'npm:install');
after('deploy:update_code', 'npm:build');

// Horizon
after('artisan:migrate', 'artisan:horizon:terminate');

after('deploy:failed', 'deploy:unlock');
