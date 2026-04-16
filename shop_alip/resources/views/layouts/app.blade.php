<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Shop Alip' }}</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #f3f6fb;
            color: #172033;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(43, 114, 255, 0.22), transparent 34rem),
                linear-gradient(135deg, #eef4ff 0%, #f8fbff 42%, #f6efe6 100%);
        }

        a {
            color: inherit;
        }

        .auth-shell {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 2rem;
        }

        .login-card, .panel {
            width: min(100%, 980px);
            background: rgba(255, 255, 255, 0.86);
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 28px 80px rgba(42, 61, 102, 0.18);
            border-radius: 28px;
            overflow: hidden;
            backdrop-filter: blur(18px);
        }

        .login-card {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .brand-side {
            padding: 3rem;
            color: white;
            background: linear-gradient(145deg, #13223f, #285bd6 58%, #f59e0b);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 560px;
        }

        .brand-mark {
            width: 58px;
            height: 58px;
            border-radius: 20px;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            font-weight: 900;
            letter-spacing: -0.08em;
        }

        .brand-side h1 {
            font-size: clamp(2.2rem, 4vw, 4.6rem);
            line-height: 0.95;
            margin: 2rem 0 1rem;
            letter-spacing: -0.07em;
        }

        .brand-side p {
            max-width: 25rem;
            color: rgba(255, 255, 255, 0.82);
            font-size: 1.02rem;
            line-height: 1.7;
        }

        .login-form {
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .eyebrow {
            color: #285bd6;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.14em;
            font-size: 0.74rem;
        }

        h2 {
            margin: 0.65rem 0 0.35rem;
            font-size: clamp(2rem, 4vw, 3.1rem);
            letter-spacing: -0.06em;
        }

        .muted {
            color: #64708a;
            line-height: 1.7;
        }

        .field {
            display: grid;
            gap: 0.5rem;
            margin-top: 1.1rem;
        }

        label {
            color: #25324a;
            font-weight: 750;
            font-size: 0.92rem;
        }

        input, select, textarea {
            width: 100%;
            border: 1px solid #d6deeb;
            background: #ffffff;
            border-radius: 16px;
            padding: 0 1rem;
            color: #172033;
            font: inherit;
            outline: none;
            transition: 0.2s ease;
        }

        input, select {
            min-height: 52px;
        }

        textarea {
            min-height: 120px;
            padding-top: 1rem;
            resize: vertical;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #285bd6;
            box-shadow: 0 0 0 4px rgba(40, 91, 214, 0.12);
        }

        .button {
            border: 0;
            border-radius: 16px;
            min-height: 54px;
            padding: 0 1.3rem;
            font: inherit;
            font-weight: 850;
            cursor: pointer;
            color: white;
            background: linear-gradient(135deg, #285bd6, #13223f);
            box-shadow: 0 16px 34px rgba(40, 91, 214, 0.26);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 42px rgba(40, 91, 214, 0.34);
        }

        .button.secondary {
            background: #edf2ff;
            color: #285bd6;
            box-shadow: none;
        }

        .error {
            margin-top: 1rem;
            padding: 0.9rem 1rem;
            border-radius: 16px;
            background: #fff1f2;
            color: #be123c;
            font-weight: 700;
        }

        .success {
            margin-top: 1rem;
            padding: 0.9rem 1rem;
            border-radius: 16px;
            background: #ecfdf5;
            color: #047857;
            font-weight: 700;
        }

        .demo-box {
            margin-top: 1.4rem;
            padding: 1rem;
            border-radius: 18px;
            background: #f6f8fc;
            color: #46546c;
            font-size: 0.92rem;
            line-height: 1.65;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            padding: 2rem 0;
        }

        .container {
            width: min(1120px, calc(100% - 2rem));
            margin: 0 auto;
        }

        .logo-line {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            font-weight: 900;
            letter-spacing: -0.04em;
        }

        .mini-mark {
            width: 42px;
            height: 42px;
            border-radius: 15px;
            display: grid;
            place-items: center;
            background: #13223f;
            color: white;
            font-weight: 900;
        }

        .panel {
            padding: 2rem;
        }

        .hero {
            display: flex;
            justify-content: space-between;
            gap: 2rem;
            align-items: flex-start;
        }

        .role-pill {
            padding: 0.65rem 0.95rem;
            border-radius: 999px;
            background: #fff7ed;
            color: #c2410c;
            font-weight: 850;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-size: 0.76rem;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin: 2rem 0;
        }

        .stat, .action {
            padding: 1.25rem;
            border-radius: 22px;
            background: #f7f9fd;
            border: 1px solid #e6ecf5;
        }

        .stat strong {
            display: block;
            font-size: 2rem;
            letter-spacing: -0.05em;
            margin-bottom: 0.2rem;
        }

        .actions {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
        }

        .action {
            min-height: 110px;
            display: flex;
            align-items: flex-end;
            font-weight: 850;
            text-decoration: none;
            transition: 0.18s ease;
        }

        .action:hover, .product-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 18px 38px rgba(42, 61, 102, 0.14);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        form {
            margin: 0;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin: 1rem 0 1.5rem;
            flex-wrap: wrap;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
        }

        .product-card {
            border: 1px solid #e6ecf5;
            background: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            transition: 0.18s ease;
        }

        .product-image {
            width: 100%;
            aspect-ratio: 4 / 3;
            object-fit: cover;
            display: block;
            background: #e9eef8;
        }

        .product-body {
            padding: 1rem;
        }

        .price {
            font-size: 1.35rem;
            font-weight: 900;
            color: #285bd6;
            letter-spacing: -0.04em;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e6ecf5;
            border-radius: 22px;
            background: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1rem;
            border-bottom: 1px solid #edf1f7;
            text-align: left;
            vertical-align: top;
        }

        th {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: #64708a;
            background: #f8fafc;
        }

        tr:last-child td {
            border-bottom: 0;
        }

        .inline-actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 0.4rem 0.7rem;
            background: #edf2ff;
            color: #285bd6;
            font-weight: 850;
            font-size: 0.78rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .full {
            grid-column: 1 / -1;
        }

        .receipt {
            max-width: 460px;
            margin: 2rem auto;
            background: white;
            color: #111827;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 20px 55px rgba(42, 61, 102, 0.16);
        }

        .receipt-line {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.45rem 0;
            border-bottom: 1px dashed #d1d5db;
        }

        @media print {
            body {
                background: white;
            }

            .no-print {
                display: none !important;
            }

            .receipt {
                box-shadow: none;
                margin: 0;
                max-width: none;
            }
        }

        @media (max-width: 800px) {
            .login-card {
                grid-template-columns: 1fr;
            }

            .brand-side {
                min-height: 340px;
            }

            .hero, .topbar {
                flex-direction: column;
                align-items: stretch;
            }

            .stats, .actions, .grid, .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>