<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class FaqControl extends BaseController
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

    public function deleteFaq()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['faqId']
        ];
        $res = $this->FaqModel->deleteFaq($payload);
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

    public function modifyFaqStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['faqId'],
            'status' => $this->request->getpost('params')['status'],
        ];
        $res = $this->FaqModel->updateFaq($payload);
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

    public function modifyFaq()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $data = [
            'id' => (int)$this->request->getpost('params')['faqId'],
        ];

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

        $payload = array_merge($data, $title, $content);
        $res = $this->FaqModel->updateFaq($payload);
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

    public function addFaq()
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
        $res = $this->FaqModel->insertFaq($payload);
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

    public function getFaq()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['faqId'],
        ];
        $res = $this->FaqModel->selectFaq($payload);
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

    public function faqListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        switch( $_SESSION['lang'] ):
            case 'cn': $lng = 'zh'; break;
            case 'my': $lng = 'ms'; break;
            default:
                $lng = $_SESSION['lang'];
        endswitch;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->FaqModel->selectAllFaqsWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            // 'title' => $raw['title']
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $b ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($b['created_at'])));
                $created = $date->toDateTimeString();

                $date2 = Time::parse(date('Y-m-d H:i:s', strtotime($b['updated_at'])));
                $modified = $date2->toDateTimeString();

                $updatedBy = '<div class="">';
                $updatedBy = '<small class="btn btn-light-primary btn-sm fw-normal me-1">'.$modified.'</small>'.$b['updated_by'];
                $updatedBy = '</div>';

                switch( $b['status'] ):
                    case 'inactive': 
                        $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeFaqStatus(\''.$b['id'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                        break;

                    case 'active': 
                        $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeFaqStatus(\''.$b['id'].'\',\'inactive\');">'.lang('Label.active').'</a>';
                        break;

                    default:
                        $status = '---';
                endswitch;

                $action = '<div class="">';
                $action .= $status;
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="'.base_url('faq-details/'.$b['id']).'">'.lang('Nav.edit').'</a>';
                $action .= '<a class="btn btn-light-danger btn-sm me-1" href="javascript:void(0);" onclick="delFaq(\''.$b['id'].'\');"><i class="fi fi-rr-trash-xmark"></i></a>';
                $action .= '</div>';

                $row = [];
                $row[] = $created;
                $row[] = $b['title'][$lng];
                $row[] = $updatedBy;
                $row[] = $b['created_by'];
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