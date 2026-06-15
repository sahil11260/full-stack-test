$(function () {
    var carousel = document.getElementById('tabCarousel');
    var bsCarousel = bootstrap.Carousel.getOrCreateInstance(carousel);

    function syncSlideContent(index) {
        var $slide = $('#tabCarousel .carousel-item').eq(index);
        var subtitle = $slide.data('subtitle') || '';
        var description = $slide.data('description') || '';
        var image = $slide.data('image') || '';
        var title = $slide.data('title') || '';

        $slide.find('.slide-subtitle').text(subtitle.toUpperCase());
        $slide.find('.slide-description').text(description);
        $('#mainImage').attr('src', 'assets/images/' + image).attr('alt', title);
    }

    function updateActiveTab(index) {
        $('.tab-item').removeClass('active').eq(index).addClass('active');
    }

    $('.tab-item').on('click', function (e) {
        e.preventDefault();

        var tabId = $(this).data('id');
        var index = $('.tab-item').index(this);

        updateActiveTab(index);
        bsCarousel.to(index);
        syncSlideContent(index);

        $.ajax({
            url: 'api/get-tab.php',
            type: 'GET',
            dataType: 'json',
            data: { id: tabId },
            success: function (response) {
                if (response.success && response.data) {
                    var $activeSlide = $('#tabCarousel .carousel-item.active');
                    $activeSlide.find('.slide-subtitle').text(response.data.subtitle.toUpperCase());
                    $activeSlide.find('.slide-description').text(response.data.description);
                    $('#mainImage').attr('src', 'assets/images/' + response.data.image)
                        .attr('alt', response.data.title);
                }
            },
            error: function () {
                console.error('Failed to load tab details.');
            }
        });
    });

    $('#tabCarousel').on('slid.bs.carousel', function () {
        var index = $('#tabCarousel .carousel-item.active').index();
        updateActiveTab(index);
        syncSlideContent(index);
    });
});
