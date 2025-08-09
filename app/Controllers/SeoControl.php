<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class SeoControl extends BaseController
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
    * Trace Code
    */

    public function modifyPixelTraceCode()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => 'META_PIXEL_TRACE_CODE',
            'value' => $this->request->getpost('params')['pixelTrace'],
        ];
        $res = $this->SeoModel->updateSeoTrace($payload);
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

    public function modifyGoogleTraceCode()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'code' => 'GOOGLE_TRACE_CODE',
            'value' => $this->request->getpost('params')['googleTrace'],
        ];
        $res = $this->SeoModel->updateSeoTrace($payload);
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

    /*
    * End Trace Code
    */

    public function modifySeoStatus()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'seoId' => (int)$this->request->getpost('params')['seoId'],
            'seoCode' => $this->request->getpost('params')['seoCode'],
            'status' => $this->request->getpost('params')['status'],
        ];
        $res = $this->SeoModel->updateSeo($payload);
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

    public function modifySeo()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $data = [
            'seoId' => (int)$this->request->getpost('params')['seoId'],
            'code' => $this->request->getpost('params')['seoCode'],
            'order' => (int)$this->request->getpost('params')['order'],
        ];

        $paramTitle = new \stdClass();
        $paramTitle->en = !empty($this->request->getpost('params')['titleEn']) ? $this->request->getpost('params')['titleEn'] : ' ';
        $paramTitle->zh = !empty($this->request->getpost('params')['titleCn']) ? $this->request->getpost('params')['titleCn'] : ' ';
        $paramTitle->ms = !empty($this->request->getpost('params')['titleMs']) ? $this->request->getpost('params')['titleMs'] : ' ';
        $paramTitle->zh_hant = !empty($this->request->getpost('params')['titleZh']) ? $this->request->getpost('params')['titleZh'] : ' ';
        $paramTitle->ko = !empty($this->request->getpost('params')['titleKo']) ? $this->request->getpost('params')['titleKo'] : ' ';
        $paramTitle->ne = !empty($this->request->getpost('params')['titleNe']) ? $this->request->getpost('params')['titleNe'] : ' ';
        $paramTitle->bn = !empty($this->request->getpost('params')['titleBn']) ? $this->request->getpost('params')['titleBn'] : ' ';
        $paramTitle->my = !empty($this->request->getpost('params')['titleMy']) ? $this->request->getpost('params')['titleMy'] : ' ';
        $paramTitle->vi = !empty($this->request->getpost('params')['titleVi']) ? $this->request->getpost('params')['titleVi'] : ' ';
        $title['title'] = $paramTitle;

        $paramKeyword = new \stdClass();
        $paramKeyword->en = !empty($this->request->getpost('params')['keywordEn']) ? $this->request->getpost('params')['keywordEn'] : ' ';
        $paramKeyword->zh = !empty($this->request->getpost('params')['keywordCn']) ? $this->request->getpost('params')['keywordCn'] : ' ';
        $paramKeyword->ms = !empty($this->request->getpost('params')['keywordMs']) ? $this->request->getpost('params')['keywordMs'] : ' ';
        $paramKeyword->zh_hant = !empty($this->request->getpost('params')['keywordZh']) ? $this->request->getpost('params')['keywordZh'] : ' ';
        $paramKeyword->ko = !empty($this->request->getpost('params')['keywordKo']) ? $this->request->getpost('params')['keywordKo'] : ' ';
        $paramKeyword->ne = !empty($this->request->getpost('params')['keywordNe']) ? $this->request->getpost('params')['keywordNe'] : ' ';
        $paramKeyword->bn = !empty($this->request->getpost('params')['keywordBn']) ? $this->request->getpost('params')['keywordBn'] : ' ';
        $paramKeyword->my = !empty($this->request->getpost('params')['keywordMy']) ? $this->request->getpost('params')['keywordMy'] : ' ';
        $paramKeyword->vi = !empty($this->request->getpost('params')['keywordVi']) ? $this->request->getpost('params')['keywordVi'] : ' ';
        $keyword['keyword'] = $paramKeyword;

        $paramDesc = new \stdClass();
        $paramDesc->en = !empty($this->request->getpost('params')['descEn']) ? $this->request->getpost('params')['descEn'] : ' ';
        $paramDesc->zh = !empty($this->request->getpost('params')['descCn']) ? $this->request->getpost('params')['descCn'] : ' ';
        $paramDesc->ms = !empty($this->request->getpost('params')['descMs']) ? $this->request->getpost('params')['descMs'] : ' ';
        $paramDesc->zh_hant = !empty($this->request->getpost('params')['descZh']) ? $this->request->getpost('params')['descZh'] : ' ';
        $paramDesc->ko = !empty($this->request->getpost('params')['descKo']) ? $this->request->getpost('params')['descKo'] : ' ';
        $paramDesc->ne = !empty($this->request->getpost('params')['descNe']) ? $this->request->getpost('params')['descNe'] : ' ';
        $paramDesc->bn = !empty($this->request->getpost('params')['descBn']) ? $this->request->getpost('params')['descBn'] : ' ';
        $paramDesc->my = !empty($this->request->getpost('params')['descMy']) ? $this->request->getpost('params')['descMy'] : ' ';
        $paramDesc->vi = !empty($this->request->getpost('params')['descVi']) ? $this->request->getpost('params')['descVi'] : ' ';
        $description['description'] = $paramDesc;
        
        $paramContent = new \stdClass();
        $paramContent->en = !empty($this->request->getpost('params')['contentEn']) ? $this->request->getpost('params')['contentEn'] : ' ';
        $paramContent->zh = !empty($this->request->getpost('params')['contentCn']) ? $this->request->getpost('params')['contentCn'] : ' ';
        $paramContent->ms = !empty($this->request->getpost('params')['contentMs']) ? $this->request->getpost('params')['contentMs'] : ' ';
        $paramContent->zh_hant = !empty($this->request->getpost('params')['contentZh']) ? $this->request->getpost('params')['contentZh'] : ' ';
        $paramContent->ko = !empty($this->request->getpost('params')['contentKo']) ? $this->request->getpost('params')['contentKo'] : ' ';
        $paramContent->ne = !empty($this->request->getpost('params')['contentNe']) ? $this->request->getpost('params')['contentNe'] : ' ';
        $paramContent->bn = !empty($this->request->getpost('params')['contentBn']) ? $this->request->getpost('params')['contentBn'] : ' ';
        $paramContent->my = !empty($this->request->getpost('params')['contentMy']) ? $this->request->getpost('params')['contentMy'] : ' ';
        $paramContent->vi = !empty($this->request->getpost('params')['contentVi']) ? $this->request->getpost('params')['contentVi'] : ' ';
        $content['content'] = $paramContent;

        $payload = array_merge($data, $title, $keyword, $description, $content);
        $res = $this->SeoModel->updateSeo($payload);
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

    public function addSeo()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $data = [
            'code' => $this->request->getpost('params')['seoCode'],
            'order' => (int)$this->request->getpost('params')['order'],
        ];

        $paramTitle = new \stdClass();
        $paramTitle->en = !empty($this->request->getpost('params')['titleEn']) ? $this->request->getpost('params')['titleEn'] : ' ';
        $paramTitle->zh = !empty($this->request->getpost('params')['titleCn']) ? $this->request->getpost('params')['titleCn'] : ' ';
        $paramTitle->ms = !empty($this->request->getpost('params')['titleMs']) ? $this->request->getpost('params')['titleMs'] : ' ';
        $paramTitle->zh_hant = !empty($this->request->getpost('params')['titleZh']) ? $this->request->getpost('params')['titleZh'] : ' ';
        $paramTitle->ko = !empty($this->request->getpost('params')['titleKo']) ? $this->request->getpost('params')['titleKo'] : ' ';
        $paramTitle->ne = !empty($this->request->getpost('params')['titleNe']) ? $this->request->getpost('params')['titleNe'] : ' ';
        $paramTitle->bn = !empty($this->request->getpost('params')['titleBn']) ? $this->request->getpost('params')['titleBn'] : ' ';
        $paramTitle->my = !empty($this->request->getpost('params')['titleMy']) ? $this->request->getpost('params')['titleMy'] : ' ';
        $paramTitle->vi = !empty($this->request->getpost('params')['titleVi']) ? $this->request->getpost('params')['titleVi'] : ' ';
        $title['title'] = $paramTitle;

        $paramKeyword = new \stdClass();
        $paramKeyword->en = !empty($this->request->getpost('params')['keywordEn']) ? $this->request->getpost('params')['keywordEn'] : ' ';
        $paramKeyword->zh = !empty($this->request->getpost('params')['keywordCn']) ? $this->request->getpost('params')['keywordCn'] : ' ';
        $paramKeyword->ms = !empty($this->request->getpost('params')['keywordMs']) ? $this->request->getpost('params')['keywordMs'] : ' ';
        $paramKeyword->zh_hant = !empty($this->request->getpost('params')['keywordZh']) ? $this->request->getpost('params')['keywordZh'] : ' ';
        $paramKeyword->ko = !empty($this->request->getpost('params')['keywordKo']) ? $this->request->getpost('params')['keywordKo'] : ' ';
        $paramKeyword->ne = !empty($this->request->getpost('params')['keywordNe']) ? $this->request->getpost('params')['keywordNe'] : ' ';
        $paramKeyword->bn = !empty($this->request->getpost('params')['keywordBn']) ? $this->request->getpost('params')['keywordBn'] : ' ';
        $paramKeyword->my = !empty($this->request->getpost('params')['keywordMy']) ? $this->request->getpost('params')['keywordMy'] : ' ';
        $paramKeyword->vi = !empty($this->request->getpost('params')['keywordVi']) ? $this->request->getpost('params')['keywordVi'] : ' ';
        $keyword['keyword'] = $paramKeyword;

        $paramDesc = new \stdClass();
        $paramDesc->en = !empty($this->request->getpost('params')['descEn']) ? $this->request->getpost('params')['descEn'] : ' ';
        $paramDesc->zh = !empty($this->request->getpost('params')['descCn']) ? $this->request->getpost('params')['descCn'] : ' ';
        $paramDesc->ms = !empty($this->request->getpost('params')['descMs']) ? $this->request->getpost('params')['descMs'] : ' ';
        $paramDesc->zh_hant = !empty($this->request->getpost('params')['descZh']) ? $this->request->getpost('params')['descZh'] : ' ';
        $paramDesc->ko = !empty($this->request->getpost('params')['descKo']) ? $this->request->getpost('params')['descKo'] : ' ';
        $paramDesc->ne = !empty($this->request->getpost('params')['descNe']) ? $this->request->getpost('params')['descNe'] : ' ';
        $paramDesc->bn = !empty($this->request->getpost('params')['descBn']) ? $this->request->getpost('params')['descBn'] : ' ';
        $paramDesc->my = !empty($this->request->getpost('params')['descMy']) ? $this->request->getpost('params')['descMy'] : ' ';
        $paramDesc->vi = !empty($this->request->getpost('params')['descVi']) ? $this->request->getpost('params')['descVi'] : ' ';
        $description['description'] = $paramDesc;
        
        $paramContent = new \stdClass();
        $paramContent->en = !empty($this->request->getpost('params')['contentEn']) ? $this->request->getpost('params')['contentEn'] : ' ';
        $paramContent->zh = !empty($this->request->getpost('params')['contentCn']) ? $this->request->getpost('params')['contentCn'] : ' ';
        $paramContent->ms = !empty($this->request->getpost('params')['contentMs']) ? $this->request->getpost('params')['contentMs'] : ' ';
        $paramContent->zh_hant = !empty($this->request->getpost('params')['contentZh']) ? $this->request->getpost('params')['contentZh'] : ' ';
        $paramContent->ko = !empty($this->request->getpost('params')['contentKo']) ? $this->request->getpost('params')['contentKo'] : ' ';
        $paramContent->ne = !empty($this->request->getpost('params')['contentNe']) ? $this->request->getpost('params')['contentNe'] : ' ';
        $paramContent->bn = !empty($this->request->getpost('params')['contentBn']) ? $this->request->getpost('params')['contentBn'] : ' ';
        $paramContent->my = !empty($this->request->getpost('params')['contentMy']) ? $this->request->getpost('params')['contentMy'] : ' ';
        $paramContent->vi = !empty($this->request->getpost('params')['contentVi']) ? $this->request->getpost('params')['contentVi'] : ' ';
        $content['content'] = $paramContent;

        $payload = array_merge($data, $title, $keyword, $description, $content);
        $res = $this->SeoModel->insertSeo($payload);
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

    public function getSeo()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'seoId' => (int)$this->request->getpost('params')['seoId'],
        ];
        $res = $this->SeoModel->selectSeo($payload);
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

    public function seoListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $lng = strtolower($_SESSION['lang']);

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->SeoModel->selectAllSeo([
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
                            $status = '<a class="badge badge-danger me-1" href="javascript:void(0);" onclick="changeSeoStatus(\''.$b['id'].'\',\''.$b['code'].'\',\'active\');">'.lang('Label.inactive').'</a>'; 
                            break;

                        case 'active': 
                            $status = '<a class="badge badge-success me-1" href="javascript:void(0);" onclick="changeSeoStatus(\''.$b['id'].'\',\''.$b['code'].'\',\'inactive\');">'.lang('Label.active').'</a>';
                            break;

                        default:
                            $status = '---';
                    endswitch;

                    $action = '<div class="">';
                    $action .= '<a class="btn btn-light-primary btn-sm me-1" href="'.base_url('seo-details/'.$b['id']).'">'.lang('Nav.edit').'</a>';
                    $action .= $status;
                    $action .= '</div>';

                    $row = [];
                    $row[] = $created;
                    $row[] = $b['code'];
                    $row[] = isset($b['title'][$lng]) ? $b['title'][$lng] : '';
                    $row[] = isset($b['keyword'][$lng]) ? $b['keyword'][$lng] : '';
                    $row[] = isset($b['description'][$lng]) ? $b['description'][$lng] : '';
                    $row[] = $b['order'];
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