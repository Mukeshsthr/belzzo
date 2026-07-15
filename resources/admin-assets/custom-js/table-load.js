$(document).ready(function() {
    var data = {
        'flag': 'Get-Invoice-No'
    };

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $.ajax({
        type: "POST",
        url: base_url + 'add-stock-action',
        data: data,
        dataType: "json",
        success: function(response) {
            console.log(response);

            if (response.status == '1') {
                var states = response.data; // ✅ Use dynamic data

                // Setup the typeahead
                var statesDataset = new Bloodhound({
                    datumTokenizer: Bloodhound.tokenizers.whitespace,
                    queryTokenizer: Bloodhound.tokenizers.whitespace,
                    local: states
                });

                $('#InvoiceSelect').typeahead('destroy'); // 🧹 Clear old instance if any

                $('#InvoiceSelect').typeahead({
                    hint: true,
                    highlight: true,
                    minLength: 1
                }, {
                    name: 'states',
                    source: statesDataset
                });

            } else {
                toastr.error(response.message, 'Error');
            }
        },
        error: function(xhr) {
            toastr.error('Server error!', 'Error');
        }
    });

    return false;

});