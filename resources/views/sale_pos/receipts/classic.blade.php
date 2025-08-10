<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sales Invoice</title>
    <style>
        body {
            font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
            color: #000 !important;
            font-size: 12px;
        }
        .row {
            margin-right: -5px;
            margin-left: -5px;
        }
        .col-xs-1, .col-xs-2, .col-xs-3, .col-xs-4, .col-xs-5, .col-xs-6, .col-xs-7, .col-xs-8, .col-xs-9, .col-xs-10, .col-xs-11, .col-xs-12 {
            padding-right: 5px;
            padding-left: 5px;
        }
        .invoice-title {
            text-align: center;
            font-weight: bold;
            font-size: 20px;
            text-transform: uppercase;
            border: 1px solid #000;
            padding: 5px;
            margin-bottom: 15px;
        }
        .header-details {
            margin-bottom: 10px;
        }
        .header-details .logo {
            max-height: 60px;
            width: auto;
            float: left;
            margin-right: 10px;
        }
        .header-details .company-info {
            overflow: hidden;
        }
        .header-details h3, .header-details p {
            margin: 0;
            line-height: 1.3;
        }
        .header-details h3 {
            font-size: 14px;
            font-weight: bold;
        }
        .header-details p {
             font-size: 11px;
        }
        .qr-code {
            text-align: right;
        }
        .bordered-box {
            border: 1px solid #444;
            padding: 10px;
            margin-top: 15px;
            height: 160px;
        }
        .bordered-box h4 {
            font-weight: bold;
            border-bottom: 1px solid #444;
            padding-bottom: 5px;
            margin-top: 0;
            margin-bottom: 10px;
        }
        .bordered-box p {
            margin: 0 0 5px 0;
        }
        .bordered-box p strong {
            display: inline-block;
            width: 80px;
        }

        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .invoice-table th, .invoice-table td {
            border: 1px solid #444;
            padding: 6px;
            text-align: left;
        }
        .invoice-table thead {
            background-color: #f2f2f2;
        }
        .invoice-table th {
            font-weight: bold;
        }
        .invoice-table .text-right, .totals-combined-table .text-right {
            text-align: right;
        }
        
        /* --- Styles for the new combined totals table --- */
        .totals-section {
            margin-top: 10px;
        }
        .totals-combined-table {
            width: 100%;
            border: 1px solid #444;
            border-collapse: collapse;
        }
        .totals-combined-table td {
            padding: 5px 8px;
            border: 1px solid #444;
        }
        /* --- End of new styles --- */

        .footer-signatures {
            margin-top: 50px;
            padding-top: 20px;
        }
        .signature-line {
            border-top: 1px solid #000;
            padding-top: 5px;
        }
        .footer-note {
            margin-top: 20px;
            border: 1px solid #888;
            padding: 8px;
            font-style: italic;
        }
    </style>
</head>
<body>

<div class="container-fluid">

    <div class="row">
        <div class="col-xs-12">
            <h2 class="invoice-title">{!! $receipt_details->invoice_heading ?? 'Sales Invoice' !!}</h2>
        </div>
    </div>
    <div class="row header-details">
        <div class="col-xs-9">
            @if(!empty($receipt_details->logo))
                <img src="{{$receipt_details->logo}}" class="logo">
            @endif
            <div class="company-info">
                @if(!empty($receipt_details->display_name))
                    <h3>{{$receipt_details->display_name}}</h3>
                @endif
                @if(!empty($receipt_details->header_text))
                    {!! $receipt_details->header_text !!}
                @endif
                @if(!empty($receipt_details->address))
                    <p>{!! $receipt_details->address !!}</p>
                @endif
                @if(!empty($receipt_details->contact))
                    <p><b>Mobile:</b> {!! $receipt_details->contact !!}</p>
                @endif
                @if(!empty($receipt_details->email))
                    <p><b>Email:</b> {{$receipt_details->email}}</p>
                @endif
                @if(!empty($receipt_details->website))
                    <p><b>Website:</b> {{$receipt_details->website}}</p>
                @endif
            </div>
        </div>
        <div class="col-xs-3 qr-code">
            @if($receipt_details->show_qr_code && !empty($receipt_details->qr_code_text))
                <img class="center-block" src="data:image/png;base64,{{DNS2D::getBarcodePNG($receipt_details->qr_code_text, 'QRCODE', 4, 4, [39, 48, 54])}}">
            @endif
        </div>
    </div>

    <div class="row">
        <div class="col-xs-7">
            <div class="bordered-box">
                <h4>Bill To</h4>
                <p><strong>Name</strong>: {{ $receipt_details->customer_name ?? '' }}</p>
                <p><strong>Address</strong>: {!! $receipt_details->customer_address ?? '' !!}</p>
                <p><strong>Postcode</strong>: {{ $receipt_details->customer_postcode ?? '' }}</p>
                <p><strong>Mobile</strong>: {{ $receipt_details->customer_mobile ?? '' }}</p>
                <p><strong>Email</strong>: {{ $receipt_details->customer_email ?? '' }}</p>
            </div>
        </div>
        <div class="col-xs-5">
            <div class="bordered-box">
                <h4>Invoice Details</h4>
                <p><strong style="width:100px;">Invoice No.</strong>: {{$receipt_details->invoice_no}}</p>
                <p><strong style="width:100px;">Date</strong>: {{$receipt_details->invoice_date}}</p>
                <p><strong style="width:100px;">Due Date</strong>: {{$receipt_details->due_date ?? ''}}</p>
                <p><strong style="width:100px;">Reference No.</strong>: {{-- Add variable if available --}}</p>
                <p><strong style="width:100px;">Payment Status</strong>: {{$receipt_details->payment_status ?? 'Unpaid'}}</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xs-12">
            <table class="invoice-table">
                <thead>
                    <tr>
                        <th width="5%">SL#</th>
                        <th width="45%">Product's Name</th>
                        <th class="text-right" width="15%">Unit Cost</th>
                        <th class="text-right" width="10%">Qty</th>
                        <th class="text-right" width="20%">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($receipt_details->lines as $line)
                        <tr>
                            <td>{{$loop->iteration}}</td>
                            <td>
                                {{$line['name']}} {{$line['product_variation']}} {{$line['variation']}}
                                @if(!empty($line['sell_line_note']))
                                    <br><small>{!!$line['sell_line_note']!!}</small>
                                @endif
                                @if(!empty($line['lot_number']))<br><small>{{$line['lot_number_label']}}: {{$line['lot_number']}}</small>@endif
                            </td>
                            <td class="text-right">{{$line['unit_price_before_discount']}}</td>
                            <td class="text-right">{{$line['quantity']}} {{$line['units']}}</td>
                            <td class="text-right">{{$line['line_total']}}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">No items found.</td></tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2" class="text-right">Total</th>
                        <th></th>
                        <th class="text-right">{{$receipt_details->total_quantity}}</th>
                        <th class="text-right">{{$receipt_details->subtotal}}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

<div class="row totals-section">
    <div class="col-xs-12">
        <table class="totals-combined-table">
            <tbody>
                <tr>
                    <td width="20%">Due in this Bill</td>
                    <td width="30%" class="text-right">{{$receipt_details->total_due_in_bill ?? '0.00'}}</td>
                    <td width="20%">Subtotal</td>
                    <td width="30%" class="text-right">{{$receipt_details->subtotal}}</td>
                </tr>
                <tr>
                    <td>Previous Due</td>
                    <td class="text-right">{{$receipt_details->previous_due ?? '0.00'}}</td>
                    <td>Other Charges</td>
                    <td class="text-right">{{$receipt_details->shipping_charges ?? '0.00'}}</td>
                </tr>
                <tr>
                    <td><strong>Total Due</strong></td>
                    <td class="text-right"><strong>{{$receipt_details->total_due ?? '0.00'}}</strong></td>
                    <td>Discount on All</td>
                    <td class="text-right">{{$receipt_details->discount ?? '0.00'}}</td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td><strong>Grand Total</strong></td>
                    <td class="text-right"><strong>{{$receipt_details->total}}</strong></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td>Paid</td>
                    <td class="text-right">{{$receipt_details->total_paid ?? '0.00'}}</td>
                </tr>
            </tbody>
        </table>

        @if(!empty($receipt_details->total_in_words))
            <p style="margin-top: 10px;"><strong>Amount in Words:</strong> {{$receipt_details->total_in_words}}</p>
        @endif
        @if(!empty($receipt_details->additional_notes))
            <p><strong>Note:</strong> {!! nl2br($receipt_details->additional_notes) !!}</p>
        @endif
    </div>
</div>

    <!-- <div class="row totals-section">
        <div class="col-xs-12">
            <table class="totals-combined-table">
                 @php
                    $total_due_in_bill = (float)str_replace(',', '', $receipt_details->total_due ?? 0);
                    $previous_due = (float)str_replace(',', '', $receipt_details->all_due ?? 0) - $total_due_in_bill;
                    if ($previous_due < 0) $previous_due = 0;
                    $total_due = $total_due_in_bill + $previous_due;
                @endphp
                <tbody>
                    <tr>
                        <td width="20%">Due in this Bill</td>
                        <td width="30%" class="text-right">{{@num_format($total_due_in_bill)}}</td>
                        <td width="20%">Subtotal</td>
                        <td width="30%" class="text-right">{{$receipt_details->subtotal}}</td>
                    </tr>
                    <tr>
                        <td>Previous Due</td>
                        <td class="text-right">{{@num_format($previous_due)}}</td>
                        <td>Other Charges</td>
                        <td class="text-right">{{$receipt_details->shipping_charges ?? '0.00'}}</td>
                    </tr>
                    <tr>
                        <td><strong>Total Due</strong></td>
                        <td class="text-right"><strong>{{@num_format($total_due)}}</strong></td>
                        <td>Discount on All</td>
                        <td class="text-right">{{$receipt_details->discount ?? '0.00'}}</td>
                    </tr>
                     <tr>
                        <td></td>
                        <td></td>
                        <td><strong>Grand Total</strong></td>
                        <td class="text-right"><strong>{{$receipt_details->total}}</strong></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td>Paid</td>
                        <td class="text-right">{{$receipt_details->total_paid ?? '0.00'}}</td>
                    </tr>
                </tbody>
            </table>

            @if(!empty($receipt_details->total_in_words))
                <p style="margin-top: 10px;"><strong>Amount in Words:</strong> {{$receipt_details->total_in_words}}</p>
            @endif
             @if(!empty($receipt_details->additional_notes))
                <p><strong>Note:</strong> {!! nl2br($receipt_details->additional_notes) !!}</p>
            @endif
        </div>
    </div> -->


    <div class="row footer-signatures">
        <div class="col-xs-6">
            <p class="signature-line">Customer Signature</p>
        </div>
        <div class="col-xs-6 text-right">
            <p class="signature-line">Authorised Signatory</p>
        </div>
    </div>
    <div class="row">
        <div class="col-xs-12 text-center">
            @if(!empty($receipt_details->footer_text))
                <div class="footer-note">
                    {!! $receipt_details->footer_text !!}
                </div>
            @else
                 <div class="footer-note">
                    Thanks for being with us " {{$receipt_details->display_name}} "
                </div>
            @endif
        </div>
    </div>

</div>

</body>
</html>