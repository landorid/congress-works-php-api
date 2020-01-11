<?php

return [
    'domain'       => getenv( 'AUTH0_DOMAIN' ),
    'redirect_uri' => getenv( 'AUTH0_REDIRECT_URI' ),
    'audience'     => getenv( 'AUTH0_AUDIENCE' ),
];
