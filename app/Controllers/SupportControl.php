<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class SupportControl extends BaseController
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

    public function setSocialLink()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $livechat = $this->request->getpost('params')['liveChat'];
        $whatsapp = $this->request->getpost('params')['whatsapp'];
        $telegram = $this->request->getpost('params')['telegram'];

        $payload = [
            'link_key' => ['whatsapp','telegram','livechat'],
            'link_value' => [$whatsapp,$telegram,$livechat]
        ];
        $res = $this->SupportModel->updateSocial($payload);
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

    public function socialList()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $res = $this->SupportModel->selectAllSocials([]);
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