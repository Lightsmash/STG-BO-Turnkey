<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class GameControl extends BaseController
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

    public function modifyGameStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['gameId'],
            'status' => $this->request->getpost('params')['status']
        ];
        $res = $this->GameModel->updateGame($payload);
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

    public function modifyGame()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $data = [
            'id' => (int)$this->request->getpost('params')['gameId'],
            'order' => (int)$this->request->getpost('params')['order']
        ];

        $param = new \stdClass();
        $param->en = $this->request->getpost('params')['gameName'];
        $param->zh = $this->request->getpost('params')['gameName'];
        $param->ms = $this->request->getpost('params')['gameName'];
        $param->zh_hant = $this->request->getpost('params')['gameName'];
        $param->ko = $this->request->getpost('params')['gameName'];
        $param->ne = $this->request->getpost('params')['gameName'];
        $param->bn = $this->request->getpost('params')['gameName'];
        $param->my = $this->request->getpost('params')['gameName'];
        $param->vi = $this->request->getpost('params')['gameName'];
        $name['name'] = $param;

        $payload = array_merge($data, $name);
        $res = $this->GameModel->updateGame($payload);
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

    public function getGame()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['gameId']
        ];
        $res = $this->GameModel->selectGame($payload);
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

    public function gameListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->GameModel->selectAllGamesWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'gameProviderId' => $raw['gameProviderId'],
            'gameName' => trim(str_replace(' ', '', $raw['gameName'])),
            'gameCode' => trim(str_replace(' ', '', $raw['gameCode'])),
            'status' => $raw['status'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $g ):
                switch( $g['status'] ):
                    case 'active': 
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeGameStatus(\''.$g['id'].'\',\'inactive\');">'.lang('Label.active').'</a>'; 
                        break;
                    
                    case 'inactive':
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeGameStatus(\''.$g['id'].'\',\'active\');">'.lang('Label.inactive').'</a>';
                        break;

                    case 'freeze':
                        $status = '<a class="badge badge-dark me-1" href="javascript:void(0);" onclick="changeGameStatus(\''.$g['id'].'\',\'active\');">'.lang('Label.freeze').'</a>';
                        break;

                    case 'terminated':
                        $status = '<a class="badge badge-dark me-1" href="javascript:void(0);" onclick="changeGameStatus(\''.$g['id'].'\',\'active\');">'.lang('Label.freeze').'2</a>';
                        break;

                    default:
                        $status = '---';
                endswitch;

                $action = '<div class="action-group p-0">';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getGame(\''.$g['id'].'\',\''.$g['code'].'\');">'.lang('Nav.edit').'</a>';
                $action .= $status;
                $action .= '</div>';

                $row = [];
                $row[] = $g['code'];
                $row[] = $g['name']['en'];
                $row[] = $g['provider'];
                $row[] = $g['category'];
                $row[] = '<figure class="m-0 p-0" style="max-width:100px;"><img class="w-100" src="'.$g['img_large'].'"></figure>';
                $row[] = $g['order'];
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

    /*
    * End Public
    */
}