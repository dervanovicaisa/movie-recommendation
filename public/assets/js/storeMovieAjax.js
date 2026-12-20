$(document).ready(function () {
    $('.mark').on('change', function () {
        let select = $(this);

        $.ajax({
            type: 'POST',
            url: '/movie',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                tvmaze_id: select.data('movie-id'),
                movie_name: select.data('movie-name'),
                movie_img_url: select.data('movie-image'),
                movie_type_id: select.val(),
                movie_genre: select.data('movie-genres') || []
            },
            dataType: 'json',

            success: function (response) {
                select.attr('data-saved-status', response.movie_type_id);

                select.closest('.watchlist-control')
                    .find('.watchlist-message')
                    .text(response.message);
            },

            error: function (xhr) {
                console.error(xhr.responseJSON || xhr.responseText);

                alert('Unable to update your watchlist.');
            }
        });
    });
});