<?php namespace App\Models;

use CodeIgniter\Model;

class BalanceModel extends Model
{
    protected $history = 'http://192.168.20.2:42000/api/admin/financial/transactions';

    protected $pendingDeposit = 'http://192.168.20.2:42000/api/admin/financial/deposits';
    protected $handleDeposit = 'http://192.168.20.2:42000/api/admin/financial/deposits/process';
    protected $auditDeposit = 'http://192.168.20.2:42000/api/admin/financial/deposits';

    protected $pendingWithdrawal = 'http://192.168.20.2:42000/api/admin/financial/withdrawals';
    protected $handleWithdrawal = 'http://192.168.20.2:42000/api/admin/financial/withdrawals/process';
    protected $auditWithdrawal = 'http://192.168.20.2:42000/api/admin/financial/withdrawals';

    protected $adjustmentList = 'http://192.168.20.2:42000/api/admin/financial/adjustment/list';
    protected $addAdjustment = 'http://192.168.20.2:42000/api/admin/financial/adjustment/create';
    protected $approveAdjustment = 'http://192.168.20.2:42000/api/admin/financial/adjustment/approve';
    protected $rejectAdjustment = 'http://192.168.20.2:42000/api/admin/financial/adjustment/reject';

    protected $auditDepPromo = 'http://192.168.20.2:42000/api/admin/user/user-promos/reject';
    protected $resetUserPromoTurnoverByPromoId = 'http://192.168.20.2:42000/api/admin/user/user-promos/reset-turnover';
    protected $resetUserPromoTurnoverByUserId = 'http://192.168.20.2:42000/api/admin/user/user-promos/reset-turnover-user';

    protected $gameTransferIn = 'http://192.168.20.2:42000/api/admin/financial/user-wallet/transfer-to-game';
    protected $gameTransferOut = 'http://192.168.20.2:42000/api/admin/financial/user-wallet/withdraw-from-game';

    protected $manualDeposit = 'http://192.168.20.2:42000/api/admin/financial/deposits/create';
    protected $approveManualDeposit = 'http://192.168.20.2:42000/api/admin/financial/deposits/approve';

    protected $manualWithdrawal = 'http://192.168.20.2:42000/api/admin/financial/withdrawals/create';
    protected $approveManualWithdrawal = 'http://192.168.20.2:42000/api/admin/financial/withdrawals/approve';

    protected $addFreeChip = 'http://192.168.20.2:42000/api/admin/setting/createUserFreeScore';
    protected $setPromotion = 'http://192.168.20.2:42000/api/admin/user/user-promos/manual-adjust';

    protected $currencyPerformance = 'http://192.168.20.2:42000/api/admin/report/currencyPerformance';
    protected $userPerformance = 'http://192.168.20.2:42000/api/admin/user/performance-report';

    /*
    * Performance Report
    */

    public function selectReportUserPerformance($where)
	{
        $payload = json_encode($where);

        $query = '';
        if( isset($where['start']) || isset($where['end']) ):
            $query .= '/?id='.$where['uid'].'&date_from='.$where['start'].'&date_to='.$where['end'];
        endif;

        $url = $this->userPerformance.$query;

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

    public function selectReportCurrencyPerformance($where)
	{
        $payload = json_encode($where);

        $query = '';
        if( isset($where['start']) || isset($where['end']) ):
            $query .= '/?date_from='.$where['start'].'&date_to='.$where['end'];
        endif;

        $url = $this->currencyPerformance.$query;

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
    * End Performance Report
    */

    /*
    * Set Free Score & Promotion
    */

    public function insertUserSetFreeScorePromotion($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->setPromotion);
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

    /*
    * End Set Free Score & Promotion
    */

    /*
    * Set Chip
    */

    public function insertUserFreeChip($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->addFreeChip);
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

    /*
    * End Set Chip
    */

    /*
    * Game Balance Transfer In-Out
    */

    public function gameBalanceTransferOut($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->gameTransferOut);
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

    public function gameBalanceTransferIn($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->gameTransferIn);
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

    /*
    * End Game Balance Transfer In-Out
    */

    /*
    * User Promotion
    */

    public function resetUserPromoTurnoverByUserId($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->resetUserPromoTurnoverByUserId);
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

    public function resetUserPromoTurnoverByPromoId($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->resetUserPromoTurnoverByPromoId);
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

    public function rejectDepositPromotion($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->auditDepPromo);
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

    /*
    * End User Promotion
    */

    /*
    * Adjustment
    */

    public function selectAllAdjustmentListWithPagination($where)
	{
        $payload = json_encode($where);

        $indexing = $where['page'] - 1;

        $query = '';
        if( !empty($where['username']) ):
            $query .= '&filters[2][value]='.$where['username'];
        endif;

        if( !empty($where['walletTypes']) ):
            $query .= '&filters[3][value]='.$where['walletTypes'];
        endif;

        if( !empty($where['adjustTypes']) ):
            $query .= '&filters[4][value]='.$where['adjustTypes'];
        endif;

        if( !empty($where['status']) ):
            $query .= '&filters[5][value]='.$where['status'];
        endif;

        $url = $this->adjustmentList.'?page='.$where['page'].'&limit='.$where['limit'].'&order[0][dir]=desc&filters[0][value]='.$where['start'].'&filters[1][value]='.$where['end'].$query;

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

    /*
    * End Adjustment
    */

    /*
    * Pending Withdrawal
    */

    public function rejectWithdrawal($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->auditWithdrawal.'/reject');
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

    public function approveWithdrawal($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->auditWithdrawal.'/approve');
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

    public function handleWithdrawal($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->handleWithdrawal);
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

    public function selectAllPendingWithdrawalWithPagination($where)
	{
        $payload = json_encode($where);

        $indexing = $where['page'] - 1;

        $query = '';
        if( !empty($where['status']) ):
            $query .= '&filters[3][value]='.$where['status'];
        endif;

        if( !empty($where['username']) ):
            $query .= '&filters[4][value]='.$where['username'];
        endif;
        
        if( !empty($where['payId']) ):
            $query .= '&filters[5][value]='.$where['payId'];
        endif;

        if( !empty($where['amount']) ):
            $query .= '&filters[6][value]='.$where['amount'];
        endif;

        $url = $this->pendingWithdrawal.'?page='.$where['page'].'&limit='.$where['limit'].'&order[0][dir]=desc'.$query;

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
                'Content-Length: ' . strlen($query)
            )
        );
        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        return json_decode($response, true);
        // return $url;
    }

    public function selectAllPendingWithdrawal($where)
	{
        $payload = json_encode($where);

        $indexing = $where['page'] - 1;

        $query = '';
        if( !empty($where['status']) ):
            $query .= '&filters[3][value]='.$where['status'];
        endif;

        if( !empty($where['username']) ):
            $query .= '&filters[4][value]='.$where['username'];
        endif;
        
        if( !empty($where['payId']) ):
            $query .= '&filters[5][value]='.$where['payId'];
        endif;

        if( !empty($where['amount']) ):
            $query .= '&filters[6][value]='.$where['amount'];
        endif;

        $url = $this->pendingWithdrawal.'?page='.$where['page'].'&limit='.$where['limit'].'&order[0][dir]=desc'.$query;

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
                'Content-Length: ' . strlen($query)
            )
        );
        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        return json_decode($response, true);
        // return $url;
    }

    /*
    * End Pending Withdrawal
    */

    /*
    * Pending Deposit
    */

    public function rejectDeposit($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->auditDeposit.'/reject');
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

    public function approveDeposit($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->auditDeposit.'/approve');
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

    public function handleDeposit($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->handleDeposit);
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

    public function selectAllPendingDepositWithPagination($where)
	{
        $payload = json_encode($where);

        $indexing = $where['page'] - 1;

        $query = '';
        if( !empty($where['walletType']) ):
            $query .= '&filters[2][value]='.$where['walletType'];
        endif;

        if( !empty($where['payMethod']) ):
            $query .= '&filters[3][value]='.$where['payMethod'];
        endif;

        if( !empty($where['status']) ):
            $query .= '&filters[4][value]='.$where['status'];
        endif;

        if( !empty($where['username']) ):
            $query .= '&filters[5][value]='.$where['username'];
        endif;
        
        if( !empty($where['payId']) ):
            $query .= '&filters[6][value]='.$where['payId'];
        endif;

        if( !empty($where['merchantRef']) ):
            $query .= '&filters[7][value]='.$where['merchantRef'];
        endif;

        if( !empty($where['amount']) ):
            $query .= '&filters[8][value]='.$where['amount'];
        endif;

        $url = $this->pendingDeposit.'?page='.$where['page'].'&limit='.$where['limit'].'&order[0][dir]=desc'.$query;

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
                'Content-Length: ' . strlen($query)
            )
        );
        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        return json_decode($response, true);
        // return $url;
    }

    public function selectAllPendingDeposit($where)
	{
        $payload = json_encode($where);

        $indexing = $where['page'] - 1;

        $query = '';
        if( !empty($where['walletType']) ):
            $query .= '&filters[2][value]='.$where['walletType'];
        endif;

        if( !empty($where['payMethod']) ):
            $query .= '&filters[3][value]='.$where['payMethod'];
        endif;

        if( !empty($where['status']) ):
            $query .= '&filters[4][value]='.$where['status'];
        endif;

        if( !empty($where['username']) ):
            $query .= '&filters[5][value]='.$where['username'];
        endif;
        
        if( !empty($where['payId']) ):
            $query .= '&filters[6][value]='.$where['payId'];
        endif;

        if( !empty($where['merchantRef']) ):
            $query .= '&filters[7][value]='.$where['merchantRef'];
        endif;

        if( !empty($where['amount']) ):
            $query .= '&filters[8][value]='.$where['amount'];
        endif;

        $url = $this->pendingDeposit.'?page='.$where['page'].'&limit='.$where['limit'].'&order[0][dir]=desc'.$query;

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
                'Content-Length: ' . strlen($query)
            )
        );
        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        return json_decode($response, true);
        // return $url;
    }

    /*
    * End Pending Deposit
    */

    public function approveManualWithdrawal($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->approveManualWithdrawal);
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

    public function approveManualDeposit($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->approveManualDeposit);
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

    public function insertManualWithdrawal($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->manualWithdrawal);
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

    public function insertManualDeposit($where)
	{
        $payload = json_encode($where);

        $ch = curl_init($this->manualDeposit);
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

    public function approveAdjustment($where)
    {
		$payload = json_encode($where);
        
        $ch = curl_init($this->approveAdjustment);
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

    public function insertAdjustment($where)
    {
		$payload = json_encode($where);
        
        $ch = curl_init($this->addAdjustment);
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

    public function selectAllTransactionsWithPagination($where)
	{
        $payload = json_encode($where);

        $indexing = $where['page'] - 1;

        $query = '';
        if( !empty($where['username']) ):
            $query .= '&filters[2][value]='.$where['username'];
        endif;

        if( !empty($where['transactionType']) ):
            $query .= '&filters[3][value]='.$where['transactionType'];
        endif;

        if( !empty($where['walletType']) ):
            $query .= '&filters[4][value]='.$where['walletType'];
        endif;

        if( !empty($where['status']) ):
            $query .= '&filters[5][value]='.$where['status'];
        endif;

        if( !empty($where['payId']) ):
            $query .= '&filters[6][value]='.$where['payId'];
        endif;

        if( !empty($where['merchantRef']) ):
            $query .= '&filters[7][value]='.$where['merchantRef'];
        endif;

        if( !empty($where['payMethod']) ):
            $query .= '&filters[8][value]='.$where['payMethod'];
        endif;

        if( !empty($where['approvedBy']) ):
            $query .= '&filters[9][value]='.$where['approvedBy'];
        endif;

        $url = $this->history.'?page='.$where['page'].'&limit='.$where['limit'].'&order[0][dir]=desc&filters[0][value]='.$where['start'].'&filters[1][value]='.$where['end'].$query;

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
}