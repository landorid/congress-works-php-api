<?php

namespace App\Http\Controllers;

use App\Support\AppFavourites;
use Illuminate\Http\Request;

class WebregController extends Controller {

    public function ParticipantByRegcode( $regcode ) {
        $regcode = $this->normalizeRegcode( $regcode );

        $participant = app( 'db' )->select( "SELECT 
												participant.cong_id, 
												congress.casm_id, 
												part_id,
												regstatus, 
												regcode, 
												lastname, 
												firstname, 
												title, 
												rank, 
												company, 
												department, 
												city, 
												country, 
												phone, 
												email, 
												lang, 
												badge_category, 
												allowscan,
												`checked-in`,
												votes,
                        						app_favourites,
												app_menus,
												orders
												FROM participant 
												LEFT JOIN congress USING(cong_id)   
												WHERE regcode=? OR externalid=? 
												AND regstatus IN('part','exh','staff', 'accomp')",
            [ $regcode, $regcode ]
        );

        return response()->json( [
            'participant' => $participant,
        ] );
    }

    /**
     * List the participants of a congress for segmentation (no names or contact data).
     * $id is the programme congress id (congress.casm_id), not webreg's own cong_id.
     */
    public function ParticipantsByCongress( $id ) {
        $casm_id = intval( $id );

        // Congresses that aren't linked to the programme system all have casm_id 0.
        if ( $casm_id <= 0 ) {
            return response()->json( [ 'error' => 'Invalid congress id' ], 400 );
        }

        $participants = app( 'db' )->select(
            "SELECT p.part_id,
                    p.regstatus,
                    p.badge_category,
                    p.orders
             FROM participant p
             INNER JOIN congress c ON c.cong_id = p.cong_id
             WHERE c.casm_id = ?
               AND p.regstatus IN ('part','exh','staff','accomp')",
            [ $casm_id ]
        );

        return response()->json( [
            'participants' => $participants,
        ] );
    }

    /**
     * Apply a favourite delta to participant.app_favourites.
     * Body: { type: 'abstract'|'section', id: string, favorite: bool }
     */
    public function UpdateFavourites( Request $request, $regcode ) {
        $regcode = $this->normalizeRegcode( $regcode );

        $type = $request->input( 'type' );
        $id = $request->input( 'id' );
        $favorite = filter_var( $request->input( 'favorite' ), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE );

        if ( ! in_array( $type, [ 'abstract', 'section' ], true ) ) {
            return response()->json( [ 'error' => 'type must be abstract or section' ], 400 );
        }

        if ( ! is_string( $id ) || trim( $id ) === '' ) {
            return response()->json( [ 'error' => 'id is required' ], 400 );
        }

        if ( $favorite === null ) {
            return response()->json( [ 'error' => 'favorite must be a boolean' ], 400 );
        }

        try {
            $appFavourites = app( 'db' )->transaction( function () use ( $regcode, $type, $id, $favorite ) {
                $rows = app( 'db' )->select(
                    "SELECT part_id, app_favourites
                     FROM participant
                     WHERE regcode = ?
                       AND regstatus IN ('part','exh','staff','accomp')
                     LIMIT 1
                     FOR UPDATE",
                    [ $regcode ]
                );

                if ( count( $rows ) === 0 ) {
                    return null;
                }

                $participant = $rows[0];
                $merged = AppFavourites::merge(
                    $participant->app_favourites ?? '',
                    $type,
                    $id,
                    $favorite
                );

                app( 'db' )->update(
                    'UPDATE participant SET app_favourites = ? WHERE part_id = ?',
                    [ $merged, $participant->part_id ]
                );

                return $merged;
            } );
        } catch ( \Throwable $e ) {
            return response()->json( [ 'error' => 'Failed to update favourites' ], 500 );
        }

        if ( $appFavourites === null ) {
            return response()->json( [ 'error' => 'Participant not found' ], 404 );
        }

        return response()->json( [
            'app_favourites' => $appFavourites,
        ] );
    }

    private function normalizeRegcode( $regcode ) {
        // EventsAir code conversion
        if ( strpos( $regcode, ',' ) > 0 ) {
            $code = explode( ',', $regcode );
            $regcode = $code[1];
        }

        return $regcode;
    }
}
