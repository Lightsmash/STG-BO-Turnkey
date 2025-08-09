<?php namespace App\Models;

use CodeIgniter\Model;

class CommonModel extends Model
{
    protected $paymentMethods = 'http://192.168.20.2:42000/api/admin/common/data?dataTypes[]=payment-methods';
    protected $transactionTypes = 'http://192.168.20.2:42000/api/admin/common/data?dataTypes[]=transaction-types';
    protected $adjustmentTypes = 'http://192.168.20.2:42000/api/admin/common/data?dataTypes[]=adjustment-types';
    protected $banks = 'http://192.168.20.2:42000/api/admin/common/data?dataTypes[]=banks';
    protected $socialLinks = 'http://192.168.20.2:42000/api/admin/common/data?dataTypes[]=social-links';
    protected $walletTypes = 'http://192.168.20.2:42000/api/admin/common/data?dataTypes[]=wallet-types';
    protected $gameCategories = 'http://192.168.20.2:42000/api/admin/common/data?dataTypes[]=game-categories';
    protected $gameProviders = 'http://192.168.20.2:42000/api/admin/common/data?dataTypes[]=game-providers';

    protected $networkCoins = 'http://192.168.20.2:42000/api/admin/common/data?dataTypes[]=network-coins';

    protected $globalCurrencies = 'http://192.168.20.2:42000/api/admin/common/data?dataTypes[]=currencies';
    protected $availableCurrencies = 'http://192.168.20.2:42000/api/admin/common/data?dataTypes[]=available-currencies';

    public function selectCommonTypes($where)
	{
        $payload = json_encode($where);

        switch( $where['commonType'] ):
            case 'paytype': $url = $this->paymentMethods; break;
            case 'transtype': $url = $this->transactionTypes; break;
            case 'adjusttype': $url = $this->adjustmentTypes; break;
            case 'banks': $url = $this->banks; break;
            case 'supportlink': $url = $this->socialLinks; break;
            case 'wallettype': $url = $this->walletTypes; break;
            case 'gamecate': $url = $this->gameCategories; break;
            case 'gameprovider': $url = $this->gameProviders; break;
            case 'networkcoin': $url = $this->networkCoins; break;
            case 'globalcurrency': $url = $this->globalCurrencies; break;
            case 'availabelcurrency': $url = $this->availableCurrencies; break;
        endswitch;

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