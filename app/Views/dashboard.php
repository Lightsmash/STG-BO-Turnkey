<div class="container-fluid">
    <section class="d-flex justify-content-between align-items-center">
		<h2 class="pageTitle"><?=$pageTitle;?></h2>
		<nav class="text-end ps-3 mb-3">
			<a class="text-decoration-none btn btn-primary rounded" href="<?=base_url('user/user-search');?>">
				<div class="d-flex align-items-center">
					<i class="fi fi-br-search me-1"></i>
                    <?=lang('Nav.usearch');?>
				</div>
			</a>
		</nav>
	</section>

    <!--- Dashboard --->
    <dl class="row g-3">
        <dd class="col-xl-3 col-lg-3 col-md-3 col-6">
            <section class="card rounded m-0 badge-success border-white">
                <div class="card-body">
                    <label class="card-box-title text-light"><?=lang('Label.todayloginppl');?></label>
                    <h3 class="card-box-amount"><span class="todayLoginUser">0</span></h3>
                </div>
            </section>
        </dd>
    </dl>
    <dl class="row g-3">
        <dd class="col-xl-3 col-lg-3 col-md-3 col-6">
            <section class="card rounded m-0 bg-gradient-primary text-light">
                <div class="card-body">
                    <label class="card-box-title text-light"><?=lang('Label.numtrxdep').' <span class="badge text-bg-light">'.lang('Label.today').'</span>';?></label>
                    <h3 class="card-box-amount"><span class="todayNumTranxDep">0</span></h3>
                </div>
            </section>
        </dd>
        <dd class="col-xl-3 col-lg-3 col-md-3 col-6">
            <section class="card rounded m-0 bg-gradient-primary text-light">
                <div class="card-body">
                    <label class="card-box-title text-light"><?=lang('Label.numtrxdepuser').' <span class="badge text-bg-light">'.lang('Label.today').'</span>';?></label>
                    <h3 class="card-box-amount"><span class="todayNumTranxDepUser">0</span></h3>
                </div>
            </section>
        </dd>
        <dd class="col-xl-3 col-lg-3 col-md-3 col-6">
            <section class="card rounded m-0 bg-gradient-primary text-light">
                <div class="card-body">
                    <label class="card-box-title text-light"><?=lang('Label.numtrxwit').' <span class="badge text-bg-light">'.lang('Label.today').'</span>';?></label>
                    <h3 class="card-box-amount"><span class="todayNumTranxWit">0</span></h3>
                </div>
            </section>
        </dd>
        <dd class="col-xl-3 col-lg-3 col-md-3 col-6">
            <section class="card rounded m-0 bg-gradient-primary text-light">
                <div class="card-body">
                    <label class="card-box-title text-light"><?=lang('Label.numtrxwituser').' <span class="badge text-bg-light">'.lang('Label.today').'</span>';?></label>
                    <h3 class="card-box-amount"><span class="todayNumTranxWitUser">0</span></h3>
                </div>
            </section>
        </dd>
        <dd class="col-xl-4 col-lg-4 col-md-4 col-12">
            <section class="card rounded-4 m-0">
                <div class="card-body">
                    <label class="card-box-title"><?=lang('Label.totaldep');?></label>
                    <h3 class="card-box-amount"><?=$_ENV['currency'];?><span class="totalDeposit">0.00</span></h3>
                </div>
            </section>
        </dd>
        <dd class="col-xl-4 col-lg-4 col-md-4 col-12">
            <section class="card rounded-4 m-0">
                <div class="card-body">
                    <label class="card-box-title"><?=lang('Label.totalwit');?></label>
                    <h3 class="card-box-amount"><?=$_ENV['currency'];?><span class="totalWithdrawal">0.00</span></h3>
                </div>
            </section>
        </dd>
        <dd class="col-xl-4 col-lg-4 col-md-4 col-12">
            <section class="card rounded-4 m-0">
                <div class="card-body">
                    <label class="card-box-title"><?=lang('Label.totalturnover');?></label>
                    <h3 class="card-box-amount text-danger"><span class="totalTurnover">0.00</span></h3>
                </div>
            </section>
        </dd>
        <dd class="col-xl-3 col-lg-3 col-md-3 col-6">
            <section class="card rounded-4 m-0">
                <div class="card-body">
                    <label class="card-box-title"><?=lang('Label.totalagent');?></label>
                    <h3 class="card-box-amount"><span class="totalAgent">0</span></h3>
                </div>
            </section>
        </dd>
        <dd class="col-xl-3 col-lg-3 col-md-3 col-6">
            <section class="card rounded-4 m-0">
                <div class="card-body">
                    <label class="card-box-title"><?=lang('Label.totalmember');?></label>
                    <h3 class="card-box-amount"><span class="totalMember">0</span></h3>
                </div>
            </section>
        </dd>
    </dl>
    <!--- End Dashboard --->

    <!--- Filter --->
    <section class="pt-3 pb-4">
        <div class="d-flex justify-content-between">
            <label class="d-xl-inline d-lg-inline d-md-inline d-none">
                <h2 class="fw-semibold m-0"><?=lang('Label.lateststatistic');?></h2>
                <p class="text-body-tertiary mb-0 fw-light"><?=lang('Label.statdesc');?></p>
            </label>
        
            <?=form_open('',['class'=>'row g-2 align-items-center filterForm','novalidate'=>'novalidate']);?>
            <!---
            <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                <div class="input-group">
                    <span class="input-group-text"><?//=lang('Input.startdate');?></span>
                    <input type="text" class="form-control start" placeholder="<?//=lang('Input.startdate');?>" name="start" value="<?//=date('Y-m-d');?>" readonly>
                </div>
            </div>
            <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                <div class="input-group">
                    <span class="input-group-text"><?//=lang('Input.enddate');?></span>
                    <input type="text" class="form-control end" placeholder="<?//=lang('Input.enddate');?>" name="end" value="<?//=date('Y-m-d');?>" readonly>
                </div>
            </div>
            --->
            <!---
            <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                <div class="input-group">
                    <span class="input-group-text"><i class="fi fi-br-calendar-day"></i></span>
                    <input type="text" class="form-control" name="setDate" value="<?//=date('Y-m-d');?>" readonly>
                    <button type="submit" class="btn btn-primary"><i class="fi fi-br-search"></i></button>
                </div>
            </div>
            --->
            <div class="col-xl-auto col-lg-auto col-md-auto col-12">
                <div class="input-group">
                    <input type="text" class="form-control start" name="startDate" value="<?=date('Y-m-d');?>" readonly>
                    <span class="input-group-text"><i class="fi fi-br-calendar-day"></i></span>
                    <input type="text" class="form-control end" name="endDate" value="<?=date('Y-m-d');?>" readonly>
                    <button type="submit" class="btn btn-primary"><i class="fi fi-br-search"></i></button>
                </div>
            </div>
            <?=form_close();?>
        </div>
    </section>
    <!--- End Filter --->

    <!--- Filter Data --->
    <dl class="row g-3">
        <dd class="col-xl-6 col-lg-6 col-md-6 col-12">
            <!--- Cash --->
            <dl class="row g-3 mb-0">
                <dd class="col-xl-6 col-lg-6 col-md-6 col-12">
                    <section class="card rounded-4 m-0">
                        <div class="card-body">
                            <label class="card-box-title"><?=lang('Label.deposit');?></label>
                            <h3 class="card-box-amount"><?=$_ENV['currency'];?><span class="filterDeposit">0.00</span></h3>
                        </div>
                    </section>
                </dd>
                <dd class="col-xl-6 col-lg-6 col-md-6 col-12">
                    <section class="card rounded-4 m-0">
                        <div class="card-body">
                            <label class="card-box-title"><?=lang('Label.withdrawal');?></label>
                            <h3 class="card-box-amount text-danger"><?=$_ENV['currency'];?><span class="filterWithdrawal">0.00</span></h3>
                        </div>
                    </section>
                </dd>
                <dd class="col-xl-12 col-lg-12 col-md-12 col-12">
                    <section class="card rounded-4 m-0">
                        <div class="card-body">
                            <label class="card-box-title"><?=lang('Label.turnover');?></label>
                            <h3 class="card-box-amount text-success"><span class="filterTurnover">0.00</span></h3>
                        </div>
                    </section>
                </dd>
            </dl>
            <!--- End Cash --->
        </dd>
        <dd class="col-xl-6 col-lg-6 col-md-6 col-12">
            <!--- User --->
            <!-- <div class="m-0 p-0 w-100 h-100" id="chart-weeklyPayment"></div> -->
            <!--- End User --->

            <!--- Transactions --->
            <dl class="row g-3 mb-0">
                <dd class="col-xl-6 col-lg-6 col-md-6 col-12">
                    <section class="card rounded m-0 bg-gradient-primary text-light">
                        <div class="card-body">
                            <label class="card-box-title text-light"><?=lang('Label.numtrxdepuser');?></label>
                            <h3 class="card-box-amount"><span class="filterNumTranxDepUser">0</span></h3>
                        </div>
                    </section>
                </dd>
                <dd class="col-xl-6 col-lg-6 col-md-6 col-12">
                    <section class="card rounded m-0 bg-gradient-primary text-light">
                        <div class="card-body">
                            <label class="card-box-title text-light"><?=lang('Label.numtrxdep');?></label>
                            <h3 class="card-box-amount"><span class="filterNumTranxDep">0</span></h3>
                        </div>
                    </section>
                </dd>
                <dd class="col-xl-6 col-lg-6 col-md-6 col-12">
                    <section class="card rounded m-0 bg-gradient-primary text-light">
                        <div class="card-body">
                            <label class="card-box-title text-light"><?=lang('Label.numtrxwituser');?></label>
                            <h3 class="card-box-amount"><span class="filterNumTranxWitUser">0</span></h3>
                        </div>
                    </section>
                </dd>
                <dd class="col-xl-6 col-lg-6 col-md-6 col-12">
                    <section class="card rounded m-0 bg-gradient-primary text-light">
                        <div class="card-body">
                            <label class="card-box-title text-light"><?=lang('Label.numtrxwit');?></label>
                            <h3 class="card-box-amount"><span class="filterNumTranxWit">0</span></h3>
                        </div>
                    </section>
                </dd>
            </dl>
            <!--- End Transactions --->
        </dd>
        <dd class="col-xl-12 col-lg-12 col-md-12 col-12">
            <!--- User --->
            <!-- <div class="m-0 p-0 w-100 h-100" id="chart-weeklyNewMember" style="width: 200px;height:400px;"></div> -->
            <!--- End User --->
        </dd>
    </dl>
    <!--- End Filter Data --->

</div>

<script src="<?=base_url('assets/vendors/echarts/dist/echarts.js');?>"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    $('.sidebar .sidebar-link[data-page=dashboard]').addClass('active');

    airdatepicker();
    getDashboard();

    $('.filterForm').off().on('submit', function(e) {
        e.preventDefault();

        if (this.checkValidity() !== false) {
            getDashboard();
        }
    });
});

async function generateMemberChart(element,newMemberData)
{
    var chartDomWeeklyLoan = document.getElementById(element);
    var chartWeeklyLoan = echarts.init(chartDomWeeklyLoan);

    const optionWeeklyLoan = {
        title: {
            text: '<?=lang('Label.weekmember');?>',
            subtext: '<?=lang('Label.weekmember2');?>'
        },
        legend: {
            // Try 'vertical'
            orient: 'horizontal',
            // right: 10,
            top: 'top'
        },
        tooltip: {
            trigger: 'axis',
            axisPointer: {
                type: 'shadow'
            }
        },
        grid: {
            left: '3%',
            right: '4%',
            bottom: '3%',
            containLabel: true
        },
        xAxis: [
            {
                type: 'category',
                data: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                axisTick: {
                    alignWithLabel: true
                }
            }
        ],
        yAxis: [
            {
                type: 'value'
            }
        ],
        series: [
            {
                name: 'Member',
                type: 'line',
                color: '#006EFF',
                // barWidth: '60%',
                label: {
                    show: true,
                    position: 'outside'
                },
                data: newMemberData
            }
        ]
    };

    chartWeeklyLoan.setOption(optionWeeklyLoan);
}

async function generatePaymentChart(element,depositData,withdrawalData)
{
    var chartDomWeeklyLoan = document.getElementById(element);
    var chartWeeklyLoan = echarts.init(chartDomWeeklyLoan);

    const optionWeeklyLoan = {
        title: {
            text: '<?=lang('Label.weektranx');?>',
            subtext: '<?=lang('Label.weektranx2');?>'
        },
        legend: {
            // Try 'vertical'
            orient: 'horizontal',
            // right: 10,
            top: 'top'
        },
        tooltip: {
            trigger: 'axis',
            axisPointer: {
                type: 'shadow'
            }
        },
        grid: {
            left: '3%',
            right: '4%',
            bottom: '3%',
            containLabel: true
        },
        xAxis: [
            {
                type: 'category',
                data: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                axisTick: {
                    alignWithLabel: true
                }
            }
        ],
        yAxis: [
            {
                type: 'value'
            }
        ],
        series: [
            {
                name: '<?=lang('Label.withdrawal');?>',
                type: 'bar',
                color: '#dc3545',
                // barWidth: '60%',
                label: {
                    show: true,
                    position: 'inside'
                },
                data: withdrawalData
            },
            {
                name: '<?=lang('Label.deposit');?>',
                type: 'bar',
                color: '#03aa59',
                // barWidth: '60%',
                label: {
                    show: true,
                    position: 'inside'
                },
                data: depositData
            },
        ]
    };

    chartWeeklyLoan.setOption(optionWeeklyLoan);
}

async function getDashboard()
{

    generalLoading();

    // $('.filterForm [type=submit]').prop('disabled', true);

    var params = {};
        // params['setDate'] = $('.filterForm [name=setDate]').val();
        params['start'] = $('.filterForm [name=startDate]').val();
        params['end'] = $('.filterForm [name=endDate]').val();

    $.post('/list/dashboard-overview', {
        params
    }, function(data, status) {
        const obj = JSON.parse(data);
        if( obj.code==0 ) {
            $('.todayLoginUser').html(obj.data.today_activeMember);
            $('.todayNumTranxDep').html(obj.data.today_depositCount);
            $('.todayNumTranxDepUser').html(obj.data.today_numDepositUser);
            $('.todayNumTranxWit').html(obj.data.today_withdrawalCount);
            $('.todayNumTranxWitUser').html(obj.data.today_numWithdrawalUser);

            $('.totalDeposit').html(obj.data.total_deposit);
            $('.totalWithdrawal').html(obj.data.total_withdrawal);
            $('.totalTurnover').html(obj.data.total_turnover);
            $('.totalAgent').html(obj.data.total_agent);
            $('.totalMember').html(obj.data.total_member);

            $('.filterDeposit').html(obj.data.totalFilter_deposit);
            $('.filterWithdrawal').html(obj.data.totalFilter_withdrawal);
            $('.filterTurnover').html(obj.data.totalFilter_turnover);

            $('.filterNumTranxDep').html(obj.data.totalFilter_depositCount);
            $('.filterNumTranxDepUser').html(obj.data.totalFilter_numDepositUser);
            $('.filterNumTranxWit').html(obj.data.totalFilter_withdrawalCount);
            $('.filterNumTranxWitUser').html(obj.data.totalFilter_numWithdrawalUser);

            // generatePaymentChart('chart-weeklyPayment',obj.data.weeklyDeposit,obj.data.weeklyWithdrawal);
            // generateMemberChart('chart-weeklyNewMember',obj.data.weeklyMember);
        } else if( obj.code==6 || obj.code==7 ) {
            userLogOut();
        } else {
            swal.fire(obj.message, obj.code , "warning").then(() => {
            });
        }
    })
    .done(function() {
        swal.close();
    })
    .fail(function() {
        swal.fire('Please try again later','-1' , "error").then(() => {
            $('.filterForm [type=submit]').prop('disabled', false);
        });
    });
}
</script>