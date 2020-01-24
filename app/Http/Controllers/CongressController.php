<?php

namespace App\Http\Controllers;

class CongressController extends Controller {
    public function displayAll( $id ) {
        $cong_id = intval( $id );

        $section = app( 'db' )->select( "SELECT 
                            sectionid,
                            name,
                            name2,
                            name3,
                            description,
                            downloadfile,
                            link,
                            logo,
                            date,
                            date_end,
                            starttime,
                            endtime,
                            chair_free, 
                            chairlabel,
                            discussant,
                            room,
                            roomrank,
                            showbreakafter,
                            breakname,
                            breaktime,
                            showdiscussionafter,
                            discussionname,
                            discussiontime,
                            poster,
                            sectgroup,
                            track
                         FROM section WHERE congid='{$cong_id}'" );

        $abstract = app( 'db' )->select( "SELECT 
                        abstractid,
                        abstractnum,
                        title,
                        presenter,
                        namehead,
                        insthead,
                        description,
                        content,
                        keyword,
                        topicid,
                        sectionid,
                        rank,
                        lectname,
                        lectnumber,
                        lecttime,
                        discussiontime,
                        uploadedfilename,
                        track,
                        forum,
                        infobefore,
                        infoafter,
                        videoid
                         FROM abstract WHERE congid='{$cong_id}'" );

        $topic = app( 'db' )->select( "SELECT 
                        topicid,
                        topicname
                         FROM topic WHERE congid='{$cong_id}'" );


        return response()->json( [
            'section'  => $section,
            'abstract' => $abstract,
            'topic'    => $topic
        ] );
    }
}
