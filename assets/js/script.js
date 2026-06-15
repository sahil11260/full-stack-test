$(function () {
    $('.tab-item').on('click', function (e) {
        e.preventDefault();

        var tabId = $(this).data('id');

        $('.tab-item').removeClass('active');
        $(this).addClass('active');

        $.ajax({
            url: 'api/get-tab.php',
            type: 'GET',
            dataType: 'json',
            data: { id: tabId },
            success: function (response) {
                if (response.success && response.data) {
                    $('#subtitle').text(response.data.subtitle.toUpperCase());
                    $('#description').text(response.data.description);
                    $('#mainImage').attr('src', 'assets/images/' + response.data.image)
                        .attr('alt', response.data.title);
                }
            },
            error: function () {
                console.error('Failed to load tab details.');
            }
        });
    });
});
