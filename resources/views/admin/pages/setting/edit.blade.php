@extends('admin.layouts.master')

@section('title','Admin | Setting')

@section('styles')
    <link href="{{ asset('/')}}admin/css/croppie.css" rel="stylesheet"/>
@endsection

@section('content')

    <div class="container-fluid">
        <!-- Page Heading -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Setting</li>
            </ol>
        </nav>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header bg-primary py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-white">
                    <i class="fas fa-clinic-medical"></i> Edit Setting
                </h6>

            </div>
            <form id="ajaxForm" class="" action="{{ route('admin.general.setting.update', $setting->id) }}" method="POST">
                @csrf
                @method('put')
                <div class="card-body">

                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="" class="font-weight-bold">Website name <span class="text-danger">*</span></label>
                                <input id="name" type="text" class="form-control" name="name" value="{{ $setting->name }}"  placeholder="Enter name">
                                <p id="err-name" class="mb-0 text-danger small em"></p>
                            </div>
                        </div>
                        <div class="col-lg-6 col-12 col-md-6 col-xl-6">

                            <div class="form-group mb-0">
                                <label for="" class="font-weight-bold">Logo </label>
                                <div class="row">
                                    <div class="col-lg-12 text-center">
                                        <div id="uploaded_image">
                                            <img src="{{ asset('/'.$setting->logo) }}" class="mb-2 img-thumbnail" alt="Setting photo" style="width:500px; height:250px;">
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="logo" class="custom-file-input" id="upload_image" aria-describedby="upload_image">
                                    <label class="custom-file-label" for="upload_image">Choose new file</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <p id="err-image" class="mb-0 text-danger small em"></p>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="" class="font-weight-bold">About Us <span class="text-danger">*</span></label>
                                <textarea id="about_us" name="about_us" class="form-control" rows="5">{!! $setting->about_us !!}</textarea>
                                <p id="err-about_us" class="mb-0 text-danger small em"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-4 col-12"></div>
                        <div class="col-xl-4 col-lg-4 col-md-4 col-12">
                            <button type="submit" id="submitBtn" class="btn btn-primary btn-lg btn-block"><i class="fa fa-check-circle" aria-hidden="true"></i> Update</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- /.container-fluid -->

@endsection


@section('scripts')
    <script src="{{ asset('/')}}admin/js/croppie.js"></script>

    <script>
        $('#upload_image').on('change', function (e) {
            var reader = new FileReader();
            reader.onload = (e) => {
                $('#uploaded_image').html('<img src="'+e.target.result+'" class="img-thumbnail mb-3" style="width:500px; height:200px" />');
                $('.js-avatar').val(this.files[0]);
            }
            reader.readAsDataURL(this.files[0]);

            $('.custom-file-label').text(this.files[0].name);
        });
        // Image Upload
    </script>
@endsection
