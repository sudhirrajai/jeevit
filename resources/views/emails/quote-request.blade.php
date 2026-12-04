<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Freight Quote Request - Jeevit International</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f1f5f9; color: #1e293b;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f1f5f9; padding: 30px 15px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" style="max-width: 600px; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.06); border: 1px solid #e2e8f0;">
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #081F3D; padding: 28px 32px; text-align: left; border-bottom: 4px solid #F59E0B;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 22px; font-weight: 700; letter-spacing: -0.5px;">Jeevit International</h1>
                            <p style="margin: 4px 0 0; color: #F59E0B; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; font-weight: 600;">Priority Freight Quote Request</p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 32px;">
                            <p style="margin: 0 0 20px; font-size: 15px; line-height: 1.6; color: #334155;">
                                A new quote inquiry has arrived from the website. Details are listed below for fast review and quotation preparation.
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="8" style="border-collapse: collapse; margin-bottom: 24px; font-size: 14px;">
                                <tr style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                    <td style="width: 35%; font-weight: 600; color: #081F3D; padding: 10px 12px;">Full Name:</td>
                                    <td style="width: 65%; color: #0f172a; padding: 10px 12px;"><strong>{{ $quote->name }}</strong></td>
                                </tr>
                                <tr style="border-bottom: 1px solid #e2e8f0;">
                                    <td style="font-weight: 600; color: #081F3D; padding: 10px 12px;">Company:</td>
                                    <td style="color: #0f172a; padding: 10px 12px;">{{ $quote->company ?: 'Not provided' }}</td>
                                </tr>
                                <tr style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                    <td style="font-weight: 600; color: #081F3D; padding: 10px 12px;">Email Address:</td>
                                    <td style="color: #0284c7; padding: 10px 12px;">
                                        <a href="mailto:{{ $quote->email }}" style="color: #0284c7; text-decoration: none; font-weight: 500;">{{ $quote->email }}</a>
                                    </td>
                                </tr>
                                <tr style="border-bottom: 1px solid #e2e8f0;">
                                    <td style="font-weight: 600; color: #081F3D; padding: 10px 12px;">Phone Number:</td>
                                    <td style="color: #0f172a; padding: 10px 12px;">
                                        <a href="tel:{{ $quote->phone }}" style="color: #0f172a; text-decoration: none; font-weight: 600;">{{ $quote->phone }}</a>
                                    </td>
                                </tr>
                                <tr style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                    <td style="font-weight: 600; color: #081F3D; padding: 10px 12px;">Service Requested:</td>
                                    <td style="color: #081F3D; padding: 10px 12px; font-weight: 600;">{{ $quote->service ?: 'General Freight Logistics' }}</td>
                                </tr>
                                <tr style="border-bottom: 1px solid #e2e8f0;">
                                    <td style="font-weight: 600; color: #081F3D; padding: 10px 12px;">Shipment Origin:</td>
                                    <td style="color: #0f172a; padding: 10px 12px;">{{ $quote->shipment_from ?: 'Not specified' }}</td>
                                </tr>
                                <tr style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0;">
                                    <td style="font-weight: 600; color: #081F3D; padding: 10px 12px;">Shipment Destination:</td>
                                    <td style="color: #0f172a; padding: 10px 12px;">{{ $quote->shipment_to ?: 'Not specified' }}</td>
                                </tr>
                                <tr style="border-bottom: 1px solid #e2e8f0;">
                                    <td style="font-weight: 600; color: #081F3D; padding: 10px 12px;">Request Date:</td>
                                    <td style="color: #64748b; padding: 10px 12px;">{{ $quote->created_at ? $quote->created_at->format('d M Y, h:i A') : now()->format('d M Y, h:i A') }}</td>
                                </tr>
                            </table>

                            @if($quote->message)
                                <div style="background-color: #f8fafc; border-left: 4px solid #F59E0B; padding: 16px; border-radius: 0 8px 8px 0; margin-bottom: 28px;">
                                    <div style="font-size: 13px; font-weight: 700; color: #081F3D; text-transform: uppercase; margin-bottom: 6px;">Cargo Specifications / Note:</div>
                                    <div style="font-size: 14px; line-height: 1.6; color: #334155; white-space: pre-line;">{{ $quote->message }}</div>
                                </div>
                            @endif

                            <table role="presentation" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td align="center" style="border-radius: 6px; background-color: #081F3D;">
                                        <a href="mailto:{{ $quote->email }}?subject={{ rawurlencode('Quotation for ' . ($quote->service ?: 'Freight Logistics') . ' - Jeevit International') }}" target="_blank" style="font-size: 14px; font-weight: 600; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 6px; display: inline-block;">Send Rate Quotation</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 20px 32px; border-top: 1px solid #e2e8f0; text-align: center; font-size: 12px; color: #64748b;">
                            <p style="margin: 0 0 4px;"><strong>Jeevit International</strong> | Ahmedabad, Gujarat, India</p>
                            <p style="margin: 0;">Official Inbound Quote Lead System</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
