@php
    $logoPath = public_path('assets/images/logo/web_logo1.png');
    $logoSrc = isset($message) && is_file($logoPath)
        ? $message->embed($logoPath)
        : asset('assets/images/logo/web_logo1.png');
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ $portalName }} Password Reset | Anand Kashyap &amp; Associates</title>
    <style>
        @media only screen and (max-width: 620px) {
            .aka-mail-outer {
                padding: 18px 10px !important;
            }
            .aka-mail-body {
                padding: 26px 20px 22px !important;
            }
            .aka-mail-header {
                padding: 24px 20px !important;
            }
            .aka-mail-footer {
                padding: 22px 20px !important;
            }
            .aka-mail-password {
                font-size: 20px !important;
                letter-spacing: 3px !important;
            }
        }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #F3F1EC; font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #252A33; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%;">
    <div style="display: none; max-height: 0; overflow: hidden; mso-hide: all; font-size: 1px; line-height: 1px; color: #F3F1EC;">
        @yield('preheader')
    </div>

    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" bgcolor="#F3F1EC" style="background-color: #F3F1EC; width: 100%; border-collapse: collapse;">
        <tr>
            <td align="center" class="aka-mail-outer" style="padding: 36px 16px;">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="max-width: 600px; width: 100%; background-color: #FFFFFF; border: 1px solid #E2DDD2; border-radius: 6px; overflow: hidden; border-collapse: separate; box-shadow: 0 12px 32px rgba(16, 24, 39, 0.08);">
                    <tr>
                        <td bgcolor="#C5A16C" style="background-color: #C5A16C; height: 4px; font-size: 0; line-height: 0;">&nbsp;</td>
                    </tr>

                    <tr>
                        <td align="center" bgcolor="#101827" class="aka-mail-header" style="background-color: #101827; padding: 28px 32px 24px; border-bottom: 1px solid #2A3447;">
                            <a href="{{ $websiteUrl }}" target="_blank" rel="noopener" style="display: inline-block; text-decoration: none;">
                                <img src="{{ $logoSrc }}"
                                     alt="Anand Kashyap &amp; Associates"
                                     width="196"
                                     height="48"
                                     style="display: block; width: 196px; max-width: 100%; height: auto; border: 0; margin: 0 auto;">
                            </a>
                            <div style="margin-top: 12px; font-size: 10px; line-height: 1.4; letter-spacing: 2.2px; text-transform: uppercase; color: #D8BA8E; font-weight: 600;">
                                Advocates &amp; Legal Consultants &bull; Since 1999
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td class="aka-mail-body" style="padding: 36px 36px 28px; background-color: #FFFFFF;">
                            <div style="margin-bottom: 10px; font-size: 11px; line-height: 1.4; letter-spacing: 2px; text-transform: uppercase; color: #A6824E; font-weight: 700;">
                                @yield('eyebrow')
                            </div>

                            <h1 style="margin: 0 0 14px; font-family: Georgia, 'Times New Roman', serif; font-size: 25px; line-height: 1.25; color: #101827; font-weight: 700;">
                                @yield('heading')
                            </h1>

                            <p style="margin: 0 0 14px; font-size: 15px; line-height: 1.65; color: #252A33;">
                                @yield('greeting')
                            </p>

                            <p style="margin: 0 0 24px; font-size: 14px; line-height: 1.65; color: #4B5563;">
                                @yield('intro')
                            </p>

                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="background-color: #FAFAF8; border: 1px solid #E5DFD2; border-left: 4px solid #C5A16C; border-radius: 4px; margin-bottom: 26px;">
                                <tr>
                                    <td style="padding: 20px 22px;">
                                        <div style="font-size: 12px; line-height: 1.5; color: #6B7280; margin-bottom: 12px; padding-bottom: 12px; border-bottom: 1px solid #EAE4D7;">
                                            <span style="text-transform: uppercase; letter-spacing: 1px; font-weight: 600; color: #777E87;">@yield('identifier_label'):</span>
                                            <strong style="color: #101827; margin-left: 4px;">{{ $loginIdentifier }}</strong>
                                        </div>

                                        <div style="font-size: 11px; line-height: 1.4; letter-spacing: 1.6px; text-transform: uppercase; color: #A6824E; font-weight: 700; margin-bottom: 10px;">
                                            Your New Password
                                        </div>

                                        <div class="aka-mail-password" style="display: inline-block; background-color: #FFFFFF; border: 1px solid #D8BA8E; border-radius: 4px; padding: 12px 20px; font-family: 'Courier New', Consolas, monospace; font-size: 23px; line-height: 1.2; letter-spacing: 4px; font-weight: 700; color: #101827;">
                                            {{ $newPassword }}
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="margin-bottom: 24px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $loginUrl }}" target="_blank" rel="noopener" style="display: inline-block; background-color: #101827; border: 1px solid #101827; color: #FFFFFF; text-decoration: none; font-size: 14px; font-weight: 600; letter-spacing: 0.4px; padding: 13px 30px; border-radius: 4px;">
                                            @yield('cta_label')
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <div style="background-color: #F3F1EC; border-radius: 4px; padding: 14px 16px; font-size: 13px; line-height: 1.6; color: #4B5563;">
                                @yield('security_note')
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" bgcolor="#0B111C" class="aka-mail-footer" style="background-color: #0B111C; padding: 24px 32px; border-top: 2px solid #C5A16C;">
                            <div style="font-size: 12px; line-height: 1.5; color: #9CA3AF; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 1.4px;">
                                Official Website
                            </div>
                            <div style="margin-bottom: 16px;">
                                <a href="{{ $websiteUrl }}" target="_blank" rel="noopener" style="color: #D8BA8E; font-size: 14px; font-weight: 600; text-decoration: underline; word-break: break-all;">
                                    {{ $websiteUrl }}
                                </a>
                            </div>
                            <div style="border-top: 1px solid #1F2937; padding-top: 14px; font-size: 12px; line-height: 1.6; color: #9CA3AF;">
                                Chamber No. FF-21 &amp; 22, Mahatma Gandhi Building, Collectorate Meerut, Uttar Pradesh 250001
                                <br>
                                &copy; {{ date('Y') }} Anand Kashyap &amp; Associates. All Rights Reserved.
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
