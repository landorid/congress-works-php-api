<?php

namespace App\Http\Controllers;

class CongressController extends Controller {
    public function displayAll( $id ) {
        $congid = intval( $id );

        $results = app( 'db' )->select( "SELECT * FROM section WHERE congid='{$congid}'" );

        return response()->json( $results );
    }
}
