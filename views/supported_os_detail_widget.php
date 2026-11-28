
	<div id="supported_os-summary-tab" class="col-lg-4">
		<h4><i class="fa fa-tachometer"></i> <span data-i18n="supported_os.supported_os"></span><a data-toggle="tab" title="Supported OS" class="btn btn-xs pull-right" href="#supported_os-tab" aria-expanded="false"><i class="fa fa-arrow-right"></i></a></h4>
			<table class="table table-striped">
				<tr>
					<th data-i18n="supported_os.highest_supported"></th>
					<td id="supported_os-widget-highest_supported"></td>
				</tr>
			</table>
	</div>


<script>
$(document).on('appReady', function(e, lang) {
    window.getSupportedOsDetailData = window.getSupportedOsDetailData || function() {
        if (window.mrSupportedOsData) {
            return $.Deferred().resolve(window.mrSupportedOsData).promise();
        }

        if (!window.mrSupportedOsPromise) {
            window.mrSupportedOsPromise = $.getJSON(appUrl + '/module/supported_os/get_data/' + serialNumber)
                .done(function(data) {
                    window.mrSupportedOsData = data;
                })
                .fail(function() {
                    window.mrSupportedOsPromise = null;
                });
        }

        return window.mrSupportedOsPromise;
    };

    // Format version: round to whole number if major version > 10
    // e.g., 10.13.6 stays 10.13.6, but 26.0.0 becomes 26
    function formatSupportedOSVersion(version) {
        var versionStr = mr.integerToVersion(version);
        var parts = versionStr.split('.');
        var majorVersion = parseInt(parts[0], 10);
        
        if (majorVersion > 10 && parts.length > 0) {
            // Round to whole number for versions > 10
            return majorVersion.toString();
        }
        return versionStr;
    }

    // Get supported_os data
    window.getSupportedOsDetailData().done(function( data ) {
        // Check if we have valid data
        if( ! data.highest_supported){
            $('#supported_os-msg').text(i18n.t('no_data'));
        } else {

            // Hide
            $('#supported_os-msg').text('');
            $('#supported_os-view').removeClass('hide');

            // Add data - only highest_supported should be rounded
            $('#supported_os-widget-highest_supported').text(formatSupportedOSVersion(data.highest_supported));

        }
    });
});
    
</script>