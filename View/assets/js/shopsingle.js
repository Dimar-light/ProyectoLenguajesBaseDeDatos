var ShopSingle = (function () {

    var stock = 0;
    var cantidad = 1;

    function init() {
        stock = parseInt($('#stock-disponible').val(), 10) || 0;
        registrarEventos();
        iniciarSlider();
    }

    function registrarEventos() {
        $('#btn-plus').on('click', function () {
            if (cantidad < stock) {
                cantidad++;
                actualizarContador();
            }
        });

        $('#btn-minus').on('click', function () {
            if (cantidad > 1) {
                cantidad--;
                actualizarContador();
            }
        });
    }

    function actualizarContador() {
        $('#var-value').text(cantidad);
        $('#input-cantidad').val(cantidad);
    }

    function iniciarSlider() {
        if ($('#carousel-related-product').length) {
            $('#carousel-related-product').slick({
                infinite: true,
                arrows: false,
                slidesToShow: 4,
                slidesToScroll: 1,
                dots: true,
                responsive: [
                    { breakpoint: 1024, settings: { slidesToShow: 3 } },
                    { breakpoint: 600,  settings: { slidesToShow: 2 } },
                    { breakpoint: 480,  settings: { slidesToShow: 1 } }
                ]
            });
        }
    }

    return { init: init };

})();

$(document).ready(function () {
    ShopSingle.init();
});