@extends('admin.layouts.master')

@section('title','Admin | Child Welfare')

@section('content')

    <div class="container-fluid">
        <!-- Page Heading -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Child Welfare List</li>
            </ol>
        </nav>


        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header bg-default py-2 d-flex justify-content-between align-items-center">
                <h4 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-user-circle"></i> Child Welfare List
                </h4>
                <button class="d-none d-sm-inline-block btn btn-primary shadow-sm btn-rounded" data-toggle="modal" data-target="#createModal">
                    <i class="fa fa-plus"></i>&nbsp; Add New Child Welfare</button>
            </div>
            <div class="card-body">
                <div class="row">

                </div>
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th>Name</th>
                            <th>Photo</th>                            
                            <th width="18%" class="text-center">Action</th>
                        </tr>
                        </thead>
                        <tbody>

                        {{-- @foreach($child_welfares as $child)
                            <tr>
                                <td class="text-center">{{ $loop->index+1 }}</td>
                                <td>{{ $child->title }}</td>
                                <td><img src="{{ asset('/uploads/child_welfare/'.$child->photo) }}" alt="" width="100" height="100"></td>
                                <td class="text-justify"> {!! $child->description !!}</td>
                                <td class="text-center">

                                    <a class="btn btn-success btn-sm" href="{{ route('child-welfare.edit',$child->id) }}">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form class="deleteform d-inline-block" action="{{route('child-welfare.destroy',$child->id)}}" method="post">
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
                        @endforeach --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->

    <!-- Create Child Welfare Modal -->
    <div class="modal fade" id="createModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-primary py-2">
                    <h4 class="modal-title text-white text-capitalize" id="exampleModalLongTitle"><i class="fas fa-user-circle"></i> Add New Child Welfare</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="ajaxForm" class="modal-form create" action="{{route('child-welfare.store')}}" method="POST">
                        @csrf
                        <div class="card-body">

                            <div class="form-group">
                                <label for="" class="font-weight-bold">Title <span class="text-danger">*</span></label>
                                <input id="title" type="text" class="form-control" name="title" value="{{ old('title') }}"  placeholder="Enter title">
                                <p id="err-title" class="mb-0 text-danger small em"></p>
                            </div>

                            <div class="form-group mb-0">
                                <label for="" class="font-weight-bold">Photo <span class="text-danger">*</span></label>
                            </div>
                            {{-- Show crop image --}}
                            <div id="uploaded_image">

                            </div>
                            <div class="input-group">
                                <div class="custom-file">
                                    <input type="file" name="photo" class="custom-file-input" id="upload_image" aria-describedby="myInput">
                                    <input type="hidden" class="js-avatar" name="cropped_avatar">
                                    <label class="custom-file-label" for="upload_image">Choose file</label>
                                </div>
                            </div>
                            <div class="form-group">
                                <p id="err-photo" class="mb-0 text-danger small em"></p>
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
                width: 200,
                height: 200,
                type: 'square' //circle
            },
            boundary: {
                width: 300,
                height: 300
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
                $('#uploaded_image').html('<img src="'+e.target.result+'" class="img-thumbnail mb-3" style="width:200px; height:220px" />');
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