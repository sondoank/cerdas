<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>AIWhat.in - AI Costumer</title>
    <link rel="shortcut icon" href="/assets/img/vavicon_ai.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    </link>

    <style>
        body {
            color: #000;
            overflow-x: hidden;
            height: 100%;
            background-image: url("https://images.unsplash.com/photo-1636955840493-f43a02bfa064?fm=jpg&q=60&w=3000&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTJ8fHVpfGVufDB8fDR8fHww");
            background-repeat: no-repeat;
            background-size: 100% 100%
        }

        .card {
            padding: 30px 40px;
            margin-top: 60px;
            margin-bottom: 60px;
            border: none !important;
            box-shadow: 0 6px 12px 0 rgba(0, 0, 0, 0.2)
        }

        .blue-text {
            color: #00BCD4
        }

        /* .form-control-label {
            margin-bottom: 0
        }

        input,
        textarea,
        select,
        button {
            padding: 8px 15px;
            border-radius: 5px !important;
            margin: 5px 0px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            font-size: 18px !important;
            font-weight: 300
        }

        input:focus,
        textarea:focus {
            -moz-box-shadow: none !important;
            -webkit-box-shadow: none !important;
            box-shadow: none !important;
            border: 1px solid #00BCD4;
            outline-width: 0;
            font-weight: 400
        } */

        .btn-block {
            text-transform: uppercase;
            font-size: 15px !important;
            font-weight: 400;
            height: 43px;
            cursor: pointer
        }

        .btn-block:hover {
            color: #fff !important
        }

        button:focus {
            -moz-box-shadow: none !important;
            -webkit-box-shadow: none !important;
            box-shadow: none !important;
            outline-width: 0
        }
    </style>
</head>

<body>
    <div class="container-fluid px-1 py-5 mx-auto">
        <div class="row d-flex justify-content-center">
            <div class="col-xl-7 col-lg-8 col-md-9 col-11 text-center">
                <h3>{{ $lp->form_title ?? '' }}</h3>
                <p class="">{{ $lp->form_desc ?? '' }}</p>
                <div class="card" style="background-color: #c4d4cf">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif
                    @if (session('message'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('message') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif
                    {{-- <h5 class="text-center mb-4">Powering world-class companies</h5> --}}
                    <form class="form-card" action="{{ url('/') }}/contact/save" method="POST">
                        @csrf
                        <div class="row g-3 d-flex">
                            <input type="hidden" name="user_id" value="{{ $lp->user_id }}">
                            <input type="hidden" name="id" value="{{ $lp->id ?? '' }}" />
                            <div class="col-12 col-sm-6 "
                                style="display: {{ $lp->form_sapaan == 1 ? 'block' : 'none' }}; text-align: left;">
                                <label for="sapaan" class="form-label">Sapaan</label>
                                <select class="form-select  " id="sapaan" name="sapaan">
                                    <option disabled selected>Pilih Sapaan</option>
                                    <option value="Pak">Pak</option>
                                    <option value="Bu">Bu</option>
                                    <option value="Mas">Mas</option>
                                    <option value="Mbak">Mbak</option>
                                    <option value="Kak">Kak</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-6"
                                style="display: {{ $lp->form_panggilan == 1 ? 'block' : 'none' }}; text-align: left;">
                                <label for="panggilan" class="form-label">Panggilan</label>
                                <input type="text" class="form-control " id="panggilan"
                                    placeholder="Masukkan Panggilan" name="panggilan">
                            </div>
                            <div class="col-12 col-sm-6" style="text-align: left;">
                                <label for="nama" class="form-label">Nama</label>
                                <input type="text" class="form-control " id="nama"
                                    placeholder="Masukkan Nama Anda"required name="nama">
                            </div>
                            <div class="col-12 col-sm-6" style="text-align: left;">
                                <label for="phone" class="form-label">No. Telepon</label>
                                <input type="text" class="form-control " required id="phone"
                                    placeholder="08xxxxxxxx" name="phone">
                            </div>
                            <div class="col-12 col-sm-6"
                                style="display: {{ $lp->form_email == 1 ? 'block' : 'none' }}; text-align: left;">
                                <label for="email" class="form-label">Email</label>
                                <input type="text" class="form-control " id="email"
                                    placeholder="Masukkan email Anda" name="email">
                            </div>
                            <div class="col-12 col-sm-6"
                                style="display: {{ $lp->form_alamat == 1 ? 'block' : 'none' }}; text-align: left;">
                                <label for="alamat" class="form-label">Alamat</label>
                                <input type="text" class="form-control " id="alamat"
                                    placeholder="Masukkan alamat Anda" name="alamat">
                            </div>
                            <div class="col-12 col-sm-6"
                                style="display: {{ $lp->form_tgl_lahir == 1 ? 'block' : 'none' }}; text-align: left;">
                                <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
                                <div class="d-flex gap-2">
                                    <select class="form-select " id="day">
                                        <option value="">Tanggal</option>
                                        @for ($i = 1; $i <= 31; $i++)
                                            <option value="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}">
                                                {{ $i }}</option>
                                        @endfor
                                    </select>

                                    <select class="form-select " id="month">
                                        <option value="">Bulan</option>
                                        @for ($i = 1; $i <= 12; $i++)
                                            <option value="{{ str_pad($i, 2, '0', STR_PAD_LEFT) }}">
                                                {{ $i }}</option>
                                        @endfor
                                    </select>

                                    <select class="form-select " id="year">
                                        <option value="">Tahun</option>
                                        @for ($i = now()->year; $i >= 1900; $i--)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                                <input type="date" class="form-control d-none" name="tgl_lahir" id="tgl_lahir">
                            </div>
                            <div class="col-12 col-sm-6"
                                style="display: {{ $lp->form_provinsi == 1 ? 'block' : 'none' }}; text-align: left;">
                                <label for="provinsi" class="form-label">Provinsi</label>
                                <select class="form-select  " id="provinsi" name="provinsi">
                                    <option disabled selected>Pilih Provinsi</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-6"
                                style="display: {{ $lp->form_kabupaten == 1 ? 'block' : 'none' }}; text-align: left;">
                                <label for="kabupaten" class="form-label">Kabupaten</label>
                                <select class="form-select  " id="kabupaten" name="kabupaten">
                                    <option disabled selected>Pilih kabupaten</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-6"
                                style="display: {{ $lp->form_kecamatan == 1 ? 'block' : 'none' }}; text-align: left;">
                                <label for="kecamatan" class="form-label">Kecamatan</label>
                                <select class="form-select  " id="kecamatan" name="kecamatan">
                                    <option disabled selected>Pilih kecamatan</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-6"
                                style="display: {{ $lp->form_jenis_kelamin == 1 ? 'block' : 'none' }}; text-align: left;">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label> <select
                                    class="form-select  " name="jenis_kelamin">
                                    <option disabled selected>Pilih jenis kelamin</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-6"
                                style="display: {{ $lp->form_pekerjaan == 1 ? 'block' : 'none' }}; text-align: left;">
                                <label for="pekerjaan" class="form-label">Pekerjaan</label>
                                <input type="text" class="form-control " placeholder="Masukkan pekerjaan Anda"
                                    name="pekerjaan">
                            </div>
                            <div class="col-12 col-sm-6"
                                style="display: {{ $lp->form_agama == 1 ? 'block' : 'none' }}; text-align: left;">
                                <label for="agama" class="form-label">Agama</label>
                                <select class="form-select  " name="agama">
                                    <option disabled selected>Pilih agama</option>
                                    <option value="Islam">Islam</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Budha">Budha</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Konghuchu">Konghuchu</option>
                                </select>
                            </div>
                            <div class="col-12 col-sm-6"
                                style="display: {{ $lp->form_parameter_1 == 1 ? 'block' : 'none' }}; text-align: left;">
                                <label for="parameter_1"
                                    class="form-label">{{ $lp->nama_form_parameter_1 ?? 'Info 1' }}</label>
                                <input type="text" class="form-control " name="parameter_1" id="parameter_1"
                                    placeholder="masukkan {{ $lp->nama_form_parameter_1 ?? 'Info 1' }}">
                            </div>
                            <div class="col-12 col-sm-6"
                                style="display: {{ $lp->form_parameter_2 == 1 ? 'block' : 'none' }}; text-align: left;">
                                <label for="parameter_2"
                                    class="form-label">{{ $lp->nama_form_parameter_2 ?? 'Info 2' }}</label>
                                <input type="text" class="form-control " name="parameter_2" id="parameter_2"
                                    placeholder="masukkan {{ $lp->nama_form_parameter_2 ?? 'Info 2' }}">
                            </div>
                            <div class="col-12 col-sm-6"
                                style="display: {{ $lp->form_parameter_3 == 1 ? 'block' : 'none' }}; text-align: left;">
                                <label for="parameter_3"
                                    class="form-label">{{ $lp->nama_form_parameter_3 ?? 'Info 3' }}</label>
                                <input type="text" class="form-control " name="parameter_3" id="parameter_3"
                                    placeholder="masukkan {{ $lp->nama_form_parameter_3 ?? 'Info 3' }}">
                            </div>
                            <div class="col-12 col-sm-6"
                                style="display: {{ $lp->form_parameter_4 == 1 ? 'block' : 'none' }}; text-align: left;">
                                <label for="parameter_4"
                                    class="form-label">{{ $lp->nama_form_parameter_4 ?? 'Info 4' }}</label>
                                <input type="text" class="form-control " name="parameter_4" id="parameter_4"
                                    placeholder="masukkan {{ $lp->nama_form_parameter_4 ?? 'Info 4' }}">
                            </div>
                            <div class="col-12 col-sm-6"
                                style="display: {{ $lp->form_parameter_5 == 1 ? 'block' : 'none' }}; text-align: left;">
                                <label for="parameter_5"
                                    class="form-label">{{ $lp->nama_form_parameter_5 ?? 'Info 5' }}</label>
                                <input type="text" class="form-control " name="parameter_5" id="parameter_5"
                                    placeholder="masukkan {{ $lp->nama_form_parameter_5 ?? 'Info 5' }}">
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"
        integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script>
        // ajax
        $(document).ready(function() {
            $.ajax({
                url: "/api/prov",
                type: "GET",
                dataType: "json",
                success: function(response) {
                    // console.log(response)
                    if (response.length > 0) {
                        $.each(response, function(index, item) {
                            $('#provinsi').append(
                                '<option value="' + item.id + '">' + item.name + '</option>'
                            );
                        });
                    }
                }
            });

            //perubahan di form provinsi
            $('#provinsi').change(function() {
                var provinsiId = $(this).val(); // Ambil ID provinsi yang dipilih

                // Kosongkan dropdown kabupaten sebelum diisi ulang
                $('#kabupaten').empty().append('<option disabled selected>Pilih kabupaten</option>');
                $('#kecamatan').empty().append('<option disabled selected>Pilih kecamatan</option>');
                // Panggil API kabupaten berdasarkan ID provinsi
                $.ajax({
                    url: "/api/kab",
                    type: "GET",
                    data: {
                        provinsi_id: provinsiId
                    }, // Kirim ID provinsi sebagai parameter
                    dataType: "json",
                    success: function(response) {
                        // console.log(response)
                        if (response.length > 0) {
                            $.each(response, function(index, item) {
                                $('#kabupaten').append(
                                    '<option value="' + item.id + '">' + item
                                    .full_name +
                                    '</option>'
                                );
                            });
                        }
                    }
                });
            });

            //perubahan di form kecamatan
            $('#kabupaten').change(function() {
                let kabupatenId = $(this).val();

                $('#kecamatan').empty().append('<option disabled selected>Pilih kecamatan</option>');

                $.ajax({
                    url: "/api/kec",
                    type: "GET",
                    data: {
                        kab_id: kabupatenId
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.length > 0) {
                            $.each(response, function(index, item) {
                                $('#kecamatan').append(
                                    '<option value="' + item.id + '">' + item
                                    .name +
                                    '</option>'
                                );
                            });

                        }
                    }
                });
            });
        });

        function updateTanggalLahir() {

            const day = document.getElementById('day').value;
            const month = document.getElementById('month').value;
            const year = document.getElementById('year').value;
            // console.log('cons', day, month, year);

            if (day && month && year) {
                const fullDate = `${year}-${month}-${day}`;
                document.getElementById('tgl_lahir').value = fullDate;
            } else {
                document.getElementById('tgl_lahir').value = '';
            }
        }

        document.getElementById('day').addEventListener('change', updateTanggalLahir);
        document.getElementById('month').addEventListener('change', updateTanggalLahir);
        document.getElementById('year').addEventListener('change', updateTanggalLahir);
    </script>
</body>

</html>
