<?php

namespace App\Http\Controllers;

class CongressController extends Controller {
    public function displayAll( $id ) {
        $cong_id = intval( $id );

        $section = app( 'db' )->select( "SELECT 
														sectionid,
                            congid, 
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
                            track, 
														shortname 
                         FROM section WHERE congid='{$cong_id}'" );

        $abstract = app( 'db' )->select( "SELECT 
												abstractid,
                        congid, 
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
                        videoid,
                        adminstatus,
                        authstatus
                        FROM abstract WHERE congid='{$cong_id}' AND authstatus <> 'd' AND adminstatus != 'r' ");

        $topic = app( 'db' )->select( "SELECT 
												topicid,
                        congid, 
                        topicname
                         FROM topic WHERE congid='{$cong_id}'" );

        $break = app( 'db' )->select( "SELECT 
												slotid,
                        congid, 
                        from_date,
                        from_time,
                        end_date,
                        end_time,
                        name
                        FROM slot WHERE congid='{$cong_id}' and type='break'" );

        return response()->json( [
            'section'  => $section,
            'abstract' => $abstract,
            'topic'    => $topic,
            'break'    => $break
        ] );
    }
}
