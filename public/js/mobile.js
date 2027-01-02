/* Mobile helpers: copy the column titles of list tables into their cells, so that
   css/mobile.css can show every row as a card on narrow screens. */
(function($) {

    $(document).ready(function() {

        $("table.bordered-table").each(function() {
            var table = $(this);
            var rows = table.find("tr");
            var titles = rows.first().children("th");

            if (! titles.length) {
                return;
            }

            rows.slice(1).each(function() {
                $(this).children("td").each(function(index) {
                    $(this).attr("data-label", $.trim(titles.eq(index).text()));
                });
            });

            table.addClass("card-table");
        });

    });

})(jQuery);
