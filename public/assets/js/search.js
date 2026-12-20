
$(document).ready(function () {

    let searchRequest = null;

    $("#search").on("keyup", function () {

        let input = $(this);
        let value = input.val().trim();

        // Prekini prethodnu pretragu
        if (searchRequest !== null) {
            searchRequest.abort();
        }

        // Ako je polje prazno, očisti rezultate
        if (value.length === 0) {
            $(".search_result").empty();
            history.replaceState({}, "", "/search");
            return;
        }

        searchRequest = $.ajax({
            type: "GET",
            url: "/search",
            data: {
                search_keyword: value
            },
            dataType: "html",

            success: function (response) {

                // Prikaži rezultate samo za aktuelni unos
                if (value === input.val().trim()) {
                    $(".search_result").html(response);

                    // Promijeni URL bez osvježavanja stranice
                    const params = new URLSearchParams({
                        search_keyword: value
                    });

                    history.replaceState(
                        {},
                        "",
                        "/search?" + params.toString()
                    );
                }
            },

            error: function (xhr, status) {
                if (status !== "abort") {
                    console.error("Search error:", xhr.status);
                }
            }
        });

    });

});
