<?php

/**
 * @var $router WPFluent\Http\Router
 */

$router->prefix('platforms')->withPolicy('PlatformPolicy')->group(function ($router) {
    $router->get('/', 'Platforms\PlatformController@index');
    $router->get('/enabled', 'Platforms\PlatformController@enabledPlatforms');
    $router->prefix('reviews')->group(function ($router) {
        $router->get('/configs', 'Platforms\Reviews\ConfigsController@index');
        $router->post('/configs', 'Platforms\Reviews\ConfigsController@store');
        $router->delete('/configs', 'Platforms\Reviews\ConfigsController@delete');
        $router->post('/', 'Platforms\Reviews\ConfigsController@saveReviews');
    });
    $router->prefix('feeds')->group(function ($router) {
        $router->get('/configs', 'Platforms\Feeds\ConfigsController@index');
        $router->post('/configs', 'Platforms\Feeds\ConfigsController@store');
        $router->delete('/configs', 'Platforms\Feeds\ConfigsController@delete');
    });
});

$router->prefix('reviews')->withPolicy('ReviewPolicy')->group(function ($router) {
    $router->get('/', 'Platforms\Reviews\ReviewsController@index');
    $router->post('/', 'Platforms\Reviews\ReviewsController@create');
    $router->post('/{id}/duplicate', 'Platforms\Reviews\ReviewsController@duplicate')->int('id');
    $router->put('/{id}', 'Platforms\Reviews\ReviewsController@update')->int('id');
    $router->delete('/{id}', 'Platforms\Reviews\ReviewsController@delete')->int('id');
});

$router->prefix('settings')->withPolicy('SettingsPolicy')->group(function ($router) {
    $router->get('/', 'SettingsController@index');
    $router->put('/', 'SettingsController@update');
    $router->delete('/', 'SettingsController@delete');

    $router->delete('/twitter-card', 'SettingsController@deleteTwitterCard');
});

$router->prefix('templates')->withPolicy('TemplatePolicy')->group(function ($router) {
    $router->get('/', 'TemplatesController@index');
    $router->post('/', 'TemplatesController@create');
    $router->post('/{id}/duplicate', 'TemplatesController@duplicate')->int('id');
    $router->delete('/{id}', 'TemplatesController@delete')->int('id');

    $router->put('/title/{id}', 'TemplatesController@updateTitle')->int('id');

    $router->prefix('meta')->group(function ($router) {
        $router->prefix('reviews')->group(function ($router) {
            $router->get('/{id}', 'Platforms\Reviews\MetaController@index')->int('id');
            $router->put('/{id}', 'Platforms\Reviews\MetaController@update')->int('id');
            $router->post('/{id}/edit', 'Platforms\Reviews\MetaController@edit')->int('id');
        });
        $router->prefix('feeds')->group(function ($router) {
            $router->get('/{id}', 'Platforms\Feeds\MetaController@index')->int('id');
            $router->put('/{id}', 'Platforms\Feeds\MetaController@update')->int('id');
            $router->post('/{id}/edit', 'Platforms\Feeds\MetaController@edit')->int('id');
        });
        $router->prefix('chats')->group(function ($router) {
            $router->get('/{platform}', 'Platforms\Chats\MetaController@index');
            $router->put('/', 'Platforms\Chats\MetaController@update');
            $router->post('/', 'Platforms\Chats\MetaController@save');
            $router->delete('/', 'Platforms\Chats\MetaController@delete');
        });
    });
});