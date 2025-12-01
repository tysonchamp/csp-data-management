<!DOCTYPE HTML>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no" />
    <link rel="icon" href="<?php echo base_url('web'); ?>/favicon.png" type="../favicon.png" sizes="16x16" />
    <title>Mobile App</title>
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('web'); ?>/css/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('web'); ?>/css/font-awesome.min.css" />
    <link rel="stylesheet" href="https://cdn.linearicons.com/free/1.0.0/icon-font.min.css" />
    <link rel="stylesheet" href="<?php echo base_url('web'); ?>/css/owl.carousel.min.css" />
    <link href="<?php echo base_url('web'); ?>/css/animate.css" rel='stylesheet' type='text/css' />
    <link rel="stylesheet" type="text/css" href="<?php echo base_url('web'); ?>/css/style.css" />
</head>

<body>
    <div class="main-wrap inner-page">
        <header>
            <nav class="top-nav">
                <ul>
                    <li>
                        <!-- <a href="#" class="toggle-btn" id="sidebarCollapse">
                            <ion-icon name="menu-outline"></ion-icon>
                        </a> -->
                    </li>
                    <li><a href="#" class="brand"><img src="<?php echo base_url('web'); ?>/images/logo-2.png" alt="" class="dark-logo"><img src="<?php echo base_url('web'); ?>/images/logo-2.png" alt="" class="basic-logo"></a></li>
                    <li>
                        <!-- <fieldset class="search-box"> -->
                            <!-- <input type="text" class="form-control" placeholder="Find something here" id="search"> -->
                            <!-- <a href="#" class="back"><ion-icon name="arrow-back-outline"></ion-icon></a> -->
                        <!-- </fieldset> -->
                        <!-- <a href="search.html" class="toggle-btn"><ion-icon name="search-outline"></ion-icon></a> -->
                    </li>
                </ul>
            </nav>
        </header>
    </div>
    <section class="fluid-box product-listing pt-90">
        <div class="container">
            <div class="title-div">
                <center>
                    <h2>Bank Report</h2>
                    <small>Today Report</small>
                </center>
            </div>
            <!-- Title end -->
        </div>
        <div class="container">
            <form>
                <div class="form-group">
                    <label>Savings a/c: </label>
                    <label id="savings"></label>
                </div>
                <div class="form-group">
                    <label>AEPS Deposit customer count: </label>
                    <label id="aeps_diposits"></label>
                </div>
                <div class="form-group">
                    <label>AEPS Total deposit amount: </label>
                    <label id="aeps_dipositAmount"></label>
                </div>
                <div class="form-group">
                    <label>AEPS withdrawal customer count: </label>
                    <label id="aeps_withdrawal"></label>
                </div>
                <div class="form-group">
                    <label>AEPS total withdrawal amount: </label>
                    <label id="aeps_withdrawalAmount"></label>
                </div>
                <div class="form-group">
                    <label>Card Deposit customer count: </label>
                    <label id="card_diposits"></label>
                </div>
                <div class="form-group">
                    <label>Card Total deposit amount: </label>
                    <label id="card_dipositsAmount"></label>
                </div>
                <div class="form-group">
                    <label>Card withdrawal customer count: </label>
                    <label id="card_withdrawal"></label>
                </div>
                <div class="form-group">
                    <label>Card total withdrawal amount: </label>
                    <label id="card_withdrawalAmount"></label>
                </div>
                <div class="form-group">
                    <label>APY: </label>
                    <label id="apy"></label>
                </div>
                <div class="form-group">
                    <label>PMJJBY: </label>
                    <label id="pmjjby"></label>
                </div>
                <div class="form-group">
                    <label>PMSBY: </label>
                    <label id="pmsby"></label>
                </div>
                <div class="form-group">
                    <label>Money transfer customer count: </label>
                    <label id="money_transfer"></label>
                </div>
                <div class="form-group">
                    <label>Money transfer total amount: </label>
                    <label id="money_transferAmount"></label>
                </div>
                <div class="form-group">
                    <label>Third Party Transaction count: </label>
                    <label id="othersTransaction"></label>
                </div>
                <div class="form-group">
                    <label>Third Party Transaction total amount: </label>
                    <label id="othersTransactionAmount"></label>
                </div>
            </form>
        </div>
    </section>
    
    </div>
    <div class="se-pre-con">
        <div class="lds-ripple">
            <div></div>
            <div></div>
        </div>
    </div>
    <div class="overlay"></div>
    <!-- Scripts -->
    <script src="<?php echo base_url('web'); ?>/js/jquery.min.js"></script>
    <script src="https://unpkg.com/ionicons@5.0.0/dist/ionicons.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/malihu-custom-scrollbar-plugin/3.1.5/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="<?php echo base_url('web'); ?>/js/owl.carousel.js"></script>
    <script src="<?php echo base_url('web'); ?>/js/bootstrap.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <script src="<?php echo base_url('web'); ?>/js/customize.js"></script>
    <!-- <script src="<?php echo base_url('web'); ?>/js/app.js"></script> -->
    <script src="<?php echo base_url('web'); ?>/js/config.js"></script>
    <script type="text/javascript">
    var reportsData = $.ajax({
        async: false,
        url: api_url + "/transactions/report/3",
        type: 'get',
        // data: { cpass: cpass, pass: pass }
    }).responseJSON;
    console.log(reportsData);

    $('#savings').html(reportsData.savings);
    $('#apy').html(reportsData.apy);
    $('#pmjjby').html(reportsData.pmjjby);
    $('#pmsby').html(reportsData.pmsby);

    $('#aeps_diposits').html(reportsData.aeps_diposits);
    $('#aeps_dipositAmount').html(reportsData.aeps_dipositAmount[0].amount);

    $('#aeps_withdrawal').html(reportsData.aeps_withdrawal);
    $('#aeps_withdrawalAmount').html(reportsData.aeps_withdrawalAmount[0].amount);

    $('#card_diposits').html(reportsData.card_diposits);
    $('#card_dipositsAmount').html(reportsData.card_dipositsAmount[0].amount);

    $('#card_withdrawal').html(reportsData.card_withdrawal);
    $('#card_withdrawalAmount').html(reportsData.card_withdrawalAmount[0].amount);

    $('#money_transfer').html(reportsData.money_transfer);
    $('#money_transferAmount').html(reportsData.money_transferAmount[0].amount);

    $('#othersTransaction').html(reportsData.othersTransaction);
    $('#othersTransactionAmount').html(reportsData.othersTransactionAmount[0].amount);

    // $('#savings').html(reportsData.savings);

    $('#share').click(function(){
        var message = `Bank Report:
        S/B Ac: ${reportsData.savings}
        AEPS Deposit customer count: ${reportsData.aeps_diposits}
        AEPS Total deposit amount: ${reportsData.aeps_dipositAmount[0].amount}
        AEPS withdrawal customer count: ${reportsData.aeps_withdrawal}
        AEPS total withdrawal amount: ${reportsData.aeps_withdrawalAmount[0].amount}
        Card Deposit customer count: ${reportsData.card_diposits}
        Card Total deposit amount: ${reportsData.card_dipositsAmount[0].amount}
        Card withdrawal customer count: ${reportsData.card_withdrawal}
        Card total withdrawal amount: ${reportsData.card_withdrawalAmount[0].amount}
        APY: ${reportsData.apy}
        PMJJBY: ${reportsData.pmjjby}
        PMSBY: ${reportsData.pmsby}
        Money transfer customer count: ${reportsData.money_transfer}
        Money transfer total amount: ${reportsData.money_transferAmount[0].amount}
        Third Party Transaction count: ${reportsData.othersTransaction}
        Third Party Transaction total amount: ${reportsData.othersTransactionAmount[0].amount}
        `;
        window.plugins.socialsharing.share(message);
    });
    
    </script>
</body>

</html>