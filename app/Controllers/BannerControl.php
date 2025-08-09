<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class BannerControl extends BaseController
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

    public function modifyBannerStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['bannerId'],
            'status' => $this->request->getpost('params')['status'],
        ];
        $res = $this->BannerModel->updateBanner($payload);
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

    public function getBanner()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'bannerId' => (int)$this->request->getpost('params')['bannerId'],
        ];
        $res = $this->BannerModel->selectBanner($payload);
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

    public function bannerListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        switch( $_SESSION['lang'] ):
            case 'cn': $lng = 'zh'; break;
            case 'my': $lng = 'ms'; break;
            case 'zh': $lng = 'zh_hant'; break;
            default:
                $lng = $_SESSION['lang'];
        endswitch;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->BannerModel->selectAllBannersWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $b ):
                if( !empty($b['title']) ):
                    $date = Time::parse(date('Y-m-d H:i:s', strtotime($b['created_at'])));
                    $created = $date->toDateTimeString();

                    $date2 = Time::parse(date('Y-m-d H:i:s', strtotime($b['updated_at'])));
                    $modified = $date2->toDateTimeString();

                    switch( $b['status'] ):
                        case 'inactive': 
                            $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeBannerStatus(\''.$b['id'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                            break;

                        case 'active': 
                            $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeBannerStatus(\''.$b['id'].'\',\'inactive\');">'.lang('Label.active').'</a>';
                            break;

                        default:
                            $status = '---';
                    endswitch;

                    $action = '<div class="">';
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="'.base_url('banner-details/'.$b['id']).'">'.lang('Nav.edit').'</a>';
                    $action .= $status;
                    $action .= '</div>';

                    if( isset($b['images'][$lng]) ):
                        $img = '<a target="_blank" href="'.$b['images'][$lng].'"><i class="fi fi-br-picture me-1"></i>'.lang('Nav.img').'</a>';
                    else:
                        $img = '---';
                    endif;

                    $row = [];
                    $row[] = $created;
                    $row[] = isset($b['title'][$lng]) ? $b['title'][$lng] : $b['title']['en'];
                    $row[] = $img;
                    $row[] = $b['sort'];
                    $row[] = !empty($b['updated_at']) ? $modified : '---';
                    $row[] = $action;
                    $data[] = $row;
                endif;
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