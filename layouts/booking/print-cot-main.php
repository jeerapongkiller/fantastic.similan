<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Cash on tour - <?php echo $main_title; ?></title>
    <link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.png">

    <!-- Fixed paper size, matches the "COT 80(72.1) x 120 mm" size of the printer driver -->
    <style>
        @page {
            size: 72mm 120mm;
            margin: 0;
        }
    </style>

    <style>
        @font-face {
            font-family: 'Prompt';
            font-weight: 400;
            src: url('app-assets/fonts/prompt/Prompt-Regular.ttf') format('truetype');
        }

        @font-face {
            font-family: 'Prompt';
            font-weight: 700;
            src: url('app-assets/fonts/prompt/Prompt-Bold.ttf') format('truetype');
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #eee;
            color: #000;
            font-family: 'Prompt', sans-serif;
            font-weight: 700;
            font-size: 11px;
            line-height: 1.35;
        }

        .cot__toolbar {
            padding: 12px;
            text-align: center;
            font-size: 16px;
        }

        .cot__toolbar button {
            padding: 10px 24px;
            border: 0;
            border-radius: 6px;
            background: #000;
            color: #fff;
            font: inherit;
        }

        /* 80mm paper: the printer driver page is 72mm wide (printable width) */
        .cot__receipt {
            width: 72mm;
            margin: 0 auto 12px;
            padding: 3mm 1mm;
            background: #fff;
            text-align: center;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .cot__receipt h1 {
            margin: 0 0 1mm;
            font-size: 18px;
            line-height: 1.2;
            white-space: nowrap;
        }

        .cot__receipt h2 {
            display: inline-block;
            margin: 0 0 2mm;
            padding: 1mm 6mm;
            border-radius: 5mm;
            background: #000;
            color: #fff;
            font-size: 16px;
            line-height: 1.2;
        }

        .cot__field {
            display: flex;
            margin-bottom: 1mm;
            font-size: 12px;
            text-align: left;
        }

        .cot__field span {
            flex: 0 0 14mm;
        }

        .cot__field strong {
            flex: 1;
            min-width: 0;
            border-bottom: 1px solid #000;
            overflow-wrap: anywhere;
        }

        .cot__ref {
            margin-bottom: 1.5mm;
            font-size: 10px;
            font-weight: 400;
            text-align: left;
            overflow-wrap: anywhere;
        }

        .cot__receipt table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .cot__receipt th,
        .cot__receipt td {
            height: 6.5mm;
            padding: 0 1.5mm;
            border: 1px solid #000;
        }

        .cot__receipt th {
            background: #000;
            color: #fff;
            font-size: 10px;
            text-align: center;
            white-space: nowrap;
        }

        .cot__receipt .cot__no {
            width: 9mm;
            text-align: center;
        }

        .cot__receipt td.cot__amount {
            width: 25mm;
            font-size: 13px;
            text-align: right;
        }

        .cot__receipt .cot__total td {
            height: 8mm;
            font-size: 14px;
            text-align: center;
        }

        .cot__notice {
            margin: 2.5mm 0 1.5mm;
            padding: 1mm;
            border: 1px solid #000;
            border-radius: 2mm;
            font-size: 10px;
        }

        .cot__remark {
            padding-bottom: 1.5mm;
            border-bottom: 1px solid #000;
            font-size: 9px;
        }

        .cot__thanks {
            margin-top: 1mm;
            font-size: 18px;
            font-style: italic;
        }

        @media print {
            body {
                background: #fff;
            }

            .cot__toolbar {
                display: none;
            }

            .cot__receipt {
                margin: 0 auto;
                break-inside: avoid;
            }

            /* One receipt per page so the printer can cut between them */
            .cot__receipt + .cot__receipt {
                break-before: page;
            }
        }
    </style>
</head>

<body>
    <?php include 'pages/booking/print-cot.php'; ?>

    <script>
        window.addEventListener('load', function() {
            const receipts = document.querySelectorAll('.cot__receipt');
            if (!receipts.length) {
                return;
            }

            document.getElementById('cot-print').addEventListener('click', function() {
                window.print();
            });

            document.fonts.ready.then(function() {
                // Shrink a long receipt so it always fits one 120mm page (96px = 25.4mm)
                const maxHeight = 118 * 96 / 25.4;
                receipts.forEach(function(receipt) {
                    const height = receipt.getBoundingClientRect().height;
                    if (height > maxHeight) {
                        receipt.style.zoom = maxHeight / height;
                    }
                });
                window.print();
            });
        });
    </script>
</body>
