<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class AnnouncementControl extends BaseController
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

    public function modifyAnnouncementStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'announcementId' => (int)$this->request->getpost('params')['announcementId'],
            'status' => $this->request->getpost('params')['status'],
        ];
        $res = $this->AnnouncementModel->updateAnnouncement($payload);
        echo json_encode($res);
    }

    public function modifyPopUpAnnouncement()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $paramTitle = new \stdClass();
        $paramTitle->en = !empty($this->request->getpost('params')['titleEn']) ? $this->request->getpost('params')['titleEn'] : ' ';
        $paramTitle->zh = !empty($this->request->getpost('params')['titleCn']) ? $this->request->getpost('params')['titleCn'] : ' ';
        $paramTitle->ms = !empty($this->request->getpost('params')['titleMs']) ? $this->request->getpost('params')['titleMs'] : ' ';
        $paramTitle->zh_hant = !empty($this->request->getpost('params')['titleZh']) ? $this->request->getpost('params')['titleZh'] : ' ';
        $paramTitle->ko = isset($this->request->getpost('params')['titleKo']) ? $this->request->getpost('params')['titleKo'] : '';
        $paramTitle->ne = isset($this->request->getpost('params')['titleNe']) ? $this->request->getpost('params')['titleNe'] : '';
        $paramTitle->bn = isset($this->request->getpost('params')['titleBn']) ? $this->request->getpost('params')['titleBn'] : '';
        $paramTitle->my = isset($this->request->getpost('params')['titleMy']) ? $this->request->getpost('params')['titleMy'] : '';
        $paramTitle->vi = isset($this->request->getpost('params')['titleVi']) ? $this->request->getpost('params')['titleVi'] : '';
        $title['title'] = $paramTitle;

        $paramContent = new \stdClass();
        $paramContent->en = !empty($this->request->getpost('params')['contentEn']) ? $this->request->getpost('params')['contentEn'] : ' ';
        $paramContent->zh = !empty($this->request->getpost('params')['contentCn']) ? $this->request->getpost('params')['contentCn'] : ' ';
        $paramContent->ms = !empty($this->request->getpost('params')['contentMs']) ? $this->request->getpost('params')['contentMs'] : ' ';
        $paramContent->zh_hant = !empty($this->request->getpost('params')['contentZh']) ? $this->request->getpost('params')['contentZh'] : ' ';
        $paramContent->ko = isset($this->request->getpost('params')['contentKo']) ? $this->request->getpost('params')['contentKo'] : '';
        $paramContent->ne = isset($this->request->getpost('params')['contentNe']) ? $this->request->getpost('params')['contentNe'] : '';
        $paramContent->bn = isset($this->request->getpost('params')['contentBn']) ? $this->request->getpost('params')['contentBn'] : '';
        $paramContent->my = isset($this->request->getpost('params')['contentMy']) ? $this->request->getpost('params')['contentMy'] : '';
        $paramContent->vi = isset($this->request->getpost('params')['contentVi']) ? $this->request->getpost('params')['contentVi'] : '';
        $content['content'] = $paramContent;

        $data = [
            'announcementId' => (int)$this->request->getpost('params')['announcementId'],
        ];

        $payload = array_merge($data, $title, $content);
        $res = $this->AnnouncementModel->updateAnnouncement($payload);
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

    public function addPopUpAnnouncement()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $paramTitle = new \stdClass();
        $paramTitle->en = !empty($this->request->getpost('params')['titleEn']) ? $this->request->getpost('params')['titleEn'] : ' ';
        $paramTitle->zh = !empty($this->request->getpost('params')['titleCn']) ? $this->request->getpost('params')['titleCn'] : ' ';
        $paramTitle->ms = !empty($this->request->getpost('params')['titleMs']) ? $this->request->getpost('params')['titleMs'] : ' ';
        $paramTitle->zh_hant = !empty($this->request->getpost('params')['titleZh']) ? $this->request->getpost('params')['titleZh'] : ' ';
        $paramTitle->ko = isset($this->request->getpost('params')['titleKo']) ? $this->request->getpost('params')['titleKo'] : '';
        $paramTitle->ne = isset($this->request->getpost('params')['titleNe']) ? $this->request->getpost('params')['titleNe'] : '';
        $paramTitle->bn = isset($this->request->getpost('params')['titleBn']) ? $this->request->getpost('params')['titleBn'] : '';
        $paramTitle->my = isset($this->request->getpost('params')['titleMy']) ? $this->request->getpost('params')['titleMy'] : '';
        $paramTitle->vi = isset($this->request->getpost('params')['titleVi']) ? $this->request->getpost('params')['titleVi'] : '';
        $title['title'] = $paramTitle;

        $paramContent = new \stdClass();
        $paramContent->en = !empty($this->request->getpost('params')['contentEn']) ? $this->request->getpost('params')['contentEn'] : ' ';
        $paramContent->zh = !empty($this->request->getpost('params')['contentCn']) ? $this->request->getpost('params')['contentCn'] : ' ';
        $paramContent->ms = !empty($this->request->getpost('params')['contentMs']) ? $this->request->getpost('params')['contentMs'] : ' ';
        $paramContent->zh_hant = !empty($this->request->getpost('params')['contentZh']) ? $this->request->getpost('params')['contentZh'] : ' ';
        $paramContent->ko = isset($this->request->getpost('params')['contentKo']) ? $this->request->getpost('params')['contentKo'] : '';
        $paramContent->ne = isset($this->request->getpost('params')['contentNe']) ? $this->request->getpost('params')['contentNe'] : '';
        $paramContent->bn = isset($this->request->getpost('params')['contentBn']) ? $this->request->getpost('params')['contentBn'] : '';
        $paramContent->my = isset($this->request->getpost('params')['contentMy']) ? $this->request->getpost('params')['contentMy'] : '';
        $paramContent->vi = isset($this->request->getpost('params')['contentVi']) ? $this->request->getpost('params')['contentVi'] : '';
        $content['content'] = $paramContent;

        $payload = array_merge($title, $content);
        $res = $this->AnnouncementModel->insertAnnouncement($payload);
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

    public function getAnnouncement()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'announcementId' => (int)$this->request->getpost('params')['announcementId'],
        ];
        $res = $this->AnnouncementModel->selectAnnouncement($payload);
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

    public function announcementListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $lng = $_SESSION['lang'];

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->AnnouncementModel->selectAllAnnouncementsWithPagination([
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
                            $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeAnnouncementStatus(\''.$b['id'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                            break;

                        case 'active': 
                            $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeAnnouncementStatus(\''.$b['id'].'\',\'inactive\');">'.lang('Label.active').'</a>';
                            break;

                        default:
                            $status = '---';
                    endswitch;

                    $image = $b['image']!=[] ? '<a target="_blank" href="'.$b['image'][$lng].'"><i class="fi fi-br-picture me-1"></i>'.lang('Nav.img').'</a>' : '---';

                    // Define Types and Images
                    if( $b['image']!=[] ):
                        $types = '<span class="badge text-bg-primary">'.lang('Label.popup').'</span>';
                        $image = '<a target="_blank" href="'.$b['image'][$lng].'"><i class="fi fi-br-picture me-1"></i>'.lang('Nav.img').'</a>';
                    else:
                        $types = '<span class="badge text-bg-light">'.lang('Label.marquee').'</span>';
                        $image = '---';
                    endif;
                    // End Define Types and Images

                    $action = '<div class="">';
                    if( 
                        $_SESSION['username']==$_ENV['masterAdmin'] || 
                        ( $_SESSION['role']=='admin' && (isset($_SESSION['editAnnc']) && $_SESSION['editAnnc']==1) )
                    ): 
                        if( $b['image']!=[] ):
                            $action .= '<a class="btn btn-light-primary btn-sm me-1" href="'.base_url('announcement-details/'.$b['id']).'">'.lang('Nav.edit').'</a>';
                        else:
                            $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getMarquee(\''.$b['id'].'\');">'.lang('Nav.edit').'</a>';
                        endif;

                        $action .= $status;
                    endif;
                    $action .= '</div>';

                    $row = [];
                    $row[] = $created;
                    $row[] = $types;
                    $row[] = isset($b['title'][$lng]) ? $b['title'][$lng] : $b['title']['en'];
                    $row[] = $image;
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