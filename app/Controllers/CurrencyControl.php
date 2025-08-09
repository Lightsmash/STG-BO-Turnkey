<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class CurrencyControl extends BaseController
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

    public function modifyCurrency()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'currency_code' => $this->request->getpost('params')['currencyCode'],
            'buy_rate' => (float)$this->request->getpost('params')['depRate'],
            'sell_rate' => (float)$this->request->getpost('params')['witRate'],
        ];
        $res = $this->CurrencyModel->updateCurrency($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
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

    public function addCurrency()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'currency_code' => $this->request->getpost('params')['currencyCode'],
            'buy_rate' => (float)$this->request->getpost('params')['depRate'],
            'sell_rate' => (float)$this->request->getpost('params')['witRate'],
        ];
        $res = $this->CurrencyModel->insertCurrency($payload);
        // echo json_encode($res);

        if( $res['code']==0 ):
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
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

    public function getCurrency()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'currencyCode' => $this->request->getpost('params')['currencyCode'],
        ];
        $res = $this->CurrencyModel->selectCurrency($payload);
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

    public function currencyWithPagination()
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

        $payload = $this->CurrencyModel->selectAllCurrencyWithPagination([
            'page' => $raw['pageindex'],
            'limit' => $raw['rowperpage'],
        ]);
        // echo json_encode($payload);

        if( $payload['code']==0 && $payload['results']!=[] ):
            $data = [];
            foreach( $payload['results']['data'] as $c ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($c['created_at'])));
                $created = $date->toDateTimeString();

                $date2 = Time::parse(date('Y-m-d H:i:s', strtotime($c['updated_at'])));
                $modified = $date2->toDateTimeString();

                $action = '<div class="">';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="getCurrency(\''.$c['currency_code'].'\');">'.lang('Nav.edit').'</a>';
                $action .= '</div>';

                $row = [];
                $row[] = $created;
                $row[] = $c['currency_code'];
                $row[] = $c['buy_rate'];
                $row[] = $c['sell_rate'];
                $row[] = $modified;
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