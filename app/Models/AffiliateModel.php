<?php namespace App\Models;

use CodeIgniter\Model;

class AffiliateModel extends Model
{
    protected $affiliateList = 'http://192.168.20.2:42000/api/admin/setting/listAffiliateCommission';
    protected $setAffiliateRate = 'http://192.168.20.2:42000/api/admin/setting/setAffiliateCommission';

    protected $affiliateDownline = 'http://192.168.20.2:42000/api/admin/user/member/list';

    protected $affiliateReport = 'http://192.168.20.2:42000/api/admin/report/affiliatecomm';

    /*
    * Affiliate Downline
    */

    public function selectAllAffDownlineWithPagination($where)
	{
        $payload = json_encode($where);

        $indexing = $where['page'] - 1;

        $query = '';
        if( !empty($where['parent']) ):
            $query .= '&filters[3][value]='.$where['parent'];
        endif;

        if( !empty($where['status']) ):
            // active or deactivated
            $query .= '&filters[4][value]='.$where['status'];
        endif;

        if( !empty($where['mobileNo']) ):
            $query .= '&filters[8][value]='.$where['mobileNo'];
        endif;

        $url = $this->affiliateDownline.'?page='.$where['page'].'&limit='.$where['limit'].'&filters[10][value]=member'.$query;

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

    /*
    * End Affiliate Downline
    */

    public function reportAffiliate($where)
	{
        $payload = json_encode($where);
        
        $ch = curl_init($this->affiliateReport);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST"); 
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

    public function updateAffiliate($where)
	{
        $payload = json_encode($where);
        
        $ch = curl_init($this->setAffiliateRate);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST"); 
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

    public function selectAllAffiliateListWithPagination($where)
	{
        $payload = json_encode($where);
        
        $ch = curl_init($this->affiliateList);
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