/**
 * Manage Order - Simplified version without server-side DataTable
 * Basic tab switching functionality only
 */

(function() {
    'use strict';

    // Tab click handlers - simple tab switching
    $(document).on('click', '#orderStatusTabs .nav-link', function(e) {
        e.preventDefault();
        
        // Update active tab
        $('#orderStatusTabs .nav-link').removeClass('active');
        $(this).addClass('active');
        
        // Get selected status
        const selectedStatus = $(this).data('status');
        
        console.log('Tab switched to:', selectedStatus);
        
        // Show/hide appropriate table based on tab
        if (String(selectedStatus).trim().toLowerCase() === 'return') {
            // Show return table, hide delivery orders table
            if ($('#returnOrderTableWrap').length) {
                $('#returnOrderTableWrap').removeClass('d-none');
            }
            if ($('#deliveryOrderTableWrap').length) {
                $('#deliveryOrderTableWrap').addClass('d-none');
            }
            if ($('#returnOrderFilters').length) {
                $('#returnOrderFilters').removeClass('d-none');
            }
        } else {
            // Show delivery orders table, hide return table
            if ($('#deliveryOrderTableWrap').length) {
                $('#deliveryOrderTableWrap').removeClass('d-none');
            }
            if ($('#returnOrderTableWrap').length) {
                $('#returnOrderTableWrap').addClass('d-none');
            }
            if ($('#returnOrderFilters').length) {
                $('#returnOrderFilters').addClass('d-none');
            }
        }
    });

    // Return order filters - basic handlers
    $(document).on('click', '#applyReturnFilters', function() {
        console.log('Apply filters clicked');
        // Add your filter logic here if needed
    });

    $(document).on('click', '#resetReturnFilters', function() {
        console.log('Reset filters clicked');
        
        // Reset filter inputs
        if ($('#filterReturnType').length) {
            $('#filterReturnType').val('');
        }
        if ($('#filterReturnStatus').length) {
            $('#filterReturnStatus').val('');
        }
        if ($('#filterDateFrom').length) {
            $('#filterDateFrom').val('');
        }
        if ($('#filterDateTo').length) {
            $('#filterDateTo').val('');
        }
    });

    console.log('Manage Order script loaded - simplified version');

})();
