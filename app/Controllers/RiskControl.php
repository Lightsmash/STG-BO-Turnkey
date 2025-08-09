<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class RiskControl extends BaseController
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
    * Banned IP
    */

    public function modifyBannedIp()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$this->request->getpost('params')['bannedId'],
            'ip' => $this->request->getpost('params')['clientIp'],
            'remark' => $this->request->getpost('params')['remark'],
        ];
        $res = $this->RiskModel->updateBannedIp($payload);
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

    public function addBannedIp()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'ip' => $this->request->getpost('params')['clientIp'],
            'remark' => $this->request->getpost('params')['remark'],
        ];
        $res = $this->RiskModel->insertBannedIp($payload);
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

    public function getBannedIp()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => $this->request->getpost('params')['bannedId'],
        ];
        $res = $this->RiskModel->selectBannedIp($payload);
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

    public function bannedIpListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->RiskModel->selectBannedIpListWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'clientIp' => $raw['clientIp'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $g ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($g['created_at'])));
                $created = $date->toDateTimeString();

                $date2 = Time::parse(date('Y-m-d H:i:s', strtotime($g['updated_at'])));
                $modified = $date2->toDateTimeString();

                $updatedBy = '<div class="">';
                $updatedBy = '<small class="btn btn-light-primary btn-sm fw-normal me-1">'.$modified.'</small>'.$g['updated_by'];
                $updatedBy = '</div>';

                $action = '<div class="action-group p-0">';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getBannedIp(\''.$g['id'].'\');">'.lang('Nav.edit').'</a>';
                $action .= '</div>';

                $row = [];
                $row[] = $created;
                $row[] = $g['ip'];
                $row[] = $g['remark'];
                $row[] = $updatedBy;
                $row[] = $g['created_by'];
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
    * End Banned IP
    */

    public function modifyWithdrawalLimit()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'count' => (int)$this->request->getpost('params')['dailyMaxNum'],
            'amount' => (float)$this->request->getpost('params')['dailyMaxAmount'],
            'charge_percentage' => (float)$this->request->getpost('params')['withdrawalCharge'],
        ];
        $res = $this->RiskModel->updateWithdrawalLimit($payload);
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

    public function withdrawalList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->RiskModel->selectWithdrawalList([]);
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

    /*
    * End Public
    */
}