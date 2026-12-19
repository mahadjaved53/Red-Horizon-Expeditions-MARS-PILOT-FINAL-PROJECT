// Wait until the PHP-generated HTML is ready before selecting elements.
$(function () {
    // Store the jQuery collection of tour cards so it can be reused.
    const $cards = $('.tour-card');
    // Stop if PHP did not render any tour records.
    if (!$cards.length) return;
    // Define a reusable function for both search and price filtering.
    function filterTours() {
        // Read the search field, remove surrounding spaces and normalize case.
        const query = $('#tourSearch').val().trim().toLowerCase();
        // Read the currently selected price range.
        const range = $('#priceFilter').val();
        let visible = 0;
        // Visit each tour card in the jQuery collection.
        $cards.each(function () {
            // Wrap the current DOM element in a jQuery object.
            const $card = $(this);
            // Read the card's text and compare it with the search term.
            const matchesText = $card.text().toLowerCase().includes(query);
            // Read the original price from the card's HTML data attribute.
            const rawPrice = $card.attr('data-price');
            const price = Number(rawPrice);
            const matchesPrice = range === 'all' || (rawPrice !== '' && Number.isFinite(price) && (range === 'low' ? price < 100000 : price >= 100000));
            const show = matchesText && matchesPrice;
            // Show matching cards and hide nonmatching cards without reloading.
            $card.toggle(show);
            if (show) visible++;
        });
        // Replace the results counter with the number of matching cards.
        $('#resultCount').text(visible + (visible === 1 ? ' tour available' : ' tours available'));
        // Update the hidden property so the empty-state message appears only when needed.
        $('#noResults').prop('hidden', visible !== 0);
    }
    // Run the filter on every input event, including typing or clearing search.
    $('#tourSearch').on('input', filterTours);
    // Run the same filter when the price dropdown changes.
    $('#priceFilter').on('change', filterTours);
    // Register a click handler for the reset button.
    $('#resetFilters').on('click', function () {
        // Clear the search field using jQuery's value setter.
        $('#tourSearch').val('');
        // Restore the default price option using the same setter.
        $('#priceFilter').val('all');
        filterTours();
        // Return keyboard focus to the search field for convenient reuse.
        $('#tourSearch').trigger('focus');
    });
    filterTours();
});
