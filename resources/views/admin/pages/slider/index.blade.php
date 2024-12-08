@extends('admin.layouts.master')

@section('title','Admin | Slider')

@section('content')

    <div class="container-fluid">
        <!-- Page Heading -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Slider List</li>
            </ol>
        </nav>


        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header bg-default py-2 d-flex justify-content-between align-items-center">
                <h4 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-clinic-medical"></i> Slider List
                </h4>
                <button class="d-none d-sm-inline-block btn btn-primary shadow-sm btn-rounded" data-toggle="modal" data-target="#createModal">
                    <i class="fa fa-plus"></i>&nbsp; Add New Slider</button>
            </div>
            <div class="card-body">
                <div class="row">

                </div>
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th>Title</th>
                            <th>Image</th>
                            <th>Button Text</th>
                            <th width="18%" class="text-center">Action</th>
                        </tr>
                        </thead>
                        <tbody>

                        @forelse($sliders as $slider)
                            <tr>
                                <td class="text-center">{{ $loop->index+1 }}</td>
                                <td>{{ $slider->title }}</td>

                                <td><img src="{{ asset('/uploads/sliders/'.$slider->image) }}" alt="" class="rounded" width="100" height="50"></td>
                                <td>{{ @$slider->btn_text }}</td>
                                <td class="text-center">

                                    <a class="btn btn-success btn-sm" href="{{ route('admin.slider.edit',$slider->id) }}">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form class="deleteform d-inline-block" action="{{route('admin.slider.destroy',$slider->id)}}" method="post">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-sm btn-danger deletebtn">
                                            <span class="btn-label">
                                              <i class="fas fa-trash"></i>
                                            </span>
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">No Slider Found</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->

    <!-- Create Slider Modal -->
    <div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary py-2">
                    <h4 class="modal-title text-white text-capitalize" id="exampleModalLongTitle"><i class="fas fa-clinic-medical"></i> Add New Slider</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="ajaxForm" class="modal-form create" action="{{route('admin.slider.store')}}" method="POST">
                        @csrf
                        <div class="card-body">

                            <div class="form-group">
                                <label for="" class="font-weight-bold">Slider Title <span class="text-danger">*</span></label>
                                <input id="title" type="text" class="form-control" name="title" value="{{ old('title') }}"  placeholder="Enter title">
                                <p id="err-title" class="mb-0 text-danger small em"></p>
                            </div>

                            <div class="form-group">
                                <label for="" class="font-weight-bold">Button Text <span class="text-danger">*</span></label>
                                <input id="btn_text" type="text" class="form-control" name="btn_text" value="{{ old('btn_text') }}"  placeholder="Enter button text">
                                <p id="err-btn_text" class="mb-0 text-danger small em"></p>
                            </div>


                            <div class="form-group mb-0">
                                <label for="" class="font-weight-bold">Image <span class="text-danger">*</span></label>
                            </div>
                            {{-- Show crop image --}}
                            <div id="uploaded_image">

                            </div>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="image" class="custom-file-input" id="upload_image" aria-describedby="myInput">
                                    <input type="hidden" class="js-avatar" name="cropped_avatar">
                                    <label class="custom-file-label" for="upload_image">Choose file</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <p id="err-image" class="mb-0 text-danger small em"></p>
                            </div>

                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    {{-- <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button> --}}
                    <div class="col-12">
                        <div class="row">
                            <div class="col-xl-9 col-lg-9 col-md-7 col-12"></div>
                            <div class="col-xl-3 col-lg-3 col-md-5 col-12">
                                <button id="submitBtn" type="button" class="btn btn-primary btn-lg btn-block"><i class="fa fa-check-circle" aria-hidden="true"></i> Save</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection


@section('scripts')
    <script src="{{ asset('/')}}admin/js/croppie.js"></script>
    <script>

        /* show file value after file select */
           /*document.querySelector('.custom-file-input').addEventListener('change',function(e){
               var fileName = document.getElementById("upload_image").files[0].name;
               var nextSibling = e.target.nextElementSibling;
               nextSibling.innerText = fileName;
           });*/

        //================= Image Upload and resize ===================
        $image_crop = $('#image_demo').croppie({
            enableExif: true,
            viewport: {
                width: 1200,
                height: 600,
                type: 'square' //circle
            },
            boundary: {
                width: 1300,
                height: 700
            }
        });

        $('#upload_image').on('change', function (e) {
            var reader = new FileReader();
            /*reader.onload = function (event) {
                $image_crop
                    .croppie('bind', {url: event.target.result})
                    .then(function () {
                        console.log('jQuery bind complete');
                                   unbind();
                    });
            };*/
            console.log(e)
            reader.onload = (e) => {
                $('#uploaded_image').html('<img src="'+e.target.result+'" class="img-thumbnail mb-3" style="width:400px; height:280px" />');
                $('.js-avatar').val(e.target.result);
            }
            reader.readAsDataURL(this.files[0]);

            $('.custom-file-label').text(this.files[0].name);
            //$('#uploadimageModal').modal('show');
        });

        $('.crop_image').click(function (event) {
            $image_crop
                .croppie('result', {
                    type: 'canvas',
                    size: 'viewport'
                })
                .then(function (response) {
                    $('.js-avatar').val(response);
                    //console.log(response)
                    $('#uploadimageModal').modal('hide');
                    $('#uploaded_image').html('<img src="'+response+'" class="img-thumbnail mb-3" />');
                })
        });

        // Image Upload

    </script>
@endsection
