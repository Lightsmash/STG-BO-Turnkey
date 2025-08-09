<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class RegfreechipControl extends BaseController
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

    public function modifyRegFreeChipMaxWithdrawal()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'amount' => (float)$this->request->getpost('params')['maxWithdrawal'],
        ];
        $res = $this->RegfreechipModel->updateRegFreeChipMaxWithdrawal($payload);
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

    public function modifyRegFreeChipProviders()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'provider_ids' => !empty($this->request->getpost('params')['vendors']) ? array_map('intval', $this->request->getpost('params')['vendors']) : [],
        ];
        $res = $this->RegfreechipModel->updateRegFreeChipProviders($payload);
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

    public function modifyRegFreeChipAmount()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'amount' => (float)$this->request->getpost('params')['chipAmount'],
        ];
        $res = $this->RegfreechipModel->updateRegFreeChip($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            $payloadManual = [
                'manual_claim' => filter_var($this->request->getpost('params')['manualClaimStatus'], FILTER_VALIDATE_BOOLEAN),
            ];
            $resManual = $this->RegfreechipModel->updateRegFreeChipManualClaimStatus($payloadManual);

            if( $resManual['code']==0 ):
                echo json_encode([
                    'code' => $resManual['code'],
                    'message' => $resManual['message']
                ]);
            else:
                $errMsg = '';
                if( array_key_exists('errors',$resManual) ):
                    if( $resManual['errors']!=[] ):
                        foreach( $resManual['errors'] as $err ):
                            $errMsg .= '- '.array_values($err)[0].'<br>';
                        endforeach;
                    else:
                        $errMsg = $resManual['message'];
                    endif;
                else:
                    $errMsg = $resManual['message'];
                endif;

                echo json_encode([
                    'code' => $resManual['code'],
                    'message' => $errMsg
                ]);
            endif;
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

    public function regFreeChipProviderList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [];
        $res = $this->RegfreechipModel->selectRegFreeChipProviderList($payload);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => $res['results'],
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
    * Report
    */

    public function regFreeChipReportWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        if( !empty($raw['start']) && !empty($raw['end']) ):
            $from = date('Y-m-d',strtotime($raw['start']));
            $to = date('Y-m-d',strtotime($raw['end']));
        else:
            $from = date('Y-m-d');
            $to = date('Y-m-d');
        endif;

        $payload = $this->RegfreechipModel->selectAllRegFreeChipHistoryWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
            'date_from' => $from,
            'date_to' => $to,
            'desc' => true,
            'username' => $raw['parent'],
        ]);
        // echo json_encode($payload);
        if( $payload['code']==0 && $payload['results']['data']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $h ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($h['created_at'])));
                $created = $date->toDateTimeString();

                switch( $h['role'] ):
                    case 'Agent':
                        $user = '<a href="javascript:void(0);" class="text-default" onclick="reload(\''.$h['id'].'+'.$h['username'].'\')">'.$h['username'].'</a>';
                        break;

                    default:
                        $user = $h['username']; // Member
                endswitch;

                $row = [];
                $row[] = $created;
                $row[] = $user;
                $row[] = $h['name'];
                $row[] = $h['referral_percentage']; // Self Actual Percentage
                // $row[] = $h['profit_percentage']; // Earning Percentage
                $row[] = $h['total_expense'];
                // $row[] = $h['total_free_chip'];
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
    * End Report
    */

    /*
    * End Public
    */
}