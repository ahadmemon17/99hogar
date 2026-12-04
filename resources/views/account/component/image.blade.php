<style>
    #common-modal .modal-dialog {
        display: block;
        height: auto !important;
        margin: 1rem auto;
        max-width: 560px;
        width: calc(100% - 2rem);
    }

    #common-modal .modal-content {
        border: 0;
        border-radius: 14px;
        max-height: calc(100vh - 2rem);
        overflow-y: auto;
    }

    #common-modal .modal-header,
    #common-modal .modal-footer {
        align-items: center;
        gap: 10px;
        padding: 14px 18px;
    }

    #common-modal .modal-title {
        font-size: 18px;
        margin: 0;
    }

    #common-modal .modal-header .btn-close {
        align-items: center;
        background: transparent !important;
        border: 0;
        color: #344054 !important;
        display: inline-flex;
        flex: 0 0 32px;
        font-size: 24px;
        height: 32px;
        justify-content: center;
        margin: -4px -4px -4px auto;
        opacity: 1 !important;
        padding: 0;
        width: 32px;
    }

    #common-modal .modal-header .btn-close::before {
        content: "\00d7";
        line-height: 1;
    }

    #common-modal .modal-body {
        padding: 16px 18px;
    }

    #common-modal #file-input-container .file-btn {
        margin-bottom: 4px;
    }

    #common-modal .avatar-upload-note {
        color: #667085;
        font-size: 13px;
        line-height: 1.45;
        margin: 0 0 14px;
        text-align: center;
    }

    #common-modal .avatar-current-label {
        color: #344054;
        font-size: 13px;
        font-weight: 600;
        margin: 0 auto -6px;
        max-width: 400px;
        text-align: left;
    }

    #common-modal .image-crop-box {
        aspect-ratio: 1;
        margin: 14px auto 0;
        max-width: 100%;
        overflow: hidden;
        width: min(100%, 400px);
    }

    #common-modal #image-crop {
        display: block;
        max-height: 400px;
        max-width: 100%;
    }

    #common-modal .image-crop-box .cropper-container {
        height: 100% !important;
        max-width: 100%;
        width: 100% !important;
    }

    #common-modal .image-crop-action {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        justify-content: center;
        margin-top: 10px;
    }

    #common-modal .modal-footer {
        justify-content: space-between;
    }

    @media (max-width: 575.98px) {
        #common-modal .modal-dialog {
            margin: 12px auto;
            max-width: none;
            width: calc(100% - 24px);
        }

        #common-modal .modal-content {
            border-radius: 12px;
            max-height: calc(100vh - 24px);
            max-height: calc(100dvh - 24px);
        }

        #common-modal .modal-header,
        #common-modal .modal-footer {
            padding: 12px 14px;
        }

        #common-modal .modal-title {
            font-size: 16px;
        }

        #common-modal .modal-body {
            padding: 12px 14px;
        }

        #common-modal .image-crop-box {
            margin-top: 10px;
            max-height: min(52vh, 360px);
            max-height: min(52dvh, 360px);
            width: min(100%, 360px);
        }

        #common-modal #image-crop {
            max-height: min(52vh, 360px);
            max-height: min(52dvh, 360px);
        }

        #common-modal .modal-footer .btn {
            margin: 0;
        }

        #common-modal .avatar-upload-note {
            font-size: 12px;
        }
    }
</style>
<div class="modal-header">
    <h4 class="modal-title">Change Avatar</h4>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>
<div class="modal-body">
    <div class="col-md-12 text-center">
        <div id="file-input-container" method="POST">
            <input type="file" onchange="if (this.files[0]) imageCrop.setCropFile(this.files[0])" style="display:none" accept="image/png, image/gif, image/jpeg, image/webp, image/jpg">
            <button type="button" class="btn btn-secondary file-btn fdgmage" onclick="this.previousElementSibling.value=''; this.previousElementSibling.click()">
                <i class="fa fa-folder-open me-1" aria-hidden="true"></i> Choose new photo
            </button>
        </div>
        @if($model->image)
            <p class="avatar-upload-note">Choose a new photo to replace your current one. It will be updated when you save.</p>
            <p class="avatar-current-label">Current photo</p>
        @else
            <p class="avatar-upload-note">Select a photo to add to your profile, then save your changes.</p>
        @endif
        <div class="image-crop-box">
            <img src="{{ $general->getFileUrl(@$model->image,'profile'); }}" id="image-crop" alt="Profile photo preview">
        </div>
        <div class="image-crop-action" style="display:none;max-width:100%;">
            <button onclick="imageCrop.rotateLeft()" class="btn btn-default">Rotate Left</button>
            <button onclick="imageCrop.rotateRight()" class="btn btn-default">Rotate Right</button>
        </div>
    </div>
</div>
<div class="modal-footer justify-content-between">
    @if($model->image)
    <button type="button" class="btn btn-outline-danger" onclick="app.confirmAction(this);" data-action="{{route('account/image-delete')}}" data-id="{{$model->image}}">Remove current photo</button>
    @endif
    <br>
    <button type="button" class="btn btn-success" onclick="imageCrop.uploadImage();">{{ $model->image ? 'Save new photo' : 'Save photo' }}</button>
</div>
<script>
    var imageCrop = false;
    documentReady(function() {
        app.addCSS(['https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css'])
        app.loadScript('https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js',function(){
            imageCrop = new ImageCrop();
            imageCrop.init('image-crop','account/image-save');
        });
    })
</script>
