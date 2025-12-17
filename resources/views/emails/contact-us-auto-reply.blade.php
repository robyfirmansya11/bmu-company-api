<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>We have received your message</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin:0; padding:0; background-color:#f4f6f8; font-family: Arial, Helvetica, sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f8; padding:30px 0;">
    <tr>
        <td align="center">

            <!-- Container -->
            <table width="600" cellpadding="0" cellspacing="0" style="background-color:#ffffff; border-radius:6px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.08);">

                <!-- Header -->
                <tr>
                    <td style="background-color:#0f172a; padding:24px; text-align:center;">
<img
    src="{{ asset('BMU.PNG') }}"
    alt="Bumi Morowali Utama"
    width="180"
    style="display:block; margin:0 auto 10px; max-width:100%; height:auto;"
/>

                        <h1 style="color:#ffffff; margin:0; font-size:18px; letter-spacing:0.5px;">
                            Bumi Morowali Utama
                        </h1>
                    </td>
                </tr>

                <!-- Body -->
                <tr>
                    <td style="padding:32px; color:#334155; font-size:14px; line-height:1.6;">

                        <p style="margin-top:0;">Dear <strong>{{ $contact->name }}</strong>,</p>

                        <p>
                            Thank you for contacting <strong>Bumi Morowali Utama</strong>.
                            We have successfully received your message and our team will review it shortly.
                        </p>

                        <!-- Message Box -->
                        <table width="100%" cellpadding="0" cellspacing="0" style="margin:20px 0; background-color:#f8fafc; border-left:4px solid #0f172a;">
                            <tr>
                                <td style="padding:16px;">
                                    <p style="margin:0; font-size:13px; color:#475569;">
                                        <strong>Your message:</strong>
                                    </p>
                                    <p style="margin:8px 0 0; font-size:13px; color:#475569; white-space:pre-line;">
                                        {{ $contact->message }}
                                    </p>
                                </td>
                            </tr>
                        </table>

                        <p>
                            If you have additional information, feel free to reply to this email.
                        </p>

                        <p style="margin-bottom:0;">
                            Best regards,<br>
                            <strong>Bumi Morowali Utama Team</strong>
                        </p>

                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="background-color:#f1f5f9; padding:16px; text-align:center; font-size:12px; color:#64748b;">
                        © {{ date('Y') }} Bumi Morowali Utama. All rights reserved.
                    </td>
                </tr>

            </table>
            <!-- End Container -->

        </td>
    </tr>
</table>

</body>
</html>
