<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice</title>
</head>
<body style="padding: 0;margin: 0;min-height: 100vh;background-color: #F1F1F1;display: flex;justify-content: center;align-items: center;font-family: Arial, Helvetica, sans-serif;">
    <div class="invoice-main" style="background-color: #fff;width: 800px;margin: 10% 0;box-shadow: 0px 0px 5px 2px #fff;">
        <div class="container" style="padding: 20px;">
            <div class="brand" style="display: flex;align-items: center;gap: 10px;">
                <img src="{{ $logo }}" alt="logo" style="width: 50px;height: 50px;">
                <div class="brand-name" style="display: flex;flex-direction: column;justify-content: center;color: #373B46;">
                    <p style="margin: 0;font-weight: bold;font-size: 35px;">{{ $order?->office?->name }}</p>
                    <p style="margin: 0;letter-spacing: 3px;font-size: 10px;">TAGLINE SPACE HERE</p>
                </div>
            </div>
        </div>
        <div class="section-2" style="display: flex;align-items: center;justify-content: space-between;">
            <div style="background-color: #FFC809;height: 35px;width: 60%;"></div>
            <p style="margin: 0 10px;font-size: 40px;color: #373B46;font-weight: bold;">{{ t('INVOICE') }}</p>
            <div style="background-color: #FFC809;height: 35px;width: 15%;"></div>
        </div>
        <div class="person" style="display: flex;align-items: center;padding: 0 20px;">
            <div class="person-details" style="width: 62%;">
                <p style="color: #373B46;font-weight: bold;margin: 5px 0;font-size: 16px;">{{ t('Invoice to:') }}</p>
                <p style="color: #373B46;font-weight: bold;margin: 0;font-size: 12px;">{{ $order?->customer?->name }}</p>
                <p style="margin: 5px 0;color: #677580;font-size: 10px;font-weight: bold;">{{ $address?->address ?? '---'}}<br></p>
            </div>
            <div class="person-2" style="margin: 0 10px;width: 24%;">
                <div class="invoice-number" style="display: flex;justify-content: space-between;">
                    <p style="color: #373B46;font-weight: bold;margin: 5px 0;">{{ t('Invoice#') }}</p>
                    <p style="color: #627780;margin: 5px 0;">{{ $order?->invoice_number }}</p>
                </div>
                <div class="date" style="display: flex;justify-content: space-between;">
                    <p style="color: #373B46;font-weight: bold;margin: 5px 0;">{{ t('Date:') }}</p>
                    <p style="color: #627780;margin: 5px 0;">{{ $order?->invoice?->created_at?->format('d-m-Y') }}</p>
                </div>
            </div>
        </div>
        <div class="container" style="padding: 0 20px;">
            <table style="width: 100%;margin-top: 30px;border-collapse: collapse;">
                <tbody style="border: 1px solid #97A0B7;">
                    <tr style="text-align: center;">
                        <th style="background-color: #373B46;color: #fff;padding: 10px;">{{ t('SL.') }}</th>
                        <th style="background-color: #373B46;color: #fff;padding: 10px;">{{ t('Item Description') }}</th>
                        <th style="background-color: #373B46;color: #fff;padding: 10px;">{{ t('Price') }}</th>
                        <th style="background-color: #373B46;color: #fff;padding: 10px;">{{ t('Qty.') }}</th>
                        <th style="background-color: #373B46;color: #fff;padding: 10px;">Total</th>
                    </tr>
                    <tr style="text-align: center;">
                        <td style="padding: 10px;color: #373B46;font-weight: bold;font-size: 14px;">1</td>
                        <td style="padding: 10px;color: #373B46;font-weight: bold;font-size: 14px;">Taxi Order</td>
                        <td style="padding: 10px;color: #373B46;font-weight: bold;font-size: 14px;">{{ $order->cost + $order->waiting_cost }}</td>
                        <td style="padding: 10px;color: #373B46;font-weight: bold;font-size: 14px;">1</td>
                        <td style="padding: 10px;color: #373B46;font-weight: bold;font-size: 14px;">{{ $order->cost + $order->waiting_cost }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="thank" style="padding: 0 20px;display: flex;justify-content: space-between;align-items: center;color: #373B46;font-weight: bold;margin-top: 15px;">
            <p>Thank you for your business</p>
            <div class="sub" style=" width: 25%;">
                <div style="display: flex;align-items: center;justify-content: space-between;">
                    <p style="margin: 5px 0;">{{ t('Sub Total:') }}</p>
                    <p style="margin: 5px 0;">{{ $order->cost + $order->waiting_cost }}</p>
                </div>
                <div style="display: flex;align-items: center;justify-content: space-between;">
                    <p style="margin: 5px 0;">{{ t('Tax:') }}</p>
                    <p style="margin: 5px 0;">{{ $order?->invoice?->tax }}</p>
                </div>
            </div>
        </div>
        <div class="terms-main" style="padding-left:20px;display: flex;justify-content: space-between;align-items: center;color: #373B46;font-weight: bold;">
            <div class="terms-conditions" style="width: 50%;">
                <p style="margin-bottom: 5px;">Terms & Conditions</p>
                <p style="font-size: 14px;font-weight: 300;margin: 0;">Lorem ipsum dolor sit amet consectetur, adipisicing elit. Temporibus hic debitis dolore nam alias enim quia expedita harum ea in repellat minima cupiditate consequuntur<br>similique qui, quis dolores praesentium soluta!</p>
            </div>
            <div class="total" style="width: 27%;display: flex;justify-content: space-between;background-color: #FFC809;">
                <p style="margin-right: 5px;margin-left: 5px;">Total:</p>
                <p style="margin-right: 5px;margin-left: 5px;">{{ $order->cost + $order->waiting_cost }}</p>
            </div>
        </div>
        <div class="container" style="padding: 20px;">
            <div class="payment" style="color: #373B46;">
                <p class="py" style="margin: 0;font-weight: bold;margin: 10px 0;">Payment Info:</p>
                <div style="display: flex;align-items: center;gap: 15px;margin: 5px 0;">
                    <p style="margin: 0;">Account #:</p>
                    <p style="margin: 0;">1234 5678 9012</p>
                </div>
                <div style="display: flex;align-items: center;gap: 15px;margin: 5px 0;">
                    <p style="margin: 0;">A/C Name:</p>
                    <p style="margin: 0;">1234 5678 9012</p>
                </div>
                <div style="display: flex;align-items: center;gap: 15px;margin: 5px 0;">
                    <p style="margin: 0;">Bank Details:</p>
                    <p style="margin: 0;">Add your bank details</p>
                </div>
            </div>
        </div>
        <div class="auth" style="display: flex;">
            <div style="background-color: #FFC809;height: 5px;width: 45%;"></div>
            <p style="width: 20%;text-align: center;border-top: 1px solid #373B46;margin: 0;margin-right: 10px;margin-left: 10px;padding-top: 5px;color: #373B46;font-weight: bold;margin-top: 2px;">Authorised Sign</p>
            <div style="background-color: #FFC809;height: 5px;width: 35%;"></div>
        </div>
        <div class="last" style="padding: 0 20px;display: flex;align-items: center;gap: 10px;color: #373B46;font-weight: bold;">
            <p>Phone #</p>
            <p>|</p>
            <p>Address</p>
            <p>|</p>
            <p>Website</p>
        </div>
</body>
</html>