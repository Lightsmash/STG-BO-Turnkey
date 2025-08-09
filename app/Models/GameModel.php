<?php namespace App\Models;

use CodeIgniter\Model;

class GameModel extends Model
{
    protected $gameList = 'http://192.168.20.2:42000/api/admin/game/list';
    protected $game = 'http://192.168.20.2:42000/api/admin/game';
    protected $editGame = 'http://192.168.20.2:42000/api/admin/game';

    public function updateGame($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->game);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "PUT"); 
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLINFO_HEADER_OUT, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Locale: '.$_SESSION['lang'],
                'Accept: application/json',
                'Content-Type: application/json',
                'Authorization: Bearer '.$_SESSION['token'],
                'Content-Length: ' . strlen($payload)
            )
        );
        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        return json_decode($response, true);
    }

    public function selectGame($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->game);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET"); 
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLINFO_HEADER_OUT, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Locale: '.$_SESSION['lang'],
                'Accept: application/json',
                'Content-Type: application/json',
                'Authorization: Bearer '.$_SESSION['token'],
                'Content-Length: ' . strlen($payload)
            )
        );
        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        return json_decode($response, true);
    }

    public function selectAllGamesWithPagination($where)
	{
        $payload = json_encode($where);

        $query = '';
        if( !empty($where['gameName']) ):
            $query .= '&filters[0][value]='.$where['gameName'];
        endif;

        if( !empty($where['gameCode']) ):
            $query .= '&filters[1][value]='.$where['gameCode'];
        endif;

        if( !empty($where['gameProviderId']) ):
            $query .= '&filters[3][value]='.$where['gameProviderId'];
        endif;

        if( !empty($where['gameCategoryId']) ):
            $query .= '&filters[4][value]='.$where['gameCategoryId'];
        endif;

        if( !empty($where['status']) ):
            $query .= '&filters[5][value]='.$where['status'];
        endif;

        $url = $this->gameList.'/?'.$query;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
        curl_setopt($ch, CURLINFO_HEADER_OUT, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
                'Locale: '.$_SESSION['lang'],
                'Accept: application/json',
                'Content-Type: application/json',
                'Authorization: Bearer '.$_SESSION['token'],
                'Content-Length: ' . strlen($payload)
            )
        );
        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        return json_decode($response, true);
    }
}