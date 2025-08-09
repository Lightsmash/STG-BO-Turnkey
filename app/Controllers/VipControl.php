<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class VipControl extends BaseController
{
    /*
    * Protected
    */

    protected function setDefaultAffiliate($affiliateId,$gameCategory,$level,$percentage)
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'id' => (int)$affiliateId,
            'category' => $gameCategory,
            'level' => (int)$level,
            'percentage' => (float)$percentage,
        ];
        $res = $this->AffiliateModel->updateAffiliate($payload);
        // echo json_encode($res);
        return $res;
    }

    /*
    * End Protected
    */

    /*
    * Public
    */

    public function setVipSettings()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'level' => (int)$this->request->getpost('params')['level'],
            'total' => (float)$this->request->getpost('params')['depReq'],
            'reward' => (float)$this->request->getpost('params')['reward'],
            'categories_rebate' => [
                'live_casino' => (float)$this->request->getpost('params')['casinoRebate'],
                'slot' => (float)$this->request->getpost('params')['slotRebate'],
                'lottery' => (float)$this->request->getpost('params')['lotteryRebate'],
                'sport' => (float)$this->request->getpost('params')['sportRebate'],
                'arcade' => (float)$this->request->getpost('params')['arcadeRebate'],
                'fishing' => (float)$this->request->getpost('params')['fishRebate'],
                'virtual' => (float)$this->request->getpost('params')['virtualRebate'],
            ]
        ];
        $res = $this->VipModel->updateVip($payload);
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

    public function addVipLevel()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'type' => strtolower($this->request->getpost('params')['vipTypes']),
            'level' => (int)$this->request->getpost('params')['level'],
            'total' => (float)$this->request->getpost('params')['depReq'],
            'reward' => (float)$this->request->getpost('params')['reward'],
            'categories_rebate' => [
                'live_casino' => 0,
                'slot' => 0,
                'lottery' => 0,
                'sport' => 0,
                'arcade' => 0,
                'fishing' => 0,
                'virtual' => 0,
            ]
        ];
        $res = $this->VipModel->insertVipLevel($payload);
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

    public function vipListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->VipModel->selectAllVipList([]);
        // echo json_encode($res);

        if( $res['code']==0 && $res['results']!=[] ):
            $data = [];

            // Deposit
            foreach( $res['results']['levels'] as $b ):

                $category = '';
                foreach( $b['categories_rebate'] as $cateKey=>$c ):
                    $category .= '<label class="d-inline-block badge text-bg-light me-1">'.$cateKey.': '.$c.'</label>';
                endforeach;
                
                $action = '<div class="">';
                $action .= '<a class="btn btn-light-primary btn-sm me-1" href="javascript:void(0);" onclick="modifyVip(\''.$b['level'].'\',\''.$b['total'].'\',\''.$b['reward'].'\',\''.base64_encode(json_encode($b['categories_rebate'])).'\');">'.lang('Nav.edit').'</a>';
                $action .= '</div>';

                $row = [];
                $row[] = $b['level'];
                $row[] = $b['total'];
                $row[] = $b['reward'];
                $row[] = $category;
                $row[] = $action;
                $data[] = $row;
            endforeach;

            echo json_encode([
                'code' => $res['code'], 
                'message' => $res['message'],
                'data' => $data, 
            ]);
            // End Deposit
        else:
            echo json_encode([
                'code' => $res['code'],
                'message' => $res['message'],
                'data' => 'no data'
            ]);
        endif;
    }

    public function rawVipLevelList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->VipModel->selectAllVipList([]);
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