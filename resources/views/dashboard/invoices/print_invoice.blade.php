<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
    <style>
       body{
    padding: 0;
    margin: 0;
    min-height: 100vh;
    background-color: #F1F1F1;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: Arial, Helvetica, sans-serif;
}
:root{
    --main-color:#373B46
}
.color-main{
    color:var(--main-color)
}
.invoice-main{
    background-color: #fff;
    width: 800px;
    margin: 10% 0;
    box-shadow: 0px 0px 5px 2px #fff;
}
.invoice-main .container{
    padding: 20px;
}
.invoice-main .brand{
    display: flex;
    align-items: center;
    gap: 10px;
}
.invoice-main .brand img{
    width: 50px;
    height: 50px;
}
.invoice-main .brand .brand-name{
    display: flex;
    flex-direction: column;
    justify-content: center;
    color: var(--main-color);
}
.invoice-main .brand .brand-name p{
    margin: 0;
}
.invoice-main .brand .brand-name p:first-of-type{
    font-weight: bold;
    font-size: 35px;
}
.invoice-main .brand .brand-name p:last-of-type{
    letter-spacing: 3px;
    font-size: 10px;
}
.invoice-main .section-2{
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.invoice-main .section-2 div{
    background-color: #FFC809;
    height: 35px;
}
.invoice-main .section-2 div:first-of-type{
    width: 60%;
}
.invoice-main .section-2 div:last-of-type{
    width: 15%;
}
.invoice-main .section-2 p{
    margin: 0 10px;
    font-size: 40px;
    color: var(--main-color);
    font-weight: bold;
}
.invoice-main .person{
    display: flex;
    align-items: center;
    padding: 0 20px;
}
.invoice-main .person .person-details{
    width: 62%;
}
.invoice-main .person .person-details p:first-of-type{
    color: var(--main-color);
    font-weight: bold;
    margin: 5px 0;
    font-size: 16px;
}
.invoice-main .person .person-details p:nth-child(2){
    color: var(--main-color);
    font-weight: bold;
    margin: 0;
    font-size: 12px;
}
.invoice-main .person .person-details p:last-of-type{
    margin: 5px 0;
    color: #677580;
    font-size: 10px;
    font-weight: bold;
}
.invoice-main .person .person-2{
    margin: 0 10px;
    width: 24%;
}
.invoice-main .person .person-2 div{
    display: flex;
    justify-content: space-between;
}
.invoice-main .person .person-2 div p:first-of-type{
    color: var(--main-color);
    font-weight: bold;
    margin: 5px 0;
}
.invoice-main .person .person-2 div p:last-of-type{
    color: #627780;
    margin: 5px 0;
}
.invoice-main table{
    width: 100%;
    margin-top: 30px;
    border-collapse: collapse;
}
.invoice-main table tbody{
    border: 1px solid #97A0B7;
}
.invoice-main table th{
    background-color: var(--main-color);
    color: #fff;
    padding: 10px;
}
.invoice-main table tr{
    text-align: center;
}
.invoice-main table td{
    padding: 10px;
    color: var(--main-color);
    font-weight: bold;
    font-size: 14px;
}
.invoice-main table tr:nth-child(odd){
    background-color: #F2F2F2;
}
.invoice-main .thank{
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: var(--main-color);
    font-weight: bold;
    margin-top: 15px;
}
.invoice-main .thank .sub{
    width: 25%;
}
.invoice-main .thank .sub div{
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.invoice-main .thank .sub div p{
    margin: 5px 0;
}
.invoice-main .terms-main{
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: var(--main-color);
    font-weight: bold;
}
.invoice-main .terms-main .terms-conditions{
    width: 50%;
}
.invoice-main .terms-main .terms-conditions p:first-of-type{
    margin-bottom: 5px;
}
.invoice-main .terms-main .terms-conditions p:last-of-type{
    font-size: 14px;
    font-weight: 300;
    margin: 0;
}
.invoice-main .terms-main .total{
    width: 27%;
    display: flex;
    justify-content: space-between;
    background-color: #FFC809;
}
.invoice-main .terms-main .total p{
    margin-right: 5px;
    margin-left: 5px;
}
.invoice-main .payment {
    color: var(--main-color);
}
.invoice-main .payment p{
    margin: 0;
}
.invoice-main .payment .py{
    font-weight: bold;
    margin: 10px 0;
}
.invoice-main .payment div{
    display: flex;
    align-items: center;
    gap: 15px;
}
.invoice-main .payment div{
    margin: 5px 0;
}
.invoice-main .auth {
    display: flex;
}
.invoice-main .auth div{
    background-color: #FFC809;
    height: 5px;
}
.invoice-main .auth div:first-of-type{
    width: 45%;
}
.invoice-main .auth div:last-of-type{
    width: 35%;
}
.invoice-main .auth p{
    width: 20%;
    text-align: center;
    border-top: 1px solid var(--main-color);
    margin: 0;
    margin-right: 10px;
    margin-left: 10px;
    padding-top: 5px;
    color: var(--main-color);
    font-weight: bold;
    margin-top: 2px;
}
.invoice-main .last{
    padding: 0 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--main-color);
    font-weight: bold;
}
    </style>
</head>
<body style="padding: 0; margin: 0; min-height: 100vh; background-color: #F1F1F1; display: flex; justify-content: center; align-items: center; font-family: Arial, Helvetica, sans-serif;">
    <div class="invoice-main" style="background-color: #fff; width: 800px; margin: 10% 0; box-shadow: 0px 0px 5px 2px #fff;">
        <div class="container" style="padding: 20px;">
            <div class="brand" style="display: flex; align-items: center; gap: 10px;">
                <img src="{{ asset('assets/media/logos/invoice_logo.png') }}" alt="logo" style="width: 50px; height: 50px;">
                <div class="brand-name" style="display: flex; flex-direction: column; justify-content: center; color: var(--main-color);">
                    <p style="margin: 0; font-weight: bold; font-size: 35px;">Brand Name</p>
                    <p style="margin: 0; letter-spacing: 3px; font-size: 10px;">TAGLINE SPACE HERE</p>
                </div>
            </div>
        </div>
        <div class="section-2" style="display: flex; align-items: center; justify-content: space-between;">
            <div style="background-color: #FFC809; height: 35px; width: 60%;"></div>
            <p style="margin: 0 10px; font-size: 40px; color: var(--main-color); font-weight: bold;">INVOICE</p>
            <div style="background-color: #FFC809; height: 35px; width: 15%;"></div>
        </div>
        <div class="person" style="display: flex; align-items: center; padding: 0 20px;">
            <div class="person-details" style="width: 62%;">
                <p style="margin: 0; font-weight: bold; margin: 5px 0; font-size: 16px;">Invoice to:</p>
                <p style="margin: 0;">Dwyane Clark</p>
                <p style="margin: 0;">24 Dummy Street Area,<br>Location,Lorem Ispum,<br>570xx59x</p>
            </div>
            <div class="person-2" style="margin: 0 10px; width: 24%;">
                <div class="invoice-number">
                    <p style="margin: 0; font-weight: bold; margin: 5px 0;">Invoice#</p>
                    <p style="margin: 0;">52148</p>
                </div>
                <div class="date">
                    <p style="margin: 0; font-weight: bold; margin: 5px 0;">Date</p>
                    <p style="margin: 0;">01 / 02 / 2020</p>
                </div>
            </div>
        </div>
        <div class="container" style="padding: 0 20px;">
            <table style="width: 100%; margin-top: 30px; border-collapse: collapse;">
                <tr>
                    <th style="background-color: var(--main-color); color: #fff; padding: 10px;">SL.</th>
                    <th style="background-color: var(--main-color); color: #fff; padding: 10px;">Item Description</th>
                    <th style="background-color: var(--main-color); color: #fff; padding: 10px;">Price</th>
                    <th style="background-color: var(--main-color); color: #fff; padding: 10px;">Qty.</th>
                    <th style="background-color: var(--main-color); color: #fff; padding: 10px;">Total</th>
                </tr>
                <tr>
                    <td style="padding: 10px; color: var(--main-color); font-weight: bold; font-size: 14px;">1</td>
                    <td style="padding: 10px; color: var(--main-color); font-weight: bold; font-size: 14px;">Lorem Ispum Dolor</td>
                    <td style="padding: 10px; color: var(--main-color); font-weight: bold; font-size: 14px;">$50.00</td>
                    <td style="padding: 10px; color: var(--main-color); font-weight: bold; font-size: 14px;">1</td>
                    <td style="padding: 10px; color: var(--main-color); font-weight: bold; font-size: 14px;">$50.00</td>
                </tr>
                <tr>
                    <td style="padding: 10px; color: var(--main-color); font-weight: bold; font-size: 14px;">2</td>
                    <td style="padding: 10px; color: var(--main-color); font-weight: bold; font-size: 14px;">Lorem Ispum Dolor</td>
                    <td style="padding: 10px; color: var(--main-color); font-weight: bold; font-size: 14px;">$50.00</td>
                    <td style="padding: 10px; color: var(--main-color); font-weight: bold; font-size: 14px;">1</td>
                    <td style="padding: 10px; color: var(--main-color); font-weight: bold; font-size: 14px;">$50.00</td>
                </tr>
                <tr>
                    <td style="padding: 10px; color: var(--main-color); font-weight: bold; font-size: 14px;">3</td>
                    <td style="padding: 10px; color: var(--main-color); font-weight: bold; font-size: 14px;">Lorem Ispum Dolor</td>
                    <td style="padding: 10px; color: var(--main-color); font-weight: bold; font-size: 14px;">$50.00</td>
                    <td style="padding: 10px; color: var(--main-color); font-weight: bold; font-size: 14px;">1</td>
                    <td style="padding: 10px; color: var(--main-color); font-weight: bold; font-size: 14px;">$50.00</td>
                </tr>
                <tr>
                    <td style="padding: 10px; color: var(--main-color); font-weight: bold; font-size: 14px;">4</td>
                    <td style="padding: 10px; color: var(--main-color); font-weight: bold; font-size: 14px;">Lorem Ispum Dolor</td>
                    <td style="padding: 10px; color: var(--main-color); font-weight: bold; font-size: 14px;">$50.00</td>
                    <td style="padding: 10px; color: var(--main-color); font-weight: bold; font-size: 14px;">1</td>
                    <td style="padding: 10px; color: var(--main-color); font-weight: bold; font-size: 14px;">$50.00</td>
                </tr>
            </table>
        </div>
        <div class="thank" style="padding: 0 20px;">
            <p style="margin: 0; color: var(--main-color); font-weight: bold;">Thank you for your business</p>
            <div class="sub" style="width: 25%;">
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <p style="margin: 5px 0;">Sub Total:</p>
                    <p style="margin: 5px 0;">$220.00</p>
                </div>
                <div style="display: flex; align-items: center; justify-content: space-between;">
                    <p style="margin: 5px 0;">Tax:</p>
                    <p style="margin: 5px 0;">0.00%</p>
                </div>
            </div>
        </div>
        <div class="terms-main" style="padding-left: 20px;">
            <div class="terms-conditions" style="width: 50%;">
                <p style="margin-bottom: 5px;">Terms & Conditions</p>
                <p style="font-size: 14px; font-weight: 300; margin: 0;">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Temporibus hic debitis dolore nam alias enim quia expedita harum ea in repellat minima cupiditate consequuntur<br>similique qui, quis dolores praesentium soluta!</p>
            </div>
            <div class="total" style="width: 27%; display: flex; justify-content: space-between; background-color: #FFC809;">
                <p style="margin-right: 5px; margin-left: 5px;">Total:</p>
                <p style="margin-right: 5px; margin-left: 5px;">$220.00</p>
            </div>
        </div>
        <div class="container">
            <div class="payment" style="color: var(--main-color);">
                <p class="py" style="font-weight: bold; margin: 10px 0;">Payment Info:</p>
                <div style="display: flex; align-items: center; gap: 15px; margin: 5px 0;">
                    <p style="margin: 0;">Account #:</p>
                    <p style="margin: 0;">1234 5678 9012</p>
                </div>
                <div style="display: flex; align-items: center; gap: 15px; margin: 5px 0;">
                    <p style="margin: 0;">A/C Name:</p>
                    <p style="margin: 0;">1234 5678 9012</p>
                </div>
                <div style="display: flex; align-items: center; gap: 15px; margin: 5px 0;">
                    <p style="margin: 0;">Bank Details:</p>
                    <p style="margin: 0;">Add your bank details</p>
                </div>
            </div>
        </div>
        <div class="auth" style="display: flex;">
            <div style="background-color: #FFC809; height: 5px; width: 45%;"></div>
            <p style="width: 20%; text-align: center; border-top: 1px solid var(--main-color); margin: 0; margin-right: 10px; margin-left: 10px; padding-top: 5px; color: var(--main-color); font-weight: bold; margin-top: 2px;">Authorised Sign</p>
            <div style="background-color: #FFC809; height: 5px; width: 35%;"></div>
        </div>
        <div class="last" style="padding: 0 20px; display: flex; align-items: center; gap: 10px; color: var(--main-color); font-weight: bold;">
            <p style="margin: 0;">Phone #</p>
            <p style="margin: 0;">|</p>
            <p style="margin: 0;">Address</p>
            <p style="margin: 0;">|</p>
            <p style="margin: 0;">Website</p>
        </div>
    </div>
</body>
</html>
