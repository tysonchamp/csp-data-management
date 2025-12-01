// Check Login Data
if (localStorage.getItem("customer_data")) {
    var user_data = JSON.parse(localStorage.getItem("customer_data"));
    console.log(user_data);
} else {
    window.location.href = 'login.html';
    user_data = null;
}

// $.ajaxSetup({
//     beforeSend: function(xhr) {
//         xhr.setRequestHeader('x-header-ott', 'com.ichchedana.app');
//     }
// });

var navigationHTML = `<li><a href="home.html">
        <ion-icon name="create-outline"></ion-icon> Create
    </a>
</li>
<li><a href="transaction.html">
        <ion-icon name="swap-horizontal-outline"></ion-icon> Transaction
    </a>
</li>
<li>
    <a href="search.html">
        <ion-icon name="search-outline"></ion-icon> Advanced Search
    </a>
</li>
<li>
    <a target="_blank" href="https://mpassbook.ucoonline.in:8443/uco-myaccount/web-app/service-greenpin">
        <ion-icon name="card-outline"></ion-icon> ATM PIN Generate
    </a>
</li>
<li>
    <a target="_blank" href="https://mpassbook.ucoonline.in:8443/uco-myaccount/web-app/service-debitcard-request">
        <ion-icon name="card-outline"></ion-icon> New ATM Apply
    </a>
</li>
<li>
    <a target="_blank" href="https://apps.ucoonline.in/KYCUPDATE/cust_login.jsp">
        <ion-icon name="finger-print-outline"></ion-icon> KYC Update/RE-KYC
    </a>
</li>
<li>
    <a href="#report" class="toggle" data-toggle="collapse" aria-expanded="false">
        <ion-icon name="bar-chart-outline"></ion-icon> Report
    </a>
    <ul class="collapse list-unstyled" id="report">
        <li>
            <a href="report.html">Daily Reports</a>
        </li>
        <li>
            <a href="monthly-report.html">Current Month Reports</a>
        </li>
        <li>
            <a href="previous-report.html">Previous Month Reports</a>
        </li>
        <li>
            <a href="past-six-report.html">Past Six Reports</a>
        </li>
    </ul>
</li>
<li>
    <a href="#ac" class="toggle" data-toggle="collapse" aria-expanded="false">
        <ion-icon name="finger-print-outline"></ion-icon> A/C Management
    </a>
    <ul class="collapse list-unstyled" id="ac">
        <li>
            <a href="new-acs.html">New A/C Lists</a>
        </li>
        <li>
            <a href="ac-generated.html">A/C Generated</a>
        </li>
        <li>
            <a href="informed-to-customers.html">Informed to Customers</a>
        </li>
        <li>
            <a href="ac-delivered.html">A/C Delivered</a>
        </li>
    </ul>
</li>
<li>
    <a href="#insurance" class="toggle" data-toggle="collapse" aria-expanded="false">
        <ion-icon name="heart-outline"></ion-icon> Insurance
    </a>
    <ul class="collapse list-unstyled" id="insurance">
        <li>
            <a href="apy.html">APY</a>
        </li>
        <li>
            <a href="pmsby.html">PMSBY</a>
        </li>
        <li>
            <a href="pmjby.html">PMJBY</a>
        </li>
    </ul>
</li>
<li>
    <a href="#profile" class="toggle" data-toggle="collapse" aria-expanded="false">
        <ion-icon name="person-outline"></ion-icon> My Account
    </a>
    <ul class="collapse list-unstyled" id="profile">
        <li>
            <a href="profile.html">Edit Profile</a>
        </li>
        <li>
            <a href="password.html">Reset Password</a>
        </li>
        <li>
            <a href="cash.html">Cash Management</a>
        </li>
    </ul>
</li>
<li>
    <a href="logout.html">
        <ion-icon name="power-outline"></ion-icon> Logout
    </a>
</li>`;

$('.components').html(navigationHTML);
