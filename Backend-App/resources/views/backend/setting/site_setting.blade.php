@extends('admin.master')

@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<div class="container-xxl">

    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h4 class="fs-18 fw-semibold m-0">Update Site Setting</h4>
        </div>


    </div>

    <!-- Form Validation -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Update Site Setting</h5>
                </div><!-- end card header -->

                <div class="card-body">
                    <form action="{{route('update.site.setting')}}" method="post" class="row g-3" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{$site->id}}">

                        <div class="col-md-6">
                            <label for="validationDefault01" class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{$site->email}}">
                        </div>
                        <div class="col-md-6">
                            <label for="validationDefault01" class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" value="{{$site->phone}}">
                        </div>
                        <div class="col-md-6">
                            <label for="validationDefault01" class="form-label">Facebook</label>
                            <input type="text" name="facebook" class="form-control" value="{{$site->facebook}}">
                        </div>
                        <div class="col-md-6">
                            <label for="validationDefault01" class="form-label">Youtube</label>
                            <input type="text" name="youtube" class="form-control" value="{{$site->youtube}}">
                        </div>
                        <div class="col-md-12">
                            <label for="validationDefault01" class="form-label"> Footer Message</label>
                            <textarea class="form-control" placeholder="Required example textarea" name="footer_message" required="">{{$site->footer_message}}</textarea>
                        </div>
                        <div class="col-md-12">
                            <label for="validationDefault01" class="form-label"> Address</label>
                            <textarea class="form-control" placeholder="Required example textarea" name="address" required="">{{$site->address}}</textarea>
                        </div>
                        
                        



                </div>
                <div class="col-12">
                    <button class="btn btn-primary" type="submit">Save changes</button>
                </div>
                </form>
            </div> <!-- end card-body -->
        </div> <!-- end card-->
    </div> <!-- end col -->



</div>





@endsection