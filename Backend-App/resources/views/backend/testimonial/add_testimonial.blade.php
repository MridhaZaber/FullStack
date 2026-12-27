@extends('admin.master')

@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<div class="container-xxl">

    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h4 class="fs-18 fw-semibold m-0">All Testimonial</h4>
        </div>


    </div>

    <!-- Form Validation -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">All Testimonial</h5>
                </div><!-- end card header -->

                <div class="card-body">
                    <form action="{{route('store.testimonial')}}" method="post" class="row g-3" enctype="multipart/form-data" id="myForm">
                        @csrf

                        <div class="col-md-6 form-group">
                            <label for="validationDefault01" class="form-label">Name</label>
                            <input type="text" name="name" class="form-control">
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="validationDefault01" class="form-label">Position</label>
                            <input type="text" name="position" class="form-control">
                        </div>
                        <div class="col-md-12 form-group">
                            <label for="validationDefault01" class="form-label">Message</label>
                            <textarea class="form-control" placeholder="Required example textarea" name="message"></textarea>
                        </div>


                        <div class="col-12">
                            <button class="btn btn-primary" type="submit">Save changes</button>
                        </div>
                    </form>
                </div> <!-- end card-body -->
            </div> <!-- end card-->
        </div> <!-- end col -->



    </div>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#myForm').validate({
                rules: {
                    name: {
                        required: true,
                    },

                    position: {
                        required: true,
                    },

                    message: {
                        required: true,
                    },


                },
                messages: {
                    name: {
                        required: 'Please Enter Name',
                    },
                    position: {
                        required: 'Please Enter position',
                    },
                    message: {
                        required: 'Please Enter message',
                    },


                },
                errorElement: 'span',
                errorPlacement: function(error, element) {
                    error.addClass('invalid-feedback');
                    element.closest('.form-group').append(error);
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass('is-invalid');
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass('is-invalid');
                },
            });
        });
    </script>





    @endsection