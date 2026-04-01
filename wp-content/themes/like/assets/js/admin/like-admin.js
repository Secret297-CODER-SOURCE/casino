jQuery(function($){

    let index = $('#like-banners .like-banner-item').length;

    // ➕ ADD NEW BANNER
    $('#like-add-banner').on('click', function(){

        // 🔥 generate stable unique ID
        let uid = 'like_' + Date.now() + '_' + Math.floor(Math.random() * 1000);

        let html = `
        <div class="like-banner-item" style="border:1px solid #ddd; padding:15px; margin-bottom:10px;">

            <input type="hidden" name="like_banners[${index}][banner_id]" value="${uid}">
            <input type="hidden" name="like_banners[${index}][image]" class="like-image">

            <img class="like-preview" style="max-width:150px; display:block; margin-bottom:10px;">

            <button type="button" class="button like-upload">Select Image</button>

            <p><input type="text" name="like_banners[${index}][title]" placeholder="Title" style="width:100%;"></p>

            <p><textarea name="like_banners[${index}][desc]" placeholder="Description" style="width:100%;"></textarea></p>

            <p><input type="text" name="like_banners[${index}][link]" placeholder="Link" style="width:100%;"></p>

            <p><input type="text" name="like_banners[${index}][btn]" placeholder="Button text" style="width:100%;"></p>

            <!-- shortcode preview -->
            <p style="display:flex;align-items:center;">
                Shortcode:
                <input style="width:100%;flex:1;" type="text" value='[like_banner id="${uid}"]' readonly onclick="this.select();">
            </p>

            <button type="button" class="button like-remove">Remove</button>

        </div>`;

        $('#like-banners').append(html);
        index++;
    });

    // ❌ REMOVE
    $(document).on('click', '.like-remove', function(){
        $(this).closest('.like-banner-item').remove();
    });

    // 🖼 MEDIA UPLOAD
    $(document).on('click', '.like-upload', function(e){
        e.preventDefault();

        let btn = $(this);

        let frame = wp.media({
            title: 'Select Image',
            button: { text: 'Use image' },
            multiple: false
        });

        frame.on('select', function(){
            let img = frame.state().get('selection').first().toJSON();

            // btn.siblings('.like-image').val(img.url);
            // btn.siblings('img').attr('src', img.url);

            let wrap = btn.closest('.like-banner-item');

            wrap.find('.like-image').val(img.url);
            wrap.find('.like-preview').attr('src', img.url);
        });

        frame.open();
    });

});