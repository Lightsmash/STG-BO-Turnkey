<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class SettlementControl extends BaseController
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

    public function createSettlement()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->SettlementModel->insertSettlement([]);
        echo json_encode($res);

        // if( $res['code']==0 ):
        //     echo json_encode([
        //         'code' => $res['code'],
        //         'message' => $res['message']
        //     ]);
        // else:
        //     $errMsg = '';
        //     if( array_key_exists('errors',$res) ):
        //         if( $res['errors']!=[] ):
        //             foreach( $res['errors'] as $err ):
        //                 $errMsg .= '- '.array_values($err)[0].'<br>';
        //             endforeach;
        //         else:
        //             $errMsg = $res['message'];
        //         endif;
        //     else:
        //         $errMsg = $res['message'];
        //     endif;

        //     echo json_encode([
        //         'code' => $res['code'],
        //         'message' => $errMsg
        //     ]);
        // endif;
    }

    /*
    * End Public
    */
}