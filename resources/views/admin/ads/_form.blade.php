<form method="post" action="{{ route('admin/advrtisement/save') }}" enctype="multipart/form-data" id="ajax-form">
    @csrf
    <input type="hidden" name="id" value="{{ @$model->id }}">
    <div class="row">
        <div class="col-md-12">
            <div class="row">
               
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label" for="basic-icon-default-fullname">Set Number</label>
                        <div class="input-group input-group-merge">
                            <input type="number" class="form-control" id="set_number" placeholder="Enter your ads view show number" name="set_number"
                                aria-label="Phone" value="{{ @$model->number }}" />
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    {{-- <div class="mb-3"> --}}
                    <label class="form-label" for="basic-icon-default-fullname">Ads Type</label>
                    <select class="form-select" data-style="btn-default" name="ads_type" aria-label="ads_type">
                        <option value="1" <?php
                                            if (@$model->banner_type == 1) {
                                                echo 'selected';
                                            } ?>>Agents Page</option>
                          <option value="2" <?php
                                            if (@$model->banner_type == 2) {
                                                echo 'selected';
                                            } ?>>Property Page</option>
                         <option value="3" <?php
                                            if (@$model->banner_type == 3) {
                                                echo 'selected';
                                            } ?>>Home Page</option>
                        <option value="0" <?php if (@$model->banner_type == 0) {
                                                echo 'selected';
                                            } ?>>All Pages</option>
                    </select>
                    {{-- </div> --}}
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label" for="site_link">Site Link</label>
                        <input type="url" class="form-control" id="site_link" name="site_link"
                            placeholder="https://example.com" value="{{ old('site_link', @$model->site_link) }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label" for="contact_name">Advertiser Name</label>
                        <input type="text" class="form-control" id="contact_name" name="contact_name"
                            value="{{ old('contact_name', @$model->contact_name) }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label" for="contact_email">Advertiser Email</label>
                        <input type="email" class="form-control" id="contact_email" name="contact_email"
                            value="{{ old('contact_email', @$model->contact_email) }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label" for="contact_phone">Advertiser Phone</label>
                        <input type="tel" class="form-control" id="contact_phone" name="contact_phone"
                            value="{{ old('contact_phone', @$model->contact_phone) }}">
                    </div>
                </div>
 <div class="col-md-6"><br> 
                    @if(!empty($model->image))
                    <img src="{{ $general->getFileUrl($model->image, 'ads') }}" style="width:100px;height:100px"
                        class="img-fluid" id="image"><br>
                    @else
                    <img src="{{ $general->getNoFile() }}" class="img-fluid" style="width:100px;height:100px" id="image"><br>
                    @endif
                    <div class="form-group">
                        <label class="form-label">Ads Main Image<span class="text-danger">*</span></label><br><br>
                        <div class="custom-file">
                            <input type="file" class="form-control custom-file-input" accept="image/*" name="image"
                                onchange="previewImage(this,'#image')"><br>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <button type="submit" class="btn btn-primary">Submit</button>
    <a href="admin/admin" class="btn btn-dark pjax" style="color: white">Back</a>
</form>

@push('scripts')
<script type="text/javascript">
    jQuery.validator.addMethod("noDisposableEmail", v => !["mailinator.com", "tempmail.com", "10minutemail.com", "guerrillamail.com", "fakeinbox.com"].includes((v.split('@')[1] || "").toLowerCase()), "Disposable email addresses are not allowed.");
    documentReady(function() {
        // Add a custom method to validate alphabetic characters
        jQuery.validator.addMethod("alphaOnly", function(value, element) {
            return this.optional(element) || /^[a-zA-Z\s]+$/.test(value);
        }, "Please enter only alphabetic characters");
        $('#ajax-form').validate({

            submitHandler: function(form) {
                app.ajaxFileForm(form);
            },
            highlight: function(element) {
                $(element).addClass('is-invalid');
                $(element)
                    .closest('.input-group')
                    .find('.input-group-text')
                    .addClass('error');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');

                $(element)
                    .closest('.input-group')
                    .find('.input-group-text')
                    .removeClass('error');
            },
            errorPlacement: function(error, element) {
                if ($(element).closest('.input-group').length) {
                    error.insertAfter($(element).closest('.input-group'));
                } else {
                    error.insertAfter(element.closest('.mb-3'));
                }
                // Place the error message under the input field
                // error.insertAfter(element.closest('.mb-3'));
            },
        });
    });
</script>


@endpush