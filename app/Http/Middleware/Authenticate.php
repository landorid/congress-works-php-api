<?php

namespace App\Http\Middleware;

use Auth0\SDK\API\Authentication;
use Auth0\SDK\Auth0;
use Auth0\SDK\Exception\ApiException;
use Auth0\SDK\Exception\CoreException;
use Closure;
use GuzzleHttp\Exception\ClientException;
use http\Exception;
use Illuminate\Contracts\Auth\Factory as Auth;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

class Authenticate {
    /**
     * The authentication guard factory instance.
     *
     * @var Auth
     */
    protected $auth;

    /**
     * Create a new middleware instance.
     *
     * @param Auth $auth
     *
     * @return void
     */
    public function __construct( Auth $auth ) {
        $this->auth = $auth;
    }

    /**
     * Handle an incoming request.
     *
     * @param Request $request
     * @param Closure $next
     * @param string|null $guard
     *
     * @return mixed
     * @throws CoreException
     * @throws ApiException
     */
    public function handle( $request, Closure $next, $guard = null ) {
        $auth0_api = new Authentication( config( 'auth0.domain' ) );

        $config = [
            'client_secret' => $request->input( 'client_secret' ),
            'client_id'     => $request->input( 'client_id' ),
            'audience'      => config( 'auth0.audience' ),
        ];

        try {
            $result = $auth0_api->client_credentials( $config );
            //TODO: scope check
            return $next( $request );
        } catch ( ClientException $e ) {
//            dd(config( 'auth0.audience' ));
            return response()->json( [ 'error' => $e->getResponse()->getReasonPhrase() ], $e->getCode() );
        } catch ( ApiException $e ) {
            return response()->json( [ 'error' => $e->getMessage()], $e->getCode() );
        }
    }
}
