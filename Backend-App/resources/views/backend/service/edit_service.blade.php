@extends('admin.master')

@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<div class="container-xxl">

    <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
        <div class="flex-grow-1">
            <h4 class="fs-18 fw-semibold m-0">Edit Service</h4>
        </div>


    </div>

    <!-- Form Validation -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Edit Service</h5>
                </div><!-- end card header -->

                <div class="card-body">
                    <form action="{{route('update.service',$service->id)}}" method="post" class="row g-3" enctype="multipart/form-data" id="myForm">
                        @csrf

                        <div class="col-md-6">
                            <label for="validationDefault01" class="form-label">Service Name</label>
                            <input type="text" name="service_name" class="form-control" value="{{$service->service_name}}">
                        </div>
                        <div class="col-md-6">
                            <label for="validationDefault01" class="form-label">Icon</label>
                            <input type="text" name="icon" class="form-control" value="{{$service->icon}}">
                        </div>
                        <div class="col-md-12">
                            <label for="validationDefault01" class="form-label">Service Short Description</label>
                            <textarea class="form-control" placeholder="add service short description" name="service_short">{{$service->service_short}}</textarea>
                        </div>
                        <div class="mb-3">
                            <label>Service Description</label>

                            <!-- Quill Editor -->
                            <div id="quill-editor" style="height: 200px;"></div>

                            <!-- Hidden Input -->
                            <input type="hidden" name="service_desc" id="service_desc" ">
                            <div id="quill-content" style="display:none;">
                                {!! $service->service_desc !!}

                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="validationDefault01" class="form-label">Slider Image</label>
                            <input type="file" name="image" class="form-control" id="image">
                        </div>
                        <div class="col-md-6">
                            <img id="showImage" src="{{asset($service->image)}}" class="rounded-circle avatar-xxl img-thumbnail float-start" alt="image profile">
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

<!-- Include Quill JavaScript -->
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

<script>
    // Initialize Quill editor
    var quill = new Quill('#quill-editor', {
        theme: 'snow'
    });

    //Set initial content if avaible
    var initialContent=document.getElementById('quill-content').innerHTML;
    if(initialContent){
        quill.clipboard.dangerouslyPasteHTML(initialContent);
    }



    // On form submission, update the hidden input value with the editor content
    document.getElementById('myForm').onsubmit = function() {
        document.getElementById('service_desc').value = quill.root.innerHTML;
    };
</script>

<script type="text/javascript">
    $(document).ready(function() {
        $('#image').change(function(e) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#showImage').attr('src', e.target.result);
            }
            reader.readAsDataURL(e.target.files['0']);
        })
    })
</script>



@endsection