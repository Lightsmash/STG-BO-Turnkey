<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class MembergroupControl extends BaseController
{
    /*
    * Protected
    */

    /*
    * End Protected
    */

    /*
    * Public
    */

    /*
    * Member Group
    */

    public function leaveMemberGroup()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'user_groups_id' => (int)$this->request->getpost('params')['memberGroupId'],
            'user_id' => $this->request->getpost('params')['uid'],
        ];
        $res = $this->MembergroupModel->deleteUserToMemberGroup($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message']
            ]);
        else:
            $errMsg = '';
            if( array_key_exists('errors',$res) ):
                if( $res['errors']!=[] ):
                    foreach( $res['errors'] as $err ):
                        $errMsg .= '- '.array_values($err)[0].'<br>';
                    endforeach;
                else:
                    $errMsg = $res['message'];
                endif;
            else:
                $errMsg = $res['message'];
            endif;

            echo json_encode([
                'code' => $res['code'],
                'message' => $errMsg
            ]);
        endif;
    }

    public function joinMemberGroup()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'user_groups_id' => (int)$this->request->getpost('params')['memberGroupId'],
            'user_id' => (int)$this->request->getpost('params')['uid'],
        ];
        $res = $this->MembergroupModel->insertUserToMemberGroup($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message']
            ]);
        else:
            $errMsg = '';
            if( array_key_exists('errors',$res) ):
                if( $res['errors']!=[] ):
                    foreach( $res['errors'] as $err ):
                        $errMsg .= '- '.array_values($err)[0].'<br>';
                    endforeach;
                else:
                    $errMsg = $res['message'];
                endif;
            else:
                $errMsg = $res['message'];
            endif;

            echo json_encode([
                'code' => $res['code'],
                'message' => $errMsg
            ]);
        endif;
    }

    public function modifyMemberGroup()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['memberGroupId'],
            'group_name' => $this->request->getpost('params')['groupName'],
        ];
        $res = $this->MembergroupModel->updateMemberGroup($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message']
            ]);
        else:
            $errMsg = '';
            if( array_key_exists('errors',$res) ):
                if( $res['errors']!=[] ):
                    foreach( $res['errors'] as $err ):
                        $errMsg .= '- '.array_values($err)[0].'<br>';
                    endforeach;
                else:
                    $errMsg = $res['message'];
                endif;
            else:
                $errMsg = $res['message'];
            endif;

            echo json_encode([
                'code' => $res['code'],
                'message' => $errMsg
            ]);
        endif;
    }

    public function addMemberGroup()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'group_name' => $this->request->getpost('params')['groupName'],
        ];
        $res = $this->MembergroupModel->insertMemberGroup($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message']
            ]);
        else:
            $errMsg = '';
            if( array_key_exists('errors',$res) ):
                if( $res['errors']!=[] ):
                    foreach( $res['errors'] as $err ):
                        $errMsg .= '- '.array_values($err)[0].'<br>';
                    endforeach;
                else:
                    $errMsg = $res['message'];
                endif;
            else:
                $errMsg = $res['message'];
            endif;

            echo json_encode([
                'code' => $res['code'],
                'message' => $errMsg
            ]);
        endif;
    }

    public function getMemberGroup()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['memberGroupId'],
        ];
        $res = $this->MembergroupModel->selectMemberGroup($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => $res['results']
            ]);
        else:
            $errMsg = '';
            if( array_key_exists('errors',$res) ):
                if( $res['errors']!=[] ):
                    foreach( $res['errors'] as $err ):
                        $errMsg .= '- '.array_values($err)[0].'<br>';
                    endforeach;
                else:
                    $errMsg = $res['message'];
                endif;
            else:
                $errMsg = $res['message'];
            endif;

            echo json_encode([
                'code' => $res['code'],
                'message' => $errMsg
            ]);
        endif;
    }

    public function memberGroupListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->MembergroupModel->selectAllMemberGroupListWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $u ):
                // Member List
                $memberList = '';
                foreach( $u['member_list'] as $key=>$m ):
                    $memberList .= '<button class="btn btn-light btn-sm me-1" onclick="copy(\''.$m['username'].'\');">'.$m['username'].'</button>';
                endforeach;
                // End Member List

                $date = Time::parse(date('Y-m-d H:i:s', strtotime($u['created_at'])));
                $created = $date->toDateTimeString();

                $date2 = Time::parse(date('Y-m-d H:i:s', strtotime($u['updated_at'])));
                $modified = $date2->toDateTimeString();

                $action = '<div class="">';
                $action = '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getMemberGroup(\''.$u['id'].'\');">'.lang('Nav.edit').'</a>';
                $action .= '</div>';

                $row = [];
                $row[] = $created;
                // $row[] = $u['id'];
                $row[] = $u['group_name'];
                $row[] = $u['member_count'];
                $row[] = $memberList;
                $row[] = $u['created_by'];
                $row[] = '<span class="badge text-bg-primary me-1">'.$modified.'</span>'.$u['updated_by'];
                $row[] = $action;
                $data[] = $row;
            endforeach;
            echo json_encode([
                'data' => $data, 
                'code' => $payload['code'], 
                'pageIndex' => $payload['results']['page'], 
                'rowPerPage' => $payload['results']['limit'], 
                'totalPage' => $payload['results']['totalPage'],
                'totalRecord' => $payload['results']['totalRecord']
            ]);
        else:
            echo json_encode([
                'code' => $payload['code'],
                'message' => $payload['message'],
                'data' => 'no data'
            ]);
        endif;
    }

    public function rawMemberGroupList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->MembergroupModel->selectAllMemberGroupListWithPagination([
            'page' => 1,
            'limit' => 50,
        ]);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => $res['results']['data']
            ]);
        else:
            $errMsg = '';
            if( array_key_exists('errors',$res) ):
                if( $res['errors']!=[] ):
                    foreach( $res['errors'] as $err ):
                        $errMsg .= '- '.array_values($err)[0].'<br>';
                    endforeach;
                else:
                    $errMsg = $res['message'];
                endif;
            else:
                $errMsg = $res['message'];
            endif;

            echo json_encode([
                'code' => $res['code'],
                'message' => $errMsg
            ]);
        endif;
    }

    /*
    * End Member Group
    */

    /*
    * End Public
    */
}