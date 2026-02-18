<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to {{ $companyName }}</title>
</head>
<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4; padding: 0px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #212b36; padding: 20px; text-align: center;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 20px;">Welcome to {{ $companyName }}</h1>
                        </td>
                    </tr>
                    
                    <!-- Content -->
                    <tr>
                        <td style="padding: 30px 20px;">
                            <p style="color: #333333; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
                                Hello <strong>{{ $user->surname }} {{ $user->othernames }}</strong>,
                            </p>
                            
                            <p style="color: #333333; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
                                Your registration to join us at <strong>{{ $companyName }}</strong> was successful. You're welcome on board.
                            </p>
                            
                            <p style="color: #333333; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
                                Please login, generate an account and fund your wallet to get started with Recharge Cards Printing, it's simple to do so.
                            </p>
                            
                            <!-- Password Box -->
                            <div style="background-color: #f9fafb; border: 2px dashed #e5e7eb; border-radius: 8px; padding: 10px; margin: 20px 0;">
                                <span style="color: #666666; font-size: 14px; margin: 0 0 10px 0;">Your default password is: 
                                     <span style="color: #212b36; font-size: 18px; font-weight: bold; margin: 0; letter-spacing: 1px;">
                                    {{ $defaultPassword }}
                                </span>
                                </span>
                               
                            </div>
                            
                            <p style="color: #666666; font-size: 14px; line-height: 1.6; margin-bottom: 20px;">
                                <strong>Important:</strong> To change password after login, visit settings page.
                            </p>
                            
                            <!-- Login Button -->
                            <div style="text-align: center; margin: 20px 0;">
                                <a href="{{ $loginUrl }}" style="display: inline-block; background-color: #212b36; color: #ffffff; text-decoration: none; padding: 14px 40px; border-radius: 6px; font-size: 16px; font-weight: bold;">
                                    Click here to login
                                </a>
                            </div>
                            
                            <p style="color: #999999; font-size: 12px; margin-top: 20px;">
                                Sent on {{ now()->format('d.m.Y h:i A') }}
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 20px 30px; text-align: center; border-top: 1px solid #e5e7eb;">
                            <p style="color: #666666; font-size: 14px; margin: 0;">
                                Thanks,<br>
                                <strong>{{ $companyName }}</strong>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>