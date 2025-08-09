<?php namespace App\Models;

use CodeIgniter\Model;

class PromotionModel extends Model
{
    protected $promotionCategoryList = 'http://192.168.20.2:42000/api/admin/system/promotion/category/list';
    protected $promotionCategory = 'http://192.168.20.2:42000/api/admin/system/promotion/category';
    protected $addPromotionCategory = 'http://192.168.20.2:42000/api/admin/system/promotion/category';
    protected $editPromotionCategory = 'http://192.168.20.2:42000/api/admin/system/promotion/category';

    protected $promotionList = 'http://192.168.20.2:42000/api/admin/system/promotion/list';
    protected $promotion = 'http://192.168.20.2:42000/api/admin/system/promotion';
    protected $addPromotion = 'http://192.168.20.2:42000/api/admin/system/promotion';
    protected $editPromotion = 'http://192.168.20.2:42000/api/admin/system/promotion';
    protected $editPromotionBanner = 'http://192.168.20.2:42000/api/admin/system/promotion/banner';

    protected $userAppliedPromoList = 'http://192.168.20.2:42000/api/admin/user/user-promos';

    public function selectAllUserClaimedPromotions($where)
	{
        $payload = json_encode($where);

        $indexing = $where['page'] - 1;

        $query = '';
        if( !empty($where['start']) ):
            $query .= '&filters[0][value]='.$where['start'];
        endif;
        
        if( !empty($where['end']) ):
            $query .= '&filters[1][value]='.$where['end'];
        endif;

        if( !empty($where['promotionId']) ):
            $query .= '&filters[2][value]='.$where['promotionId'];
        endif;

        if( !empty($where['username']) ):
            $query .= '&filters[3][value]='.$where['username'];
        endif;

        if( !empty($where['status']) ):
            $query .= '&filters[4][value]='.$where['status'];
        endif;

        $url = $this->userAppliedPromoList.'?page='.$where['page'].'&limit='.$where['limit'].$query;
        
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

    public function updatePromotionBanner($where)
	{
        $payload = json_encode($where);
        
        $ch = curl_init($this->editPromotionBanner);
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

    public function updatePromotion($where)
	{
        $payload = json_encode($where);
        
        $ch = curl_init($this->editPromotion);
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

    public function insertPromotion($where)
	{
        $payload = json_encode($where);
        
        $ch = curl_init($this->addPromotion);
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

    public function selectPromotion($where)
	{
        $payload = json_encode($where);
        
        $ch = curl_init($this->promotion.'?id='.$where['promoId']);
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

    public function selectAllPromotionsWithPagination($where)
	{
        $payload = json_encode($where);
        
        $ch = curl_init($this->promotionList.'?page='.$where['page'].'&limit='.$where['limit']);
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

    public function updatePromotionCategory($where)
	{
        $payload = json_encode($where);
        
        $ch = curl_init($this->editPromotionCategory);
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

    public function insertPromotionCategory($where)
	{
        $payload = json_encode($where);
        
        $ch = curl_init($this->addPromotionCategory);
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

    public function selectPromotionCategory($where)
	{
        $payload = json_encode($where);
        
        $ch = curl_init($this->promotionCategory.'?id='.$where['id']);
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

    public function selectAllPromotionCategoriesWithPagination($where)
	{
        $payload = json_encode($where);
        
        $ch = curl_init($this->promotionCategoryList.'?page='.$where['page'].'&limit='.$where['limit']);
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