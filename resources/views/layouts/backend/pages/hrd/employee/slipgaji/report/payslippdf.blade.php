<html lang="en">
<head>
    <meta charset="utf-8">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Slip Gaji</title>
    <style rel="stylesheet" type="text/css">
        @page 
        {
            size: auto;   /* auto is the current printer page size */
            /* margin: 0mm;  this affects the margin in the printer settings */
            background: white;
            display: block;
            margin: auto;
            margin-bottom: 0.5cm;
            box-shadow: 0 0 0.1cm rgba(0, 0, 0, 0.2);
        }
        * {
            -webkit-print-color-adjust: exact !important;   /* Chrome, Safari */
            color-adjust: exact !important;                 /*Firefox*/
        }

        a {
            color: #000000;
            text-decoration: none;
        }
        /* // Pen-specific styles */
        html, body, section, div {
        height: 100%;
        
        }

        body { 
            color: #000000;
            font-family: 'Trebuchet MS', 'Lucida Sans Unicode', 'Lucida Grande', 'Lucida Sans', Arial, sans-serif;
            font-size: 1.25rem;
            line-height: 150%;
            text-align: justify;
        }

        h1 {
        font-size: 1.75rem;
        margin: 0 0 0.75rem 0;
        }

        /* // Pattern styles */
        .container {
        display: table;
        height: 100%;
        width: 100%;
        }

        div {
        color: #000;
        display: table-cell;
        vertical-align: middle;
        width: 50%;
        }

        .left-half {
            width: 50%;
            padding-left: 10px;
            padding-right: 10px;
            vertical-align:text-top;
        }

        .left-half-child {
            width: 50%;
            padding-left: 10px;
            vertical-align:text-top;
        }

        .right-half {
            width: 30%;
            padding-left: 10px;
            vertical-align:text-top;
        }

        .right-half-child {
            width: 50%;
            padding-left: 10px;
            vertical-align:text-top;
        }

        p{
            padding-left: 25px;
        }
        .badge {
            display: inline-block;
            padding: .25em .4em;
            font-size: 80%;
            font-weight: 300;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: .25rem;
            transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out
        }
        .badge-info {
            color: #fff;
            background-color: #000b34
        }
        .badge-success {
            color: #fff;
            background-color: #40963b
        }
        .badge-secondary {
            color: #fff;
            background-color: #6c757d
        }
        .badge-primary {
            color: #fff;
            background-color: #007bff
        }
        .badge-warning {
            color: #fff;
            background-color: #ffa007
        }
        .badge-danger {
            color: #fff;
            background-color: #dc3545
        }
        .watermark_print {
            position: fixed;
            margin-top: 150px;
            margin-left: 5%;
            opacity: 0.2;
            /* rotate: -20deg; */

            /** 
                Set a position in the page for your image
                This should center it vertically
            **/
            /* bottom:   10cm;
            left:     5.5cm; */

            /** Change image dimensions**/
            width: 600px;
            height: 100px;
            /* height:   8cm; */

            /** Your watermark should be behind every content**/
            z-index:  -1000;
        }
        .body-row {
            width: 800px;
            /* to centre page on screen*/
            margin-left: auto;
            margin-right: auto;
            font-size: 11px;
        }
    </style>

</head>
<body class="body-row">
    <div class="watermark_print">
        <img src="{{asset('assets/images/logo/logo_new.png')}}" style="z-index: -1000;" height="100%" width="100%" />
    </div>
    <div style="border:solid 1px rgb(0, 0, 0, 0.2); width: 700px; box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);">
        <table width="100%">
            <tr>
                <td align="left" style="width: 90%;">
                    <img src="{{asset('assets/images/logo/logo_new.png')}}" style="z-index: -1000; width: 250px; padding-left: 10px;"/>
                </td>
                <td align="right" style="width: 10%;">
                    <div>
                        <p>{!! DNS2D::getBarcodeHTML(url()->current(), 'QRCODE', 2, 2) !!}</p>
                    </div>
                </td>
            </tr>
        </table>
        <section class="container">
            <div class="left-half">
                <article>
                    <table style="font-size: 11px; width: 50%" >
                        <tr>
                            <td>&nbsp;&nbsp;&nbsp;</td>
                            <td><b>Sallary Period</b></td>
                            <td> : {{ $slip->slip_keterangan }}</td>
                        </tr>
                        <tr>
                            <td>&nbsp;&nbsp;&nbsp;</td>
                            <td><b>NIK</b></td>
                            <td> : {{ $slip->employee->nik }}</td>
                        </tr>
                        <tr>
                            <td>&nbsp;&nbsp;&nbsp;</td>
                            <td><b>Name</b></td>
                            <td> : {{ $slip->usersname->name }}</td>
                        </tr>
                        <tr>
                            <td>&nbsp;&nbsp;&nbsp;</td>
                            <td><b>Department</b></td>
                            <td> : {{ $slip->employee->departments->nama_department }}</td>
                        </tr>
                        <tr>
                            <td>&nbsp;&nbsp;&nbsp;</td>
                            <td><b>Jabatan</b></td>
                            <td> : {{ $slip->employee->jabatan->nama }}</td>
                        </tr>
                    </table>
                    <hr>
                </article>
                <section class="container">
                    <div class="left-half-child">
                        <b style="font-size: 12px;"><u>Earning :</u></b>
                        <table style="font-size: 10px;">
                            <tr>
                                <td></td>
                                <td><b>Gaji Pokok</b></td>
                                <td>:</td>
                                <td style="text-align: right">{{ rupiah($benefit->gaji_pokok) }}</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td><b>Tunjangan</b></td>
                                <td>:</td>
                                <td style="text-align: right">{{ rupiah($benefit->gaji_tunjangan) }}</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td><b>Lembur ({{$spl_sum}}) Jam</b></td>
                                <td>:</td>
                                <td style="text-align: right">{{ rupiah($slip->amount) }}</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td><b>Lain - Lain</b></td>
                                <td>:</td>
                                <td style="text-align: right">
                                    @if($slip->manual_benefits == 0) 
                                    - 
                                    @else 
                                        {{ rupiah($slip->manual_benefits) }}
                                    @endif    
                                </td>
                            </tr>
                            <tr style="height: 105px;">
                                <td></td>
                                <td><b></b></td>
                                <td></td>
                                <td style="text-align: right"></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td> __________________ +</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td style="text-align: right">
                                    @if($slip->deduction == 0) 
                                    - 
                                    @else 
                                        {{ rupiah($slip->salary + $slip->allowance + $slip->manual_benefits + $slip->amount) }}
                                    @endif    
                                </td>
                            </tr>
                        </table>
                        <hr>
                        <b style="font-size: 12px;"><u>Take Home Pay :</u></b>
                        <table style="font-size: 10px;">
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td style="text-align: right">
                                        {{ rupiah(($slip->salary + $slip->allowance + $slip->manual_benefits + $slip->amount) - ($slip->deduction + $slip->manual_deduction + $slip->potongan_tunjangan)) }}
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="right-half-child">
                        <b style="font-size: 12px;"><u>Deductions :</u></b>
                        <table style="font-size: 10px;">
                            <tr>
                                <td></td>
                                <td><b>Alpha</b></td>
                                <td>:</td>
                                <td style="text-align: right">
                                    @if($att_report == 0) 
                                    - 
                                    @else 
                                        {{ rupiah($att_report) }}
                                    @endif    
                                </td>
                            </tr>
                            <tr>
                                <td></td>
                                <td><b>Potongan Tunjangan</b></td>
                                <td>:</td>
                                <td style="text-align: right">
                                    @if($slip->potongan_tunjangan == 0) 
                                    - 
                                    @else 
                                        {{ rupiah($slip->potongan_tunjangan) }}
                                    @endif    
                                </td>
                            </tr>
                            <tr>
                                <td></td>
                                <td><b>BPJS Kesehatan</b></td>
                                <td>:</td>
                                <td style="text-align: right">
                                    @if($benefit->bpjs == 0) 
                                    - 
                                    @else 
                                        {{ rupiah($benefit->bpjs) }}
                                    @endif    
                                </td>
                            </tr>
                            <tr>
                                <td></td>
                                <td><b>BPJS TK</b></td>
                                <td>:</td>
                                <td style="text-align: right">
                                    @if($benefit->jamsostek == 0) 
                                    - 
                                    @else 
                                        {{ rupiah($benefit->jamsostek) }}
                                    @endif    
                                </td>
                            </tr>
                            <tr>
                                <td></td>
                                <td><b>PPh</b></td>
                                <td>:</td>
                                <td style="text-align: right">
                                    @if($slip->pph == 0) 
                                    - 
                                    @else 
                                        {{ rupiah($slip->pph) }}
                                    @endif    
                                </td>
                            </tr>
                            <tr>
                                <td></td>
                                <td><b>SPBM</b></td>
                                <td>:</td>
                                <td style="text-align: right">{{ rupiah($serikat->value) }}</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td><b>Tabungan Koperasi</b></td>
                                <td>:</td>
                                <td style="text-align: right">
                                    @if($benefit->tabungan_koperasi == 0) 
                                    - 
                                    @else 
                                        {{ rupiah($benefit->tabungan_koperasi) }}
                                    @endif    
                                </td>
                            </tr>
                            <tr>
                                <td></td>
                                <td><b>Pinjaman Koperasi</b></td>
                                <td>:</td>
                                <td style="text-align: right">
                                    @if($payroll->koperasi==0) 
                                    - 
                                    @else 
                                        {{ rupiah($payroll->koperasi)}}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td></td>
                                <td><b>Pinjaman Perusahaan</b></td>
                                <td>:</td>
                                <td style="text-align: right">
                                    @if($payroll->perusahaan==0) 
                                    - 
                                    @else 
                                        {{ rupiah($payroll->perusahaan)}}
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td></td>
                                <td><b>Denda</b></td>
                                <td>:</td>
                                <td style="text-align: right">
                                    @if($payroll->denda==0) 
                                    - 
                                    @else 
                                        {{ rupiah($payroll->denda)}}
                                    @endif    
                                </td>
                            </tr>
                            <tr>
                                <td></td>
                                <td><b>Lain - Lain</b></td>
                                <td>:</td>
                                <td style="text-align: right">
                                    @if($slip->manual_deduction == 0) 
                                    - 
                                    @else 
                                        {{ rupiah($slip->manual_deduction) }}
                                    @endif    
                                </td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td> _______________+</td>
                            </tr>
                            <tr>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td style="text-align: right">
                                    @if($slip->deduction == 0) 
                                    - 
                                    @else 
                                        {{ rupiah($slip->deduction + $slip->manual_deduction + $slip->potongan_tunjangan) }}
                                    @endif    
                                </td>
                            </tr>
                        </table>
                    </div>
                </section>
            </div>
            {{-- <div class="right-half">
                <article>
                    <table style="font-size: 8px; padding: 0px;">
                        <thead>
                            <tr>
                                <th style="word-wrap: break-word; text-align: center; vertical-align: middle;"><b>Tgl</b></th>
                                <th style="word-wrap: break-word; text-align: center; vertical-align: middle;"><b>Status</b></th>
                                <th style="word-wrap: break-word; text-align: center; vertical-align: middle;"><b>Lembur (Jam)</b></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ( $absen as $absensi )
                            
                            
                            <tr>
                                <th>{{ \Carbon\Carbon::parse($absensi->jadwal_masuk)->format('d/M/Y') }}</th>
                                <th>
                                    @if($absensi->spl_create_date != null && ($absensi->check == 1 || $absensi->check == 0 || $absensi->flag == 11))
                                        <span class="badge badge-info"> OVD </span>
                                    @elseif($absensi->flag == 4)
                                        <span class="badge badge-warning"> SKT </span>
                                    @elseif($absensi->flag == 5)
                                        <span class="badge badge-warning"> IJN </span>
                                    @elseif($absensi->flag == 6 )
                                        <span class="badge badge-success"> CKH </span>
                                    @elseif($absensi->flag == 7)
                                        <span class="badge badge-success"> CTH </span>
                                    @elseif($absensi->flag == 8)
                                        <span class="badge badge-danger"> LBR P </span>
                                    @elseif($absensi->flag == 9)
                                        <span class="badge badge-danger"> DTL </span>
                                    @elseif($absensi->flag == 10)
                                        <span class="badge badge-danger"> PUC </span>
                                    @elseif($absensi->flag == 12)
                                        <span class="badge badge-sucess"> TKR </span>
                                    @elseif($absensi->flag == 13 || $absensi->check == 3)
                                        <span class="badge badge-info"> LBR </span>
                                    @elseif($absensi->flag == 1)
                                        <span class="badge badge-success"> NCK </span>
                                    @elseif($absensi->spl_create_date == null && ($absensi->check == 0 && $absensi->flag == 0))
                                        <span class="badge badge-danger"> A </span>
                                    @else
                                        <span class="badge badge-success"> OK </span>
                                    @endif
                                </th>
                                <th>
                                    {{ $absensi->jumlah_jam }}
                                </th>
                            </tr>
                        
                            @endforeach
                            
                        </tbody>
                    </table>
                </article>
            </div> --}}
        </section>
    </div>
    
</body>

</html>