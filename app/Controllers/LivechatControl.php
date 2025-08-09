<?php

namespace App\Controllers;

use CodeIgniter\I18n\Time;

class LivechatControl extends BaseController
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

    public function sendNewMessage()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'type' => 'text',
            'chatId' => $this->request->getpost('params')['chatId'],
            'content' => $this->request->getpost('params')['newMsg'],
        ];
        $res = $this->LivechatModel->insertMessage($payload);
        // echo json_encode($res);

        if( $res['status']==0 ):
            echo json_encode([
                'code' => $res['status'],
                'message' => $res['message'],
                'data' => $res['data']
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
                'code' => $res['status'],
                'message' => $errMsg
            ]);
        endif;
    } 

    public function getChat()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $payload = [
            'page' => 0,
            'limit' => 100,
            'chatId' => $this->request->getpost('params')['chatId'],
        ];
        $res = $this->LivechatModel->selectChatWithPagination($payload);
        // echo json_encode($res);

        if( $res['status']==0 ):
            echo json_encode([
                'code' => $res['status'],
                'message' => $res['message'],
                'data' => $res['data']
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
                'code' => $res['status'],
                'message' => $errMsg
            ]);
        endif;
    } 

    public function chatListWithPagination()
    {
        if( !session()->get('isLoggedIn') ): return false; endif;

        $raw = json_decode(file_get_contents('php://input'),1);

        $payload = $this->LivechatModel->selectAllChatsWithPagination([
            'page' => 0,
            'limit' => 100,
        ]);
        // echo json_encode($payload);

        if( $payload['status']==0 && $payload['data']!=[] ):
            $data = [];
            foreach( $payload['data'] as $c ):
                $date = Time::parse(date('Y-m-d H:i:s', strtotime($c['createdAt'])));
                $created = $date->toDateTimeString();

                $date2 = Time::parse(date('Y-m-d H:i:s', strtotime($c['updatedAt'])));
                $updated = $date2->toDateTimeString();

                $chats = '<a href="javascript:void(0)" class="d-block p-2 text-decoration-none position-relative" onclick="getChatRoom(\''.$c['_id'].'\',\''.$c['participants'][0].'\',\''.$created.'\');">';

                $chats .= '<div class="d-block w-100 m-0 position-relative">';
                $chats .= '<span class="d-block w-75 text-truncate">'.$c['participants'][0].'</span>';
                $chats .= '<small class="position-absolute top-0 end-0 text-super-small">'.$updated.'</small>';
                $chats .= '</div>';

                if( !empty($c['latestMessage']) ):
                    $chats .= '<small class="fw-light text-secondary w-75 text-truncate">'.$c['latestMessage']['content'].'</small>';
                else:
                    $chats .= '&nbsp;';
                endif;

                $chats .= '</a>';

                $row = [];
                $row[] = $chats;
                $data[] = $row;
            endforeach;

            echo json_encode([
                'data' => $data, 
                'code' => $payload['status'], 
                'pageIndex' => 1, 
                'rowPerPage' => 100, 
                'totalPage' => 100,
                'totalRecord' => 100
            ]);
        else:
            echo json_encode([
                'code' => $payload['status'],
                'message' => $payload['message'],
                'data' => 'no data'
            ]);
        endif;
    }

    /*
    * End Public
    */
}