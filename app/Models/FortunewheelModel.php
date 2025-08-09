<?php namespace App\Models;

use CodeIgniter\Model;

class FortunewheelModel extends Model
{
    protected $fortuneWheelList = 'http://192.168.20.2:42000/api/admin/lucky-wheel/list';
    protected $fortuneWheel = 'http://192.168.20.2:42000/api/admin/lucky-wheel';

    protected $addItem = 'http://192.168.20.2:42000/api/admin/lucky-wheel';
    protected $editItem = 'http://192.168.20.2:42000/api/admin/lucky-wheel';
    protected $deleteItem = 'http://192.168.20.2:42000/api/admin/lucky-wheel';

    protected $fortuneWheelReport = 'http://192.168.20.2:42000/api/admin/lucky-wheel/spin/log';

    public function selectFortuneWheelReportWithPagination($where)
	{
        $payload = json_encode($where);

        $indexing = $where['page'] - 1;

        $query = '';
        if( !empty($where['campaignId']) ):
            $query .= '&filters[0][value]='.$where['campaignId']; // setting_id
        endif;

        if( !empty($where['username']) ):
            $query .= '&filters[1][value]='.$where['username'];
        endif;

        $url = $this->fortuneWheelReport.'?page='.$where['page'].'&limit='.$where['limit'].'&used=true'.$query;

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

    public function updateFortuneWheel($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->editItem);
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

    public function insertItem($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->addItem);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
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

    public function selectFortuneWheel($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->fortuneWheel.'/?id='.$where['FortuneWheelId']);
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

    public function selectAllFortuneWheel($where)
	{
        $payload = json_encode($where);
        
        $ch = curl_init($this->fortuneWheelList);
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