    <style>
        /* =========================================================
           GLOBAL RESET
        ========================================================= */

        html,
        body {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            overflow-x: hidden !important;
            background: #ffffff;
        }

        .nto-login-page,
        .nto-login-page * {
            box-sizing: border-box;
        }

        .nto-login-page {
            width: 100%;
            max-width: 100%;
            min-height: 100vh;

            display: grid;
            grid-template-columns: minmax(0, 55fr) minmax(0, 45fr);

            overflow: hidden;
            position: relative;

            background: #ffffff;
            font-family: inherit;
        }

        @media (min-width: 1024px) {
            .nto-login-page {
                height: 100vh;
                height: 100dvh;
            }
        }

        @media (min-width: 1400px) {
            .nto-login-page {
                grid-template-columns: minmax(0, 57fr) minmax(0, 43fr);
            }
        }


        /* =========================================================
           LEFT PANEL
           SCHOOL PHOTO + BRANDING + VISI MISI
        ========================================================= */

        .nto-left {
            position: relative;
            min-width: 0;

            background: #450a0a;
            color: white;

            display: flex;
            flex-direction: column;
            justify-content: space-between;

            padding: 18px 46px 14px 28px;

            z-index: 2;

            overflow-y: auto;
            overflow-x: hidden;

            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.15) transparent;
        }

        @media (min-width: 1280px) {
            .nto-left {
                padding: 22px 54px 18px 36px;
            }
        }


        /* =========================================================
           BACKGROUND LAYERS
        ========================================================= */

        .nto-left-bg {
            position: absolute;
            inset: 0;

            pointer-events: none;
            overflow: hidden;

            z-index: 0;
        }


        /* ---------------------------------------------------------
           SCHOOL PHOTO
        --------------------------------------------------------- */

        .nto-school-photo-bg {
            position: absolute;
            inset: 0;

            background-image: url('{{ asset('images/nto_school.jpg') }}?v={{ time() }}');

            background-size: cover;

            /*
             * Ubah posisi ini jika objek utama foto
             * terlalu ke atas / bawah.
             */
            background-position: center center;

            background-repeat: no-repeat;

            /*
             * Foto dibuat cukup terlihat.
             */
            opacity: 0.88;

            /*
             * Sedikit desaturasi agar menyatu
             * dengan tema merah.
             */
            filter:
                contrast(1.04) saturate(1.02);

            pointer-events: none;

            z-index: 1;
        }


        /* ---------------------------------------------------------
           RED OVERLAY
        --------------------------------------------------------- */

        .nto-red-gradient-overlay {
            position: absolute;
            inset: 0;

            background:
                linear-gradient(105deg,
                    rgba(45, 6, 6, 0.95) 0%,
                    rgba(65, 8, 8, 0.88) 35%,
                    rgba(127, 29, 29, 0.48) 68%,
                    rgba(65, 8, 8, 0.65) 100%);

            pointer-events: none;

            z-index: 2;
        }


        /* ---------------------------------------------------------
           DECORATIVE CIRCLES
        --------------------------------------------------------- */

        .nto-circle-mesh {
            position: absolute;

            border-radius: 50%;

            border: 1px solid rgba(255, 255, 255, 0.07);

            pointer-events: none;

            z-index: 3;
        }

        .nto-circle-mesh-1 {
            width: 600px;
            height: 600px;

            left: -180px;
            top: -160px;
        }

        .nto-circle-mesh-2 {
            width: 440px;
            height: 440px;

            right: 20px;
            bottom: -100px;
        }

        .nto-glow-red {
            position: absolute;

            width: 380px;
            height: 380px;

            left: 5%;
            top: 20%;

            border-radius: 50%;

            background: rgba(220, 38, 38, 0.12);

            filter: blur(90px);

            pointer-events: none;

            z-index: 3;
        }


        /* =========================================================
           TOP BADGE
        ========================================================= */

        .nto-top-badge {
            position: relative;
            z-index: 10;

            display: inline-flex;
            align-items: center;

            gap: 7px;

            align-self: flex-start;

            padding: 4px 12px;

            border-radius: 999px;

            background: rgba(255, 255, 255, 0.14);

            border: 1px solid rgba(255, 255, 255, 0.22);

            backdrop-filter: blur(10px);
        }

        .nto-top-badge-dot {
            width: 6.5px;
            height: 6.5px;

            border-radius: 50%;

            background: #f87171;

            box-shadow: 0 0 8px #f87171;
        }

        .nto-top-badge-text {
            color: rgba(255, 255, 255, 0.95);

            font-size: 9.5px;

            font-weight: 800;

            letter-spacing: .08em;

            text-transform: uppercase;
        }


        /* =========================================================
           HERO ROW
           LOGO + TITLE
        ========================================================= */

        .nto-hero-row {
            position: relative;
            z-index: 10;

            display: grid;

            grid-template-columns: 210px minmax(0, 1fr);

            gap: 20px;

            align-items: center;

            margin-top: 8px;
            margin-bottom: 12px;

            min-width: 0;
        }


        /* =========================================================
           LOGO CARD
        ========================================================= */

        .nto-logo-card {
            width: 210px;

            padding: 16px 14px 13px;

            border-radius: 22px;

            background: rgba(255, 255, 255, 0.98);

            border: 1px solid rgba(255, 255, 255, 0.7);

            box-shadow:
                0 16px 36px -8px rgba(0, 0, 0, 0.35);

            display: flex;
            flex-direction: column;

            align-items: center;

            text-align: center;

            flex-shrink: 0;

            transition: transform 0.2s ease;
        }

        .nto-logo-card:hover {
            transform: translateY(-2px);
        }

        .nto-logo-image-wrapper {
            width: 100%;
            height: 98px;

            display: flex;

            align-items: center;
            justify-content: center;
        }

        .nto-logo-image {
            width: 95px;
            height: 95px;

            object-fit: contain;

            filter:
                drop-shadow(0 3px 6px rgba(0, 0, 0, 0.1));
        }

        .nto-school-name {
            color: #0f172a;

            font-size: 12px;

            font-weight: 900;

            letter-spacing: .05em;

            margin-top: 6px;

            line-height: 1.2;
        }

        .nto-school-level {
            color: #dc2626;

            font-size: 10px;

            font-weight: 800;

            letter-spacing: .12em;

            margin-top: 1px;
        }

        .nto-school-motto {
            color: #64748b;

            font-size: 8.5px;

            line-height: 1.38;

            font-style: italic;

            font-weight: 600;

            margin-top: 6px;

            padding-top: 5px;

            border-top: 1px solid #f1f5f9;
        }


        /* =========================================================
           HERO INFO
        ========================================================= */

        .nto-hero-info {
            display: flex;

            flex-direction: column;

            justify-content: center;

            gap: 6px;

            min-width: 0;
        }

        .nto-portal-title {
            color: #ffffff;

            font-size: 24px;

            line-height: 1.2;

            font-weight: 900;

            letter-spacing: -0.02em;

            margin: 0;

            word-break: break-word;
        }

        @media (min-width: 1280px) {
            .nto-portal-title {
                font-size: 28px;
            }
        }

        .nto-portal-desc {
            color: rgba(254, 242, 242, 0.92);

            font-size: 12px;

            line-height: 1.5;

            font-weight: 500;

            margin: 0;

            word-break: break-word;
        }

        .nto-portal-loc-badge {
            display: inline-flex;

            align-items: center;

            gap: 6px;

            align-self: flex-start;

            padding: 4px 12px;

            border-radius: 999px;

            background: rgba(0, 0, 0, 0.32);

            border: 1px solid rgba(255, 255, 255, 0.16);

            color: #fef2f2;

            font-size: 10.5px;

            font-weight: 600;

            backdrop-filter: blur(8px);

            margin-top: 3px;
        }

        .nto-portal-loc-badge svg {
            width: 13px;
            height: 13px;

            color: #f87171;

            flex-shrink: 0;
        }


        .nto-vision-mission-grid {
            position: relative;
            z-index: 10;

            display: grid;

            grid-template-columns:
                minmax(0, 1fr) minmax(0, 1.25fr);

            gap: 26px;

            width: 100%;
            max-width: 860px;

            margin-top: 8px;
            margin-bottom: 10px;

            align-items: stretch;

            min-width: 0;
        }

        .nto-card-vm {
            position: relative;

            background:
                rgba(36, 4, 4, 0.58);

            border:
                1px solid rgba(255, 255, 255, 0.18);

            border-radius: 18px;

            padding: 15px 18px;

            backdrop-filter: blur(14px);

            display: flex;

            flex-direction: column;

            overflow: hidden;

            box-shadow:
                0 10px 24px rgba(0, 0, 0, 0.22);

            min-width: 0;
        }

        .nto-card-vm-header {
            display: flex;

            align-items: center;

            gap: 8px;

            margin-bottom: 8px;

            flex-shrink: 0;
        }

        .nto-card-vm-icon {
            width: 22px;
            height: 22px;

            border-radius: 50%;

            background: #ef4444;

            display: flex;

            align-items: center;
            justify-content: center;

            color: white;

            flex-shrink: 0;

            box-shadow:
                0 2px 6px rgba(239, 68, 68, 0.35);
        }

        .nto-card-vm-icon svg {
            width: 12px;
            height: 12px;
        }

        .nto-card-vm-title {
            color: #ffffff;

            font-size: 14px;

            font-weight: 800;

            letter-spacing: -0.01em;

            margin: 0;
        }

        .nto-card-quote-watermark {
            position: absolute;

            right: 10px;
            bottom: 2px;

            font-size: 38px;

            line-height: 1;

            font-family: Georgia, serif;

            color: rgba(255, 255, 255, 0.08);

            pointer-events: none;

            user-select: none;
        }


        /* =========================================================
           VISION
        ========================================================= */

        .nto-vision-content {
            font-size: 11.5px;

            line-height: 1.6;

            color: rgba(254, 242, 242, 0.95);

            font-weight: 500;

            position: relative;

            z-index: 2;

            word-break: break-word;

            padding-top: 2px;
        }


        /* =========================================================
           MISSION
        ========================================================= */

        .nto-mission-list {
            position: relative;

            z-index: 2;

            list-style: none;

            margin: 0;
            padding: 0;

            display: flex;

            flex-direction: column;

            gap: 5.5px;

            flex: 1;

            min-width: 0;
        }

        .nto-mission-list::-webkit-scrollbar {
            width: 3px;
        }

        .nto-mission-list::-webkit-scrollbar-thumb {
            background:
                rgba(255, 255, 255, 0.22);

            border-radius: 999px;
        }

        .nto-mission-item {
            display: flex;

            align-items: flex-start;

            gap: 8px;

            font-size: 10.2px;

            line-height: 1.4;

            color:
                rgba(254, 242, 242, 0.95);

            font-weight: 500;

            min-width: 0;
        }

        .nto-mission-badge {
            width: 16.5px;
            height: 16.5px;

            border-radius: 50%;

            background: #ef4444;

            color: #ffffff;

            font-size: 8px;

            font-weight: 800;

            display: flex;

            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            margin-top: 1px;

            box-shadow:
                0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .nto-mission-text {
            flex: 1;

            min-width: 0;

            word-break: break-word;
        }


        /* =========================================================
           LEFT FOOTER
        ========================================================= */

        .nto-left-footer-row {
            position: relative;

            z-index: 10;

            display: flex;

            align-items: center;

            justify-content: flex-start;

            gap: 24px;

            padding-top: 4px;

            min-width: 0;
        }

        .nto-dots-grid {
            display: grid;

            grid-template-columns:
                repeat(6, 1fr);

            gap: 6px;

            opacity: 0.16;
        }

        .nto-dots-grid span {
            width: 3px;
            height: 3px;

            border-radius: 50%;

            background: white;
        }

        .nto-bottom-location {
            display: inline-flex;

            align-items: center;

            gap: 5px;

            padding: 3px 11px;

            border-radius: 999px;

            background: rgba(0, 0, 0, 0.32);

            border:
                1px solid rgba(255, 255, 255, 0.14);

            color: #fef2f2;

            font-size: 9px;

            font-weight: 600;

            backdrop-filter: blur(8px);
        }

        .nto-bottom-location svg {
            width: 11px;
            height: 11px;

            color: #f87171;
        }


        /* =========================================================
           CURVED DIVIDER
        ========================================================= */

        .nto-divider {
            position: absolute;

            top: 0;
            right: 0;
            bottom: 0;

            width: 58px;
            height: 100%;

            z-index: 4;

            pointer-events: none;

            overflow: hidden;
        }

        .nto-divider svg {
            width: 100%;
            height: 100%;

            display: block;
        }

        .nto-divider-path {
            fill: #ffffff;
        }


        /* =========================================================
           RIGHT PANEL
        ========================================================= */

        .nto-right {
            position: relative;

            min-width: 0;

            background: #ffffff;

            display: flex;

            flex-direction: column;

            align-items: center;

            justify-content: space-between;

            padding: 18px 24px 12px;

            overflow-y: auto;

            overflow-x: hidden;

            z-index: 3;
        }

        @media (min-width: 1280px) {
            .nto-right {
                padding: 24px 34px 16px;
            }
        }


        /* =========================================================
           RIGHT DECORATION
        ========================================================= */

        .nto-right-decoration {
            position: absolute;

            inset: 0;

            pointer-events: none;

            overflow: hidden;
        }

        .nto-right-circle-1 {
            position: absolute;

            width: 440px;
            height: 440px;

            top: -190px;
            right: -170px;

            border-radius: 50%;

            border:
                32px solid rgba(254, 202, 202, 0.45);
        }

        .nto-right-circle-2 {
            position: absolute;

            width: 520px;
            height: 520px;

            bottom: -270px;
            right: -210px;

            border-radius: 50%;

            border:
                26px solid rgba(254, 226, 226, 0.35);
        }

        .nto-right-arc {
            position: absolute;

            right: 0;
            top: 0;

            width: 180px;
            height: 100%;
        }

        .nto-right-arc svg {
            width: 100%;
            height: 100%;
        }


        /* =========================================================
           LOGIN AREA
        ========================================================= */

        .nto-login-area {
            position: relative;

            z-index: 10;

            width: 100%;

            max-width: 360px;

            margin: auto 0;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 6px 0;

            min-width: 0;
        }


        /* =========================================================
           LOGIN CARD
        ========================================================= */

        .nto-login-card {
            width: 100%;

            background: white;

            border-radius: 22px;

            border:
                1px solid #edf2f7;

            box-shadow:
                0 16px 45px rgba(15, 23, 42, 0.08);

            overflow: hidden;
        }

        .nto-login-accent {
            width: 100%;

            height: 4.5px;

            background:
                linear-gradient(90deg,
                    #ef4444,
                    #b91c1c,
                    #7f1d1d);
        }

        .nto-login-inner {
            padding: 20px 24px 16px;
        }


        /* =========================================================
           USER ICON
        ========================================================= */

        .nto-user-icon-wrapper {
            display: flex;

            justify-content: center;

            margin-bottom: 8px;
        }

        .nto-user-icon {
            width: 44px;
            height: 44px;

            border-radius: 50%;

            background: #fef2f2;

            border:
                1px solid #fee2e2;

            display: flex;

            align-items: center;
            justify-content: center;

            box-shadow:
                0 4px 12px rgba(239, 68, 68, 0.12);
        }

        .nto-user-icon svg {
            width: 20px;
            height: 20px;

            color: #dc2626;
        }


        /* =========================================================
           LOGIN HEADER
        ========================================================= */

        .nto-login-header {
            text-align: center;

            margin-bottom: 14px;
        }

        .nto-login-header h2 {
            margin: 0;

            color: #0f172a;

            font-size: 21px;

            font-weight: 800;

            letter-spacing: -0.02em;
        }

        .nto-login-header p {
            margin: 4px 0 0;

            color: #64748b;

            font-size: 12px;

            font-weight: 500;
        }

        .nto-login-header-line {
            width: 32px;
            height: 3px;

            margin: 8px auto 0;

            border-radius: 999px;

            background: #dc2626;
        }


        /* =========================================================
           FORM
        ========================================================= */

        .nto-form {
            display: flex;

            flex-direction: column;

            gap: 11px;
        }

        .nto-field {
            display: flex;

            flex-direction: column;
        }

        .nto-field label {
            margin-bottom: 3.5px;

            color: #1e293b;

            font-size: 10.5px;

            font-weight: 800;
        }

        .nto-password-label {
            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 3.5px;
        }

        .nto-password-label label {
            margin-bottom: 0;
        }

        .nto-forgot {
            color: #dc2626;

            font-size: 10px;

            font-weight: 700;

            text-decoration: none;

            transition: color 0.2s ease;
        }

        .nto-forgot:hover {
            color: #b91c1c;

            text-decoration: underline;
        }


        /* =========================================================
           INPUT
        ========================================================= */

        .nto-input-wrapper {
            position: relative;

            display: flex;

            align-items: center;
        }

        .nto-input-icon {
            position: absolute;

            left: 12px;

            width: 15px;
            height: 15px;

            color: #94a3b8;

            pointer-events: none;

            transition: color 0.2s ease;
        }

        .nto-input-wrapper:focus-within .nto-input-icon {
            color: #dc2626;
        }

        .nto-input {
            width: 100%;

            height: 40px;

            padding:
                0 12px 0 36px;

            border-radius: 10px;

            border:
                1.5px solid #e2e8f0;

            background: #f8fafc;

            color: #0f172a;

            font-size: 12px;

            font-weight: 600;

            outline: none;

            transition:
                border-color 0.2s ease,
                box-shadow 0.2s ease,
                background-color 0.2s ease;
        }

        .nto-input.password {
            padding-right: 36px;
        }

        .nto-input::placeholder {
            color: #94a3b8;

            font-size: 11.5px;
        }

        .nto-input:focus {
            border-color: #ef4444;

            background: white;

            box-shadow:
                0 0 0 3px rgba(239, 68, 68, 0.12);
        }


        /* =========================================================
           PASSWORD EYE
        ========================================================= */

        .nto-eye-button {
            position: absolute;

            right: 8px;

            top: 50%;

            transform: translateY(-50%);

            width: 25px;
            height: 25px;

            padding: 0;

            border: 0;

            background: transparent;

            color: #94a3b8;

            cursor: pointer;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 6px;

            transition:
                color 0.2s ease,
                background-color 0.2s ease;
        }

        .nto-eye-button:hover {
            color: #dc2626;

            background:
                rgba(239, 68, 68, 0.08);
        }

        .nto-eye-button svg {
            width: 15px;
            height: 15px;
        }


        /* =========================================================
           REMEMBER ME
        ========================================================= */

        .nto-remember {
            display: flex;

            align-items: center;

            cursor: pointer;

            user-select: none;
        }

        .nto-remember input {
            width: 14px;
            height: 14px;

            accent-color: #dc2626;

            cursor: pointer;

            border-radius: 4px;
        }

        .nto-remember span {
            margin-left: 6px;

            color: #475569;

            font-size: 11px;

            font-weight: 600;
        }


        /* =========================================================
           LOGIN BUTTON
        ========================================================= */

        .nto-login-button {
            width: 100%;

            height: 42px;

            border: 0;

            border-radius: 10px;

            background:
                linear-gradient(90deg,
                    #dc2626,
                    #b91c1c);

            color: white;

            font-size: 12.5px;

            font-weight: 800;

            cursor: pointer;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 6px;

            box-shadow:
                0 6px 16px rgba(220, 38, 38, 0.28);

            transition:
                transform 0.2s ease,
                box-shadow 0.2s ease;
        }

        .nto-login-button:hover {
            transform: translateY(-1px);

            box-shadow:
                0 9px 20px rgba(220, 38, 38, 0.35);
        }

        .nto-login-button:active {
            transform: scale(0.99);
        }

        .nto-login-button svg {
            width: 14px;
            height: 14px;

            transition:
                transform 0.2s ease;
        }

        .nto-login-button:hover svg {
            transform: translateX(4px);
        }


        /* =========================================================
           SECURITY MESSAGE
        ========================================================= */

        .nto-security {
            margin-top: 10px;

            padding-top: 8px;

            border-top:
                1px solid #f1f5f9;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 5px;
        }

        .nto-security svg {
            width: 13px;
            height: 13px;

            flex-shrink: 0;

            color: #dc2626;
        }

        .nto-security span {
            color: #94a3b8;

            font-size: 10px;

            font-weight: 600;
        }


        /* =========================================================
           FOOTER
        ========================================================= */

        .nto-footer {
            position: relative;

            z-index: 10;

            width: 100%;

            text-align: center;

            padding-top: 4px;
        }

        .nto-footer p {
            margin: 0;

            color: #64748b;

            font-size: 10px;

            font-weight: 500;
        }

        .nto-footer strong {
            color: #7f1d1d;

            font-weight: 800;
        }


        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 1023px) {

            .nto-login-page {
                display: block;

                height: auto;

                min-height: 100vh;
            }

            .nto-left {
                height: auto;

                padding:
                    24px 20px 30px;
            }

            .nto-divider {
                display: none;
            }

            .nto-hero-row {
                grid-template-columns: 1fr;

                text-align: center;

                justify-items: center;
            }

            .nto-hero-info {
                align-items: center;

                text-align: center;
            }

            .nto-portal-loc-badge {
                align-self: center;
            }

            .nto-vision-mission-grid {
                grid-template-columns: 1fr;
            }

            .nto-right {
                height: auto;

                padding:
                    32px 20px 24px;
            }

            .nto-login-area {
                padding:
                    10px 0 20px;
            }
        }


        /* =========================================================
           SMALL MOBILE
        ========================================================= */

        @media (max-width: 600px) {

            .nto-left {
                padding:
                    20px 16px 25px;
            }

            .nto-top-badge-text {
                font-size: 8px;
            }

            .nto-logo-card {
                width: 145px;
            }

            .nto-portal-title {
                font-size: 21px;
            }

            .nto-portal-desc {
                font-size: 10px;
            }

            .nto-card-vm {
                min-height: 200px;

                padding: 14px;
            }

            .nto-mission-item {
                font-size: 9.5px;
            }

            .nto-right {
                padding:
                    25px 15px 20px;
            }

            .nto-login-card {
                border-radius: 18px;
            }

            .nto-login-inner {
                padding:
                    20px 20px 16px;
            }
        }
    </style>
