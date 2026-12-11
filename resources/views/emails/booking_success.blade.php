<!DOCTYPE html>
<html lang="id" xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="color-scheme" content="light only">
    <meta name="supported-color-schemes" content="light">
    <title>{{ (($isReschedule ?? false) || $booking->status === 'rescheduled') ? 'Reschedule Dikonfirmasi' : 'Konfirmasi Reservasi' }} - Landeuh Village Riverside</title>
    <!--[if mso]>
    <noscript>
        <xml>
            <o:OfficeDocumentSettings>
                <o:AllowPNG/>
                <o:PixelsPerInch>96</o:PixelsPerInch>
            </o:OfficeDocumentSettings>
        </xml>
    </noscript>
    <![endif]-->
    <style>
        :root {
            --bg-canvas: #f3f2ee;
            --bg-card: #ffffff;
            --bg-footer: #f6e7ca;
            --text-primary: #18181b;
            --text-body: #27272a;
            --text-muted: #52525b;
            --border-ink: #333333;
            --border-hairline: #bdbcb7;
            --border-card: #e5e4de;
            --brand-green: #2d4c38;
            --sp-1: 4px;
            --sp-2: 8px;
            --sp-3: 12px;
            --sp-4: 16px;
            --sp-6: 24px;
            --sp-8: 32px;
            --sp-12: 48px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            background-color: #ffffff;
            color: #18181b;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            overflow-x: hidden;
        }

        table, td {
            border-collapse: collapse;
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            max-width: 100%;
            height: auto;
            border: 0;
            line-height: 100%;
            outline: none;
            text-decoration: none;
            -ms-interpolation-mode: bicubic;
        }

        a {
            color: inherit;
        }

        .email-outer {
            width: 100%;
            background-color: #ffffff;
        }

        .email-outer-cell {
            padding: 0;
        }

        .email-card {
            width: 100%;
            max-width: 680px;
            margin: 0 auto;
            background-color: #ffffff;
        }

        /* Mobile-first (< 400px: 360px, 375px, 390px) */
        .section-pad {
            padding-left: 16px;
            padding-right: 16px;
        }

        .hero-cell {
            padding: 40px 16px 12px 16px;
            background-color: #ffffff;
            background-position: center top;
            background-repeat: no-repeat;
            background-size: 100% auto;
        }

        .hero-logo-col {
            width: 96px;
            vertical-align: bottom;
            padding-right: 12px;
        }

        .hero-logo {
            width: 84px;
            height: auto;
            display: block;
        }

        .hero-title-col {
            vertical-align: bottom;
            padding-left: 10px;
            padding-bottom: 12px;
            min-width: 0;
        }

        .hero-title {
            margin: 0;
            font-size: 18px;
            line-height: 1.25;
            font-weight: 700;
            color: #18181b;
            letter-spacing: -0.02em;
        }

        .body-text {
            font-size: 16px;
            line-height: 1.5;
            color: #27272a;
        }

        .booking-code {
            font-size: 16px;
            line-height: 1.4;
            font-weight: 700;
            color: #18181b;
        }

        .schedule-cell-left {
            width: 50%;
            padding: 16px 8px 16px 0;
            vertical-align: top;
            min-width: 0;
        }

        .schedule-cell-right {
            width: 50%;
            padding: 16px 0 16px 8px;
            vertical-align: top;
            min-width: 0;
        }

        .schedule-label {
            margin: 0 0 4px 0;
            font-size: 13px;
            line-height: 1.4;
            color: #52525b;
            font-weight: 400;
        }

        .schedule-date {
            margin: 0 0 4px 0;
            font-size: 16px;
            line-height: 1.3;
            font-weight: 700;
            color: #18181b;
            letter-spacing: -0.02em;
        }

        .schedule-time {
            margin: 0;
            font-size: 12px;
            line-height: 1.4;
            color: #52525b;
        }

        .section-heading {
            margin: 0 0 16px 0;
            font-size: 17px;
            line-height: 1.3;
            font-weight: 400;
            color: #18181b;
        }

        .summary-label {
            width: 50%;
            padding: 4px 8px 4px 0;
            vertical-align: top;
            font-size: 16px;
            line-height: 1.5;
            color: #27272a;
        }

        .summary-colon {
            width: 14px;
            padding: 4px 0;
            vertical-align: top;
            font-size: 16px;
            line-height: 1.5;
            color: #27272a;
        }

        .summary-value {
            padding: 4px 0;
            vertical-align: top;
            font-size: 16px;
            line-height: 1.5;
            color: #18181b;
            word-break: break-word;
            overflow-wrap: anywhere;
            min-width: 0;
        }

        .info-box {
            border: 1px solid #333333;
            background-color: #ffffff;
            padding: 16px;
        }

        .info-box-title {
            margin: 0 0 12px 0;
            font-size: 16px;
            line-height: 1.3;
            font-weight: 700;
            color: #18181b;
        }

        .info-num {
            width: 22px;
            vertical-align: top;
            padding: 0 0 8px 0;
            font-size: 16px;
            line-height: 1.5;
            color: #27272a;
        }

        .info-copy {
            vertical-align: top;
            padding: 0 0 8px 0;
            font-size: 16px;
            line-height: 1.5;
            color: #27272a;
            min-width: 0;
        }

        .btn-outline {
            display: block;
            border: 0;
            background-color: #ffffff;
            color: #18181b !important;
            text-decoration: none;
            font-size: 16px;
            line-height: 20px;
            font-weight: 400;
            padding: 12px 26px;
            text-align: center;
        }

        .btn-wa {
            display: block;
            border: 0;
            background-color: #ffffff;
            color: #18181b !important;
            text-decoration: none;
            font-size: 16px;
            line-height: 20px;
            font-weight: 400;
            padding: 12px 18px;
            white-space: nowrap;
        }

        .wa-phone {
            display: inline-block;
            padding: 12px 4px;
            font-size: 16px;
            line-height: 20px;
            font-weight: 700;
            color: #18181b !important;
            text-decoration: none;
            white-space: nowrap;
        }

        .footer-cell {
            padding: 24px 16px 32px 16px;
            background-color: #f6e7ca;
            background-position: center bottom;
            background-repeat: no-repeat;
            background-size: 100% 100%;
        }

        .footer-divider {
            width: 60%;
            max-width: 340px;
            height: 1px;
            border-top: 1px solid #bdbcb7;
            margin: 0 auto 20px auto;
        }

        .footer-logo {
            width: 36px;
            height: auto;
            display: block;
        }

        .footer-notice {
            margin: 0;
            font-size: 12px;
            line-height: 1.45;
            letter-spacing: -0.015em;
            color: #18181b;
        }

        /* Large phones (400px - 767px, matching 430px mockup) */
        @media only screen and (min-width: 400px) {
            .section-pad {
                padding-left: 20px !important;
                padding-right: 20px !important;
            }

            .hero-cell {
                padding: 48px 20px 14px 20px !important;
            }

            .hero-logo-col {
                width: 112px !important;
                padding-right: 14px !important;
            }

            .hero-logo {
                width: 96px !important;
            }

            .hero-title-col {
                padding-left: 14px !important;
                padding-bottom: 16px !important;
            }

            .hero-title {
                font-size: 18px !important;
            }

            .summary-label {
                width: 46% !important;
            }

            .info-box {
                padding: 20px !important;
            }

            .footer-cell {
                padding: 24px 20px 36px 20px !important;
            }

            .footer-logo {
                width: 38px !important;
            }
        }

        @media only screen and (min-width: 420px) {
            .hero-title {
                font-size: 19px !important;
            }
        }

        /* Tablet (768px - 1023px): 8 Design Principles & Tablet Rules */
        @media only screen and (min-width: 768px) {
            html, body, .email-outer {
                background-color: #f3f2ee !important;
            }

            .email-outer-cell {
                padding: 32px 24px !important;
            }

            .email-card {
                max-width: 720px !important;
                border: 1px solid #e5e4de !important;
                box-shadow: 0 2px 16px rgba(24, 24, 27, 0.05) !important;
            }

            .section-pad {
                padding-left: 32px !important;
                padding-right: 32px !important;
            }

            .hero-cell {
                padding: 84px 32px 20px 32px !important;
            }

            .hero-logo-col {
                width: 152px !important;
                padding-right: 16px !important;
            }

            .hero-logo {
                width: 116px !important;
            }

            .hero-title-col {
                padding-left: 20px !important;
                padding-bottom: 20px !important;
            }

            .hero-title {
                font-size: 24px !important;
                line-height: 1.25 !important;
            }

            .schedule-label,
            .schedule-time {
                font-size: 14px !important;
            }

            .schedule-date {
                font-size: 18px !important;
            }

            .section-heading {
                font-size: 18px !important;
            }

            .summary-label {
                width: 220px !important;
            }

            .info-box {
                padding: 24px !important;
            }

            .footer-cell {
                padding: 32px 32px 48px 32px !important;
            }

            .footer-logo {
                width: 48px !important;
            }

            .footer-notice {
                font-size: 14px !important;
                letter-spacing: 0 !important;
            }
        }

        /* Desktop (>= 1024px): Unified with mobile/tablet card style */
        @media only screen and (min-width: 1024px) {
            .email-outer-cell {
                padding: 40px 24px !important;
            }

            .email-card {
                max-width: 680px !important;
            }

            .hero-cell {
                padding: 80px 32px 20px 32px !important;
            }
        }

        /* Hover states strictly for fine pointers */
        @media (hover: hover) and (pointer: fine) {
            .btn-outline:hover,
            .btn-wa:hover {
                background-color: #f4f4f0 !important;
            }

            .wa-phone:hover {
                color: #2d4c38 !important;
                text-decoration: underline !important;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
                animation: none !important;
            }
        }
    </style>
</head>
<body style="margin:0;padding:0;background-color:#ffffff;color:#18181b;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,'Helvetica Neue',Arial,sans-serif;">

@php
    $checkin = \Carbon\Carbon::parse($booking->check_in_date)->locale('id');
    $checkout = \Carbon\Carbon::parse($booking->check_out_date)->locale('id');

    $paymentMethod = trim((string) ($booking->metode_pembayaran ?? ''));
    if ($paymentMethod === '' || strtolower($paymentMethod) === 'pending') {
        $paymentMethod = 'Tidak tercatat';
    }

    $isPaid = in_array($booking->status, ['success', 'rescheduled', 'reschedule_pending'], true);
    $isRescheduled = ($isReschedule ?? false) || $booking->status === 'rescheduled';
    $isNonContiguous = method_exists($booking, 'isContiguousSchedule') && !$booking->isContiguousSchedule();
    $splitList = (isset($splitBookings) && $splitBookings instanceof \Illuminate\Support\Collection && $splitBookings->count() > 1)
        ? $splitBookings
        : null;
    $totalMalam = $splitList ? (int) $splitList->sum('malam') : (int) $booking->malam;
    $totalNominal = $splitList ? (float) $splitList->sum('total') : (float) $booking->total;

    $accomName = $booking->accommodation
        ? $booking->accommodation->judul
        : ($booking->corporatePackage ? $booking->corporatePackage->judul : 'Akomodasi');

    $statusText = $isRescheduled
        ? 'Reschedule - Lunas'
        : ($isPaid ? 'Lunas' : 'Menunggu Pembayaran');

    $appUrl = (string) config('app.url', '');
    $isLocalApp = str_contains($appUrl, 'localhost') || str_contains($appUrl, '127.0.0.1');
    $canCidEmbed = isset($message) && config('mail.default') !== 'brevo' && $isLocalApp;

    $logoUrl = $canCidEmbed && file_exists(public_path('images/logo-landeuh.png'))
        ? $message->embed(public_path('images/logo-landeuh.png'))
        : asset('images/logo-landeuh.png');

    $waIconUrl = $canCidEmbed && file_exists(public_path('images/email/whatsapp-icon.png'))
        ? $message->embed(public_path('images/email/whatsapp-icon.png'))
        : asset('images/email/whatsapp-icon.png');

    $coverUrl = asset('images/email/cover-header.jpg');
    $footerBgUrl = asset('images/email/footer-batik.jpg');
@endphp

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" class="email-outer" style="width:100%;background-color:#ffffff;">
    <tr>
        <td align="center" class="email-outer-cell" style="padding:0;">
            <!--[if mso]>
            <table role="presentation" align="center" border="0" cellpadding="0" cellspacing="0" width="680">
            <tr>
            <td>
            <![endif]-->
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" class="email-card" style="width:100%;max-width:680px;margin:0 auto;background-color:#ffffff;">

                <!-- COVER HEADER + LOGO + TITLE -->
                <tr>
                    <td class="hero-cell" background="{{ $coverUrl }}" style="padding:48px 24px 14px 24px;background-color:#ffffff;background-image:url('{{ $coverUrl }}');background-position:center top;background-repeat:no-repeat;background-size:100% auto;">
                        <!--[if gte mso 9]>
                        <v:rect xmlns:v="urn:schemas-microsoft-com:vml" fill="true" stroke="false" style="width:680px;">
                        <v:fill type="frame" src="{{ $coverUrl }}" color="#ffffff" />
                        <v:textbox style="mso-fit-shape-to-text:true" inset="0,0,0,0">
                        <![endif]-->
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                            <tr>
                                <td class="hero-logo-col" width="110" valign="bottom" style="width:110px;vertical-align:bottom;padding-right:12px;">
                                    <img src="{{ $logoUrl }}"
                                         alt="Landeuh Village Riverside"
                                         width="96"
                                         class="hero-logo"
                                         style="width:96px;max-width:100%;height:auto;display:block;border:0;">
                                </td>
                                <td class="hero-title-col" valign="bottom" style="vertical-align:bottom;padding-left:14px;padding-bottom:16px;">
                                    <h1 class="hero-title" style="margin:0;font-size:18px;line-height:1.25;font-weight:700;color:#18181b;letter-spacing:-0.02em;">
                                        {{ $isRescheduled ? 'Reschedule Dikonfirmasi' : 'Reservasi Dikonfirmasi' }}
                                    </h1>
                                </td>
                            </tr>
                        </table>
                        <!--[if gte mso 9]>
                        </v:textbox>
                        </v:rect>
                        <![endif]-->
                    </td>
                </tr>

                <!-- INTRO -->
                <tr>
                    <td class="section-pad" style="padding:16px 24px 24px 24px;">
                        <p class="body-text" style="margin:0 0 16px 0;font-size:16px;line-height:1.5;color:#18181b;">
                            Halo {{ $booking->pemesan_nama }},
                        </p>

                        @if($splitList)
                            <p class="body-text" style="margin:0;font-size:16px;line-height:1.5;color:#27272a;">
                                Perubahan jadwal (reschedule) untuk pesanan {{ $booking->no_pesanan }} di Landeuh Village Riverside telah dikonfirmasi dan dipecah menjadi <strong>{{ $splitList->count() }} pesanan</strong> sesuai tanggal menginap yang tidak berturut-turut. Seluruh E-Invoice terbaru tersedia pada lampiran PDF email ini.
                            </p>
                        @elseif($isRescheduled)
                            <p class="body-text" style="margin:0;font-size:16px;line-height:1.5;color:#27272a;">
                                Pengajuan reschedule untuk pesanan {{ $booking->no_pesanan }} di Landeuh Village Riverside telah disetujui dan berhasil diperbarui. Mohon gunakan rincian jadwal terbaru di bawah ini sebagai acuan saat kedatangan Anda. E-Invoice terbaru tersedia pada lampiran PDF email ini.
                            </p>
                        @else
                            <p class="body-text" style="margin:0;font-size:16px;line-height:1.5;color:#27272a;">
                                Terima kasih telah melakukan reservasi di Landeuh Village Riverside. Pembayaran Anda telah kami verifikasi dan reservasi Anda telah dikonfirmasi. E-Invoice tersedia pada lampiran PDF email ini.
                            </p>
                        @endif
                    </td>
                </tr>

                <!-- NOMOR RESERVASI -->
                <tr>
                    <td class="section-pad" style="padding:0 24px 12px 24px;">
                        <p class="booking-code" style="margin:0;font-size:16px;line-height:1.4;font-weight:700;color:#18181b;">
                            Nomor Reservasi : {{ $splitList ? $splitList->pluck('no_pesanan')->implode(', ') : $booking->no_pesanan }}
                        </p>
                    </td>
                </tr>

                <!-- CHECK-IN & CHECK-OUT -->
                <tr>
                    <td class="section-pad" style="padding:0 24px 28px 24px;">
                        @if($splitList)
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-top:1px solid #333333;border-bottom:1px solid #333333;">
                            @foreach($splitList as $idx => $splitItem)
                            @php
                                $sCi = \Carbon\Carbon::parse($splitItem->check_in_date)->locale('id');
                                $sCo = \Carbon\Carbon::parse($splitItem->check_out_date)->locale('id');
                            @endphp
                            <tr>
                                <td colspan="2" style="padding:14px 0 4px 0;font-size:13px;font-weight:700;color:#18181b;{{ $idx > 0 ? 'border-top:1px solid #e5e4de;' : '' }}">
                                    Pesanan {{ $idx + 1 }}: {{ $splitItem->no_pesanan }} ({{ $splitItem->malam }} Malam &bull; Rp{{ number_format($splitItem->total, 0, ',', '.') }})
                                </td>
                            </tr>
                            <tr>
                                <td class="schedule-cell-left" width="50%" valign="top" style="width:50%;padding:4px 8px 12px 0;vertical-align:top;">
                                    <p class="schedule-label" style="margin:0 0 2px 0;font-size:12px;line-height:1.4;color:#52525b;">Check-in</p>
                                    <p class="schedule-date" style="margin:0 0 2px 0;font-size:15px;line-height:1.3;font-weight:700;color:#18181b;">{{ $sCi->isoFormat('dddd, D MMMM Y') }}</p>
                                    <p class="schedule-time" style="margin:0;font-size:12px;line-height:1.4;color:#52525b;">(Min. pukul 14.00)</p>
                                </td>
                                <td class="schedule-cell-right" width="50%" valign="top" style="width:50%;padding:4px 0 12px 8px;vertical-align:top;">
                                    <p class="schedule-label" style="margin:0 0 2px 0;font-size:12px;line-height:1.4;color:#52525b;">Check-out</p>
                                    <p class="schedule-date" style="margin:0 0 2px 0;font-size:15px;line-height:1.3;font-weight:700;color:#18181b;">{{ $sCo->isoFormat('dddd, D MMMM Y') }}</p>
                                    <p class="schedule-time" style="margin:0;font-size:12px;line-height:1.4;color:#52525b;">(Maks. pukul 12.00)</p>
                                </td>
                            </tr>
                            @endforeach
                        </table>
                        @else
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-top:1px solid #333333;border-bottom:1px solid #333333;">
                            <tr>
                                <td class="schedule-cell-left" width="50%" valign="top" style="width:50%;padding:16px 8px 16px 0;vertical-align:top;">
                                    <p class="schedule-label" style="margin:0 0 4px 0;font-size:13px;line-height:1.4;color:#52525b;">
                                        {{ $isRescheduled ? 'Check-in Baru' : 'Check-in' }}
                                    </p>
                                    <p class="schedule-date" style="margin:0 0 4px 0;font-size:16px;line-height:1.3;font-weight:700;color:#18181b;">
                                        {{ $checkin->isoFormat('dddd, D MMMM Y') }}
                                    </p>
                                    <p class="schedule-time" style="margin:0;font-size:13px;line-height:1.4;color:#52525b;">
                                        (Min. pukul 14.00)
                                    </p>
                                </td>
                                <td class="schedule-cell-right" width="50%" valign="top" style="width:50%;padding:16px 0 16px 8px;vertical-align:top;">
                                    <p class="schedule-label" style="margin:0 0 4px 0;font-size:13px;line-height:1.4;color:#52525b;">
                                        {{ $isRescheduled ? 'Check-out Baru' : 'Check-out' }}
                                    </p>
                                    <p class="schedule-date" style="margin:0 0 4px 0;font-size:16px;line-height:1.3;font-weight:700;color:#18181b;">
                                        {{ $checkout->isoFormat('dddd, D MMMM Y') }}
                                    </p>
                                    <p class="schedule-time" style="margin:0;font-size:13px;line-height:1.4;color:#52525b;">
                                        (Maks. pukul 12.00)
                                    </p>
                                </td>
                            </tr>
                        </table>
                        @endif
                    </td>
                </tr>

                <!-- RINGKASAN RESERVASI -->
                <tr>
                    <td class="section-pad" style="padding:0 24px 28px 24px;">
                        <h2 class="section-heading" style="margin:0 0 16px 0;font-size:17px;line-height:1.3;font-weight:400;color:#18181b;">
                            Ringkasan Reservasi
                        </h2>
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                            <tr>
                                <td class="summary-label" width="46%" valign="top" style="width:46%;padding:4px 8px 4px 0;vertical-align:top;font-size:16px;line-height:1.5;color:#27272a;">
                                    Akomodasi
                                </td>
                                <td class="summary-colon" width="14" valign="top" style="width:14px;padding:4px 0;vertical-align:top;font-size:16px;line-height:1.5;color:#27272a;">:</td>
                                <td class="summary-value" valign="top" style="padding:4px 0;vertical-align:top;font-size:16px;line-height:1.5;color:#18181b;">
                                    {{ $accomName }}
                                </td>
                            </tr>
                            <tr>
                                <td class="summary-label" valign="top" style="padding:4px 8px 4px 0;vertical-align:top;font-size:16px;line-height:1.5;color:#27272a;">
                                    Durasi
                                </td>
                                <td class="summary-colon" valign="top" style="padding:4px 0;vertical-align:top;font-size:16px;line-height:1.5;color:#27272a;">:</td>
                                <td class="summary-value" valign="top" style="padding:4px 0;vertical-align:top;font-size:16px;line-height:1.5;color:#18181b;">
                                    {{ $totalMalam }} Malam
                                </td>
                            </tr>
                            @if($isNonContiguous && !$splitList)
                            <tr>
                                <td class="summary-label" valign="top" style="padding:4px 8px 4px 0;vertical-align:top;font-size:16px;line-height:1.5;color:#27272a;">
                                    Tanggal Menginap
                                </td>
                                <td class="summary-colon" valign="top" style="padding:4px 0;vertical-align:top;font-size:16px;line-height:1.5;color:#27272a;">:</td>
                                <td class="summary-value" valign="top" style="padding:4px 0;vertical-align:top;font-size:16px;line-height:1.5;color:#18181b;">
                                    {{ $booking->formattedNightsSummary() }}
                                </td>
                            </tr>
                            @endif
                            <tr>
                                <td class="summary-label" valign="top" style="padding:4px 8px 4px 0;vertical-align:top;font-size:16px;line-height:1.5;color:#27272a;">
                                    Nama Tamu
                                </td>
                                <td class="summary-colon" valign="top" style="padding:4px 0;vertical-align:top;font-size:16px;line-height:1.5;color:#27272a;">:</td>
                                <td class="summary-value" valign="top" style="padding:4px 0;vertical-align:top;font-size:16px;line-height:1.5;color:#18181b;">
                                    {{ $booking->nama_tamu }}
                                </td>
                            </tr>
                            <tr>
                                <td class="summary-label" valign="top" style="padding:4px 8px 4px 0;vertical-align:top;font-size:16px;line-height:1.5;color:#27272a;">
                                    Metode Pembayaran
                                </td>
                                <td class="summary-colon" valign="top" style="padding:4px 0;vertical-align:top;font-size:16px;line-height:1.5;color:#27272a;">:</td>
                                <td class="summary-value" valign="top" style="padding:4px 0;vertical-align:top;font-size:16px;line-height:1.5;color:#18181b;">
                                    {{ $paymentMethod }}
                                </td>
                            </tr>
                            <tr>
                                <td class="summary-label" valign="top" style="padding:4px 8px 4px 0;vertical-align:top;font-size:16px;line-height:1.5;color:#27272a;">
                                    Total Pembayaran
                                </td>
                                <td class="summary-colon" valign="top" style="padding:4px 0;vertical-align:top;font-size:16px;line-height:1.5;color:#27272a;">:</td>
                                <td class="summary-value" valign="top" style="padding:4px 0;vertical-align:top;font-size:16px;line-height:1.5;color:#18181b;">
                                    Rp{{ number_format($totalNominal, 0, ',', '.') }} ({{ $statusText }})
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- INFORMASI CHECK-IN -->
                <tr>
                    <td class="section-pad" style="padding:0 24px 28px 24px;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                            <tr>
                                <td class="info-box" style="border:1px solid #333333;background-color:#ffffff;padding:20px;">
                                    <h2 class="info-box-title" style="margin:0 0 12px 0;font-size:16px;line-height:1.3;font-weight:700;color:#18181b;">
                                        Informasi Check-in
                                    </h2>
                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td class="info-num" width="22" valign="top" style="width:22px;vertical-align:top;padding:0 0 8px 0;font-size:16px;line-height:1.5;color:#27272a;">1.</td>
                                            <td class="info-copy" valign="top" style="vertical-align:top;padding:0 0 8px 0;font-size:16px;line-height:1.5;color:#27272a;">
                                                Tunjukkan E-Invoice terlampir atau sebutkan nomor reservasi {{ $booking->no_pesanan }} kepada petugas saat kedatangan.
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="info-num" width="22" valign="top" style="width:22px;vertical-align:top;padding:0 0 8px 0;font-size:16px;line-height:1.5;color:#27272a;">2.</td>
                                            <td class="info-copy" valign="top" style="vertical-align:top;padding:0 0 8px 0;font-size:16px;line-height:1.5;color:#27272a;">
                                                Check-in dimulai pukul 14.00 WIB dan check-out maksimal pukul 12.00 WIB pada tanggal jadwal {{ $isRescheduled ? 'terbaru ' : '' }}yang tercantum di atas.
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="info-num" width="22" valign="top" style="width:22px;vertical-align:top;padding:0;font-size:16px;line-height:1.5;color:#27272a;">3.</td>
                                            <td class="info-copy" valign="top" style="vertical-align:top;padding:0;font-size:16px;line-height:1.5;color:#27272a;">
                                                Harap membawa kartu identitas yang sah (KTP / paspor).
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- CTA DOWNLOAD E-INVOICE -->
                <tr>
                    <td align="center" class="section-pad" style="padding:0 24px 32px 24px;">
                        <table role="presentation" align="center" cellpadding="0" cellspacing="0" border="0" style="margin:0 auto;border-collapse:collapse;">
                            <tr>
                                <td align="center" valign="middle" style="border:1px solid #333333;background-color:#ffffff;">
                                    <a href="{{ url('/invoice/' . $booking->no_pesanan . '/download') }}"
                                       class="btn-outline"
                                       style="display:block;border:0;background-color:#ffffff;color:#18181b;text-decoration:none;font-size:16px;line-height:20px;font-weight:400;padding:12px 26px;text-align:center;">
                                        Unduh E-Invoice (PDF)
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- HUBUNGI KAMI -->
                <tr>
                    <td class="section-pad" style="padding:0 24px 20px 24px;">
                        <p class="body-text" style="margin:0 0 12px 0;font-size:16px;line-height:1.5;color:#18181b;">
                            Membutuhkan bantuan terkait reservasi? <span style="white-space:nowrap;">Hubungi Kami</span>
                        </p>
                        <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse;">
                            <tr>
                                <td valign="middle" style="vertical-align:middle;">
                                    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse;">
                                        <tr>
                                            <td align="center" valign="middle" style="border:1px solid #333333;background-color:#ffffff;">
                                                <a href="https://wa.me/6285779012797"
                                                   class="btn-wa"
                                                   style="display:block;border:0;background-color:#ffffff;color:#18181b;text-decoration:none;font-size:16px;line-height:20px;font-weight:400;padding:12px 18px;white-space:nowrap;">
                                                    <img src="{{ $waIconUrl }}"
                                                         alt=""
                                                         width="20"
                                                         height="20"
                                                         style="width:20px;height:20px;display:inline-block;vertical-align:middle;margin-right:8px;border:0;"><span style="vertical-align:middle;">WhatsApp</span>
                                                </a>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                                <td valign="middle" style="vertical-align:middle;padding:0 10px;font-size:16px;line-height:20px;color:#27272a;white-space:nowrap;">
                                    Atau
                                </td>
                                <td valign="middle" style="vertical-align:middle;">
                                    <a href="tel:+6285779012797"
                                       class="wa-phone"
                                       style="display:inline-block;padding:12px 4px;font-size:16px;line-height:20px;font-weight:700;color:#18181b;text-decoration:none;white-space:nowrap;">
                                        0857-7901-2797
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- FOOTER BATIK & COPYRIGHT -->
                <tr>
                    <td class="footer-cell" background="{{ $footerBgUrl }}" style="padding:24px 24px 36px 24px;background-color:#f6e7ca;background-image:url('{{ $footerBgUrl }}');background-position:center bottom;background-repeat:no-repeat;background-size:100% 100%;">
                        <!--[if gte mso 9]>
                        <v:rect xmlns:v="urn:schemas-microsoft-com:vml" fill="true" stroke="false" style="width:680px;">
                        <v:fill type="frame" src="{{ $footerBgUrl }}" color="#f6e7ca" />
                        <v:textbox style="mso-fit-shape-to-text:true" inset="0,0,0,0">
                        <![endif]-->
                        <div class="footer-divider" style="width:60%;max-width:340px;height:1px;border-top:1px solid #bdbcb7;margin:0 auto 20px auto;"></div>
                        <table role="presentation" cellpadding="0" cellspacing="0" align="center" style="margin:0 auto;">
                            <tr>
                                <td valign="middle" style="vertical-align:middle;padding-right:12px;">
                                    <img src="{{ $logoUrl }}"
                                         alt="Landeuh Village Riverside"
                                         width="44"
                                         class="footer-logo"
                                         style="width:44px;max-width:100%;height:auto;display:block;border:0;">
                                </td>
                                <td valign="middle" align="left" style="vertical-align:middle;text-align:left;">
                                    <p class="footer-notice" style="margin:0;font-size:13px;line-height:1.45;color:#18181b;">
                                        Email otomatis untuk konfirmasi reservasi Anda.
                                    </p>
                                    <p class="footer-notice" style="margin:0;font-size:13px;line-height:1.45;color:#18181b;">
                                        Copyright &copy; {{ date('Y') }} Landeuh Village Riverside. All rights reserved.
                                    </p>
                                </td>
                            </tr>
                        </table>
                        <!--[if gte mso 9]>
                        </v:textbox>
                        </v:rect>
                        <![endif]-->
                    </td>
                </tr>

            </table>
            <!--[if mso]>
            </td>
            </tr>
            </table>
            <![endif]-->
        </td>
    </tr>
</table>

</body>
</html>
