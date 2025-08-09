<?php namespace App\Models;

use CodeIgniter\Model;

class GameproviderModel extends Model
{
    protected $gameProviderList = 'http://192.168.20.2:42000/api/admin/game/provider/list';
    protected $editGameProvider = 'http://192.168.20.2:42000/api/admin/game/provider';
    protected $editGameProviderOrder = 'http://192.168.20.2:42000/api/admin/game/provider/order';

    protected $winloseReport = 'http://192.168.20.2:42000/api/admin/report/winlosepl';
    protected $gamesSummary = 'http://192.168.20.2:42000/api/admin/game/provider/provider-bet-summary';

    protected $scoreLog = 'http://192.168.20.2:42000/api/admin/financial/game-transfer';
    protected $betLog = 'http://192.168.20.2:42000/api/admin/financial/betlogs';

    protected $userGameAccounts = 'http://192.168.20.2:42000/api/admin/user/active-provider-accounts';
    protected $userGameAccountBalance = 'http://192.168.20.2:42000/api/admin/user/provider-accounts-balance';

    /*
    * User Game Accounts
    */

    public function selectUserGameAccountBalance($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->userGameAccountBalance);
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

    public function selectAllUserGameAccounts($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->userGameAccounts);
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
    * End sUser Game Accounts
    */

    public function selectAllBetLogsWithPagination($where)
	{
        $payload = json_encode($where);

        $query = '';
        if( !empty($where['username']) ):
            $query .= '&filters[0][value]='.$where['username'];
        endif;

        if( !empty($where['gameUsername']) ):
            $query .= '&filters[1][value]='.$where['gameUsername'];
        endif;

        if( !empty($where['gameCategoryId']) ):
            $query .= '&filters[2][value]='.$where['gameCategoryId'];
        endif;

        if( !empty($where['gameProviderId']) ):
            $query .= '&filters[3][value]='.$where['gameProviderId'];
        endif;

        $url = $this->betLog.'?page='.$where['page'].'&limit='.$where['limit'].'&order[0][dir]=desc&filters[4][value]='.$where['start'].'&filters[5][value]='.$where['end'].$query;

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
        // return $url;
    }

    public function selectAllScoreLogsWithPagination($where)
	{
        $payload = json_encode($where);

        $query = '';
        if( !empty($where['username']) ):
            $query .= '&filters[2][value]='.$where['username'];
        endif;

        if( !empty($where['status']) ):
            $query .= '&filters[3][value]='.$where['status'];
        endif;

        // if( !empty($where['walletType']) ):
        //     $query .= '&filters[4][value]='.$where['walletType'];
        // endif;

        $url = $this->scoreLog.'?page='.$where['page'].'&limit='.$where['limit'].'&order[0][dir]=desc&filters[0][value]='.$where['start'].'&filters[1][value]='.$where['end'].$query;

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
        // return $url;
    }

    public function selectAllGamesSummaryWithPagination($where)
	{
        $payload = json_encode($where);

        $query = '';
        if( !empty($where['gameProviderId']) ):
            $query .= '&filters[0][value]='.$where['gameProviderId'];
        endif;

        $url = $this->gamesSummary.'?page='.$where['page'].'&limit='.$where['limit'].'&filters[1][value]='.$where['start'].'&filters[2][value]='.$where['end'].$query;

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
        // return $url;
    }

    public function selectAllWinloseReportWithPagination($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->winloseReport);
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

    public function updateGameProviderOrder($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->editGameProviderOrder);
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

    public function updateGameProvider($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->editGameProvider);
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

    public function selectAllGameProvidersWithPagination($where)
	{
        $payload = json_encode($where);

        $query = '';
        if( !empty($where['gameProviderName']) ):
            $query .= '&filters[0][value]='.$where['gameProviderName'];
        endif;

        if( !empty($where['status']) ):
            $query .= '&filters[1][value]='.$where['status'];
        endif;

        $ch = curl_init($this->gameProviderList.'?page='.$where['page'].'&limit='.$where['limit'].$query);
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