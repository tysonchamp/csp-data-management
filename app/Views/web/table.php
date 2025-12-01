<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Untitled Document</title>
    <style>
    table {
        max-width: 900px;
        margin: auto;
        font-size: 24px;
        font-family: Arial, Helvetica, sans-serif;
    }

    table th,
    table td {
        padding: 15px;
    }

    .signature {
        position: relative;
        width: 300px;
        display: inline-block;
        padding: 30px 0;
        border-top: dashed 2px #000;
        text-align: center;
        font-size: 18px;
        margin-top: 140px;
        margin-bottom: 60px;
    }

    table th:last-child span {
        font-size: 16px;
        font-weight: 500;
    }
    </style>
</head>

<body>
    <table width="100%" border="0" cellspacing="0" cellpadding="0">
        <tr>
            <th height="278" colspan="2" align="center" scope="row"><img src="<?php echo base_url('logo.png'); ?>" /></th>
        </tr>
        <tr>
            <th width="36%" align="left" scope="row"><span id="page3R_mcid2"><span role="presentation" dir="ltr">A/C Holder:</span></span></th>
            <td width="64%" align="left"><span id="page3R_mcid"><span role="presentation" dir="ltr">
                        <?php echo $transactionDetails->customer_name ?></span></span></td>
        </tr>
        <tr>
            <th align="left" scope="row"><span id="page3R_mcid3"><span role="presentation" dir="ltr">A/C Number:</span></span></th>
            <td align="left"><span id="page3R_mcid12"><span role="presentation" dir="ltr">
                        <?php echo $transactionDetails->ac_no ?></span></span></td>
        </tr>
        <tr>
            <th align="left" scope="row"><span id="page3R_mcid4"><span role="presentation" dir="ltr">Aadhaar Number:</span></span></th>
            <td align="left"><span id="page3R_mcid11"><span role="presentation" dir="ltr">
                        <?php echo $transactionDetails->adhar ?></span></span></td>
        </tr>
        <tr>
            <th align="left" scope="row"><span id="page3R_mcid5"><span role="presentation" dir="ltr">IFSC Code:</span></span></th>
            <td align="left"><span id="page3R_mcid10"><span role="presentation" dir="ltr">UCBA0001423</span></span></td>
        </tr>
        <tr>
            <th align="left" scope="row"><span id="page3R_mcid6"><span role="presentation" dir="ltr">Deposit:</span></span></th>
            <td align="left"><span id="page3R_mcid9"><span role="presentation" dir="ltr">
                        <?php echo $transactionDetails->amount ?></span><span role="presentation" dir="ltr">/</span></span>-</td>
        </tr>
        <tr>
            <th align="left" scope="row"><span id="page3R_mcid7"><span role="presentation" dir="ltr">BC Code:</span></span></th>
            <td align="left"><span id="page3R_mcid8"><span role="presentation" dir="ltr">13000005</span></span></td>
        </tr>
        <tr>
            <th align="left" scope="row">&nbsp;</th>
            <td align="right">
                <div class="signature">Stamp &amp; Signature</div>
            </td>
        </tr>
        <tr>
            <th colspan="2" align="left" scope="row"><span>*This document is not valid without authorized Stamp &amp; Signature</span></th>
        </tr>
    </table>
</body>

</html>