<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get( '/', function () use ( $router ) {
    return $router->app->version();
} );

$router->group( [ 'prefix' => 'v1', 'middleware' => 'auth' ], function ( $app ) {
    $app->get( 'congress[/{id}]', 'CongressController@displayAll' );
    $app->get( 'congress/{id}/participants', 'WebregController@ParticipantsByCongress' );
    $app->patch( 'rc/{regcode}/favourites', 'WebregController@UpdateFavourites' );
    $app->get( 'rc/{regcode}', 'WebregController@ParticipantByRegcode' );
} );
